<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Activity;
use App\Models\Income;
use App\Models\Expense;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat user admin
        User::create([
            'name' => 'Ketua RW 04',
            'email' => 'ketuarw@rw04.com',
            'password' => Hash::make('1234lima'),
        
        ])
        // // 2. Buat 5 kegiatan
        // $activities = Activity::factory(5)->create();

        // // 3. Buat 10 pemasukan
        // Income::factory(10)->create();

        // // 4. Buat pengeluaran untuk setiap kegiatan (2-4 pengeluaran per kegiatan)
        // foreach ($activities as $activity) {
        //     Expense::factory(rand(2, 4))->create([
        //         'activity_id' => $activity->id,
        //         'date' => $activity->date, // Tanggal pengeluaran = tanggal kegiatan
        //     ]);
        ;}
    }
