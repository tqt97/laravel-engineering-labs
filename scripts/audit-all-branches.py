#!/usr/bin/env python3
from __future__ import annotations

import json
import os
import re
import subprocess
from pathlib import Path

ROOT = Path(__file__).resolve().parents[1]


def git(*args: str, binary: bool = False):
    result = subprocess.check_output(['git', '-C', str(ROOT), *args])
    return result if binary else result.decode('utf-8', 'replace')


def main() -> int:
    branches = git('branch', '--format=%(refname:short)').splitlines()
    main_readme = git('show', 'main:README.md', binary=True)
    rows: list[dict[str, object]] = []

    for branch in branches:
        files = git('ls-tree', '-r', '--name-only', branch).splitlines()
        file_set = set(files)
        is_feature = branch.startswith('feat/')
        feature = branch.split('/')[1] if is_feature else 'main'

        readme = b''
        if 'README.md' in file_set:
            readme = git('show', f'{branch}:README.md', binary=True)

        def has_prefix(prefix: str) -> bool:
            return any(path.startswith(prefix) for path in files)

        def has_feature_doc(filename: str) -> bool:
            return (
                f'docs/{feature}/{filename}' in file_set
                or f'docs/intermediate/{feature}/{filename}' in file_set
            )

        rows.append({
            'branch': branch,
            'feature': feature,
            'is_feature': is_feature,
            'readme': 'README.md' in file_set,
            'readme_same_as_main': bool(is_feature and readme == main_readme),
            'readme_mentions_feature': bool(not is_feature or feature in readme.decode('utf-8', 'ignore').lower()),
            'env': '.env.example' in file_set,
            'composer': 'composer.json' in file_set,
            'package': 'package.json' in file_set,
            'vite': 'vite.config.js' in file_set,
            'web_route': 'routes/web.php' in file_set,
            'feature_config': any(path.startswith('config/') and feature in os.path.basename(path) for path in files),
            'views': has_prefix('resources/views/'),
            'css': has_prefix('resources/css/'),
            'js': has_prefix('resources/js/'),
            'tests': has_prefix('tests/'),
            'migrations': has_prefix('database/migrations/'),
            'factories': has_prefix('database/factories/'),
            'seeders': has_prefix('database/seeders/'),
            'feature_docs': any(
                path.startswith(f'docs/{feature}/') or path.startswith(f'docs/intermediate/{feature}/')
                for path in files
            ),
            'implementation_guide': has_feature_doc('implementation-guide.md'),
            'database_guide': has_feature_doc('database.md'),
            'feature_changelog': has_feature_doc('CHANGELOG.md') or f'docs/changelog/{feature}.md' in file_set,
        })

    output = ROOT / 'storage' / 'app' / 'branch-audit.json'
    output.parent.mkdir(parents=True, exist_ok=True)
    output.write_text(json.dumps(rows, ensure_ascii=False, indent=2), encoding='utf-8')

    feature_rows = [row for row in rows if row['is_feature']]
    checks = [
        'readme', 'env', 'composer', 'package', 'vite', 'web_route', 'feature_config',
        'views', 'css', 'js', 'tests', 'migrations', 'factories', 'seeders', 'feature_docs',
        'implementation_guide', 'database_guide', 'feature_changelog',
    ]

    print(f'Branches: {len(rows)}; feature branches: {len(feature_rows)}')
    for key in checks:
        count = sum(bool(row[key]) for row in feature_rows)
        print(f'{key}: {count}/{len(feature_rows)}')
    print('README giống main:', sum(bool(row['readme_same_as_main']) for row in feature_rows))
    print('JSON:', output)
    return 0


if __name__ == '__main__':
    raise SystemExit(main())
