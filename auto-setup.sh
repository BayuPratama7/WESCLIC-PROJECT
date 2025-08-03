#!/bin/bash

# 🚀 DevOps Implementation Auto-Setup Script
# This script automates the implementation steps for your DevOps assignment

set -e  # Exit on any error

# Colors for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

# Function to print colored output
print_status() {
    echo -e "${BLUE}[INFO]${NC} $1"
}

print_success() {
    echo -e "${GREEN}[SUCCESS]${NC} $1"
}

print_warning() {
    echo -e "${YELLOW}[WARNING]${NC} $1"
}

print_error() {
    echo -e "${RED}[ERROR]${NC} $1"
}

print_header() {
    echo -e "${BLUE}================================${NC}"
    echo -e "${BLUE}$1${NC}"
    echo -e "${BLUE}================================${NC}"
}

# Function to check if command exists
command_exists() {
    command -v "$1" >/dev/null 2>&1
}

# Function to wait for user input
wait_for_user() {
    echo -e "${YELLOW}Press Enter to continue or Ctrl+C to exit...${NC}"
    read -r
}

clear
echo -e "${GREEN}🚀 DevOps Implementation Setup${NC}"
echo -e "${GREEN}================================${NC}"
echo "This script will help you implement all DevOps components step by step."
echo ""
wait_for_user

# Phase 1: Environment Setup
print_header "PHASE 1: ENVIRONMENT SETUP"

print_status "Checking required tools..."

# Check Docker
if command_exists docker; then
    print_success "Docker is installed"
    docker --version
else
    print_error "Docker is not installed. Please install Docker first."
    echo "Install command: curl -fsSL https://get.docker.com | sh"
    exit 1
fi

# Check Docker Compose
if command_exists docker-compose; then
    print_success "Docker Compose is installed"
    docker-compose --version
else
    print_error "Docker Compose is not installed. Please install it first."
    echo "Install command: sudo curl -L \"https://github.com/docker/compose/releases/download/1.29.2/docker-compose-$(uname -s)-$(uname -m)\" -o /usr/local/bin/docker-compose"
    exit 1
fi

# Check Node.js
if command_exists node; then
    print_success "Node.js is installed"
    node --version
else
    print_warning "Node.js is not installed. Installing..."
    curl -fsSL https://deb.nodesource.com/setup_18.x | sudo -E bash -
    sudo apt-get install -y nodejs
fi

# Check Git
if command_exists git; then
    print_success "Git is installed"
    git --version
else
    print_error "Git is not installed. Please install it first."
    echo "Install command: sudo apt-get install git"
    exit 1
fi

print_success "All required tools are available!"
wait_for_user

# Phase 2: Project Setup
print_header "PHASE 2: PROJECT SETUP"

print_status "Installing Node.js dependencies..."
if [ -f "package.json" ]; then
    npm install
    print_success "Dependencies installed successfully"
else
    print_warning "package.json not found, skipping npm install"
fi

print_status "Setting up environment variables..."
if [ ! -f ".env" ]; then
    cat > .env << EOF
# Application Configuration
NODE_ENV=development
PORT=3000
APP_VERSION=1.0.0

# Database Configuration
DATABASE_URL=postgresql://app_user:app_password@localhost:5432/app_db
DB_HOST=localhost
DB_PORT=5432
DB_NAME=app_db
DB_USER=app_user
DB_PASSWORD=app_password

# Redis Configuration
REDIS_URL=redis://localhost:6379

# Security
JWT_SECRET=your-super-secret-jwt-key-change-this-in-production

# E-Voting Database (Production)
EVOTING_DB_HOST=sql302.infinityfree.com
EVOTING_DB_USER=if0_39534816
EVOTING_DB_PASS=votinghimsi
EVOTING_DB_NAME=if0_39534816_voting_db
EOF
    print_success "Environment file created"
else
    print_warning ".env file already exists, skipping creation"
fi

