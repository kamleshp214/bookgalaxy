# 📚 Book Galaxy — E-Book Library System

> *Discover Worlds Between Pages*

A complete, production-quality e-book library website built with plain PHP 8.2+, MySQL, Bootstrap 5, and a premium glassmorphism UI.

---

## ✨ Features

- **User Registration & Login** — Secure sessions, bcrypt password hashing, CSRF protection
- **Book Browsing** — Responsive grid with search by title/author, filter by category and language
- **Book Detail Pages** — Full description, metadata, PDF download, add to favorites
- **Favorites System** — Add/remove favorites with AJAX + form fallback
- **Personal Dashboard** — Stats, recently viewed books, quick favorites access
- **25+ Sample Books** — Across 5 categories: Fiction, Non-Fiction, Poetry, Educational, Hindi Literature
- **Fully Responsive** — Mobile-first Bootstrap 5 layout
- **Clean Glassmorphism UI** — Warm beige/gold palette, frosted glass cards

---

## 🗂 Folder Structure

```
book-galaxy/
├── index.php           Homepage with hero, categories, popular books
├── register.php        User registration
├── login.php           User login
├── logout.php          Session destroy + redirect
├── dashboard.php       Protected user dashboard
├── books.php           Browse all books with search & filters
├── book.php            Individual book detail page
├── about.php           About page
├── favorites.php       User's saved favorites
├── assets/
│   ├── css/style.css   Main stylesheet (glassmorphism theme)
│   ├── js/main.js      Vanilla JS (AJAX favorites, nav highlight)
│   ├── images/         Hero background + default cover image
│   └── covers/         Book cover images
├── books/              PDF files for download
├── config/
│   └── database.php    PDO connection + credentials
├── includes/
│   ├── header.php      Site-wide HTML head + navbar
│   ├── footer.php      Site-wide footer + Bootstrap JS
│   └── functions.php   All helper & database functions
├── uploads/            Reserved for future uploads
├── database.sql        Full schema + 25+ sample books
└── README.md           This file
```

---

## ⚙️ Local Setup (XAMPP / Laragon / WAMP)

### 1. Install a Local Server
- **Laragon** (recommended): https://laragon.org — portable, fast, PHP 8.2+ built-in
- **XAMPP**: https://apachefriends.org

### 2. Place Project Files
Copy the `book-galaxy` folder into your server's web root:
- Laragon: `C:\laragon\www\book-galaxy\`
- XAMPP: `C:\xampp\htdocs\book-galaxy\`

### 3. Create the Database
1. Open **phpMyAdmin** → `http://localhost/phpmyadmin`
2. Click **New** → name it `book_galaxy` → Create
3. Select `book_galaxy` → click **Import**
4. Choose `database.sql` from the project folder → Go

### 4. Update Database Credentials
Open `config/database.php` and set your credentials:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'book_galaxy');
define('DB_USER', 'root');    // your MySQL username
define('DB_PASS', '');        // your MySQL password (blank for XAMPP default)
```

### 5. Visit the Site
Open your browser: `http://localhost/book-galaxy`

---

## 📖 How to Add New Books

**Option 1 — SQL:**
```sql
INSERT INTO books (title, author, category, language, description, cover_image_path, pdf_file_path)
VALUES (
  'My New Book',
  'Author Name',
  'Fiction',          -- must be one of the 5 valid categories
  'English',          -- English, Hindi, or Bilingual
  'Book description here.',
  'assets/covers/my_new_book.jpg',
  'books/my_new_book.pdf'
);
```

**Option 2 — phpMyAdmin:**
Go to `book_galaxy` → `books` table → **Insert** → fill in the fields.

**Cover Images:** Place JPG/PNG files in `assets/covers/`. Recommended size: 400×600px.

**PDF Files:** Place PDF files in `books/`. Update `pdf_file_path` in the database to match.

---

## 🛡 Security Notes

- Passwords hashed with `password_hash()` (bcrypt)
- All queries use PDO prepared statements — no SQL injection
- CSRF tokens on every form
- Output escaped with `htmlspecialchars()` everywhere
- Login-required check on protected pages (`requireLogin()`)
- Sessions use `session_regenerate_id(true)` on login

---

## 🌐 Deployment on Free PHP Hosting

**Recommended free hosts that support PHP + MySQL:**
- **InfinityFree** (infinityfree.net)
- **000webhost** (000webhost.com)
- **FreeHostingNoAds** (freehostingnoads.net)

### General Deployment Steps

1. **Sign up** for a free hosting account and note your:
   - FTP hostname, username, password
   - MySQL hostname, database name, username, password

2. **Upload files** via FTP (use FileZilla — free):
   - Connect with your FTP credentials
   - Upload the entire `book-galaxy` folder to the `htdocs` or `public_html` directory

3. **Create the database:**
   - Go to your hosting control panel → MySQL Databases
   - Create a new database and user, grant all privileges

4. **Import database.sql:**
   - Go to phpMyAdmin in your hosting panel
   - Select your database → Import → choose `database.sql` → Go

5. **Update config:**
   - Edit `config/database.php` with your hosting MySQL credentials
   - Save and re-upload the file

6. **Test the site:**
   - Visit your domain (e.g. `http://yourdomain.infinityfreeapp.com`)
   - Register a new account and browse books

### Common Issues

| Problem | Fix |
|--------|-----|
| Blank page | Enable PHP error display or check server error logs |
| Database connection error | Double-check `config/database.php` credentials |
| Images not loading | Ensure file paths match the server directory structure; paths are relative to project root |
| PDF download not working | Verify the file exists at the specified path; check file permissions (644) |
| Session issues | Make sure `session_start()` isn't called twice; this project handles it via `startSession()` |
| 500 error on upload | Set folder permissions to 755 for directories, 644 for files |

---

## 🖼 Screenshots

*(Add screenshots of your running project here)*

- `screenshots/homepage.png` — Hero section
- `screenshots/books.png` — Browse page with filters
- `screenshots/book_detail.png` — Book detail with favorites button
- `screenshots/dashboard.png` — User dashboard
- `screenshots/favorites.png` — Favorites list

---

## 📋 Tech Stack

| Layer | Technology |
|-------|-----------|
| Backend | PHP 8.2+ (plain, no framework) |
| Database | MySQL / MariaDB with PDO |
| Frontend | HTML5, CSS3, Bootstrap 5 (CDN) |
| Fonts | Google Fonts: Playfair Display + Lora |
| JavaScript | Vanilla JS (no jQuery required) |
| Auth | PHP Sessions + bcrypt |

---

*Built with ❤ — Book Galaxy © 2024*
