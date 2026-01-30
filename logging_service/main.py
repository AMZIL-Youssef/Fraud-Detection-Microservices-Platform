from fastapi import FastAPI, Depends
from pydantic import BaseModel
from sqlalchemy import create_engine, Column, Integer, String, Float, DateTime
from sqlalchemy.ext.declarative import declarative_base
from sqlalchemy.orm import sessionmaker, Session
import datetime
import os

# Database Setup
DATABASE_URL = "sqlite:///./data/transactions.db"
os.makedirs("data", exist_ok=True)

engine = create_engine(DATABASE_URL, connect_args={"check_same_thread": False})
SessionLocal = sessionmaker(autocommit=False, autoflush=False, bind=engine)
Base = declarative_base()

class TransactionLog(Base):
    __tablename__ = "logs"
    id = Column(Integer, primary_key=True, index=True)
    amount = Column(Float)
    hour = Column(Integer)
    merchant = Column(String)
    risk_score = Column(Float)
    decision = Column(String)
    timestamp = Column(DateTime, default=datetime.datetime.utcnow)

Base.metadata.create_all(bind=engine)

app = FastAPI()

# Input Schema
class LogRequest(BaseModel):
    amount: float
    hour: int
    merchant: str
    risk_score: float
    decision: str

# Dependency
def get_db():
    db = SessionLocal()
    try:
        yield db
    finally:
        db.close()

@app.get("/health")
def health_check():
    return {"status": "healthy"}

@app.post("/log")
def log_transaction(log: LogRequest, db: Session = Depends(get_db)):
    db_log = TransactionLog(
        amount=log.amount, 
        hour=log.hour, 
        merchant=log.merchant, 
        risk_score=log.risk_score, 
        decision=log.decision
    )
    db.add(db_log)
    db.commit()
    return {"status": "Logged"}

@app.get("/logs")
def get_logs(db: Session = Depends(get_db)):
    return db.query(TransactionLog).all()
