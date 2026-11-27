import sys
import pandas as pd

if len(sys.argv) < 2:
    print("Uso: python3 analisa_periodo.py <arquivo_csv>")
    sys.exit(1)

csv_file = sys.argv[1]

try:
    df = pd.read_csv(csv_file)

    df.columns = [
        "conta",
        "gorjeta",
        "genero",
        "fumante",
        "dia_da_semana",
        "periodo",
        "quantos_na_mesa"
    ]

    df["conta"] = df["conta"].astype(str).str.strip().str.replace(',', '.', regex=False)
    df["conta"] = pd.to_numeric(df["conta"], errors='coerce')

    print("=== VALOR MÉDIO DA CONTA POR PERÍODO (ALMOÇO / JANTAR) ===")
    media_conta_periodo = df.groupby("periodo")["conta"].mean().round(2)

    print(media_conta_periodo)

except Exception as e:
    print(f"Erro ao processar o arquivo: {e}")
