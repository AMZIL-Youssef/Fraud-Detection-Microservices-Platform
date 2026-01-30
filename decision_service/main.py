from fastapi import FastAPI
from pydantic import BaseModel

app = FastAPI()

class FraudResult(BaseModel):
    amount: float
    hour: int
    risk_score: float
    fraud_detected: bool

@app.get("/health")
def health_check():
    return {"status": "healthy"}

@app.post("/decide")
def decide(data: FraudResult):
    # Rules
    # If fraud_detected = true -> BLOCK
    if data.fraud_detected:
        return {"decision": "BLOCK", "reason": "AI Model flagged as anomaly"}
    
    # If risk_score < -0.4 -> BLOCK
    if data.risk_score < -0.4:
        return {"decision": "BLOCK", "reason": "High risk score detected"}
    
    # If amount > 5000 and hour between 0-5 -> BLOCK
    if data.amount > 5000 and 0 <= data.hour <= 5:
        return {"decision": "BLOCK", "reason": "High amount during suspicious hours"}
    
    return {"decision": "APPROVE", "reason": "Transaction looks safe"}
