@echo off

cd /d "%~dp0AI"

start iniciarIA.bat

timeout /t 6 > nul

start http://localhost/lsis1/meireles-connect-lsis1_grupo01/index.php