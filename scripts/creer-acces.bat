@echo off
REM Crée les accès super administrateur et administrateur sous Windows.
REM Les identifiants sont lus dans scripts\acces.env (ou, à défaut, dans .env).
REM Usage : scripts\creer-acces.bat                   (crée les comptes manquants)
REM         scripts\creer-acces.bat --reinitialiser   (réapplique aussi les mots de passe)
cd /d "%~dp0.."

php artisan migrate --force || exit /b 1
php artisan donalde:acces scripts/acces.env %*
