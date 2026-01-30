Build the Docker image
docker build -t fraud-service .

Run the Container
docker run -p 5000:5000 fraud-service

* Test safe Transaction
curl -X POST "http://localhost:5000/analyze" -H "Content-Type: application/json" -d '{"amount": 50, "hour": 14}'

* Test Fraudulent Transaction
curl -X POST "http://localhost:5000/analyze" -H "Content-Type: application/json" -d '{"amount": 90000, "hour": 3}'