# NoteHive - A Smart Note-Taking and Sharing Platform

NoteHive is a web-based application that allows users to create, edit, delete, and share notes. It provides a rich text editor for note-taking, categorization of notes, and a search and filter functionality.

## Features

- User Authentication (Login/Registration)
- Role-based access control (user vs. admin)
- Note Management (CRUD)
- Categorization of Notes
- Search and Filter Notes
- Share Notes with Other Users
- Download Notes as PDF
- Admin Dashboard for user management
- Clean, modern, and responsive UI

## Technology Stack

- **Frontend:** HTML, CSS, JavaScript
- **Backend:** PHP
- **Database:** MySQL

## Setup Instructions

1. **Clone the repository:**
   ```bash
   git clone https://github.com/your-username/notehive.git
   cd notehive
   ```

2. **Database Setup:**
   - Create a new database in your MySQL server (e.g., using phpMyAdmin).
   - Import the `db/database.sql` file to create the necessary tables.

3. **Configuration:**
   - Open the `src/config.php` file.
   - Update the database credentials (`DB_HOST`, `DB_USERNAME`, `DB_PASSWORD`, `DB_NAME`) to match your environment.

4. **Running the application:**
   - Place the project folder in your web server's root directory (e.g., `htdocs` for XAMPP, `www` for WAMP).
   - Open your web browser and navigate to `http://localhost/notehive` (or the appropriate URL for your setup).

## Admin Account

To create an admin account, register a new user and then manually change the `role` of that user from `user` to `admin` in the `users` table in the database.
