<?php

namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;

class SaleTypeSeeder extends Seeder
{
    public function run()
    {
        // 1. Fetch data from the endpoint
        $response = Http::get('https://api.invoicingpro.pk/api/fbr/transtypecode');

        if ($response->successful()) {
            $data = $response->json();

            // 2. Map data to your database columns
            $formattedData = collect($data)->map(function ($item) {
                return [
                    'transaction_type_id' => $item['transactioN_TYPE_ID'],
                    'description'         => $item['transactioN_DESC'],
                    'created_at'          => now(),
                    'updated_at'          => now(),
                ];
            })->toArray();

            // 3. Insert data
            DB::table('sale_types')->insertOrIgnore($formattedData);
            
            $this->command->info('Sale Types seeded successfully!');
        } else {
            $this->command->error('Failed to fetch Sale Types from the API.');
        }
    }
}