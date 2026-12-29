<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class DumpJsonSchema extends Command
{
    protected $signature = 'db:dump-json';

    protected $description = 'Generate a JSON representation of the current database schema.';

    public function handle(): int
    {
        // Todo: test + service + schedule or run automatic after X action
        $tables = DB::select('SHOW TABLES');
        $tableKey = 'Tables_in_' . DB::getDatabaseName();

        $schema = [];

        foreach ($tables as $table) {
            $tableName = $table->$tableKey;

            $columns = DB::select("SHOW COLUMNS FROM `$tableName`");

            $schema[$tableName] = collect($columns)->map(function ($column) {
                return [
                    'field' => $column->Field,
                    'type' => $column->Type,
                    'nullable' => $column->Null === 'YES',
                    'default' => $column->Default,
                    'key' => $column->Key,
                    'extra' => $column->Extra,
                ];
            })->toArray();
        }

        File::put(database_path('schema.json'), json_encode($schema, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));

        $this->info('✅ schema.json exported to database/schema.json');

        return self::SUCCESS;
    }
}
