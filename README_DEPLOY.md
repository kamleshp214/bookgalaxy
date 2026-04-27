# 🚀 Deploy Book Galaxy in 2 Minutes

## Fastest Method: Railway.app

### 1. Create Railway Account
- Go to https://railway.app
- Click "Login with GitHub"
- Authorize Railway

### 2. Deploy Your Project
```bash
# Push your code to GitHub first
git init
git add .
git commit -m "Initial commit"
git branch -M main
git remote add origin https://github.com/YOUR_USERNAME/book-galaxy.git
git push -u origin main
```

### 3. On Railway Dashboard
1. Click "New Project"
2. Select "Deploy from GitHub repo"
3. Choose your `book-galaxy` repository
4. Railway automatically detects PHP and deploys

### 4. Add MySQL Database
1. In your project, click "+ New"
2. Select "Database" → "Add MySQL"
3. Railway creates and connects it automatically

### 5. Set Environment Variables
1. Click on your web service (not the database)
2. Go to "Variables" tab
3. Click "+ New Variable" and add:
   ```
   DB_HOST = ${{MySQL.MYSQL_HOST}}
   DB_NAME = ${{MySQL.MYSQL_DATABASE}}
   DB_USER = ${{MySQL.MYSQL_USER}}
   DB_PASS = ${{MySQL.MYSQL_PASSWORD}}
   ```
   (Railway auto-fills these from your MySQL service)

### 6. Import Database
1. Click on MySQL service
2. Click "Connect" tab
3. Copy the connection command
4. Run in your terminal:
   ```bash
   mysql -h [host] -u [user] -p[password] [database] < database.sql
   ```
   Or use MySQL Workbench with the provided credentials

### 7. Done! 🎉
Your site is live at: `https://your-app-name.up.railway.app`

---

## Alternative: Docker (Local Development)

### 1. Install Docker Desktop
Download from: https://docker.com/products/docker-desktop

### 2. Run Your Site
```bash
# In your project folder
docker-compose up -d
```

### 3. Access Your Site
- Website: http://localhost:8080
- phpMyAdmin: http://localhost:8081 (user: root, pass: bookgalaxy123)
- Database auto-imports from database.sql

### 4. Stop Docker
```bash
docker-compose down
```

---

## Troubleshooting

### Railway: "Application failed to respond"
- Check logs in Railway dashboard
- Verify environment variables are set
- Make sure database is connected

### Railway: Database connection error
- Click MySQL service → "Variables"
- Copy exact values to your web service variables
- Redeploy

### Docker: Port already in use
```bash
# Change ports in docker-compose.yml
ports:
  - "8082:80"  # Change 8080 to 8082
```

---

## Free Tier Limits

**Railway:**
- 500 hours/month (enough for 24/7 for 20 days)
- $5 credit/month
- 1GB RAM
- 1GB storage

**Docker (Local):**
- Unlimited (runs on your computer)
- No hosting costs
- Full control

---

## Next Steps

1. ✅ Deploy on Railway
2. ✅ Test all features
3. ✅ Register an account
4. ✅ Add some books
5. 🎉 Share your site!

**Your site will have:**
- Real glassmorphism design
- Library cafe backgrounds
- Real book covers from Open Library API
- All features working perfectly

---

**Need help?** Check FAST_DEPLOY.md for more options and detailed guides.
