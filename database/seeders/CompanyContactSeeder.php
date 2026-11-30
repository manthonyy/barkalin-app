<?php

namespace Database\Seeders;

use App\Models\CompanyContact;
use Illuminate\Database\Seeder;

class CompanyContactSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        CompanyContact::updateOrCreate(
            ['id' => 1],
            [
                'office_address' => 'Jl. Veteran 9G, Surabaya, Jawa Timur',
                'stockpile_address' => 'Jl. Osowilangon No. 7, Surabaya, Jawa Timur',
                'phone' => '031 – 354 3991',
                'phone_tel' => '+62313543991',
                'fax' => '031 – 357 0524',
                'email' => 'coal@barkalin.com',
            ]
        );
    }
}
