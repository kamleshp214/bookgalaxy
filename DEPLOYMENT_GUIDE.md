# Book Galaxy - InfinityFree Deployment Guide

## Issue: 403 Forbidden Error

The 403 error on InfinityFree is caused by their security system. Here's how to fix it:

## Quick Fix Steps

### 1. Update Database Configuration

Your `config/database.php` should have:

```php
define('DB_HOST', 'sql100.infinityfree.com');
define('DB_NAME', 'if0_41766531_bookgalaxy');
define('DB_USER', 'if0_41766531');
define('DB_PASS', 'MWuhfXujA9ZnqUY');
```

✅ **Already updated in your files**

### 2. Upload Files via FTP

InfinityFree requires FTP upload (not direct file manager for PHP files):

1. Download **FileZilla** (free FTP client)
2. Get your FTP credentials from InfinityFree control panel
3. Connect and upload all files to `htdocs` folder
4. Make sure `.htaccess` is uploaded (it's hidden, enable "Show hidden files")

### 3. Import Database

Use the **safer** database file:

1. Go to phpMyAdmin in InfinityFree control panel
2. Select database: `if0_41766531_bookgalaxy`
3. Click **Import** tab
4. Upload: `database_update.sql` (not database.sql)
5. Click **Go**

This file uses `CREATE TABLE IF NOT EXISTS` so it won't error if tables exist.

### 4. File Permissions

InfinityFree automatically sets correct permissions, but verify:
- Folders: 755
- PHP files: 644
- .htaccess: 644

## About the Open Library API

The Open Library API integration is **automatically disabled** on InfinityFree because:
- Free hosting blocks external HTTP requests
- This is a security measure to prevent abuse

**What this means:**
- ✅ Your site will work perfectly
- ✅ Book covers will show elegant SVG icons
- ✅ All features work (search, favorites, download, etc.)
- ❌ Real book covers from Open Library won't load

**To enable API (requires paid hosting):**
- Upgrade to premium hosting that allows `allow_url_fopen` or `curl`
- The code automatically detects and enables API when available

## Common InfinityFree Issues

### Issue: "403 Forbidden" on homepage

**Cause:** InfinityFree's security system blocking certain words/patterns

**Fix:**
1. Check if you have words like "admin", "config", "database" in URLs
2. Rename files if needed
3. Clear browser cache
4. Wait 5-10 minutes (InfinityFree has caching)

### Issue: "Database connection error"

**Fix:**
1. Verify database credentials in `config/database.php`
2. Make sure database exists in phpMyAdmin
3. Check if database name includes your account prefix: `if0_41766531_`

### Issue: "Session errors"

**Fix:**
1. InfinityFree has session limits
2. Sessions work but may expire faster than localhost
3. This is normal on free hosting

### Issue: "Images not loading"

**Fix:**
1. Check file paths are relative: `assets/images/file.jpg`
2. Verify files uploaded to correct folders
3. Check file names match exactly (case-sensitive)

### Issue: "CSS/JS not loading"

**Fix:**
1. Clear browser cache (Ctrl+F5)
2. Check `.htaccess` is uploaded
3. Verify paths in HTML are relative

## Testing Your Site

After deployment, test these features:

- [ ] Homepage loads with library background
- [ ] Register new account
- [ ] Login with account
- [ ] Browse books page
- [ ] Search for books
- [ ] Filter by category/language
- [ ] View book details
- [ ] Add book to favorites
- [ ] View favorites page
- [ ] Remove from favorites
- [ ] Dashboard shows stats
- [ ] Logout works

## Performance Tips

1. **Enable caching** - InfinityFree has built-in caching
2. **Optimize images** - Use compressed JPG/PNG
3. **Minimize database queries** - Already optimized in code
4. **Use CDN for Bootstrap** - Already using CDN

## Upgrading from Free Hosting

When you're ready to upgrade for better performance:

**Recommended hosts that support Open Library API:**
- Hostinger ($2-3/month)
- Namecheap Shared Hosting ($2-3/month)
- SiteGround ($3-4/month)

**What you'll get:**
- ✅ Real book covers from Open Library
- ✅ Faster page loads
- ✅ No 403 errors
- ✅ Better uptime
- ✅ More storage/bandwidth
- ✅ Email accounts
- ✅ SSL certificate included

## Support

If you still see 403 errors:

1. **Wait 10-15 minutes** - InfinityFree caches aggressively
2. **Clear browser cache** - Ctrl+Shift+Delete
3. **Try incognito mode** - Rule out browser issues
4. **Check InfinityFree forum** - Others may have same issue
5. **Contact InfinityFree support** - They can whitelist your site

## File Structure on Server

```
htdocs/
├── .htaccess              ← Important! Must be uploaded
├── index.php
├── books.php
├── book.php
├── login.php
├── register.php
├── dashboard.php
├── favorites.php
├── about.php
├── logout.php
├── assets/
│   ├── css/
│   ├── js/
│   ├── images/
│   └── covers/
├── books/                 ← PDF files (if you have any)
├── config/
│   └── database.php       ← Check credentials!
└── includes/
    ├── header.php
    ├── footer.php
    ├── functions.php
    └── openlibrary.php
```

## Security Notes

✅ **Already implemented:**
- Password hashing (bcrypt)
- SQL injection protection (PDO prepared statements)
- CSRF tokens on all forms
- XSS protection (htmlspecialchars)
- Session security
- .htaccess protection for sensitive files

## Next Steps

1. Upload all files via FTP
2. Import `database_update.sql`
3. Visit your site URL
4. Register a test account
5. Test all features
6. Share your site! 🎉

---

**Your site URL:** `http://yourusername.infinityfreeapp.com`

Replace `yourusername` with your actual InfinityFree username.
