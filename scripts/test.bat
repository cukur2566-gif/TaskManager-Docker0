@echo off
setlocal
cd /d "%~dp0.."

echo Testing Go Backend Health...
curl --fail --silent --show-error http://localhost:8080/health

if errorlevel 1 goto failed

echo.
echo Testing Go Tasks API...
curl --fail --silent --show-error http://localhost:8080/tasks

if errorlevel 1 goto failed

echo.
echo Testing Laravel Web Application...
curl --fail --silent --show-error -o NUL http://localhost:8000

if errorlevel 1 goto failed

echo.
echo All smoke tests passed successfully.
exit /b 0

:failed
echo.
echo Test failed. Please check the containers.
exit /b 1