<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Ramsey\Uuid\Type\Decimal;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
      //

        DB::table('products')->insert([
            [
                'created_at' => now(), 'updated_at' => now(),
                'name' => 'Лопата садовая',
                'price' => 100
            ],
            [
                'created_at' => now(), 'updated_at' => now(),
                'name' => 'Лопата Штыковая',
                'price' => 200
            ]
        ]);


    }
}
