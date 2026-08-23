#!/usr/bin/env python3
import json, subprocess, sys
from pathlib import Path
root=Path(__file__).resolve().parents[1]
cases=json.loads((root/'docs/domains/cases.json').read_text())
def git(*a): return subprocess.run(['git',*a],cwd=root,text=True,stdout=subprocess.PIPE,stderr=subprocess.DEVNULL).stdout.strip()
def exists(ref,path): return subprocess.run(['git','cat-file','-e',f'{ref}:{path}'],cwd=root,stdout=subprocess.DEVNULL,stderr=subprocess.DEVNULL).returncode==0
errors=[]
for c in cases:
 d,s=c['domain'],c['slug']; refs=[f'feat/domain-{d}/{s}/{p}' for p in ('baseline','invariant-safe','final')]
 for r in refs:
  if not git('rev-parse','--verify',r): errors.append(f'missing ref {r}')
 for a,b in zip(refs,refs[1:]):
  if subprocess.run(['git','merge-base','--is-ancestor',a,b],cwd=root).returncode: errors.append(f'broken ancestry {a} -> {b}')
 final=refs[-1]
 required=[f'app/Labs/Domains/{d.title().replace("-","")}/{""}', f'config/lab-{s}.php',f'resources/views/labs/intermediate/features/{s}.blade.php',f'resources/css/features/{s}.css',f'resources/js/features/{s}.js',f'docs/domains/{d}/{s}/README.md',f'docs/domains/{d}/{s}/implementation-guide.md',f'docs/domains/{d}/{s}/database.md',f'docs/domains/{d}/{s}/deployment-guide.md',f'docs/domains/{d}/{s}/review-checklist.md']
 # directory check separately by tree listing
 listing=git('ls-tree','-r','--name-only',final)
 for p in required[1:]:
  if p not in listing: errors.append(f'{final}: missing {p}')
 if c['persistent']:
  if f'database/seeders/Domains/' not in listing or f'database/factories/Domains/' not in listing: errors.append(f'{final}: missing fixture layer')
print(f'Domain curricula: {len(cases)}; branches: {len(cases)*3}; errors: {len(errors)}')
for e in errors[:50]: print('ERROR',e)
sys.exit(1 if errors else 0)
