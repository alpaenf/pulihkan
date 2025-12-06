# Pulihkan - All Services Starter (PowerShell)
Write-Host "====================================" -ForegroundColor Cyan
Write-Host "  PULIHKAN - All Services Starter  " -ForegroundColor Cyan
Write-Host "====================================" -ForegroundColor Cyan
Write-Host ""

# Start Backend Server
Write-Host "[1/4] Starting Laravel Backend..." -ForegroundColor Yellow
Start-Process powershell -ArgumentList "-NoExit", "-Command", "cd '$PSScriptRoot\backend'; Write-Host 'Laravel Backend Server' -ForegroundColor Green; php artisan serve"
Start-Sleep -Seconds 2

# Start Queue Worker
Write-Host "[2/4] Starting Queue Worker..." -ForegroundColor Yellow
Start-Process powershell -ArgumentList "-NoExit", "-Command", "cd '$PSScriptRoot\backend'; Write-Host 'Laravel Queue Worker' -ForegroundColor Green; php artisan queue:work"
Start-Sleep -Seconds 2

# Start AI Service
Write-Host "[3/4] Starting AI Service..." -ForegroundColor Yellow
Start-Process powershell -ArgumentList "-NoExit", "-Command", "cd '$PSScriptRoot\ai-service'; Write-Host 'FastAPI AI Service' -ForegroundColor Green; .\venv\Scripts\Activate.ps1; uvicorn main:app --reload --port 8001"
Start-Sleep -Seconds 3

# Start Frontend
Write-Host "[4/4] Starting Vue Frontend..." -ForegroundColor Yellow
Start-Process powershell -ArgumentList "-NoExit", "-Command", "cd '$PSScriptRoot\frontend'; Write-Host 'Vue.js Frontend' -ForegroundColor Green; npm run dev"
Start-Sleep -Seconds 2

Write-Host ""
Write-Host "====================================" -ForegroundColor Green
Write-Host "All services are running!" -ForegroundColor Green
Write-Host ""
Write-Host "URLs:" -ForegroundColor Cyan
Write-Host "  Frontend:     http://localhost:5173" -ForegroundColor White
Write-Host "  Backend:      http://localhost:8000" -ForegroundColor White
Write-Host "  Admin Panel:  http://localhost:8000/admin" -ForegroundColor White
Write-Host "  AI Service:   http://localhost:8001" -ForegroundColor White
Write-Host ""
Write-Host "Press Ctrl+C to stop this script." -ForegroundColor Yellow
Write-Host "Close all PowerShell windows to stop all services." -ForegroundColor Yellow
Write-Host "====================================" -ForegroundColor Green

# Keep script running
while ($true) {
    Start-Sleep -Seconds 1
}
