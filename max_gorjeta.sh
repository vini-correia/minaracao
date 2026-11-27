#!/bin/bash
cut -d',' -f2 gorjeta.csv | tail -n +2 | sort -nr | head -n 1
