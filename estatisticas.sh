#!/bin/bash
arquivo="gorjeta.csv"

soma=0
contador=0

while IFS=',' read -r col1 gorjeta resto; do
    gorjeta=$(echo "$gorjeta" | tr -d '"' | tr -d '\r' | tr -d ' ')

    if [[ $gorjeta =~ ^[0-9]+(\.[0-9]+)?$ ]]; then
        soma=$(echo "$soma + $gorjeta" | bc)
        contador=$((contador + 1))
    fi
done < "$arquivo"

if [ "$contador" -eq 0 ]; then
    echo "0|0|0"
    exit 0
fi

media=$(echo "scale=2; $soma / $contador" | bc)

soma_diferencas_quadradas=0
contador=0

while IFS=',' read -r col1 gorjeta resto; do
    gorjeta=$(echo "$gorjeta" | tr -d '"' | tr -d '\r' | tr -d ' ')

    if [[ $gorjeta =~ ^[0-9]+(\.[0-9]+)?$ ]]; then
        diferenca=$(echo "$gorjeta - $media" | bc)
        diferenca_quadrada=$(echo "$diferenca * $diferenca" | bc)
        soma_diferencas_quadradas=$(echo "$soma_diferencas_quadradas + $diferenca_quadrada" | bc)
        contador=$((contador + 1))
    fi
done < "$arquivo"

desvio_padrao=$(echo "scale=2; sqrt($soma_diferencas_quadradas / $contador)" | bc)

echo "$soma|$media|$desvio_padrao"
