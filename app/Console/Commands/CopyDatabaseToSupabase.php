<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class CopyDatabaseToSupabase extends Command
{
    protected $signature = 'db:copy-to-supabase';

    protected $description = 'Copy products, site settings, and users to an empty Supabase database';

    public function handle(): int
    {
        $source = DB::connection();
        $tables = ['products', 'site_settings', 'users'];

        if ($source->getName() === 'pgsql' || $source->getDriverName() === 'pgsql') {
            $this->error('Set DB_CONNECTION to the current local database before copying.');

            return self::FAILURE;
        }

        if (empty(config('database.connections.pgsql.url'))) {
            $this->error('Set SUPABASE_DATABASE_URL in .env before copying.');

            return self::FAILURE;
        }

        if (! in_array($source->getDriverName(), ['mysql', 'sqlite'], true)) {
            $this->error('The source database must be MySQL or SQLite.');

            return self::FAILURE;
        }

        $target = DB::connection('pgsql');

        if ($target->getDriverName() !== 'pgsql') {
            $this->error('The target connection must use PostgreSQL.');

            return self::FAILURE;
        }

        $target->getPdo();

        foreach ($tables as $table) {
            if (! $source->getSchemaBuilder()->hasTable($table)) {
                $this->error("Source table [{$table}] does not exist.");

                return self::FAILURE;
            }

            if (! $target->getSchemaBuilder()->hasTable($table)) {
                $this->error("Target table [{$table}] is missing. Run migrations with --database=pgsql first.");

                return self::FAILURE;
            }

            if ($target->table($table)->exists()) {
                $this->error("Target table [{$table}] is not empty. No data was copied.");

                return self::FAILURE;
            }
        }

        $counts = [];

        $target->transaction(function () use ($source, $target, $tables, &$counts): void {
            foreach ($tables as $table) {
                $rows = $source->table($table)->orderBy('id')->get();
                $counts[$table] = $rows->count();

                foreach ($rows->chunk(100) as $chunk) {
                    $target->table($table)->insert(
                        $chunk->map(fn (object $row): array => (array) $row)->all()
                    );
                }

                $target->statement(
                    "SELECT setval(pg_get_serial_sequence('{$table}', 'id'), " .
                    "COALESCE(MAX(id), 1), MAX(id) IS NOT NULL) FROM \"{$table}\""
                );
            }
        });

        foreach ($counts as $table => $count) {
            $this->line("{$table}: {$count} rows copied");
        }

        $this->info('Database copy completed. The source database was not changed.');

        return self::SUCCESS;
    }
}
