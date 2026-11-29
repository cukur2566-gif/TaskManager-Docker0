@echo off
setlocal
cd /d "%~dp0.."

echo Stopping Task Manager containers...

docker compose stop

if errorlevel 1 (
    echo Failed to stop containers.
    exit /b 1
)

echo Task Manager stopped successfully.