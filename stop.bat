@echo off
echo Stopping all Pulihkan services...
taskkill /FI "WINDOWTITLE eq Laravel Backend*" /F >nul 2>&1
taskkill /FI "WINDOWTITLE eq Queue Worker*" /F >nul 2>&1
taskkill /FI "WINDOWTITLE eq AI Service*" /F >nul 2>&1
taskkill /FI "WINDOWTITLE eq Vue Frontend*" /F >nul 2>&1
echo All services stopped!
pause
