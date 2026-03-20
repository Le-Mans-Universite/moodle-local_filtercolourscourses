document.addEventListener("DOMContentLoaded", function () {
    // Controls the display of courses depending on whether the user is LMU staff (COLOURS Alliance)
    // IF validation for being on the "All courses" page
    if (document.body.id === "page-course-index-category") {
        const allowedCourseCat = window.allowedCourseCategories;

        function filterCourseCategories() {
            if (!allowedCourseCat || allowedCourseCat.length === 0) return;

            document.querySelectorAll(".category").forEach(function (box) {
                const categoryID = box.dataset.categoryid;
                if (!allowedCourseCat.includes(categoryID)) {
                    box.remove();
                }
            });

            const selector = document.querySelector('.custom-select');

            if (selector) {
                [...selector.options].forEach(opt => {
                    const url = new URL(opt.value, window.location.origin);
                    const catid = url.searchParams.get("categoryid");

                    if (catid && !allowedCourseCat.includes(catid)) {
                        opt.remove();
                    }
                });
            }

        }

        // Observer for DOM changes (e.g., when an accordion is opened)
        const observer = new MutationObserver(() => filterCourseCategories());
        observer.observe(document.body, { childList: true, subtree: true });

        // First execution
        filterCourseCategories();

    }

    if (document.body.id === "page-site-index") {
        const allowedCourses = window.allowedCourses;

        function filterCourses() {
            if (!allowedCourses || allowedCourses.length === 0) return;

            document.querySelectorAll(".coursebox").forEach(function (box) {
                const courseID = box.dataset.courseid;
                if (!allowedCourses.includes(courseID)) {
                    box.remove();
                }
            });
        }
        // Observer for DOM changes (e.g., when an accordion is opened)
        const observer = new MutationObserver(() => filterCourses());
        observer.observe(document.body, { childList: true, subtree: true });

        // First execution
        filterCourses();
    }
});