@echo off
setlocal
cd /d "%~dp0.."

echo Building Task Manager Docker images...

docker compose build

if errorlevel 1 (
    echo Docker build failed.
    exit /b 1
)

echo Docker images built successfully.