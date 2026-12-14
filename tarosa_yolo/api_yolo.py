from flask import Flask, request, jsonify
from ultralytics import YOLO
from PIL import Image
import io

app = Flask(__name__)
model = YOLO("best.pt")

@app.route("/predict", methods=["POST"])
def predict():
    if "image" not in request.files:
        return jsonify({"error": "File gambar tidak ditemukan"}), 400

    file = request.files["image"]
    img = Image.open(io.BytesIO(file.read())).convert("RGB")

    results = model(img)[0]
    top1_id = results.probs.top1
    kelas_raw = results.names[top1_id]
    confidence = float(results.probs.top1conf) # Skala 0.0 - 1.0

    return jsonify({
        "kelas_raw": kelas_raw,
        "confidence": confidence
    })

if __name__ == "__main__":
    app.run(host="127.0.0.1", port=5000)