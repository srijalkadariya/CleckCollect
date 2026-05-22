@echo off
cd /d "C:\Users\Acer\Herd\CleckCollect"

:loop
"C:\Users\Acer\.config\herd\bin\php84\php.exe" artisan traders:send-notifications >> storage\logs\trader-notifications.log 2>&1
timeout /t 30 /nobreak > nul
goto loop
