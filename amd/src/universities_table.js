// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * AMD module for the COLOURS alliance universities admin widget.
 *
 * Manages the interactive table that lets admins add, edit, and delete
 * alliance universities and designate the local institution. All state is
 * kept in a hidden JSON input submitted by Moodle's standard settings form.
 *
 * @module     local_filtercolourscourses/universities_table
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
define(['core/templates', 'core/notification', 'core/modal_delete_cancel', 'core/modal_save_cancel', 'core/modal_events'],
    function(Templates, Notification, ModalDeleteCancel, ModalSaveCancel, ModalEvents) {
    'use strict';

    /** Module-level state container, populated by init(). */
    let M = {};

    // -------------------------------------------------------------------------
    // State helpers
    // -------------------------------------------------------------------------

    const sync = () => {
        M.hidden.value = JSON.stringify(M.state);
    };

    // -------------------------------------------------------------------------
    // Row rendering via Mustache
    // -------------------------------------------------------------------------

    const buildRowContext = (entry) => ({
        domain:      entry.domain,
        name:        entry.name,
        is_local:    entry.domain === M.originalLocal,
        is_checked:  entry.domain === M.originalLocal,
        radio_name:  M.widgetId + '_local_radio',
        str_islocal: M.strings.islocal,
        str_actions: M.strings.actions,
        str_edit:    M.strings.edit,
        str_del:     M.strings.del,
    });

    const renderRows = () => {
        sync();

        // Old rows stay visible until the new ones are ready, then are swapped in one synchronous step.
        Promise.all(
            (M.state.list || []).map(entry =>
                Templates.render(
                    'local_filtercolourscourses/admin/university_row',
                    buildRowContext(entry)
                )
            )
        ).then(htmls => {
            M.tbody.querySelectorAll('tr[data-domain]').forEach(r => r.remove());
            M.emptyRow.style.display = htmls.length ? 'none' : '';
            htmls.forEach(html => M.emptyRow.insertAdjacentHTML('beforebegin', html));
            return htmls;
        }).catch(Notification.exception);
    };

    // -------------------------------------------------------------------------
    // Unsaved-changes tracking
    // -------------------------------------------------------------------------

    const beforeUnloadHandler = (e) => {
        e.preventDefault();
        e.returnValue = '';
    };

    // Pending changes keyed by current domain: one banner line per domain, however many times it is touched.
    const LOCAL_KEY = '\u0000local';

    const changeLabel = (change) => {
        if (change.type === 'local') {
            return M.strings.changelog_local + ': ' + change.domain;
        }
        let text = change.domain;
        if (change.type !== 'removed') {
            text = (change.origin === change.domain ? change.domain : change.origin + ' → ' + change.domain)
                + ' (' + change.name + ')';
        }
        return M.strings['changelog_' + change.type] + ': ' + text;
    };

    const renderBanner = () => {
        const banner = M.widget.querySelector('[data-region="unsaved-banner"]');
        if (!banner) {
            return;
        }
        banner.querySelector('[data-region="changelog-list"]').replaceChildren(
            ...[...M.changes.values()].map(change => {
                const li = document.createElement('li');
                li.textContent = changeLabel(change);
                return li;
            })
        );

        const dirty = M.changes.size > 0;
        banner.style.display = dirty ? '' : 'none';
        if (dirty !== M.dirty) {
            M.dirty = dirty;
            window[dirty ? 'addEventListener' : 'removeEventListener']('beforeunload', beforeUnloadHandler);
        }
    };

    /**
     * Records a pending change to a university, merging it with earlier changes to the same domain.
     *
     * @param {string} type 'added', 'removed' or 'modified'.
     * @param {string} domain Domain after the change (the removed domain for 'removed').
     * @param {string} name University name after the change.
     * @param {string} [renamedFrom] Previous domain when an edit renamed it.
     */
    const recordChange = (type, domain, name, renamedFrom) => {
        const previous = M.changes.get(renamedFrom || domain);
        M.changes.delete(renamedFrom || domain);

        if (type === 'removed' && previous && previous.type === 'added') {
            // Added and removed in the same session: no net change.
            renderBanner();
            return;
        }

        let finalType = type;
        if (previous && previous.type === 'added' && type === 'modified') {
            finalType = 'added';
        } else if (previous && previous.type === 'removed' && type === 'added') {
            finalType = 'modified';
        }
        const origin = previous ? previous.origin : (renamedFrom || domain);

        // Back to its saved values: nothing to report.
        if (finalType === 'modified' && origin === domain && M.original.get(origin) === name) {
            renderBanner();
            return;
        }

        M.changes.set(domain, {type: finalType, domain, origin, name});
        renderBanner();
    };

    /**
     * Records the pending local institution, or clears it when it matches the saved one.
     *
     * @param {string} domain Currently selected local domain.
     */
    const recordLocal = (domain) => {
        if (domain === M.originalLocal) {
            M.changes.delete(LOCAL_KEY);
        } else {
            M.changes.set(LOCAL_KEY, {type: 'local', domain});
        }
        renderBanner();
    };

    // -------------------------------------------------------------------------
    // Add form
    // -------------------------------------------------------------------------

    const showAddForm = () => {
        M.widget.querySelector('[data-region="add-form"]').style.display = '';
        M.widget.querySelector('[data-action="show-add-form"]').style.display = 'none';
    };

    const hideAddForm = () => {
        M.widget.querySelector('[data-region="add-form"]').style.display = 'none';
        M.widget.querySelector('[data-action="show-add-form"]').style.display = '';
        const domainInput = M.widget.querySelector('[data-field="new-domain"]');
        const nameInput  = M.widget.querySelector('[data-field="new-name"]');
        domainInput.value = '';
        nameInput.value   = '';
        domainInput.classList.remove('is-invalid');
        nameInput.classList.remove('is-invalid');
    };

    const addEntry = () => {
        const domainInput = M.widget.querySelector('[data-field="new-domain"]');
        const nameInput   = M.widget.querySelector('[data-field="new-name"]');
        const domainError = M.widget.querySelector('[data-region="domain-error"]');
        const nameError   = M.widget.querySelector('[data-region="name-error"]');
        const domain = domainInput.value.trim().toLowerCase();
        const name   = nameInput.value.trim();

        // Reset previous validation state.
        domainInput.classList.remove('is-invalid');
        nameInput.classList.remove('is-invalid');

        let valid = true;

        if (!domain) {
            domainInput.classList.add('is-invalid');
            domainError.textContent = M.strings.required;
            valid = false;
        } else if (domain.length > M.maxDomain) {
            domainInput.classList.add('is-invalid');
            domainError.textContent = M.strings.toolong;
            valid = false;
        } else if (M.state.list.some(e => e.domain === domain)) {
            domainInput.classList.add('is-invalid');
            domainError.textContent = M.strings.duplicate;
            valid = false;
        }

        if (!name) {
            nameInput.classList.add('is-invalid');
            nameError.textContent = M.strings.required;
            valid = false;
        } else if (name.length > M.maxName) {
            nameInput.classList.add('is-invalid');
            nameError.textContent = M.strings.toolong;
            valid = false;
        }

        if (!valid) {
            return;
        }

        M.state.list.push({domain, name});
        if (!M.state.local) {
            M.state.local = domain;
            recordLocal(domain);
        }
        recordChange('added', domain, name);
        hideAddForm();
        renderRows();
    };

    // -------------------------------------------------------------------------
    // Inline row editing (transient state — kept in JS, not a template)
    // -------------------------------------------------------------------------

    const editRow = (tr, domain, name) => {
        const esc = s => s.replace(/"/g, '&quot;');
        tr.cells[0].innerHTML =
            `<input type="text" class="form-control form-control-sm"` +
            ` value="${esc(domain)}" maxlength="${M.maxDomain}">`;
        tr.cells[1].innerHTML =
            `<input type="text" class="form-control form-control-sm"` +
            ` value="${esc(name)}" maxlength="${M.maxName}">`;
        tr.cells[3].innerHTML =
            `<button type="button" data-action="save-edit" class="btn btn-sm btn-primary mr-1">` +
            `<i class="fa fa-check fa-fw" aria-hidden="true"></i></button> ` +
            `<button type="button" data-action="cancel-edit" class="btn btn-sm btn-secondary">` +
            `<i class="fa fa-times fa-fw" aria-hidden="true"></i></button>` +
            `<span data-region="edit-msg" class="text-danger small d-block mt-1"` +
            ` style="display:none"></span>`;
    };

    const saveEdit = (tr, origDomain) => {
        const newDomain = tr.cells[0].querySelector('input').value.trim().toLowerCase();
        const newName = tr.cells[1].querySelector('input').value.trim();
        const msgEl = tr.cells[3].querySelector('[data-region="edit-msg"]');

        if (!newDomain || !newName) {
            msgEl.textContent = M.strings.required;
            msgEl.style.display = '';
            return;
        }
        if (newDomain.length > M.maxDomain || newName.length > M.maxName) {
            msgEl.textContent = M.strings.toolong;
            msgEl.style.display = '';
            return;
        }
        if (newDomain !== origDomain && M.state.list.some(e => e.domain === newDomain)) {
            msgEl.textContent = M.strings.duplicate;
            msgEl.style.display = '';
            return;
        }

        ModalSaveCancel.create({
            title: M.strings.confirm_edit_title,
            body: M.strings.confirm_edit_body,
        }).then(function(modal) {
            modal.show();
            modal.getRoot().on(ModalEvents.save, function() {
                const i = M.state.list.findIndex(e => e.domain === origDomain);
                if (M.state.local === origDomain) {
                    M.state.local = newDomain;
                    recordLocal(newDomain);
                }
                M.state.list[i] = {domain: newDomain, name: newName};
                recordChange('modified', newDomain, newName, origDomain);
                renderRows();
            });
            modal.getRoot().on(ModalEvents.hidden, function() {
                modal.destroy();
            });
            return modal;
        }).catch(Notification.exception);
    };

    // -------------------------------------------------------------------------
    // Unified event delegation (single listener on the widget root)
    // -------------------------------------------------------------------------

    const handleClick = (e) => {
        const actionEl = e.target.closest('[data-action]');
        if (!actionEl) {
            return;
        }
        const action = actionEl.dataset.action;

        if (action === 'show-add-form') {
            showAddForm();
        } else if (action === 'cancel-add') {
            hideAddForm();
        } else if (action === 'add-entry') {
            addEntry();
        } else if (action === 'edit') {
            e.preventDefault();
            const tr = actionEl.closest('tr[data-domain]');
            const entry = M.state.list.find(en => en.domain === tr.dataset.domain);
            if (entry) {
                editRow(tr, entry.domain, entry.name);
            }
        } else if (action === 'delete') {
            e.preventDefault();
            const tr = actionEl.closest('tr[data-domain]');
            const domain = tr.dataset.domain;
            ModalDeleteCancel.create({
                title: M.strings.confirm_delete_title,
                body:  M.strings.confirm_delete_body.replace('{$a}', domain),
            }).then(function(modal) {
                modal.show();
                modal.getRoot().on(ModalEvents.delete, function() {
                    M.state.list = M.state.list.filter(en => en.domain !== domain);
                    if (M.state.local === domain) {
                        M.state.local = M.state.list.length > 0 ? M.state.list[0].domain : '';
                        recordLocal(M.state.local);
                    }
                    recordChange('removed', domain);
                    renderRows();
                });
                modal.getRoot().on(ModalEvents.hidden, function() {
                    modal.destroy();
                });
                return modal;
            }).catch(Notification.exception);
        } else if (action === 'save-edit') {
            const tr = actionEl.closest('tr[data-domain]');
            saveEdit(tr, tr.dataset.domain);
        } else if (action === 'cancel-edit') {
            renderRows();
        }
    };

    // -------------------------------------------------------------------------
    // Public API
    // -------------------------------------------------------------------------

    return {
        /**
         * Initialise the widget.
         *
         * @param {Object} config
         * @param {string} config.widgetId   Unique prefix (matches data-widget-id in template)
         * @param {Object} config.state      Initial {list, local} state from PHP
         * @param {number} config.maxDomain  Max domain length
         * @param {number} config.maxName    Max name length
         * @param {Object} config.strings    Translated UI strings
         */
        init(config) {
            M.widgetId = config.widgetId;
            M.state = config.state;
            M.originalLocal = config.state.local;
            M.maxDomain = config.maxDomain;
            M.maxName = config.maxName;
            M.strings = config.strings;

            M.widget = document.querySelector(`[data-widget-id="${M.widgetId}"]`);
            M.tbody = M.widget.querySelector('[data-region="tbody"]');
            M.emptyRow = M.widget.querySelector('[data-region="emptyrow"]');
            M.hidden = M.widget.querySelector('[data-region="hidden-input"]');
            M.dirty = false;
            M.changes = new Map();
            M.original = new Map(config.state.list.map(e => [e.domain, e.name]));

            const form = M.widget.closest('form');
            if (form) {
                form.addEventListener('submit', () => window.removeEventListener('beforeunload', beforeUnloadHandler));
            }

            // Single delegated click listener covers all interactive elements.
            M.widget.addEventListener('click', handleClick);

            // Radio change: update state.local for submission (no visual re-render).
            M.widget.addEventListener('change', e => {
                if (e.target.type === 'radio') {
                    M.state.local = e.target.value;
                    sync();
                    recordLocal(e.target.value);
                }
            });

            // Rows are pre-rendered by PHP; just sync the hidden input on init.
            sync();
        },
    };
});
