"""Gera ZIP revisável sem credenciais ou dados pessoais. Python 3, sem dependências."""
import argparse
import json
import re
from pathlib import Path
from urllib.parse import urlparse
from zipfile import ZipFile, ZIP_DEFLATED

ROOT = Path(__file__).resolve().parents[1]
LIMIT = 20_000_000  # Mais conservador que 20 MiB.
parser = argparse.ArgumentParser(description=__doc__)
parser.add_argument('--final', action='store_true', help='Exige URLs HTTPS reais e remove o sufixo revisao.')
args = parser.parse_args()
readme = (ROOT / 'README.md').read_text(encoding='utf-8')
if args.final and ('PENDENTE_' in readme):
    parser.error('Preencha os endereços públicos no README antes de gerar a entrega final.')
if args.final:
    for label in ['Aplicação hospedada', 'Repositório público no GitHub ou GitLab']:
        row = re.search(r'^\| ' + re.escape(label) + r' \| (.+) \|$', readme, re.M)
        link = re.search(r'\]\((https://[^\s)]+)\)', row.group(1)) if row else None
        url = urlparse(link.group(1)) if link else None
        if not url or not url.hostname or url.hostname in ['localhost', '127.0.0.1', '::1']:
            parser.error('Insira um link Markdown HTTPS público na linha: ' + label)
folders = ['app', 'frontend', 'public', 'scripts', 'sql', 'tests', 'docs']
files = [ROOT / name for name in ['README.md', 'banco.sql', 'config.example.ini', 'package.json', 'package-lock.json', '.gitignore']]
for folder in folders:
    files.extend(p for p in (ROOT / folder).rglob('*') if p.is_file() and '__pycache__' not in p.parts and p.suffix not in ['.pyc', '.zip'])
out = ROOT / 'output' / 'entrega'
out.mkdir(parents=True, exist_ok=True)
zip_path = out / ('arquivo-lovecraft.zip' if args.final else 'arquivo-lovecraft-revisao.zip')
with ZipFile(zip_path, 'w', ZIP_DEFLATED, compresslevel=9) as archive:
    for path in sorted(files):
        archive.write(path, path.relative_to(ROOT).as_posix())
with ZipFile(zip_path) as archive:
    assert archive.testzip() is None, 'ZIP corrompido'
    names = set(archive.namelist())
    assert {'README.md', 'banco.sql', 'public/js/listas.bundle.js'} <= names
    assert not any(name == 'config.ini' or name.startswith(('var/', 'output/', 'node_modules/', '.git/')) for name in names)
size = zip_path.stat().st_size
report = {'arquivo': zip_path.name, 'bytes': size, 'MB': round(size / 1_000_000, 2), 'limite_bytes': LIMIT, 'arquivos': len(files), 'dentro_do_limite': size < LIMIT, 'final': args.final}
(out / 'manifesto.json').write_text(json.dumps(report, ensure_ascii=False, indent=2), encoding='utf-8')
print(json.dumps(report, ensure_ascii=False, indent=2))
if size >= LIMIT:
    zip_path.unlink()
    raise SystemExit('Pacote acima de 20 MB: arquivo removido. Otimize a mídia e gere novamente.')
