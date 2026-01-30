# Sentinel - Fraud Detection Microservices Platform

A microservices-based fraud detection platform that analyzes financial transactions in real-time using machine learning and rule-based decision engines.

## Overview

Sentinel demonstrates a cloud-native architecture with 5 independent services communicating over HTTP, containerized with Docker.

**Key Features:**
- ML-based fraud detection (Isolation Forest algorithm)
- Rule-based decision engine
- Transaction logging with SQLite
- Health monitoring and chaos engineering capabilities

## Architecture

```
                         +------------------+
                         |   API Gateway    |
                         |  (Laravel:8000)  |
                         +--------+---------+
                                  |
         +------------------------+------------------------+
         |                        |                        |
         v                        v                        v
+----------------+      +----------------+      +------------------+
| Fraud Service  |      | Decision Svc   |      | Notification Svc |
| (Python:5000)  |      | (Python:6000)  |      | (Python:9000)    |
+----------------+      +-------+--------+      +------------------+
                                |
                        +-------v--------+
                        | Logging Svc    |
                        | (Python:7000)  |
                        +----------------+
```

## Services

| Service | Port | Description |
|---------|------|-------------|
| **Gateway** | 8000 | Laravel API gateway, orchestrates all services |
| **Fraud Detection** | 5000 | ML-based anomaly detection using Isolation Forest |
| **Decision Engine** | 6000 | Rule-based transaction approval/blocking |
| **Logging** | 7000 | Transaction logging with SQLite persistence |
| **Notification** | 9000 | Alert system for blocked transactions |

## Quick Start

### Prerequisites
- Docker (v20.10+)
- Docker Compose (v2.0+)

### Run

```bash
git clone https://github.com/AMZIL-Youssef/Fraud-Detection-Microservices-Platform.git
cd Fraud-Detection-Microservices-Platform
docker-compose up --build
```

The API will be available at `http://localhost:8000`

## API Endpoints

| Method | Endpoint | Description |
|--------|----------|-------------|
| POST | `/api/process-transaction` | Analyze a transaction for fraud |
| GET | `/api/health` | Check health status of all services |
| GET | `/api/test/logs` | Retrieve all logged transactions |
| POST | `/api/test/fraud` | Test fraud service directly |
| POST | `/api/test/decision` | Test decision service directly |
| POST | `/api/test/notification` | Test notification service directly |
| POST | `/api/chaos/toggle` | Toggle service failure simulation |
| GET | `/api/chaos/status` | Check chaos engineering status |

### Request/Response Examples

**Process Transaction**
- Request Body: `{ "amount": 50, "hour": 14, "merchant": "Coffee Shop" }`
- Response: `{ "transaction_id": "...", "decision": "APPROVE/BLOCK", "reason": "...", "risk_score": 0.1234 }`

**Chaos Toggle**
- Request Body: `{ "service": "fraud-service" }`
- Valid services: `fraud-service`, `decision-service`, `logging-service`, `notification-service`

## Project Structure

```
├── docker-compose.yml
├── gateway-service/          # Laravel API Gateway
├── fraud_service/            # Python ML service
├── decision_service/         # Python rule engine
├── logging_service/          # Python + SQLite
└── notification_service/     # Python alerts
```

## Technologies

- **Gateway:** PHP 8.2, Laravel
- **Services:** Python 3.9, FastAPI
- **ML:** scikit-learn, pandas
- **Infrastructure:** Docker, Docker Compose, SQLite
