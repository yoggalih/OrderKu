<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;
use RuntimeException;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $csvPath = database_path('seeders/data/orderku_products.csv');

        if (! file_exists($csvPath)) {
            throw new RuntimeException("File dataset tidak ditemukan di: {$csvPath}");
        }

        $handle = fopen($csvPath, 'r');

        if ($handle === false) {
            throw new RuntimeException("Gagal membuka file CSV: {$csvPath}");
        }

        $header = fgetcsv($handle);
        $expectedHeader = ['code', 'name', 'category', 'selling_price', 'is_active'];

        if ($header !== $expectedHeader) {
            fclose($handle);
            throw new RuntimeException(
                'Header CSV tidak sesuai. Diharapkan: ' . implode(', ', $expectedHeader)
            );
        }

        $count = 0;

        while (($row = fgetcsv($handle)) !== false) {
            if (count($row) !== count($expectedHeader)) {
                continue;
            }

            $data = array_combine($expectedHeader, $row);
            $code = trim((string) $data['code']);

            if ($code === '') {
                continue;
            }

            $isActive = filter_var($data['is_active'], FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);

            Product::updateOrCreate(
                ['code' => $code],
                [
                    'name' => trim((string) $data['name']),
                    'category' => trim((string) $data['category']) !== '' ? trim((string) $data['category']) : null,
                    'selling_price' => is_numeric($data['selling_price']) ? (float) $data['selling_price'] : 0.00,
                    'is_active' => $isActive ?? true,
                ]
            );

            $count++;
        }

        fclose($handle);

        $this->command?->info("Berhasil memproses {$count} produk master OrderKu.");
    }
}
