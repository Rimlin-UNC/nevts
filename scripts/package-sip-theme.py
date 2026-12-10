#!/usr/bin/env python3
"""Run after: cd wordpress-app/sip-original && npm ci && npm run build."""
import json
import shutil
import zipfile
from pathlib import Path

root = Path(__file__).resolve().parents[1]
build = root / '.cache/sip-build'
theme = root / 'wordpress-theme/yamaster-exact'
manifest = json.loads((build / '.vite/manifest.json').read_text())
assets = theme / 'assets'
# Remove only previously generated app assets, not theme source files.
for old in assets.glob('assets/index-*'):
    old.unlink()
shutil.copytree(build / 'assets', assets / 'assets', dirs_exist_ok=True)
shutil.copyfile(build / '.vite/manifest.json', assets / 'manifest.json')
entry = manifest['index.html']
for name in [entry['file'], *entry.get('css', [])]:
    assert (assets / name).is_file(), name
archive = root / 'yamaster-exact-wordpress-theme.zip'
with zipfile.ZipFile(archive, 'w', zipfile.ZIP_DEFLATED) as z:
    for file in sorted(theme.rglob('*')):
        if file.is_file():
            z.write(file, Path(theme.name) / file.relative_to(theme))
with zipfile.ZipFile(archive) as z:
    assert z.testzip() is None
    print(f'{archive.name}: {len(z.namelist())} files, {archive.stat().st_size:,} bytes; ZIP OK')
