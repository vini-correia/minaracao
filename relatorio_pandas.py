import sys
import pandas as pd

if len(sys.argv) < 2:
    print("Uso: python3 relatorio_pandas.py <arquivo_csv>")
    sys.exit(1)

csv_file = sys.argv[1]

data = pd.read_csv(csv_file, dtype=str)


for col in data.columns:
    data[col] = data[col].str.strip().str.replace(',', '.', regex=False)
    data[col] = pd.to_numeric(data[col], errors='ignore')

num_data = data.select_dtypes(include=["number"])
print("=== Matriz de Correlação Estatística ===")
print(num_data.corr())
print()

coluna_alvo = "lucro" if "lucro" in data.columns else "gorjeta"

if coluna_alvo in data.columns:
    print(f"=== Top 5 maiores valores de {coluna_alvo} ===")
    print(data.sort_values(by=coluna_alvo, ascending=False).head(5))
