<?php

namespace Database\Seeders;

use App\Models\Subject;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class SubjectsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $subjects = ['ITDS101', 'ITDS102', 'ITDS103', 'ITDS104', 'ITDS105', 'ITDS106', 'ITDS107'];

        foreach ($subjects as $code) {
            Subject::firstOrCreate(['code' => $code]);
        }
    }
}
