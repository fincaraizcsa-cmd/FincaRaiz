@echo off
cd /d C:\xampp\htdocs\FincaRaiz
echo Iniciando FincaRaizPro en http://localhost:8080
C:\xampp\php\php.exe artisan serve --host=0.0.0.0 --port=8080
pause
