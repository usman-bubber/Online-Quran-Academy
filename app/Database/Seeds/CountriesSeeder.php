<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class CountriesSeeder extends Seeder
{
    public function run()
    {
        $data = [
            ['country_name' => 'United States', 'currency' => 'USD', 'timezone' => 'America/New_York'],
            ['country_name' => 'United Kingdom', 'currency' => 'GBP', 'timezone' => 'Europe/London'],
            ['country_name' => 'Canada', 'currency' => 'CAD', 'timezone' => 'America/Toronto'],
            ['country_name' => 'Australia', 'currency' => 'AUD', 'timezone' => 'Australia/Sydney'],
            ['country_name' => 'India', 'currency' => 'INR', 'timezone' => 'Asia/Kolkata'],
            ['country_name' => 'Germany', 'currency' => 'EUR', 'timezone' => 'Europe/Berlin'],
            ['country_name' => 'France', 'currency' => 'EUR', 'timezone' => 'Europe/Paris'],
            ['country_name' => 'Japan', 'currency' => 'JPY', 'timezone' => 'Asia/Tokyo'],
            ['country_name' => 'Pakistan', 'currency' => 'PKR', 'timezone' => 'Asia/Karachi'],
            ['country_name' => 'Brazil', 'currency' => 'BRL', 'timezone' => 'America/Sao_Paulo'],
        ];

        // Insert into the database
        $this->db->table('countries')->insertBatch($data);
    }
}
