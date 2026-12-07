# Coursework - Student Q&A Forum (COMP1841)

## Setup
1. Copy the `coursework` folder into `htdocs` (XAMPP).
2. In phpMyAdmin, import `database/schema.sql` (creates database `COMP1841_CW` with sample data).
3. Open `http://localhost/coursework/` (public site) and `http://localhost/coursework/admin/` (admin).
4. University I Drive: edit `includes/DatabaseConnection.php`, remove the `CREATE DATABASE` / `USE` lines from the SQL file, and make sure the `images/` folder is writable.
5. In `contact.php`, replace `your.own.email@example.com` with your own email (never the lecturer's).
6. Before submitting, export your own database from phpMyAdmin (the brief asks for the exported database file in the site zip).

## How the site meets the brief
| Requirement in the brief | Where |
|---|---|
| Base built from the lab Jokes CRUD (PDO, controller/template, output buffering, function library, admin area) | whole project |
| Display a list of entries | `index.php` |
| Add an entry | `addquestion.php` |
| Edit and delete an entry | `admin/editquestion.php`, `admin/deletequestion.php` |
| Join across tables | `allQuestions()` joins `question`, `author`, `module` |
| Image/screenshot with each entry | `question.image` column + `images/` folder, shown on `index.php`, optional upload in `addquestion.php` |
| Contact form that emails an administrator | `contact.php` |
| More than one table + relationships (ERD needed in report) | `author`, `module`, `question` |
| Form validation | HTML5 (`required`, `type="email"`) + PHP checks in `addquestion.php`, `contact.php`, `admin/editquestion.php` |
| Accessibility basics | `lang`, labels linked to inputs, alt text, skip link, `aria-label` on nav, visible focus, error messages with `role="alert"` |
| Consistent navigation, responsive basics | same layout on every page, viewport meta tag, flexible images/tables |
| Function library | `includes/DatabaseFunctions.php` (generic `query()` + named functions) |

## Database
`author 1 --< N question N >-- 1 module`
- Deleting an author deletes their questions (`ON DELETE CASCADE`).
- A module with questions cannot be deleted (`ON DELETE RESTRICT`).
(You must justify these choices in your report.)

## Files
```
coursework/
├── index.php  addquestion.php  contact.php  style.css
├── templates/   layout, questions, addquestion, contact
├── includes/    DatabaseConnection.php, DatabaseFunctions.php
├── images/      sample screenshots + uploaded images
├── admin/       index, editquestion, deletequestion, authors, modules (+ templates/)
└── database/    schema.sql
```
