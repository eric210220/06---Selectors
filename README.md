# Course catalog (PHP + MySQL) - reference solution

## Setup
1. Import `courses.sql` (creates the database, the table, 14 courses and a read-only user).
2. Put `index.php`, `db.php`, `styles.css` and `script.js` in the same folder of your web server.
3. Open `index.php`.

## Good practices included
- PDO with a prepared statement; the category is validated against a whitelist.
- Every printed value goes through `htmlspecialchars()`.
- Connection and query errors are logged, and the visitor only sees a friendly message.
- Category links are normal links, so filtering works without JavaScript.
- JavaScript only adds search, counter, sorting, dark mode and the FAQ accordion.
