#!/bin/bash

echo "========================================"
echo "Sonnenhof Reittherapie - CMS Setup"
echo "========================================"
echo ""

# Check if Node.js is installed
if ! command -v node &> /dev/null; then
    echo "ERROR: Node.js is not installed. Please install Node.js first."
    exit 1
fi

echo "Node.js version:"
node --version
echo ""

# Install backend dependencies
echo "Installing backend dependencies..."
cd backend
npm install
if [ $? -ne 0 ]; then
    echo "ERROR: Failed to install backend dependencies"
    exit 1
fi
cd ..
echo "Backend dependencies installed successfully!"
echo ""

# Install frontend dependencies
echo "Installing frontend dependencies..."
cd frontend
npm install
if [ $? -ne 0 ]; then
    echo "ERROR: Failed to install frontend dependencies"
    exit 1
fi
cd ..
echo "Frontend dependencies installed successfully!"
echo ""

# Create backend .env file if it doesn't exist
if [ ! -f "backend/.env" ]; then
    echo "Creating backend .env file..."
    cp backend/.env.example backend/.env
    echo "Backend .env created. Please update it with your settings."
fi

echo ""
echo "========================================"
echo "Setup Complete!"
echo "========================================"
echo ""
echo "To start developing:"
echo ""
echo "1. Terminal 1 - Backend:"
echo "   cd backend"
echo "   npm run dev"
echo ""
echo "2. Terminal 2 - Frontend:"
echo "   cd frontend"
echo "   npm run dev"
echo ""
echo "Website: http://localhost:3000"
echo "API: http://localhost:5000"
echo "Admin: http://localhost:3000/admin"
echo ""
