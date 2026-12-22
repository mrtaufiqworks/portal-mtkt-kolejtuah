@echo off
setlocal
cd /d "%~dp0"
if not exist "kolejtuah.site\includes\config.php" copy /y "kolejtuah.site\includes\config.example.php" "kolejtuah.site\includes\config.php" >nul
set "PHP=C:\xampp\php\php.exe"
set "MYSQL=C:\xampp\mysql\bin\mysql.exe"
if not exist "%PHP%" (
  echo [X] PHP XAMPP tidak dijumpai di %PHP%
  pause & exit /b 1
)
if not exist "%MYSQL%" (
  echo [X] MySQL XAMPP tidak dijumpai di %MYSQL%
  pause & exit /b 1
)
"%MYSQL%" -u root -e "SELECT 1" >nul 2>nul
if errorlevel 1 (
  echo [X] MySQL belum berjalan. Buka XAMPP Control Panel dan tekan Start pada MySQL.
  pause & exit /b 1
)
echo [1] Cipta semula pangkalan data zz_kolejtuah (data dummy sahaja)...
"%MYSQL%" -u root -e "DROP DATABASE IF EXISTS `zz_kolejtuah`; CREATE DATABASE `zz_kolejtuah` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
if errorlevel 1 ( echo [X] Gagal cipta DB & pause & exit /b 1 )
echo [2] Import jadual + kandungan contoh (DRAF)...
"%MYSQL%" -u root --default-character-set=utf8mb4 zz_kolejtuah < "kolejtuah.site\database\zz_mtkt_local.sql"
if errorlevel 1 ( echo [X] Import gagal & pause & exit /b 1 )
echo [3] Cipta akaun admin demo...
"%PHP%" kolejtuah.site\tools\zz-demo-admin.php
if errorlevel 1 ( echo [X] Akaun demo gagal & pause & exit /b 1 )
echo.
echo SIAP. Pastikan Apache Start, kemudian buka http://localhost/zz_kolejtuah/kolejtuah.site/
start "" notepad "%CD%\zz_LOGIN-INFO.txt"
start "" http://localhost/zz_kolejtuah/kolejtuah.site/
pause
