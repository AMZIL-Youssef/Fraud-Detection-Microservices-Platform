FROM python:3.9-slim

WORKDIR /app

# Install curl for healthcheck
RUN apt-get update && apt-get install -y curl && rm -rf /var/lib/apt/lists/*

# Copy requirements and install them
COPY requirements.txt .
RUN pip install --no-cache-dir -r requirements.txt

# Copy the rest of the code
COPY . .

# Run the training script during build to ensure the model exists inside the image
RUN python train_model.py

# Start the server
CMD ["uvicorn", "main:app", "--host", "0.0.0.0", "--port", "5000"]