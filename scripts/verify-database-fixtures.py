#!/usr/bin/env python3
from __future__ import annotations

import glob
import re
from pathlib import Path

ROOT = Path(__file__).resolve().parents[1]

migration_tables: set[str] = set()
required_columns: dict[str, list[str]] = {}

for migration in sorted((ROOT / 'database/migrations').glob('*.php')):
    text = migration.read_text(encoding='utf-8')
    for match in re.finditer(
        r"Schema::create\('([^']+)'\s*,\s*function \(Blueprint \$table\)(?:: void)? \{(.*?)\n\s*\}\);",
        text,
        re.S,
    ):
        table, body = match.groups()
        migration_tables.add(table)
        columns: list[str] = []
        for raw in body.splitlines():
            line = raw.strip()
            column = re.search(
                r"\$table->(?:string|uuid|unsignedInteger|unsignedBigInteger|bigInteger|integer|boolean|timestamp|timestampTz|dateTime|date|text|longText|json|jsonb|foreignId)\('([^']+)'[^;]*;",
                line,
            )
            if column and '->nullable()' not in line and '->default(' not in line:
                columns.append(column.group(1))
        required_columns[table] = columns

models: dict[str, tuple[str, str]] = {}
model_paths = list((ROOT / 'app/Models/Labs').glob('*.php')) + list((ROOT / 'app/Models/Fixtures/Levels').rglob('*.php')) + list((ROOT / 'app/Models/Fixtures/Domains').rglob('*.php'))
for model_path in sorted(model_paths):
    text = model_path.read_text(encoding='utf-8')
    table = re.search(r"protected \$table\s*=\s*'([^']+)'", text)
    factory = re.search(r'newFactory\(\).*?\\Database\\Factories\\Levels\\(Level\d+)\\(\w+Factory)', text, re.S)
    lab_factory = re.search(r'use Database\\Factories\\Labs\\(\w+Factory);', text)
    domain_factory = re.search(r'use Database\\Factories\\Domains\\(\w+)\\(\w+Factory);', text)
    if table and factory:
        models[table.group(1)] = (model_path.stem, f'Levels/{factory.group(1)}/{factory.group(2)}')
    elif table and lab_factory:
        models[table.group(1)] = (model_path.stem, f'Labs/{lab_factory.group(1)}')
    elif table and domain_factory:
        models[table.group(1)] = (model_path.stem, f'Domains/{domain_factory.group(1)}/{domain_factory.group(2)}')

ignored_framework_tables = {'jobs', 'job_batches', 'failed_jobs'}
errors: list[str] = []

for table, (model, factory) in models.items():
    if table not in migration_tables:
        errors.append(f'Model {model} trỏ tới table không có migration: {table}')
        continue

    factory_path = ROOT / 'database/factories' / f'{factory}.php'
    if not factory_path.exists():
        errors.append(f'Thiếu factory {factory_path.relative_to(ROOT)}')
        continue

    keys = set(re.findall(r"'([^']+)'\s*=>", factory_path.read_text(encoding='utf-8')))
    missing = [column for column in required_columns.get(table, []) if column not in keys]
    if missing:
        errors.append(f'Factory {factory} thiếu required columns cho {table}: {missing}')

for table in sorted(migration_tables - set(models) - ignored_framework_tables):
    errors.append(f'Table lab chưa có fixture model: {table}')

root_seeder = (ROOT / 'database/seeders/DatabaseSeeder.php').read_text(encoding='utf-8')
for seeder_path in sorted((ROOT / 'database/seeders/Labs').glob('*Seeder.php')):
    if f'{seeder_path.stem}::class' not in root_seeder:
        errors.append(f'Root DatabaseSeeder chưa gọi {seeder_path.stem}')

if 'DomainCaseSeeder::class' not in root_seeder:
    errors.append('Root DatabaseSeeder chưa gọi DomainCaseSeeder')

if 'RoadmapLevelSeeder::class' not in root_seeder:
    errors.append('Root DatabaseSeeder chưa gọi RoadmapLevelSeeder')
roadmap_seeder = (ROOT / 'database/seeders/RoadmapLevelSeeder.php').read_text(encoding='utf-8')
for seeder_path in sorted((ROOT / 'database/seeders/Levels').rglob('*Seeder.php')):
    if f'{seeder_path.stem}::class' not in roadmap_seeder:
        errors.append(f'RoadmapLevelSeeder chưa gọi {seeder_path.stem}')

print(f'Migration tables: {len(migration_tables)}')
print(f'Fixture models: {len(models)}')
print(f'Errors: {len(errors)}')
for error in errors:
    print(f'- {error}')

raise SystemExit(1 if errors else 0)
