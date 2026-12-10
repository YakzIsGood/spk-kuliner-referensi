import json
import os
import sys
import joblib
import numpy as np

BASE_DIR = os.path.dirname(os.path.abspath(__file__))
MODEL_PATH = os.path.join(BASE_DIR, "model_kelayakan.joblib")


def main():
    if len(sys.argv) < 6:
        print(json.dumps({"error": "Argumen kurang. Gunakan: python3 predict.py C1 C2 C3 C4 C5"}))
        sys.exit(1)

    try:
        vals = [float(sys.argv[i]) for i in range(1, 6)]
    except ValueError:
        print(json.dumps({"error": "Nilai C1-C5 harus berupa angka 1-3"}))
        sys.exit(1)

    if not os.path.exists(MODEL_PATH):
        print(json.dumps({"error": "File model_kelayakan.joblib belum ada. Jalankan train_ml.py dulu."}))
        sys.exit(1)

    model = joblib.load(MODEL_PATH)
    X_in = np.array([vals], dtype=float)
    pred = str(model.predict(X_in)[0])

    proba_dict = {}
    if hasattr(model, "predict_proba"):
        probs = model.predict_proba(X_in)[0]
        for cls_name, p in zip(model.classes_, probs):
            proba_dict[str(cls_name)] = round(float(p) * 100, 2)

    print(json.dumps({
        "prediksi": pred,
        "probabilitas": proba_dict,
    }))


if __name__ == "__main__":
    main()