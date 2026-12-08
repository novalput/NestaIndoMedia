<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Customer;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    private const int DEFAULT_CUSTOMER_COUNT = 25;

    public function run(): void
    {
        Customer::factory()->count(self::DEFAULT_CUSTOMER_COUNT)->create();
    }
}
