# Contributing Guide

Thank you for your interest in contributing to the **Filter COLOURS Courses** plugin!  
We welcome bug fixes, improvements, and new ideas.

---

## Workflow

1. **Fork or clone the repository**
   - Work from your own copy of the project.

2. **Create a new branch from `develop`**
   - Use a descriptive name, for example:
     ```
     git checkout -b fix-category-selector
     git checkout -b feature-improve-settings
     ```

3. **Make your changes**
   - Follow Moodle coding guidelines: [https://moodledev.io/general/development/policies/codingstyle](https://moodledev.io/general/development/policies/codingstyle)
   - Include tests when relevant (`tests/`).
   - Run PHPUnit and Behat tests locally before pushing.

4. **Commit with clear messages**
   - Example:
     ```
     git commit -m "Fix category selector filter on dashboard"
     ```

5. **Push your branch**

    ```
    git push origin fix-category-selector
    ```

6. **Open a Merge Request**
- Describe your changes clearly.
- Link related issues if any.

7. **Review and approval**
- Project maintainers will review your MR.
- You may be asked to update your branch (rebasing or fixing issues).

8. **Merge**
- Once validated, your branch will be merged into `main` by the maintainers.

---

## Guidelines

- **Coding style:** Follow Moodle’s PHP guidelines.  
- **Tests:** Add/update PHPUnit tests when possible.  
- **Docs:** Update `README.md` or Wiki if your change affects usage or configuration.  
- **Small commits:** Keep changes focused and avoid mixing unrelated features.  

---

## Communication

- Use the GitLab issue tracker for bugs and feature requests.
- Discussions about design/major changes should happen in issues before coding.

---

## License

By contributing, you agree that your contributions will be licensed under the GNU GPL v3 (the same license as Moodle).

