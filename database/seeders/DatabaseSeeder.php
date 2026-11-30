<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Product;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'name' => 'Classic Milk Chocolate Bar',
                'price' => '95.00',
                'stock_quantity' => 24,
            ],
            [
                'name' => 'Dark Chocolate Bar',
                'price' => '135.00',
                'stock_quantity' => 18,
            ],
            [
                'name' => 'Assorted Truffle Box',
                'price' => '320.00',
                'stock_quantity' => 8,
            ],
            [
                'name' => 'White Almond Chocolate',
                'price' => '120.00',
                'stock_quantity' => 5,
            ],
        ];

        foreach ($products as $product) {
            Product::withTrashed()->firstOrCreate(
                ['name' => $product['name']],
                $product
            );
        }

        $customers = [
            [
                'full_name' => 'Matt Smith',
                'email' => 'matt.smith@example.com',
            ],
            [
                'full_name' => "Emma D'Arcy",
                'email' => 'emma.darcy@example.com',
            ],
            [
                'full_name' => 'Olivia Cooke',
                'email' => 'olivia.cooke@example.com',
            ],
        ];

        foreach ($customers as $customer) {
            Customer::withTrashed()->firstOrCreate(
                ['email' => $customer['email']],
                $customer
            );
        }
    }
}