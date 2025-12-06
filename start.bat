@echo off
echo ====================================
echo   PULIHKAN - All Services Starter
echo ====================================
echo.

REM Start Backend Server
start "Pulihkan Backend" cmd /k "cd backend && php artisan serve"
timeout /t 2 /nobreak > NUL

REM Start Queue Worker
start "Pulihkan Queue" cmd /k "cd backend && php artisan queue:work"
timeout /t 2 /nobreak > NUL

REM Start AI Service
start "Pulihkan AI Service" cmd /k "cd ai-service && venv\Scripts\activate && uvicorn main:app --reload --port 8001"
timeout /t 3 /nobreak > NUL

REM Start Frontend
start "Pulihkan Frontend" cmd /k "cd frontend && npm run dev"

echo.
echo ====================================
echo All services are starting...
echo.
echo Backend:      http://localhost:8000
echo Frontend:     http://localhost:5173
echo AI Service:   http://localhost:8001
echo Admin Panel:  http://localhost:8000/admin
echo.
echo Press any key to stop all services...
echo ====================================
pause > NUL

REM Stop all services
taskkill /FI "WindowTitle eq Pulihkan*" /F
