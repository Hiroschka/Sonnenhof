@echo off
REM Sonnenhof CMS - Development Setup Script

echo ========================================
echo Sonnenhof Reittherapie - CMS Setup
echo ========================================
echo.

REM Check if Node.js is installed
node --version > nul 2>&1
if errorlevel 1 (
    echo ERROR: Node.js is not installed. Please install Node.js first.
    pause
    exit /b 1
)

echo Node.js version:
node --version
echo.

REM Install backend dependencies
echo Installing backend dependencies...
cd backend
call npm install
if errorlevel 1 (
    echo ERROR: Failed to install backend dependencies
    pause
    exit /b 1
)
cd ..
echo Backend dependencies installed successfully!
echo.

REM Install frontend dependencies
echo Installing frontend dependencies...
cd frontend
call npm install
if errorlevel 1 (
    echo ERROR: Failed to install frontend dependencies
    pause
    exit /b 1
)
cd ..
echo Frontend dependencies installed successfully!
echo.

REM Create backend .env file if it doesn't exist
if not exist "backend\.env" (
    echo Creating backend .env file...
    copy backend\.env.example backend\.env
    echo Backend .env created. Please update it with your settings.
)

echo.
echo ========================================
echo Setup Complete!
echo ========================================
echo.
echo To start developing:
echo.
echo 1. Terminal 1 - Backend:
echo    cd backend
echo    npm run dev
echo.
echo 2. Terminal 2 - Frontend:
echo    cd frontend
echo    npm run dev
echo.
echo Website: http://localhost:3000
echo API: http://localhost:5000
echo Admin: http://localhost:3000/admin
echo.
pause
