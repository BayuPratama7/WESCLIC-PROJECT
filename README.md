# WESCLIC - Web Electronic Student Leadership Information Center

Sistem Pemilihan Elektronik Ketua Himpunan Mahasiswa Sistem Informasi dengan implementasi DevOps, CI/CD, dan monitoring yang terintegrasi.

## 📋 Daftar Isi

- [Deskripsi Proyek](#deskripsi-proyek)
- [Otomasi Proses](#otomasi-proses)
- [Konfigurasi Infrastruktur](#konfigurasi-infrastruktur)
- [Penerapan CI/CD](#penerapan-cicd)
- [Pemantauan dan Pengelolaan](#pemantauan-dan-pengelolaan)
- [Quick Start](#quick-start)
- [Dokumentasi Teknis](#dokumentasi-teknis)
- [Kontribusi](#kontribusi)

## 🚀 Deskripsi Proyek

WESCLIC adalah sistem pemilihan elektronik modern yang dirancang khusus untuk pemilihan Ketua Himpunan Mahasiswa Sistem Informasi. Sistem ini mengintegrasikan teknologi web modern dengan praktik DevOps terbaik untuk memastikan keamanan, keandalan, dan skalabilitas.

### Fitur Utama:
- **Frontend Web**: Interface pemilih berbasis web yang responsif
- **REST API**: Backend API menggunakan CodeIgniter untuk client
- **REST Server**: Server API terpisah untuk layanan backend
- **Monitoring**: Sistem pemantauan real-time dengan Prometheus dan Grafana
- **Containerization**: Deployment menggunakan Docker dan Docker Compose
- **CI/CD**: Pipeline otomatis untuk development dan deployment
- **Testing**: Unit testing dan integration testing otomatis

### Teknologi Stack:
- **Frontend**: HTML, CSS, JavaScript
- **Backend**: CodeIgniter (PHP), Node.js/Express
- **Database**: MySQL/PostgreSQL
- **Monitoring**: Prometheus, Grafana
- **Containerization**: Docker, Docker Compose
- **Testing**: Jest, PHPUnit

---

## 🔄 Otomasi Proses

### Alur Kerja Pengembangan dan Penerapan

#### 1. Development Workflow
```mermaid
graph LR
    A[Code Commit] --> B[Pre-commit Hooks]
    B --> C[Automated Tests]
    C --> D[Code Quality Check]
    D --> E[Build Process]
    E --> F[Deploy to Staging]
    F --> G[Integration Tests]
    G --> H[Deploy to Production]
```

#### 2. Langkah-langkah yang Diotomatisasi

##### A. Pre-commit Automation
- **Linting**: ESLint untuk JavaScript, PHP CodeSniffer untuk PHP
- **Formatting**: Prettier untuk konsistensi kode
- **Security Scan**: Deteksi vulnerabilities otomatis
- **Unit Tests**: Menjalankan test suite sebelum commit

##### B. Build Automation
```bash
# Automated build process
npm run build:production
docker build -t wesclic:latest .
docker tag wesclic:latest registry.example.com/wesclic:${VERSION}
```

##### C. Testing Automation
- **Unit Testing**: Jest untuk Node.js, PHPUnit untuk PHP
- **Integration Testing**: API endpoint testing
- **E2E Testing**: Browser automation testing
- **Performance Testing**: Load testing otomatis
- **Security Testing**: OWASP ZAP integration

##### D. Deployment Automation
```yaml
# Deployment pipeline
stages:
  - build
  - test
  - security-scan
  - deploy-staging
  - integration-test
  - deploy-production
  - monitoring-check
```

#### 3. Tools Otomasi yang Diimplementasikan

##### Development Tools:
- **Husky**: Git hooks automation
- **GitHub Actions**: CI/CD pipeline
- **Docker**: Containerization automation
- **Webpack**: Asset bundling automation

##### Quality Assurance:
- **SonarQube**: Code quality automation
- **Snyk**: Security vulnerability scanning
- **Lighthouse**: Performance audit automation

##### Deployment Tools:
- **Ansible**: Infrastructure automation
- **Terraform**: Infrastructure as Code
- **Kubernetes**: Container orchestration (optional)

---

## 🏗️ Konfigurasi Infrastruktur

### Arsitektur Sistem

```
┌─────────────────┐    ┌─────────────────┐    ┌─────────────────┐
│   Load Balancer │    │   Web Server    │    │   Database      │
│   (Nginx)       │───▶│   (Apache/PHP)  │───▶│   (MySQL)       │
└─────────────────┘    └─────────────────┘    └─────────────────┘
         │                       │                       │
         │              ┌─────────────────┐              │
         └─────────────▶│   API Server    │──────────────┘
                        │   (Node.js)     │
                        └─────────────────┘
                                 │
                        ┌─────────────────┐
                        │   Monitoring    │
                        │ (Prometheus)    │
                        └─────────────────┘
```

### 1. Environment Setup

#### Development Environment
```bash
# Local development requirements
- PHP 7.4+
- Node.js 16+
- MySQL 8.0+
- Docker & Docker Compose
- Git
```

#### Staging Environment
```yaml
# Staging infrastructure
Resources:
  - 2 vCPU, 4GB RAM (Web Server)
  - 1 vCPU, 2GB RAM (Database)
  - 1 vCPU, 1GB RAM (Monitoring)
  - Load Balancer (HAProxy/Nginx)
```

#### Production Environment
```yaml
# Production infrastructure (High Availability)
Resources:
  Web Tier:
    - 2x Web Servers (4 vCPU, 8GB RAM each)
    - Load Balancer with SSL termination
  
  Application Tier:
    - 2x API Servers (2 vCPU, 4GB RAM each)
    - Auto-scaling enabled
  
  Database Tier:
    - Primary Database (8 vCPU, 16GB RAM)
    - Read Replica (4 vCPU, 8GB RAM)
    - Automated backup (daily)
  
  Monitoring:
    - Prometheus Server (2 vCPU, 4GB RAM)
    - Grafana Dashboard (1 vCPU, 2GB RAM)
    - Log Aggregation (ELK Stack)
```

### 2. Infrastructure Components

#### A. Web Server Configuration
```nginx
# Nginx configuration
server {
    listen 80;
    listen 443 ssl;
    server_name wesclic.example.com;
    
    # SSL configuration
    ssl_certificate /etc/ssl/certs/wesclic.crt;
    ssl_certificate_key /etc/ssl/private/wesclic.key;
    
    # Security headers
    add_header X-Frame-Options DENY;
    add_header X-Content-Type-Options nosniff;
    add_header X-XSS-Protection "1; mode=block";
    
    location / {
        proxy_pass http://backend;
        proxy_set_header Host $host;
        proxy_set_header X-Real-IP $remote_addr;
    }
}
```

#### B. Database Configuration
```sql
-- Database optimization
SET innodb_buffer_pool_size = '70%';
SET max_connections = 1000;
SET query_cache_size = 128M;

-- User management
CREATE USER 'wesclic_app'@'%' IDENTIFIED BY 'secure_password';
GRANT SELECT, INSERT, UPDATE, DELETE ON wesclic_db.* TO 'wesclic_app'@'%';
```

#### C. Container Configuration
```dockerfile
# Multi-stage Docker build
FROM node:16-alpine AS builder
WORKDIR /app
COPY package*.json ./
RUN npm ci --only=production

FROM php:7.4-apache AS runtime
COPY --from=builder /app/node_modules ./node_modules
COPY . /var/www/html/
RUN a2enmod rewrite ssl
EXPOSE 80 443
```

### 3. Security Configuration

#### A. Network Security
- **Firewall Rules**: Whitelist specific ports and IPs
- **SSL/TLS**: End-to-end encryption
- **VPN Access**: Secure administrative access
- **Network Segmentation**: Isolated tiers

#### B. Application Security
- **Input Validation**: SQL injection prevention
- **Authentication**: Multi-factor authentication
- **Authorization**: Role-based access control
- **Session Management**: Secure session handling

#### C. Data Security
- **Encryption at Rest**: Database encryption
- **Backup Encryption**: Encrypted backups
- **Data Masking**: Sensitive data protection
- **Audit Logging**: Comprehensive activity logs

---

## 🚀 Penerapan CI/CD

### Pipeline Architecture

```yaml
# .github/workflows/main.yml
name: WESCLIC CI/CD Pipeline

on:
  push:
    branches: [main, develop]
  pull_request:
    branches: [main]

jobs:
  test:
    runs-on: ubuntu-latest
    steps:
      - uses: actions/checkout@v3
      - name: Setup Node.js
        uses: actions/setup-node@v3
        with:
          node-version: '16'
      - name: Install dependencies
        run: npm ci
      - name: Run tests
        run: npm test
      - name: Run security audit
        run: npm audit

  build:
    needs: test
    runs-on: ubuntu-latest
    steps:
      - uses: actions/checkout@v3
      - name: Build Docker image
        run: docker build -t wesclic:${{ github.sha }} .
      - name: Push to registry
        run: docker push wesclic:${{ github.sha }}

  deploy:
    needs: build
    runs-on: ubuntu-latest
    if: github.ref == 'refs/heads/main'
    steps:
      - name: Deploy to production
        run: |
          kubectl set image deployment/wesclic \
            wesclic=wesclic:${{ github.sha }}
```

### 1. Continuous Integration (CI)

#### A. Code Quality Checks
```bash
# Pre-commit hooks
#!/bin/sh
# run linting
npm run lint
# run formatting check
npm run format:check
# run unit tests
npm test
# security scan
npm audit
```

#### B. Automated Testing Strategy
```javascript
// Test pyramid implementation
describe('WESCLIC Application', () => {
  // Unit Tests (70%)
  describe('Authentication Service', () => {
    it('should validate user credentials', () => {
      // Test implementation
    });
  });
  
  // Integration Tests (20%)
  describe('API Endpoints', () => {
    it('should handle voting process', () => {
      // Test implementation
    });
  });
  
  // E2E Tests (10%)
  describe('User Journey', () => {
    it('should complete full voting workflow', () => {
      // Test implementation
    });
  });
});
```

#### C. Build Automation
```dockerfile
# Multi-stage optimized build
FROM node:16-alpine AS dependencies
WORKDIR /app
COPY package*.json ./
RUN npm ci --only=production

FROM dependencies AS build
RUN npm ci
COPY . .
RUN npm run build
RUN npm run test

FROM nginx:alpine AS production
COPY --from=build /app/dist /usr/share/nginx/html
COPY nginx.conf /etc/nginx/nginx.conf
EXPOSE 80
```

### 2. Continuous Deployment (CD)

#### A. Deployment Strategies
```yaml
# Blue-Green Deployment
apiVersion: apps/v1
kind: Deployment
metadata:
  name: wesclic-blue
spec:
  replicas: 3
  selector:
    matchLabels:
      app: wesclic
      version: blue
  template:
    spec:
      containers:
      - name: wesclic
        image: wesclic:latest
        ports:
        - containerPort: 80
```

#### B. Environment Promotion
```bash
# Automated environment promotion
stages:
  1. Development → Staging
     - Automated on feature branch merge
     - Run integration tests
     - Performance benchmarks
  
  2. Staging → Production
     - Manual approval required
     - Database migration checks
     - Rollback plan verification
     - Health check validation
```

#### C. Release Management
```yaml
# Semantic versioning automation
version_bump:
  rules:
    - pattern: "feat:"
      bump: "minor"
    - pattern: "fix:"
      bump: "patch"
    - pattern: "BREAKING CHANGE:"
      bump: "major"
```

### 3. Quality Gates

#### A. Code Coverage
```javascript
// Jest configuration
module.exports = {
  coverageThreshold: {
    global: {
      branches: 80,
      functions: 80,
      lines: 80,
      statements: 80
    }
  }
};
```

#### B. Performance Gates
```yaml
# Lighthouse CI configuration
lighthouse:
  performance: 90
  accessibility: 95
  best-practices: 90
  seo: 90
```

#### C. Security Gates
```yaml
# Security scanning
security_scan:
  - name: "OWASP Dependency Check"
    threshold: "medium"
  - name: "SAST Analysis"
    threshold: "high"
  - name: "Container Scanning"
    threshold: "critical"
```

---

## 📊 Pemantauan dan Pengelolaan

### Monitoring Architecture

```
┌─────────────────┐    ┌─────────────────┐    ┌─────────────────┐
│   Application   │───▶│   Prometheus    │───▶│    Grafana      │
│   Metrics       │    │   (Metrics)     │    │  (Dashboard)    │
└─────────────────┘    └─────────────────┘    └─────────────────┘
         │                       │                       │
         │              ┌─────────────────┐              │
         └─────────────▶│   AlertManager  │◀─────────────┘
                        │  (Notifications)│
                        └─────────────────┘
```

### 1. Performance Monitoring

#### A. Application Metrics
```javascript
// Prometheus metrics implementation
const promClient = require('prom-client');

// Custom metrics
const httpRequestDuration = new promClient.Histogram({
  name: 'http_request_duration_seconds',
  help: 'Duration of HTTP requests in seconds',
  labelNames: ['method', 'status_code', 'endpoint']
});

const activeVotingSessions = new promClient.Gauge({
  name: 'active_voting_sessions_total',
  help: 'Number of active voting sessions'
});

const databaseConnections = new promClient.Gauge({
  name: 'database_connections_active',
  help: 'Number of active database connections'
});
```

#### B. Infrastructure Metrics
```yaml
# Prometheus configuration
global:
  scrape_interval: 15s
  evaluation_interval: 15s

scrape_configs:
  - job_name: 'wesclic-app'
    static_configs:
      - targets: ['app:3000']
    metrics_path: '/metrics'
    scrape_interval: 10s
  
  - job_name: 'node-exporter'
    static_configs:
      - targets: ['node-exporter:9100']
  
  - job_name: 'mysql-exporter'
    static_configs:
      - targets: ['mysql-exporter:9104']
```

#### C. Custom Dashboards
```json
{
  "dashboard": {
    "title": "WESCLIC System Overview",
    "panels": [
      {
        "title": "Response Time",
        "type": "graph",
        "targets": [
          {
            "expr": "histogram_quantile(0.95, http_request_duration_seconds_bucket)"
          }
        ]
      },
      {
        "title": "Active Users",
        "type": "stat",
        "targets": [
          {
            "expr": "active_voting_sessions_total"
          }
        ]
      },
      {
        "title": "Error Rate",
        "type": "graph",
        "targets": [
          {
            "expr": "rate(http_requests_total{status=~'5..'}[5m])"
          }
        ]
      }
    ]
  }
}
```

### 2. Availability Monitoring

#### A. Health Checks
```javascript
// Application health checks
app.get('/health', (req, res) => {
  const health = {
    uptime: process.uptime(),
    message: 'OK',
    timestamp: Date.now(),
    checks: {
      database: checkDatabase(),
      redis: checkRedis(),
      external_apis: checkExternalAPIs()
    }
  };
  
  const status = Object.values(health.checks).every(check => check.status === 'healthy') ? 200 : 503;
  res.status(status).json(health);
});
```

#### B. Uptime Monitoring
```yaml
# Uptime monitoring configuration
monitors:
  - name: "WESCLIC Web"
    url: "https://wesclic.example.com"
    method: "GET"
    interval: 60
    timeout: 30
    expected_status: 200
  
  - name: "WESCLIC API"
    url: "https://api.wesclic.example.com/health"
    method: "GET"
    interval: 30
    timeout: 15
    expected_status: 200
```

#### C. SLA Monitoring
```yaml
# Service Level Agreement monitoring
sla_targets:
  availability: 99.9%  # 43.8 minutes downtime per month
  response_time: 
    p95: 500ms
    p99: 1000ms
  error_rate: < 0.1%
```

### 3. Alerting and Notification

#### A. Alert Rules
```yaml
# Prometheus alert rules
groups:
  - name: wesclic-alerts
    rules:
      - alert: HighErrorRate
        expr: rate(http_requests_total{status=~"5.."}[5m]) > 0.1
        for: 5m
        labels:
          severity: critical
        annotations:
          summary: "High error rate detected"
          
      - alert: DatabaseConnectionHigh
        expr: database_connections_active > 80
        for: 2m
        labels:
          severity: warning
        annotations:
          summary: "High database connection usage"
          
      - alert: HighCPUUsage
        expr: cpu_usage_percent > 85
        for: 10m
        labels:
          severity: warning
        annotations:
          summary: "High CPU usage detected"
```

#### B. Notification Channels
```yaml
# AlertManager configuration
global:
  smtp_smarthost: 'smtp.gmail.com:587'
  smtp_from: 'alerts@wesclic.example.com'

route:
  group_by: ['alertname']
  group_wait: 10s
  group_interval: 10s
  repeat_interval: 1h
  receiver: 'web.hook'

receivers:
  - name: 'web.hook'
    email_configs:
      - to: 'admin@wesclic.example.com'
        subject: 'WESCLIC Alert: {{ .GroupLabels.alertname }}'
        body: |
          {{ range .Alerts }}
          Alert: {{ .Annotations.summary }}
          Description: {{ .Annotations.description }}
          {{ end }}
    slack_configs:
      - api_url: 'https://hooks.slack.com/services/...'
        channel: '#wesclic-alerts'
```

### 4. Log Management

#### A. Centralized Logging
```yaml
# ELK Stack configuration
version: '3.8'
services:
  elasticsearch:
    image: elasticsearch:7.14.0
    environment:
      - discovery.type=single-node
  
  logstash:
    image: logstash:7.14.0
    volumes:
      - ./logstash.conf:/usr/share/logstash/pipeline/logstash.conf
  
  kibana:
    image: kibana:7.14.0
    ports:
      - "5601:5601"
    environment:
      - ELASTICSEARCH_HOSTS=http://elasticsearch:9200
```

#### B. Log Aggregation
```javascript
// Winston logger configuration
const winston = require('winston');
const { ElasticsearchTransport } = require('winston-elasticsearch');

const logger = winston.createLogger({
  format: winston.format.combine(
    winston.format.timestamp(),
    winston.format.json()
  ),
  transports: [
    new winston.transports.Console(),
    new ElasticsearchTransport({
      level: 'info',
      clientOpts: { node: 'http://elasticsearch:9200' },
      index: 'wesclic-logs'
    })
  ]
});
```

### 5. Scaling and Load Management

#### A. Auto-scaling Configuration
```yaml
# Kubernetes HPA configuration
apiVersion: autoscaling/v2
kind: HorizontalPodAutoscaler
metadata:
  name: wesclic-hpa
spec:
  scaleTargetRef:
    apiVersion: apps/v1
    kind: Deployment
    name: wesclic-app
  minReplicas: 2
  maxReplicas: 10
  metrics:
  - type: Resource
    resource:
      name: cpu
      target:
        type: Utilization
        averageUtilization: 70
  - type: Resource
    resource:
      name: memory
      target:
        type: Utilization
        averageUtilization: 80
```

#### B. Load Testing
```javascript
// K6 load testing script
import http from 'k6/http';
import { check, sleep } from 'k6';

export let options = {
  stages: [
    { duration: '2m', target: 100 }, // Ramp up
    { duration: '5m', target: 100 }, // Stay at 100 users
    { duration: '2m', target: 200 }, // Ramp up
    { duration: '5m', target: 200 }, // Stay at 200 users
    { duration: '2m', target: 0 },   // Ramp down
  ],
  thresholds: {
    http_req_duration: ['p(95)<500'], // 95% of requests must complete below 500ms
    http_req_failed: ['rate<0.1'],    // Error rate must be less than 10%
  },
};

export default function() {
  let response = http.get('https://wesclic.example.com/api/health');
  check(response, {
    'status is 200': (r) => r.status === 200,
    'response time < 500ms': (r) => r.timings.duration < 500,
  });
  sleep(1);
}
```

---

## 🚀 Quick Start

### Prerequisites
```bash
# Required software
- Docker & Docker Compose
- Node.js 16+
- PHP 7.4+
- MySQL 8.0+
- Git
```

### Installation
```bash
# Clone repository
git clone https://github.com/yourusername/wesclic.git
cd wesclic

# Setup environment
cp .env.example .env
# Edit .env file with your configuration

# Install dependencies
npm install
cd rest_client && composer install
cd ../rest_server && composer install

# Start development environment
docker-compose up -d

# Run database migrations
npm run migrate

# Start monitoring stack
docker-compose -f docker-compose.monitoring.yml up -d
```

### Quick Commands
```bash
# Development
npm run dev              # Start development server
npm run test             # Run tests
npm run lint             # Check code quality

# Production
npm run build            # Build for production
npm run start            # Start production server
npm run compose:up       # Start all services

# Monitoring
npm run monitoring:up    # Start monitoring stack
npm run logs             # View application logs
```

### Access Points
- **Application**: http://localhost:3000
- **API Documentation**: http://localhost:3000/api/docs
- **Grafana Dashboard**: http://localhost:3001 (admin/admin)
- **Prometheus**: http://localhost:9090
- **Database Admin**: http://localhost:8080

---

## 📚 Dokumentasi Teknis

### API Documentation
- [REST API Reference](./docs/api.md)
- [Authentication Guide](./docs/auth.md)
- [Database Schema](./docs/database.md)

### DevOps Documentation
- [Deployment Guide](./DEPLOYMENT.md)
- [Infrastructure Setup](./docs/infrastructure.md)
- [Monitoring Setup](./docs/monitoring.md)
- [Troubleshooting](./docs/troubleshooting.md)

### Development
- [Contributing Guidelines](./CONTRIBUTING.md)
- [Code Style Guide](./docs/coding-standards.md)
- [Testing Strategy](./docs/testing.md)

---

## 🤝 Kontribusi

### Development Workflow
1. Fork repository
2. Create feature branch: `git checkout -b feature/amazing-feature`
3. Commit changes: `git commit -m 'Add amazing feature'`
4. Push branch: `git push origin feature/amazing-feature`
5. Open Pull Request

### Code Standards
- Follow PSR-4 for PHP code
- Use ESLint configuration for JavaScript
- Write tests for new features
- Update documentation as needed

### Testing Requirements
- Unit test coverage > 80%
- All integration tests must pass
- E2E tests for critical user flows
- Performance benchmarks must meet SLA

---

## 📄 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

---

## 📞 Support

- **Documentation**: [docs.wesclic.example.com](https://docs.wesclic.example.com)
- **Issue Tracking**: [GitHub Issues](https://github.com/yourusername/wesclic/issues)
- **Email**: support@wesclic.example.com
- **Slack**: #wesclic-support

---

## 🙏 Acknowledgments

- CodeIgniter Framework
- Node.js Community
- Docker Team
- Prometheus/Grafana Teams
- Open Source Contributors

---

*Last updated: August 2025*
