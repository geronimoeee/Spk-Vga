@echo off
cd /d "%~dp0"
tasklist /fi "imagename eq mysqld.exe" | find /i "mysqld.exe" >nul || start "MySQL" /min C:\xampp\mysql\bin\mysqld.exe --defaults-file=C:\xampp\mysql\bin\my.ini
timeout /t 4 >nul
start "" http://localhost:8000/beranda.php
C:\xampp\php\php.exe -S localhost:8000
