<?php

namespace Database\Seeders;

use App\Models\DatabaseTemplate;
use App\Models\TemplateTable;
use Illuminate\Database\Seeder;

class DatabaseTemplateSeeder extends Seeder
{
    public function run(): void
    {
        // Membuat template database
        $databaseTemplate = DatabaseTemplate::firstOrCreate(
            ['name' => 'Database Perpustakaan'],
            [
                'description' => 'Database pembelajaran SQLearn dengan tabel buku dan pengunjung.'
            ]
        );

        // Membuat tabel buku dan pengunjung
        $tables = ['buku', 'pengunjung'];

        foreach ($tables as $tableName) {
            TemplateTable::firstOrCreate([
                'database_template_id' => $databaseTemplate->id,
                'table_name' => $tableName,
            ]);
        }
    }
}