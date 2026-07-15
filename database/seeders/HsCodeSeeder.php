<?php

namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;

class HsCodeSeeder extends Seeder
{
    public function run()
    {
        // 1. Fetch data from the endpoint
        $response = Http::get('https://api.invoicingpro.pk/api/fbr/itemdesccode');

        if ($response->successful()) {
            $data = $response->json();

            // 2. Prepare data for batch insertion (mapping keys to match table columns)
            $formattedData = collect($data)->map(function ($item) {
                return [
                    'hs_code'    => $item['hS_CODE'],
                    'description'=> $item['description'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            })->toArray();

            // 3. Batch insert to avoid memory issues with large datasets
            // Chunking helps if the JSON is extremely large
            foreach (array_chunk($formattedData, 500) as $chunk) {
                DB::table('hs_codes')->insertOrIgnore($chunk);
            }
            
            $this->command->info('HS Codes seeded successfully!');
        } else {
            $this->command->error('Failed to fetch HS Codes from the API.');
        }
    }
}