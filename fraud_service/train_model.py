import pandas as pd
from sklearn.ensemble import IsolationForest
import joblib

# Create Synthetic Data (Training the Brain)
# Normal behavior - Amounts between $10-$500, Hours between 8am-10pm
normal_data = [[50, 14], [100, 10], [20, 18], [500, 12]] * 200

# Fraud behavior - Huge amounts or weird hours (3 AM)
fraud_data = [[50000, 3], [100000, 2], [20, 13], [80000, 4]] * 10

data = normal_data + fraud_data
df = pd.DataFrame(data, columns=['amount', 'hour'])

# Train the Model (Isolation Forest is great for anomaly detection)
print("Training model")
clf = IsolationForest(contamination=0.05, random_state=42)
clf.fit(df)

# Save the model
joblib.dump(clf, 'fraud_model.pkl')
print("Model trained and saved as 'fraud_model.pkl'")