# NotesFlow — Personal Notes Management Application

A clean, secure, and responsive Notes Management Web Application built with **Laravel 12**, **PHP 8.2+**, **Bootstrap 5**, **SweetAlert2**, and **MySQL / SQLite**. Designed with a modern SaaS workspace aesthetic inspired by Google Keep and Notion.

## Features

- **Authentication & Security**
  - User registration, login, logout, forgot password, and password reset.
  - Strict per-user data isolation enforced via Eloquent scopes, Form Request ownership rules, and Laravel Policies (`NotePolicy`, `CategoryPolicy`, `TagPolicy`).
  - CSRF protection, XSS output escaping in Blade, parameterized Eloquent queries, and hashed passwords.
- **Notes Management**
  - Full CRUD with rich organization: Title (required), Content, Category, Multiple Tags, Color Swatches (7 themes), Pin, and Favorite toggles.
  - Pinned notes appear in a dedicated top section on the Dashboard.
  - Archive & Unarchive workflow (archived notes are excluded from the main dashboard).
  - Soft Deletes (Trash) with Search, Restore, Permanent Delete, and Empty Trash.
- **Categories & Tags**
  - Create, rename, and delete categories; deleting a category preserves notes with `category_id` set to `null`.
  - Many-to-many Tags with create, rename, delete, and instant filtering.
- **Search, Filtering & Sorting**
  - Search by note title and content.
  - Filter by category, uncategorized, tag, favorites, and pinned status.
  - Sort by Newest First, Oldest First, or Recently Updated with Bootstrap 5 pagination.
- **UI/UX**
  - Responsive sidebar navigation with mobile offcanvas drawer.
  - SweetAlert2 confirmation dialogs for destructive actions and toast notifications for feedback.

## Tech Stack

- **Backend:** Laravel 12, PHP 8.2+
- **Frontend:** Laravel Blade, Bootstrap 5.3, Bootstrap Icons, SweetAlert2, Vanilla JS
- **Database:** MySQL (or SQLite for local/testing)

## Database Schema

- `users`: Standard Laravel user table (`id`, `name`, `email`, `password`, timestamps)
- `categories`: `id`, `user_id` (FK cascade), `name`, timestamps
- `tags`: `id`, `user_id` (FK cascade), `name`, timestamps
- `notes`: `id`, `user_id` (FK cascade), `category_id` (nullable FK nullOnDelete), `title`, `content` (`longText`), `color`, `is_pinned`, `is_favorite`, `is_archived`, `deleted_at`, timestamps
- `note_tag`: `note_id` (FK cascade), `tag_id` (FK cascade), composite primary key

## Installation & Setup (XAMPP / MySQL)

1. **Clone / Open the project**
   ```bash
   cd c:\xampp\htdocs\myproject
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Configure Environment (`.env`)**
   Start **MySQL** from the XAMPP Control Panel, create a database (e.g., `notesflow`), and update `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=notesflow
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. **Generate App Key & Run Migrations**
   ```bash
   php artisan key:generate
   php artisan migrate
   ```

5. **Start the Development Server**
   ```bash
   php artisan serve
   ```
   Open [http://127.0.0.1:8000](http://127.0.0.1:8000) in your browser.

## Running Tests

```bash
php artisan test
```
