# MS WordPress Site

## Description

This is a WordPress-based project where all changes are applied directly on the production server via the **WP File Manager** plugin or throught FileZilla ftp. There is no local environment setup for this project — code is written locally and then manually uploaded/edited on the server.

This repository serves as a **version control** backup and is integrated with **Jira** for task tracking and collaboration.

Repository name: `MemberSmart Wordpress Site`

---

## Tech Stack

- WordPress
- PHP
- HTML / CSS / JavaScript
- Advanced Custom Fields (ACF)
- WP File Manager (for direct server access)

---

## Development & Deployment Process

### Development Workflow

- After completing the task, **merge the branch into `main`**.
- Create a new branch based on the **Jira task number**, e.g., `AMW-123-subtask-name`.
- If the task consists of multiple parts or subtasks, first create an **intermediate feature branch** (e.g., `AMW-123-task-name`) and merge all related sub-branches into it.
- This approach helps maintain a clean commit history and makes it easier to review the full scope of the task.
- Each change must be clearly linked to a **Jira ticket**, and should be discussed and approved before deployment.

### Deployment Instructions

> ⚠️ There is **no automated deployment pipeline** for this project.

- All changes are applied **manually** via **WP File Manager** on the production server.
- After the changes are deployed, the updated code should be **copied into this Git repository** to keep it in sync.
- Always **create a local backup** before uploading any changes to the server.

---

## Directory Structure

- `/wp-content/themes/membersmart/` – Main working theme directory.
- `/wp-content/themes/membersmart/assets/css` – Main folder for custom CSS styles.
- `/wp-content/themes/membersmart/assets/js` – Main folder for custom JavaScript files.
- `/wp-content/themes/membersmart/template-parts/blocks` – Folder for ACF (Pro) block templates.
- `/wp-content/themes/membersmart/include/loader-blocks.php` – Main file for registering and loading ACF blocks.
- `/wp-content/themes/membersmart/functions.php` – Contains core functions for the WordPress theme, including:
  - General project configuration and custom theme features
  - Handling Salesforce webTolead/webToCase submission logic from contact forms
  - Sending email templates with attached files after form submissions
  - Email validation for user input

---

## Best Practices

- Always **double-check** your code before saving via WP File Manager.
- Always make a local **backup** before uploading files to the server.
- Do **not** modify the WordPress core.
- Do **not** update plugins or themes without prior approval.
- Make sure the code in the repository stays **synchronized** with the live version.
- Include clear **commit messages** with references to Jira tickets when applicable.

---
