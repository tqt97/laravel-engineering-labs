#!/usr/bin/env python3
from pathlib import Path
import json, subprocess, sys
ROOT=Path(__file__).resolve().parents[1]
entries=json.loads((ROOT/'docs/roadmap/implemented-levels.json').read_text())

def run(*args): return subprocess.run(args,cwd=ROOT,text=True,stdout=subprocess.PIPE,stderr=subprocess.PIPE)
def exists(ref,path): return run('git','cat-file','-e',f'{ref}:{path}').returncode==0
def ancestor(a,b): return run('git','merge-base','--is-ancestor',a,b).returncode==0
errors=[]
for e in entries:
    slug=e['slug']; lv=e['level']; C=e['cls']; ns=f'Level{lv}'
    refs=[f'feat/{slug}/baseline',f'feat/{slug}/invariant-safe',f'feat/{slug}/final']
    for ref in refs:
        if run('git','rev-parse','--verify',ref).returncode: errors.append(f'{slug}: missing {ref}')
    if not ancestor(refs[0],refs[1]) or not ancestor(refs[1],refs[2]): errors.append(f'{slug}: ancestry broken')
    required=[
      'README.md', e['app'],e['config'],e['test'],e['view'],e['css'],e['js'],
      f"docs/levels/level-{lv}/{slug}/README.md",f"docs/levels/level-{lv}/{slug}/implementation-guide.md",
      f"docs/levels/level-{lv}/{slug}/database.md",f"docs/levels/level-{lv}/{slug}/deployment-guide.md",
      f"docs/levels/level-{lv}/{slug}/review-checklist.md",f"docs/levels/level-{lv}/{slug}/CHANGELOG.md",
    ]
    for p in required:
        if not exists(refs[2],p): errors.append(f'{slug}: final missing {p}')
    if e['persistent']:
        candidates=[
          f'app/Models/Fixtures/Levels/{ns}/{C}Fixture.php',
          f'database/factories/Levels/{ns}/{C}Factory.php',
          f'database/seeders/Levels/{ns}/{C}Seeder.php',
        ]
        for p in candidates:
            if not exists(refs[2],p): errors.append(f'{slug}: persistence missing {p}')
        tree=run('git','ls-tree','-r','--name-only',refs[2],'database/migrations').stdout
        needle='lab_'+slug.replace('-','_')
        if needle not in tree: errors.append(f'{slug}: migration missing')
    # phase README must identify phase
    for phase,ref in zip(['baseline','invariant-safe','final'],refs):
        content=run('git','show',f'{ref}:README.md').stdout
        if phase not in content or slug not in content: errors.append(f'{slug}: README does not identify {phase}')

print(f'Level curricula: {len(entries)}')
print(f'Feature branches checked: {len(entries)*3}')
print(f'Persistent curricula: {sum(1 for e in entries if e["persistent"])}')
print(f'Stateless/policy curricula: {sum(1 for e in entries if not e["persistent"])}')
if errors:
    print(f'Errors: {len(errors)}')
    for e in errors[:100]: print('-',e)
    sys.exit(1)
print('PASS: Level 1-4 curriculum contract')
