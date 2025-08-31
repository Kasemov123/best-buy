<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ResetAndSeedUsers extends Command
{
    protected $signature = 'db:reset-and-seed-users';
    protected $description = 'Delete all data and seed only users';

    public function handle()
    {
        if (!$this->confirm('This will delete ALL data in the database. Are you sure you want to continue?')) {
            $this->info('Operation cancelled.');
            return;
        }

        $this->info('Disabling foreign key checks...');
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        $this->info('Truncating all tables...');
        $tables = DB::select('SHOW TABLES');
        $tableColumn = 'Tables_in_' . env('DB_DATABASE');

        foreach ($tables as $table) {
            $tableName = $table->$tableColumn;
            if ($tableName !== 'migrations') {
                $this->info("Truncating table: {$tableName}");
                DB::table($tableName)->truncate();
            }
        }

        $this->info('Re-enabling foreign key checks...');
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $this->info('Seeding users...');
        $this->call('db:seed', ['--class' => 'UserSeeder']);

        $this->info('Database reset and users seeded successfully!');
    }
}