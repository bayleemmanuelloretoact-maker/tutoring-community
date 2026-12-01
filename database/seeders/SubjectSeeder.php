<?php

namespace Database\Seeders;

use App\Models\Subject;
use Illuminate\Database\Seeder;

class SubjectSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['WEBTEC1', 'MOBAPPD', 'INFMGMT', 'DATASTR', 'PFIT300', 'OBJPROG', 'HUMCOMP', 'SOCPROF'] as $name) {
            Subject::firstOrCreate(['name' => $name]);
        }
    }
}
