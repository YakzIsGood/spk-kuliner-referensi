import json
import os
import joblib
import numpy as np
import pandas as pd
import matplotlib
matplotlib.use("Agg")
import matplotlib.pyplot as plt
from sklearn.model_selection import train_test_split
from sklearn.neural_network import MLPClassifier
from sklearn.tree import DecisionTreeClassifier
from sklearn.metrics import (
    accuracy_score,
    precision_score,
    recall_score,
    f1_score,
    confusion_matrix,
    ConfusionMatrixDisplay,
)

BASE_DIR = os.path.dirname(os.path.abspath(__file__))
CSV_PATH = os.path.join(BASE_DIR, "Data SI FInal - Sheet1.csv")
MODEL_PATH = os.path.join(BASE_DIR, "model_kelayakan.joblib")
META_PATH = os.path.join(BASE_DIR, "model_metadata.json")
CM_PATH = os.path.join(BASE_DIR, "confusion_matrix.png")
LABELS = ["Layak", "Pertimbangkan", "Hindari"]


def load_data():
    """Membaca dataset dari MySQL db_spk_kuliner (jika driver tersedia) atau CSV final."""
    try:
        import pymysql
        conn = pymysql.connect(
            host="127.0.0.1",
            user="root",
            password="",
            database="db_spk_kuliner",
            charset="utf8mb4",
        )
        query = """
            SELECT
                l.kode,
                l.nama_lokasi,
                l.area,
                l.vonis_narasumber,
                MAX(CASE WHEN k.kode = 'C1' THEN p.nilai END) AS C1,
                MAX(CASE WHEN k.kode = 'C2' THEN p.nilai END) AS C2,
                MAX(CASE WHEN k.kode = 'C3' THEN p.nilai END) AS C3,
                MAX(CASE WHEN k.kode = 'C4' THEN p.nilai END) AS C4,
                MAX(CASE WHEN k.kode = 'C5' THEN p.nilai END) AS C5,
                h.vektor_s,
                h.vektor_v,
                h.label_wp
            FROM lokasi l
            JOIN penilaian_lokasi p ON l.id = p.lokasi_id
            JOIN kriteria k ON p.kriteria_id = k.id
            JOIN hasil_wp h ON l.id = h.lokasi_id
            GROUP BY l.id
            ORDER BY l.id ASC
        """
        df = pd.read_sql(query, conn)
        conn.close()
        print("[INFO] Data berhasil dimuat langsung dari MySQL (db_spk_kuliner).")
        return df
    except Exception:
        df = pd.read_csv(CSV_PATH).fillna("")
        df.columns = [
            "kode", "sumber_data", "penginput", "area", "nama_lokasi",
            "C1", "C2", "C3", "C4", "C5", "vonis_narasumber"
        ]
        w = np.array([0.20, 0.10, 0.10, 0.20, 0.40])
        signs = np.array([1.0, 1.0, -1.0, -1.0, 1.0])
        X_num = df[["C1", "C2", "C3", "C4", "C5"]].values.astype(float)
        s_vals = np.prod(X_num ** (w * signs), axis=1)
        s_min, s_max = 3.0 ** (-0.30), 3.0 ** (0.70)
        b_bawah = s_min + 0.333 * (s_max - s_min)
        b_atas = s_min + 0.650 * (s_max - s_min)
        df["vektor_s"] = s_vals
        df["vektor_v"] = s_vals / s_vals.sum()
        df["label_wp"] = [
            "Layak" if s >= b_atas else ("Pertimbangkan" if s >= b_bawah else "Hindari")
            for s in s_vals
        ]
        print("[INFO] Data dimuat dari file CSV final (60 lokasi).")
        return df


