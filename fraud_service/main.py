from fastapi import FastAPI
from pydantic import BaseModel
import joblib
import pandas as pd
import os

app = FastAPI()

# Load the model efficiently at startup
model_path = "fraud_model.pkl"
if os.path.exists(model_path):
    model = joblib.load(model_path)
else:
    model = None
    print("Model file not found.")

# Define the data shape we expect from Laravel
class Transaction(BaseModel):
    amount: float
    hour: int

@app.get("/health")
def health_check():
    return {"status": "healthy", "service": "Fraud Detection Service"}

@app.post("/analyze")
def analyze_transaction(tx: Transaction):
    if not model:
        return {"error": "Model not loaded"}

    # Prepare data for prediction
    features = pd.DataFrame([[tx.amount, tx.hour]], columns=['amount', 'hour'])
    
    # Predict -1 is Anomaly (Fraud), 1 is Normal
    prediction = model.predict(features)[0]
    
    # Calculate a simple "Risk Score" (decision function gives negative values for outliers)
    score = model.decision_function(features)[0]
    
    # Logic: If prediction is -1, it's fraud
    is_fraud = True if prediction == -1 else False

    return {
        "fraud_detected": is_fraud,
        "risk_score": round(score, 4),
        "model_decision": "ANOMALY" if is_fraud else "NORMAL"
    }