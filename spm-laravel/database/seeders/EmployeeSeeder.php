<?php

namespace Database\Seeders;

use App\Models\Employee;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EmployeeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Employee::create([
            'name' => 'Siantha Kabak',
            'phone' => '+6281234567890',
            'position' => 'Dinas Pendidikan',
            'spm_due_date' => now()->addDays(1)->toDateString(), // Besok
            'reminder_sent' => false,
        ]);

        Employee::create([
            'name' => 'Dominic Wanimbo',
            'phone' => '+6281234567891',
            'position' => 'Dinas Kesehatan',
            'spm_due_date' => now()->toDateString(), // Hari ini
            'reminder_sent' => false,
        ]);

        Employee::create([
            'name' => 'Maria Mofu',
            'phone' => '+6281234567892',
            'position' => 'Dinas Sosial',
            'spm_due_date' => now()->addDays(2)->toDateString(), // Lusa
            'reminder_sent' => false,
        ]);

        Employee::create([
            'name' => 'Yohanis Tabuni',
            'phone' => '+6281234567893',
            'position' => 'Dinas PU',
            'spm_due_date' => now()->addDays(3)->toDateString(),
            'reminder_sent' => false,
        ]);
    }
}
