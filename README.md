# Save & Smile

## i. Short description

Save & Smile is an old dental-clinic appointment management project made up of:

- A PyQt5 desktop application for managing patients, appointments, medical/dental history, and email notifications.
- A PHP website for presenting clinic information and allowing patients to request appointments.

This is an old project and the original database is gone. The hosted PostgreSQL/Supabase database is no longer available, so database-dependent features will not work until a new database is created and the connection settings are updated. The included SQL file is only a partial schema and may not contain every table required by the application.

## ii. Technologies used

- Python
- PyQt5
- PostgreSQL, accessed from Python through `psycopg2` and from PHP through PDO PostgreSQL
- PHP, HTML, CSS, and JavaScript
- Google Gmail API for email notifications
- Qt Designer `.ui` files for desktop-app layouts

## iii. Setup instructions

### Desktop application

1. Install Python and PostgreSQL.
2. From the project root, create and activate a virtual environment:

   ```bash
   python -m venv .venv
   # Windows
   .venv\Scripts\activate
   # macOS/Linux
   source .venv/bin/activate
   ```

3. Install the Python dependencies:

   ```bash
   pip install -r requirement.txt
   ```

4. Create a replacement PostgreSQL database. The partial starting schema is at [`save-and-smile-website/src/utils/sql/clinic_db.sql`](save-and-smile-website/src/utils/sql/clinic_db.sql).
5. Update the database connection in [`save-and-smile-desktop/main.py`](save-and-smile-desktop/main.py) to use the replacement database.
6. If Gmail notifications are needed, provide a new Google OAuth client file at `save-and-smile-desktop/credentials.json` and authenticate when the application starts. Do not commit that file or the generated `token.pickle`.
7. Run the desktop application from the project root:

   ```bash
   python save-and-smile-desktop/main.py
   ```

### Website

1. Install PHP with the PDO PostgreSQL extension and a local web server such as Apache, or use PHP's built-in server.
2. Configure a replacement PostgreSQL database and update the connection values in [`save-and-smile-website/public/db.php`](save-and-smile-website/public/db.php). The original hosted database no longer exists.
3. Start the website with the public directory as the document root:

   ```bash
   php -S localhost:8000 -t save-and-smile-website/public
   ```

4. Open <http://localhost:8000/home.php> in a browser.

Because this repository is an old project, some code and database assumptions may require maintenance before the complete system can be restored.
