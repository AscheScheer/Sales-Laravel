<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Sale;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Random\Engine\Mt19937;
use Random\Randomizer;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment(['local', 'testing'])) {
            return;
        }

        DB::transaction(function (): void {
            $user = User::firstOrCreate(['email' => 'demo@strata.test'], [
                'name' => 'Alex Morgan', 'password' => 'StrataDemo!26',
            ]);

            if (! $user->wasRecentlyCreated || Brand::exists()) {
                return;
            }

            $random = new Randomizer(new Mt19937(47));
            foreach ([
                ['Nike', '#345eff', ['Air Max 90', 'Dunk Low', 'Air Force 1'], 126],
                ['Adidas', '#8352ef', ['Samba OG', 'Gazelle', 'Superstar'], 105],
                ['New Balance', '#0aafa2', ['530', '574 Core', '9060'], 92],
                ['Puma', '#f59638', ['Speedcat OG', 'Palermo', 'Suede Classic'], 78],
                ['Converse', '#ed6394', ['Chuck 70', 'All Star', 'Run Star Hike'], 65],
            ] as $index => [$name, $color, $products, $price]) {
                $brand = Brand::create(compact('name', 'color'));
                $rows = [];
                for ($day = 119; $day >= 0; $day--) {
                    $count = 1 + $random->getInt(0, 3) + (int) ($index < 2);
                    for ($i = 0; $i < $count; $i++) {
                        $rows[] = [
                            'brand_id' => $brand->id,
                            'product' => $products[$random->getInt(0, 2)],
                            'quantity' => $random->getInt(1, ($day < 30 ? 6 : 5) + (int) round(2 * sin($day * 0.81))),
                            'unit_price_cents' => ($price + $random->getInt(-12, 15)) * 100,
                            'sold_on' => today()->subDays($day)->toDateString(),
                            'created_at' => now(), 'updated_at' => now(),
                        ];
                    }
                }
                foreach (array_chunk($rows, 100) as $batch) {
                    Sale::insert($batch);
                }
            }
        });
    }
}
