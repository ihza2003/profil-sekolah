from bs4 import BeautifulSoup
import os

# Lokasi file index.html hasil PhpMetrics
report_path = os.path.join("report", "index.html")

# Baca file HTML
with open(report_path, "r", encoding="utf-8") as file:
    html = file.read()

soup = BeautifulSoup(html, "html.parser")

# Cari semua elemen <span> dengan atribut title="Maintainability Index"
mi_values = []

for tag in soup.find_all("span", attrs={"title": "Maintainability Index"}):
    try:
        mi = float(tag.text.strip())
        mi_values.append(mi)
    except ValueError:
        pass

if mi_values:
    avg_mi = sum(mi_values) / len(mi_values)
    print(f"Jumlah file dianalisis: {len(mi_values)}")
    print(f"Rata-rata Maintainability Index (MI): {avg_mi:.2f}")
else:
    print("Tidak ditemukan nilai MI di laporan PhpMetrics.")
