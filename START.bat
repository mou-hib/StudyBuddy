@echo off
title StudyBuddy ESB — Demarrage
color 0A
cls

echo ============================================
echo   StudyBuddy ESB — Demarrage automatique
echo ============================================
echo.

:: ── Step 1: Find PHP (XAMPP) ──────────────────
set PHP=
if exist "C:\xampp\php\php.exe"  set PHP=C:\xampp\php\php.exe
if exist "D:\xampp\php\php.exe"  set PHP=D:\xampp\php\php.exe
if exist "E:\xampp\php\php.exe"  set PHP=E:\xampp\php\php.exe

if "%PHP%"=="" (
    echo [ERREUR] PHP introuvable.
    echo Installez XAMPP depuis : https://www.apachefriends.org
    echo Puis relancez ce script.
    pause
    exit /b 1
)
echo [OK] PHP trouve : %PHP%

:: ── Step 2: Find MySQL (XAMPP) ────────────────
set MYSQL=
set MYSQLD=
if exist "C:\xampp\mysql\bin\mysql.exe"  set MYSQL=C:\xampp\mysql\bin\mysql.exe
if exist "C:\xampp\mysql\bin\mysqld.exe" set MYSQLD=C:\xampp\mysql\bin\mysqld.exe
if exist "D:\xampp\mysql\bin\mysql.exe"  set MYSQL=D:\xampp\mysql\bin\mysql.exe
if exist "D:\xampp\mysql\bin\mysqld.exe" set MYSQLD=D:\xampp\mysql\bin\mysqld.exe
if exist "E:\xampp\mysql\bin\mysql.exe"  set MYSQL=E:\xampp\mysql\bin\mysql.exe
if exist "E:\xampp\mysql\bin\mysqld.exe" set MYSQLD=E:\xampp\mysql\bin\mysqld.exe

if "%MYSQL%"=="" (
    echo [ERREUR] MySQL introuvable. Installez XAMPP.
    pause
    exit /b 1
)
echo [OK] MySQL trouve : %MYSQL%

:: ── Step 3: Start MySQL if not running ────────
echo.
echo [1/4] Demarrage de MySQL...
%MYSQL% -u root -e "SELECT 1;" >nul 2>&1
if errorlevel 1 (
    echo      MySQL n'est pas actif. Demarrage en cours...
    start /b "" "%MYSQLD%" --console >nul 2>&1
    timeout /t 5 /nobreak >nul
    %MYSQL% -u root -e "SELECT 1;" >nul 2>&1
    if errorlevel 1 (
        echo [ERREUR] Impossible de demarrer MySQL.
        echo Ouvrez XAMPP Control Panel, demarrez MySQL manuellement, puis relancez.
        pause
        exit /b 1
    )
)
echo      MySQL est actif.

:: ── Step 4: Import database from SQL file ─────
echo.
echo [2/4] Import de la base de donnees...
cd /d "%~dp0"
%MYSQL% -u root -e "DROP DATABASE IF EXISTS studybuddy_esb; CREATE DATABASE studybuddy_esb CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;" >nul 2>&1
%MYSQL% -u root studybuddy_esb < studybuddy_esb.sql
if errorlevel 1 (
    echo [ERREUR] Import SQL echoue.
    pause
    exit /b 1
)
echo      Base de donnees importee avec succes.

:: ── Step 5: Clear config cache ───────────────
echo.
echo [3/4] Nettoyage du cache Laravel...
"%PHP%" artisan config:clear >nul 2>&1
"%PHP%" artisan cache:clear  >nul 2>&1
echo      Cache nettoye.

:: ── Step 6: Start server + open browser ──────
echo.
echo [4/4] Demarrage du serveur...
echo.
echo ============================================
echo   Application accessible sur :
echo   http://localhost:8000
echo.
echo   Comptes de test (mot de passe : password123)
echo   Admin   : admin@esb.tn
echo   Tuteur  : amira.bensalem@esb.tn
echo   Tutore  : mouhib.mejri@esb.tn
echo ============================================
echo.
echo Appuyez sur Ctrl+C pour arreter le serveur.
echo.

start "" cmd /c "timeout /t 3 /nobreak >nul && start http://localhost:8000"
"%PHP%" artisan serve

pause
