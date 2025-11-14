# AttPalio — Pessoa Manager (Variant)
This is a small PHP + SQLite project that lets you manage people (pessoas).
Objective: same as the original repository — a lightweight "SistemaPessoa" — but implemented differently.

## Structure
- index.php — front controller / routing
- src/db.php — database (SQLite) helper
- src/person.php — Person model (simple)
- templates/ — HTML fragments
- public/css/style.css — basic styles

## Run
1. Use PHP built-in server for quick testing:
   ```bash
   php -S localhost:8000 -t /path/to/attpalio_similar_project
   ```
2. Open `http://localhost:8000/index.php` in your browser.
