@echo off
setlocal
cd /d "%~dp0.."

echo Task Manager containers status:
echo.

docker compose ps -a

if errorlevel 1 (
    echo Failed to retrieve containers status.
    exit /b 1
)