def main():
    df = load_data()
    fitur = ["C1", "C2", "C3", "C4", "C5"]
    X = df[fitur].values.astype(float)
    y = df["label_wp"].values

    # Random state sesuai 3 digit terakhir NIM (240605110077 -> 77)
    rs = 77
    splits = [("70:30", 0.30), ("80:20", 0.20)]

    kandidat_model = {
        "MLP (Backpropagation)": lambda: MLPClassifier(
            hidden_layer_sizes=(16, 8),
            activation="relu",
            solver="adam",
            max_iter=1500,
            random_state=rs,
        ),
        "Decision Tree": lambda: DecisionTreeClassifier(
            criterion="entropy",
            max_depth=4,
            random_state=rs,
        ),
    }

    hasil_uji = []
    best_model = None
    best_key = (-1.0, -1.0)
    best_info = {}
    best_cm = None

    for nama_split, test_size in splits:
        X_train, X_test, y_train, y_test = train_test_split(
            X, y, test_size=test_size, random_state=rs, stratify=y
        )
        for nama_algo, buat_model in kandidat_model.items():
            clf = buat_model()
            clf.fit(X_train, y_train)
            y_pred = clf.predict(X_test)

            acc = accuracy_score(y_test, y_pred)
            prec = precision_score(y_test, y_pred, average="weighted", zero_division=0)
            rec = recall_score(y_test, y_pred, average="weighted", zero_division=0)
            f1 = f1_score(y_test, y_pred, average="weighted", zero_division=0)
            cm = confusion_matrix(y_test, y_pred, labels=LABELS)

            info = {
                "algoritma": nama_algo,
                "split": nama_split,
                "random_state": rs,
                "train_size": int(len(X_train)),
                "test_size": int(len(X_test)),
                "accuracy": round(float(acc), 4),
                "precision": round(float(prec), 4),
                "recall": round(float(rec), 4),
                "f1_score": round(float(f1), 4),
                "confusion_matrix": cm.tolist(),
            }
            hasil_uji.append(info)

            if (f1, acc) > best_key:
                best_key = (f1, acc)
                best_model = clf
                best_info = info
                best_cm = cm

    # Validasi kecocokan terhadap 10 sampel wawancara Mas Fajri (L01-L10)
    df_10 = df[df["vonis_narasumber"].notna() & (df["vonis_narasumber"] != "")].copy()
    pred_10 = best_model.predict(df_10[fitur].values.astype(float))
    cocok_narasumber = int((pred_10 == df_10["vonis_narasumber"]).sum())

    # Simpan model & metadata untuk dipakai Web PHP
    joblib.dump(best_model, MODEL_PATH)

    metadata = {
        "best_model": best_info,
        "all_experiments": hasil_uji,
        "validasi_narasumber": {
            "total": int(len(df_10)),
            "cocok": cocok_narasumber,
            "akurasi_narasumber": round(cocok_narasumber / len(df_10), 4),
        },
        "classes": list(best_model.classes_),
    }
    with open(META_PATH, "w", encoding="utf-8") as f:
        json.dump(metadata, f, indent=2)

    # Simpan gambar Confusion Matrix untuk laporan
    fig, ax = plt.subplots(figsize=(5.5, 4.5))
    disp = ConfusionMatrixDisplay(confusion_matrix=best_cm, display_labels=LABELS)
    disp.plot(ax=ax, cmap="Blues", colorbar=False)
    ax.set_title(f"Confusion Matrix - {best_info['algoritma']} ({best_info['split']})")
    plt.tight_layout()
    plt.savefig(CM_PATH, dpi=150)
    plt.close()

    print("\n=== HASIL PERBANDINGAN MODEL ML ===")
    print(pd.DataFrame(hasil_uji).drop(columns=["confusion_matrix"]).to_string(index=False))
    print(f"\nModel Terbaik: {best_info['algoritma']} ({best_info['split']}) -> Akurasi {best_info['accuracy']*100:.2f}%")
    print(f"Validasi vs Mas Fajri (L01-L10): {cocok_narasumber}/10 cocok")
    print("File tersimpan: model_kelayakan.joblib, model_metadata.json, confusion_matrix.png")


if __name__ == "__main__":
    main()