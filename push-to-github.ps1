# Book Galaxy - Push to GitHub Script
# Run this in PowerShell from your project directory

Write-Host "🚀 Pushing Book Galaxy to GitHub..." -ForegroundColor Cyan
Write-Host ""

# Initialize git if not already initialized
if (-not (Test-Path ".git")) {
    Write-Host "📦 Initializing Git repository..." -ForegroundColor Yellow
    git init
    Write-Host "✅ Git initialized" -ForegroundColor Green
} else {
    Write-Host "✅ Git already initialized" -ForegroundColor Green
}

# Add all files
Write-Host ""
Write-Host "📁 Adding all files..." -ForegroundColor Yellow
git add .

# Check if there are changes to commit
$status = git status --porcelain
if ($status) {
    Write-Host "✅ Files added" -ForegroundColor Green
    
    # Commit
    Write-Host ""
    Write-Host "💾 Committing changes..." -ForegroundColor Yellow
    git commit -m "Initial commit: Book Galaxy with glassmorphism UI and Open Library API"
    Write-Host "✅ Changes committed" -ForegroundColor Green
} else {
    Write-Host "ℹ️  No changes to commit" -ForegroundColor Blue
}

# Set main branch
Write-Host ""
Write-Host "🌿 Setting main branch..." -ForegroundColor Yellow
git branch -M main
Write-Host "✅ Branch set to main" -ForegroundColor Green

# Add remote (if not already added)
$remoteExists = git remote | Select-String "origin"
if (-not $remoteExists) {
    Write-Host ""
    Write-Host "🔗 Adding remote repository..." -ForegroundColor Yellow
    git remote add origin https://github.com/kamleshp214/bookgalaxy.git
    Write-Host "✅ Remote added" -ForegroundColor Green
} else {
    Write-Host ""
    Write-Host "✅ Remote already exists" -ForegroundColor Green
}

# Push to GitHub
Write-Host ""
Write-Host "⬆️  Pushing to GitHub..." -ForegroundColor Yellow
Write-Host ""

try {
    git push -u origin main --force
    Write-Host ""
    Write-Host "✅ Successfully pushed to GitHub!" -ForegroundColor Green
    Write-Host ""
    Write-Host "🎉 Your code is now at: https://github.com/kamleshp214/bookgalaxy" -ForegroundColor Cyan
    Write-Host ""
    Write-Host "📋 Next Steps:" -ForegroundColor Yellow
    Write-Host "1. Go to https://railway.app" -ForegroundColor White
    Write-Host "2. Login with GitHub" -ForegroundColor White
    Write-Host "3. Click 'New Project' → 'Deploy from GitHub repo'" -ForegroundColor White
    Write-Host "4. Select 'kamleshp214/bookgalaxy'" -ForegroundColor White
    Write-Host "5. Add MySQL database (click '+ New' → 'Database' → 'MySQL')" -ForegroundColor White
    Write-Host "6. Your site will be live in 2 minutes! 🚀" -ForegroundColor White
    Write-Host ""
} catch {
    Write-Host ""
    Write-Host "❌ Error pushing to GitHub" -ForegroundColor Red
    Write-Host "Error: $_" -ForegroundColor Red
    Write-Host ""
    Write-Host "💡 Possible solutions:" -ForegroundColor Yellow
    Write-Host "1. Make sure you're logged into GitHub in your browser" -ForegroundColor White
    Write-Host "2. Run: git config --global user.name 'Your Name'" -ForegroundColor White
    Write-Host "3. Run: git config --global user.email 'your@email.com'" -ForegroundColor White
    Write-Host "4. Try running the script again" -ForegroundColor White
    Write-Host ""
}

Write-Host "Press any key to continue..."
$null = $Host.UI.RawUI.ReadKey("NoEcho,IncludeKeyDown")
