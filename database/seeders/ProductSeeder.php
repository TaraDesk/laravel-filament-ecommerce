<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Size;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $file = database_path('data/products.csv');

        if (!file_exists($file) || !is_readable($file)) {
            $this->command->error("CSV file not found or is not readable.");
            return;
        }

        $header = null;
        $rowNumber = 0;

        if (($handle = fopen($file, 'r')) !== false) {
            while (($row = fgetcsv($handle, 0, ';')) !== false) {
                $rowNumber++;

                if (!$header) {
                    $header = $row;
                    continue;
                }

                if (count($header) !== count($row)) {
                    $productName = $row[0] ?? 'unknown';
                    $this->command->warn("⚠️ Skipping malformed row $rowNumber (Product: \"$productName\"): column count mismatch. Expected " . count($header) . ", got " . count($row) . ".");
                    continue;
                }

                $rowData = array_combine($header, $row);

                $sizes = explode(',', $rowData['size']);
                $prices = explode(',', $rowData['price']);
                $units = explode(',', $rowData['unit']);

                $product = Product::create([
                    'name' => $rowData['name'],
                    'description' => $rowData['description'],
                    'image' => 'products/' . $rowData['image'],
                    'category_id' => $rowData['category_id']
                ]);

                for ($i=0; $i < count($sizes); $i++) { 
                    Size::create([
                        'product_id' => $product->id,
                        'size' => $sizes[$i],
                        'unit' => $units[$i],
                        'price' => $prices[$i]
                    ]);
                }
            }
            fclose($handle);
        }
    }
}
