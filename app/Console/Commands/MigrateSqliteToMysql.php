<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use PDO;

class MigrateSqliteToMysql extends Command
{
    protected $signature = 'app:migrate-sqlite-to-mysql {--sqlite= : Path to sqlite database}';
    protected $description = 'Migrate data from SQLite database to MySQL';

    public function handle(): int
    {
        $sqlitePath = $this->option('sqlite') ?: database_path('database.sqlite');

        if (!file_exists($sqlitePath)) {
            $this->error("SQLite database file not found at: {$sqlitePath}");
            return 1;
        }

        $this->info("Connecting to SQLite at: {$sqlitePath}");
        $sqlite = new PDO("sqlite:{$sqlitePath}");
        $sqlite->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $sqlite->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

        $tables = ['invoices', 'invoice_items', 'users'];

        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        foreach ($tables as $table) {
            $this->info("Migrating table: {$table}...");

            $stmt = $sqlite->query("SELECT * FROM {$table}");
            $rows = $stmt->fetchAll();

            $count = count($rows);
            $this->line("Found {$count} rows in SQLite for table: {$table}");

            if ($count > 0) {
                DB::table($table)->truncate();

                foreach ($rows as $row) {
                    DB::table($table)->insert($row);
                }

                $this->info("Successfully inserted {$count} rows into MySQL table: {$table}");
            }
        }

        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $this->info("All data successfully migrated from SQLite to MySQL!");

        return 0;
    }
}
