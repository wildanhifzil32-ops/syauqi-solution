<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // GAMBAR DEFAULT BERDASARKAN KATEGORI
        $images = [
            'Kaos' => 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?auto=format&fit=crop&w=800&q=85',

            'Kemeja' => 'https://images.unsplash.com/photo-1598033129183-c4f50c736f10?auto=format&fit=crop&w=800&q=85',

            'Hoodie' => 'https://images.unsplash.com/photo-1556821840-3a63f95609a7?auto=format&fit=crop&w=800&q=85',

            'Celana' => 'https://images.unsplash.com/photo-1542272604-787c3835535d?auto=format&fit=crop&w=800&q=85',

            'Jaket' => 'https://images.unsplash.com/photo-1551028719-00167b16eac5?auto=format&fit=crop&w=800&q=85',

            'Fashion Wanita' => 'https://images.unsplash.com/photo-1483985988355-763728e1935b?auto=format&fit=crop&w=800&q=85',
        ];

        // DATA PRODUK
        $products = [

            // KAOS
            ['Kaos Polos Cotton Combed', 'Kaos polos bahan cotton combed nyaman dipakai.', 65000, 20, 'M', 'Baru', 'Kaos'],
            ['Kaos Oversize Basic', 'Kaos oversize dengan desain minimalis.', 85000, 15, 'L', 'Baru', 'Kaos'],
            ['Kaos Graphic Streetwear', 'Kaos graphic dengan desain streetwear.', 95000, 12, 'XL', 'Baru', 'Kaos'],
            ['Kaos Vintage', 'Kaos gaya vintage untuk tampilan kasual.', 75000, 10, 'L', 'Bekas', 'Kaos'],
            ['Kaos Polo Casual', 'Kaos polo untuk tampilan santai dan rapi.', 110000, 18, 'M', 'Baru', 'Kaos'],

            // KEMEJA
            ['Kemeja Flanel Pria', 'Kemeja flanel motif kotak-kotak.', 125000, 10, 'L', 'Baru', 'Kemeja'],
            ['Kemeja Oxford', 'Kemeja oxford cocok untuk acara formal.', 145000, 8, 'M', 'Baru', 'Kemeja'],
            ['Kemeja Denim', 'Kemeja denim dengan gaya kasual.', 135000, 7, 'L', 'Bekas', 'Kemeja'],
            ['Kemeja Casual Polos', 'Kemeja polos untuk kegiatan sehari-hari.', 115000, 14, 'XL', 'Baru', 'Kemeja'],
            ['Kemeja Short Sleeve', 'Kemeja lengan pendek yang ringan.', 105000, 11, 'M', 'Baru', 'Kemeja'],

            // HOODIE
            ['Hoodie Basic Premium', 'Hoodie basic dengan bahan fleece.', 150000, 12, 'L', 'Baru', 'Hoodie'],
            ['Hoodie Oversize', 'Hoodie oversize bergaya streetwear.', 175000, 9, 'XL', 'Baru', 'Hoodie'],
            ['Hoodie Zipper', 'Hoodie dengan resleting depan.', 165000, 10, 'M', 'Baru', 'Hoodie'],
            ['Sweater Crewneck', 'Sweater crewneck untuk gaya kasual.', 130000, 8, 'L', 'Bekas', 'Hoodie'],
            ['Hoodie Graphic', 'Hoodie dengan desain grafis modern.', 185000, 6, 'XL', 'Baru', 'Hoodie'],

            // CELANA
            ['Celana Jeans Slim Fit', 'Celana jeans model slim fit.', 175000, 10, '30', 'Baru', 'Celana'],
            ['Celana Chino', 'Celana chino untuk tampilan kasual.', 155000, 12, '32', 'Baru', 'Celana'],
            ['Celana Cargo', 'Celana cargo dengan banyak kantong.', 165000, 8, 'L', 'Baru', 'Celana'],
            ['Celana Jogger', 'Celana jogger nyaman untuk aktivitas.', 120000, 15, 'M', 'Baru', 'Celana'],
            ['Celana Jeans Vintage', 'Celana jeans gaya vintage.', 140000, 5, '32', 'Bekas', 'Celana'],

            // JAKET
            ['Jaket Bomber', 'Jaket bomber untuk gaya modern.', 225000, 7, 'L', 'Baru', 'Jaket'],
            ['Jaket Denim', 'Jaket denim untuk tampilan kasual.', 210000, 6, 'XL', 'Baru', 'Jaket'],
            ['Jaket Windbreaker', 'Jaket ringan untuk aktivitas luar ruangan.', 195000, 9, 'M', 'Baru', 'Jaket'],
            ['Jaket Varsity', 'Jaket varsity dengan desain klasik.', 250000, 5, 'L', 'Baru', 'Jaket'],
            ['Jaket Vintage', 'Jaket vintage dengan tampilan unik.', 180000, 4, 'M', 'Bekas', 'Jaket'],

            // FASHION WANITA
            ['Blouse Casual Wanita', 'Blouse wanita untuk kegiatan sehari-hari.', 95000, 12, 'M', 'Baru', 'Fashion Wanita'],
            ['Dress Floral', 'Dress motif floral dengan desain elegan.', 165000, 8, 'M', 'Baru', 'Fashion Wanita'],
            ['Rok Plisket', 'Rok plisket dengan bahan nyaman.', 110000, 10, 'All Size', 'Baru', 'Fashion Wanita'],
            ['Cardigan Knit', 'Cardigan rajut untuk gaya kasual.', 145000, 7, 'All Size', 'Baru', 'Fashion Wanita'],
            ['Tunik Wanita', 'Tunik wanita dengan desain simpel.', 135000, 9, 'L', 'Baru', 'Fashion Wanita'],
        ];

        $success = 0;
        $skipped = 0;

        foreach ($products as $item) {

            // CARI KATEGORI
            $category = Category::where('name', $item[6])->first();

            if (!$category) {
                $skipped++;
                continue;
            }

            // CARI PRODUK LAMA
            $product = Product::where('name', $item[0])->first();

            // PERTAHANKAN FOTO MANUAL JIKA FILE MASIH ADA
            $image = null;

            if ($product && $product->image) {

                $oldImage = $product->image;

                $isLocalImage = !filter_var(
                    $oldImage,
                    FILTER_VALIDATE_URL
                );

                if (
                    $isLocalImage &&
                    Storage::disk('public')->exists($oldImage)
                ) {
                    $image = $oldImage;
                }
            }

            // JIKA TIDAK ADA FOTO MANUAL,
            // GUNAKAN GAMBAR DEFAULT KATEGORI
            if (!$image) {
                $image = $images[$item[6]] ?? null;
            }

            // SIMPAN ATAU PERBARUI PRODUK
            Product::updateOrCreate(
                ['name' => $item[0]],
                [
                    'category_id' => $category->id,
                    'description' => $item[1],
                    'price' => $item[2],
                    'stock' => $item[3],
                    'size' => $item[4],
                    'condition' => $item[5],
                    'image' => $image,
                    'is_active' => true,
                ]
            );

            $success++;
        }

        $this->command->info("Berhasil memproses {$success} produk.");
        $this->command->info("Produk dilewati: {$skipped}.");
    }
}
