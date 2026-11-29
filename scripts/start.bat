@echo off
setlocal
cd /d "%~dp0.."

echo Starting Task Manager containers...

docker compose up -d --wait

if errorlevel 1 (
    echo Failed to start containers.
    exit /b 1
)

echo Task Manager started successfully.
echo Laravel UI: http://localhost:8000
echo Go API: http://localhost:8080/tasks
echo Health Check: http://localhost:8080/health