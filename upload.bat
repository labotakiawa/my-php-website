
@echo off
cd /d D:\VPS_OTCT\my-php-website

echo ==================================
echo    UPLOAD WEBSITE LEN GITHUB
echo ==================================

git add .
git commit -m "Update website"
git push origin main

echo.
echo ==================================
echo    HOAN THANH
echo ==================================
pause