print_status "Making scripts executable..."
chmod +x scripts/*.sh 2>/dev/null || print_warning "No scripts found in scripts/ directory"

print_success "Project setup completed!"
wait_for_user

# Phase 3: Infrastructure Setup
print_header "PHASE 3: INFRASTRUCTURE SETUP"

print_status "Building Docker images..."
if [ -f "Dockerfile" ]; then
    docker build -t devops-app:latest .
    print_success "Docker image built successfully"
else
    print_warning "Dockerfile not found, skipping image build"
fi

print_status "Starting Docker Compose services..."
if [ -f "docker-compose.yml" ]; then
    docker-compose down 2>/dev/null || true
    docker-compose up -d
    print_success "Docker services started"
    
    print_status "Waiting for services to be ready..."
    sleep 15
    
    # Check service health
    print_status "Checking service health..."
    
    # Check if services are running
    if docker-compose ps | grep -q "Up"; then
        print_success "Services are running"
        docker-compose ps
    else
        print_warning "Some services may not be running properly"
        docker-compose ps
    fi
else
    print_warning "docker-compose.yml not found, skipping service startup"
fi

wait_for_user

# Phase 4: Testing Setup
print_header "PHASE 4: TESTING SETUP"

print_status "Running application tests..."
if [ -f "package.json" ] && npm run test:unit 2>/dev/null; then
    print_success "Unit tests passed"
else
    print_warning "Unit tests not available or failed"
fi

print_status "Testing application endpoints..."
sleep 5

# Test main application
if curl -f http://localhost:3000/health 2>/dev/null; then
    print_success "Main application is responding"
else
    print_warning "Main application may not be ready yet"
fi

# Test Prometheus
if curl -f http://localhost:9090/-/healthy 2>/dev/null; then
    print_success "Prometheus is responding"
else
    print_warning "Prometheus may not be ready yet"
fi

# Test Grafana
if curl -f http://localhost:3001/api/health 2>/dev/null; then
    print_success "Grafana is responding"
else
    print_warning "Grafana may not be ready yet"
fi

wait_for_user

# Phase 5: Demo Preparation
print_header "PHASE 5: DEMO PREPARATION"

print_status "Generating load for metrics..."
echo "Generating some traffic to populate metrics..."
for i in {1..20}; do
    curl -s http://localhost:3000/health > /dev/null 2>&1 || true
    curl -s http://localhost:3000/api/users > /dev/null 2>&1 || true
    sleep 0.1
done
print_success "Load generation completed"

print_status "Setting up E-Voting demo..."
if [ -d "rest_client" ]; then
    print_success "E-Voting system found"
    echo "You can access it by running: cd rest_client && php -S localhost:8080"
else
    print_warning "E-Voting system not found in rest_client directory"
fi

wait_for_user

# Phase 6: Final Report
print_header "IMPLEMENTATION COMPLETED!"

echo -e "${GREEN}🎉 DevOps Implementation Setup Complete!${NC}"
echo ""
echo -e "${BLUE}Access URLs:${NC}"
echo "• Main Application: http://localhost:3000"
echo "• Health Check: http://localhost:3000/health"
echo "• Metrics: http://localhost:3000/metrics"
echo "• Prometheus: http://localhost:9090"
echo "• Grafana: http://localhost:3001 (admin/admin123)"
echo ""
echo -e "${BLUE}E-Voting System:${NC}"
echo "• Run: cd rest_client && php -S localhost:8080"
echo "• Access: http://localhost:8080"
echo ""
echo -e "${BLUE}Next Steps:${NC}"
echo "1. Open browser and check all URLs above"
echo "2. Login to Grafana and explore dashboards"
echo "3. Review the monitoring metrics"
echo "4. Test the E-Voting system functionality"
echo "5. Run: docker-compose logs to check all services"
echo ""
echo -e "${YELLOW}Troubleshooting:${NC}"
echo "• If services fail: docker-compose restart"
echo "• Check logs: docker-compose logs [service-name]"
echo "• Reset everything: docker-compose down && docker-compose up -d"
echo ""

# Create quick commands file
cat > quick-commands.sh << 'EOF'
#!/bin/bash
# Quick commands for DevOps Demo

echo "🚀 DevOps Quick Commands"
echo "======================="
echo "1. Check all services: docker-compose ps"
echo "2. View logs: docker-compose logs"
echo "3. Restart services: docker-compose restart"
echo "4. Stop all: docker-compose down"
echo "5. Start all: docker-compose up -d"
echo "6. E-Voting server: cd rest_client && php -S localhost:8080"
echo "7. Load test: artillery run load-test.yml"
echo "8. Health check: curl http://localhost:3000/health"
echo ""
echo "Choose option (1-8):"
read option

case $option in
    1) docker-compose ps ;;
    2) docker-compose logs ;;
    3) docker-compose restart ;;
    4) docker-compose down ;;
    5) docker-compose up -d ;;
    6) cd rest_client && php -S localhost:8080 ;;
    7) artillery run load-test.yml ;;
    8) curl http://localhost:3000/health ;;
    *) echo "Invalid option" ;;
esac
EOF

chmod +x quick-commands.sh
print_success "Quick commands script created: ./quick-commands.sh"

echo ""
echo -e "${GREEN}Setup completed successfully! 🎉${NC}"
echo -e "${BLUE}You can now demonstrate your complete DevOps implementation.${NC}"

# Check if all services are up
echo ""
print_status "Final service check..."
docker-compose ps

echo ""
echo -e "${YELLOW}Tip: Keep this terminal open and run 'docker-compose logs -f' to monitor all services in real-time.${NC}"
