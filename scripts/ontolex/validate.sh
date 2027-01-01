#!/usr/bin/env bash
# Validate an OntoLex export with independent tools (no PHP RDF library in the app).
# Usage: scripts/ontolex/validate.sh exports/sten.ttl [--owl]
#   1. parse with rapper (raptor2-utils) and count triples
#   2. SHACL with pyshacl against resources/ontolex/sten-ontolex.shacl.ttl
#   3. --owl: also write exports/sten.owl (RDF/XML) for Protégé
set -euo pipefail

FILE="${1:?usage: validate.sh <file.ttl|file.nt> [--owl]}"
ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/../.." && pwd)"
SHAPES="${ROOT}/resources/ontolex/sten-ontolex.shacl.ttl"
case "${FILE}" in *.nt) FORMAT=ntriples ;; *) FORMAT=turtle ;; esac

command -v rapper >/dev/null || { echo "rapper missing: apt-get install raptor2-utils" >&2; exit 2; }
echo "[ontolex] parsing ${FILE}"
rapper -q -i "${FORMAT}" -c "${FILE}"

if command -v pyshacl >/dev/null; then
    echo "[ontolex] SHACL"
    pyshacl -s "${SHAPES}" -f human -df "${FORMAT/ntriples/nt}" "${FILE}"
else
    echo "[ontolex] pyshacl missing (pip install pyshacl): SHACL skipped" >&2
fi

if [[ "${2:-}" == "--owl" ]]; then
    OUT="${FILE%.*}.owl"
    rapper -q -i "${FORMAT}" -o rdfxml-abbrev "${FILE}" > "${OUT}"
    echo "[ontolex] wrote ${OUT}"
fi
