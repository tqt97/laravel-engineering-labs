#!/usr/bin/env python3
from __future__ import annotations

import collections
import re
import subprocess
from pathlib import Path

ROOT = Path(__file__).resolve().parents[1]


def run(*args: str, check: bool = True) -> subprocess.CompletedProcess[str]:
    result = subprocess.run(
        ['git', '-C', str(ROOT), *args],
        text=True,
        stdout=subprocess.PIPE,
        stderr=subprocess.DEVNULL,
    )
    if check and result.returncode:
        raise RuntimeError('git command failed: ' + ' '.join(args))
    return result


def show(branch: str, path: str) -> str:
    result = run('show', f'{branch}:{path}', check=False)
    return result.stdout if result.returncode == 0 else ''


branches = run('branch', '--format=%(refname:short)').stdout.splitlines()
feature_branches = [branch for branch in branches if branch.startswith('feat/')]
errors: list[str] = []
stats = collections.Counter()

for branch in feature_branches:
    feature = branch.split('/')[1]
    normalized = feature.replace('-', '_')
    env_prefix = 'LAB_' + re.sub(r'[^A-Z0-9]+', '_', feature.upper())
    paths = set(run('ls-tree', '-r', '--name-only', branch).stdout.splitlines())
    intermediate = any(path.startswith(f'docs/intermediate/{feature}/') for path in paths)
    docs = f'docs/intermediate/{feature}' if intermediate else f'docs/{feature}'

    required = [
        'README.md',
        '.env.example',
        'composer.json',
        'package.json',
        'vite.config.js',
        'routes/web.php',
        f'resources/css/features/{feature}.css',
        f'resources/js/features/{feature}.js',
        f'{docs}/README.md',
        f'{docs}/implementation-guide.md',
        f'{docs}/database.md',
        f'{docs}/deployment-guide.md',
        f'{docs}/review-checklist.md',
        f'{docs}/CHANGELOG.md',
    ]

    missing = [path for path in required if path not in paths]
    if missing:
        errors.append(f'{branch}: thiếu {missing}')

    env_text = show(branch, '.env.example')
    if f'{env_prefix}_ENABLED=' not in env_text:
        errors.append(f'{branch}: thiếu ENV prefix {env_prefix}')

    vite = show(branch, 'vite.config.js')
    if f'resources/css/features/{feature}.css' not in vite:
        errors.append(f'{branch}: Vite thiếu feature CSS entry')
    if f'resources/js/features/{feature}.js' not in vite:
        errors.append(f'{branch}: Vite thiếu feature JS entry')

    root_readme = show(branch, 'README.md')
    if branch not in root_readme:
        errors.append(f'{branch}: README không ghi branch hiện tại')

    migrations = [
        path for path in paths
        if path.startswith('database/migrations/') and path.endswith('.php')
    ]
    owned_migrations = [path for path in migrations if normalized in path.lower()]
    database_doc = show(branch, f'{docs}/database.md')

    if owned_migrations:
        stats['feature_owned_db'] += 1
        has_factory = any(
            path.startswith('database/factories/') and path.endswith('Factory.php')
            for path in paths
        )
        has_seeder = any(
            path.startswith('database/seeders/') and path.endswith('Seeder.php')
            and not path.endswith('DatabaseSeeder.php')
            for path in paths
        )
        if not has_factory:
            errors.append(f'{branch}: có feature migration nhưng thiếu Factory')
        if not has_seeder:
            errors.append(f'{branch}: có feature migration nhưng thiếu feature Seeder')
    else:
        stats['no_feature_owned_db'] += 1
        if 'có relational state.' in database_doc[:500]:
            errors.append(f'{branch}: database.md nhận nhầm shared DB thành feature-owned DB')

    stats['branches'] += 1

# Verify every feature group remains ancestry-connected after hardening commits.
groups: dict[str, list[str]] = collections.defaultdict(list)
for branch in feature_branches:
    groups[branch.split('/')[1]].append(branch)

for feature, group in groups.items():
    scored = sorted(
        (int(run('rev-list', '--count', branch).stdout.strip()), branch)
        for branch in group
    )
    for (_, previous), (_, current) in zip(scored, scored[1:]):
        if run('merge-base', '--is-ancestor', previous, current, check=False).returncode != 0:
            errors.append(f'{feature}: ancestry vỡ {previous} -> {current}')

print(f"Feature branches: {stats['branches']}")
print(f"Feature-owned DB snapshots: {stats['feature_owned_db']}")
print(f"No feature-owned DB snapshots: {stats['no_feature_owned_db']}")
print(f'Errors: {len(errors)}')
for error in errors:
    print('- ' + error)

raise SystemExit(1 if errors else 0)
