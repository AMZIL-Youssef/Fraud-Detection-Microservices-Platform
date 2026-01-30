import pandas as pd
import numpy as np
from sklearn.ensemble import IsolationForest
import joblib

# Create Synthetic Data (Training the Brain)
np.random.seed(42)

# Normal behavior - Amounts between $5-$2000, Hours between 6am-11pm
normal_amounts = np.random.uniform(5, 2000, 1000)
normal_hours = np.random.randint(6, 24, 1000)
normal_data = list(zip(normal_amounts, normal_hours))

# Fraud behavior - Very high amounts OR transactions at suspicious hours (1-5 AM)
fraud_amounts = np.random.uniform(20000, 100000, 50)
fraud_hours = np.random.randint(1, 5, 50)
fraud_data = list(zip(fraud_amounts, fraud_hours))

data = list(normal_data) + list(fraud_data)
df = pd.DataFrame(data, columns=['amount', 'hour'])

# Train the Model (Isolation Forest is great for anomaly detection)
print("Training model")
clf = IsolationForest(contamination=0.05, random_state=42)
clf.fit(df)

# Save the model
joblib.dump(clf, 'fraud_model.pkl')
print("Model trained and saved as 'fraud_model.pkl'")