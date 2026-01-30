from fastapi import FastAPI
from pydantic import BaseModel

app = FastAPI()

class NotificationRequest(BaseModel):
    decision: str
    merchant: str

@app.get("/health")
def health_check():
    return {"status": "healthy"}

@app.post("/notify")
def send_notification(req: NotificationRequest):
    if req.decision == "BLOCK":
        print(f"ALARM: Fraud detected at {req.merchant}! Transaction BLOCKED.")
        return {"status": "Alert sent"}
    else:
        print(f"INFO: Transaction approved at {req.merchant}.")
        return {"status": "Confirmation sent"}
