@echo off
REM Crée (ou met à jour) les accès super administrateur et administrateur sous Windows.
REM Usage : scripts\creer-acces.bat            (crée les comptes manquants)
REM         scripts\creer-acces.bat --reinitialiser   (réapplique aussi les mots de passe)
cd /d "%~dp0.."

if not exist scripts\acces.env (
    echo scripts\acces.env manquant : copiez scripts\acces.env.example en scripts\acces.env et remplissez-le.
    exit /b 1
)

php artisan migrate --force || exit /b 1
php artisan donalde:acces scripts/acces.env %*
