param(
    [string]$port = "COM7",
    [string]$apiPort = "8000"
)

$projectDir = "C:\Users\Acer\Herd\CleckCollect"
$php = "C:\Users\Acer\.config\herd\bin\php84\php.exe"

Write-Host "=========================================" -ForegroundColor Cyan
Write-Host "   CleckCollect - Sensor Demo Starter" -ForegroundColor Cyan
Write-Host "=========================================" -ForegroundColor Cyan
Write-Host ""

# Step 1: Ensure Docker Oracle DB is running
Write-Host "[1/3] Checking Docker Oracle DB..." -ForegroundColor Yellow
$dbContainer = docker ps --filter "name=adb-free" --format "{{.Names}}" 2>$null
if (-not $dbContainer) {
    Write-Host "  Starting Oracle DB container..." -ForegroundColor Gray
    docker start adb-free 2>$null
    if ($LASTEXITCODE -ne 0) {
        Write-Host "  Container not found. Starting via Docker Desktop first." -ForegroundColor Red
    }
    Start-Sleep -Seconds 5
}
Write-Host "  [OK] Oracle DB is running" -ForegroundColor Green

# Step 2: Start Laravel API server
Write-Host "[2/3] Starting Laravel API server on port $apiPort..." -ForegroundColor Yellow
$env:TNS_ADMIN = "C:\Oracle\instantclient_23_26\network\admin"
$server = Start-Process -PassThru -NoNewWindow -FilePath $php -ArgumentList "-S 127.0.0.1:$apiPort -t public public\index.php" -WorkingDirectory $projectDir
Start-Sleep -Seconds 2
Write-Host "  [OK] API server running at http://127.0.0.1:$apiPort" -ForegroundColor Green

# Step 3: Start Arduino serial reader
Write-Host "[3/3] Starting Arduino serial reader on $port..." -ForegroundColor Yellow
Start-Process -NoNewWindow -FilePath $php -ArgumentList "Dht22/read-sensor.php --port=$port --url=http://127.0.0.1:$apiPort --key=cleckcollect-sensor-2026 --shop=1" -WorkingDirectory $projectDir

Write-Host ""
Write-Host "=========================================" -ForegroundColor Cyan
Write-Host "   ALL SYSTEMS RUNNING!" -ForegroundColor Green
Write-Host "=========================================" -ForegroundColor Cyan
Write-Host ""
Write-Host "Trader Dashboard: http://127.0.0.1:$apiPort/trader/dashboard" -ForegroundColor White
Write-Host "Sensor API:       POST http://127.0.0.1:$apiPort/api/sensor/reading" -ForegroundColor White
Write-Host ""
Write-Host "To stop: Close this window or run: docker stop adb-free" -ForegroundColor Gray
