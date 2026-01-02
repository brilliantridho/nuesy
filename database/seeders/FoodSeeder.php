<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Food;
use App\Models\Nutrient;

class FoodSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Buat folder untuk gambar makanan jika belum ada
        if (!file_exists(public_path('images/foods'))) {
            mkdir(public_path('images/foods'), 0755, true);
        }

        // Daftar makanan
        $foods = [
            [
                'name' => 'Jeruk',
                'description' => 'Jeruk adalah buah yang kaya akan vitamin C dan antioksidan. Buah ini memiliki rasa asam manis yang segar dan banyak manfaat untuk kesehatan.',
                'image_path' => 'images/foods/jeruk.jpg',
                'category' => 'Buah'
            ],
            [
                'name' => 'Bayam',
                'description' => 'Bayam adalah sayuran hijau yang kaya akan zat besi, vitamin A, dan antioksidan. Sayuran ini sangat baik untuk kesehatan mata dan mencegah anemia.',
                'image_path' => 'images/foods/bayam.jpg',
                'category' => 'Sayuran'
            ],
            [
                'name' => 'Ikan Salmon',
                'description' => 'Ikan salmon kaya akan asam lemak omega-3, protein berkualitas tinggi, dan vitamin D. Sangat baik untuk kesehatan jantung dan otak.',
                'image_path' => 'images/foods/salmon.jpg',
                'category' => 'Protein Hewani'
            ],
            [
                'name' => 'Kacang Almond',
                'description' => 'Kacang almond mengandung lemak sehat, protein, vitamin E, dan magnesium. Baik untuk kesehatan jantung dan membantu menurunkan kolesterol.',
                'image_path' => 'images/foods/almond.jpg',
                'category' => 'Kacang-kacangan'
            ],
            [
                'name' => 'Pisang',
                'description' => 'Pisang kaya akan kalium, vitamin B6, dan serat. Buah ini baik untuk kesehatan jantung, pencernaan, dan memberikan energi cepat.',
                'image_path' => 'images/foods/pisang.jpg',
                'category' => 'Buah'
            ],
            [
                'name' => 'Brokoli',
                'description' => 'Brokoli kaya akan vitamin C, K, serat, dan antioksidan. Sayuran ini baik untuk kesehatan tulang dan sistem kekebalan tubuh.',
                'image_path' => 'images/foods/brokoli.jpg',
                'category' => 'Sayuran'
            ],
        ];

        // Simpan data makanan
        foreach ($foods as $foodData) {
            // Ubah path gambar untuk menggunakan SVG
            $foodData['image_path'] = str_replace('.jpg', '.svg', $foodData['image_path']);
            Food::create($foodData);
        }

        // Daftar nutrisi
        $nutrients = [
            [
                'name' => 'Vitamin C',
                'description' => 'Vitamin C adalah antioksidan kuat yang membantu melindungi sel dari kerusakan, mendukung sistem kekebalan tubuh, dan membantu penyerapan zat besi. Vitamin ini juga penting untuk pembentukan kolagen yang mendukung kesehatan kulit dan jaringan.',
                'unit' => 'mg',
                'category' => 'Vitamin'
            ],
            [
                'name' => 'Vitamin A',
                'description' => 'Vitamin A penting untuk kesehatan mata, sistem kekebalan tubuh, dan pertumbuhan sel. Vitamin ini juga berperan dalam menjaga kesehatan kulit dan jaringan mukosa.',
                'unit' => 'mcg',
                'category' => 'Vitamin'
            ],
            [
                'name' => 'Zat Besi',
                'description' => 'Zat besi adalah mineral penting yang dibutuhkan untuk produksi hemoglobin, protein dalam sel darah merah yang membawa oksigen ke seluruh tubuh. Kekurangan zat besi dapat menyebabkan anemia.',
                'unit' => 'mg',
                'category' => 'Mineral'
            ],
            [
                'name' => 'Omega-3',
                'description' => 'Omega-3 adalah asam lemak esensial yang penting untuk kesehatan jantung dan fungsi otak. Asam lemak ini juga memiliki sifat anti-inflamasi dan dapat membantu menurunkan risiko penyakit kronis.',
                'unit' => 'g',
                'category' => 'Asam Lemak'
            ],
            [
                'name' => 'Kalium',
                'description' => 'Kalium adalah mineral penting yang membantu mengatur keseimbangan cairan, kontraksi otot, dan fungsi saraf. Kalium juga membantu menurunkan tekanan darah dan risiko penyakit jantung.',
                'unit' => 'mg',
                'category' => 'Mineral'
            ],
            [
                'name' => 'Serat',
                'description' => 'Serat adalah bagian dari makanan nabati yang tidak dapat dicerna oleh tubuh. Serat membantu menjaga kesehatan pencernaan, mengontrol kadar gula darah, dan menurunkan kolesterol.',
                'unit' => 'g',
                'category' => 'Karbohidrat'
            ],
        ];

        // Simpan data nutrisi
        foreach ($nutrients as $nutrientData) {
            Nutrient::create($nutrientData);
        }

        // Hubungkan makanan dengan nutrisi
        $jeruk = Food::where('name', 'Jeruk')->first();
        $bayam = Food::where('name', 'Bayam')->first();
        $salmon = Food::where('name', 'Ikan Salmon')->first();
        $almond = Food::where('name', 'Kacang Almond')->first();
        $pisang = Food::where('name', 'Pisang')->first();
        $brokoli = Food::where('name', 'Brokoli')->first();

        $vitaminC = Nutrient::where('name', 'Vitamin C')->first();
        $vitaminA = Nutrient::where('name', 'Vitamin A')->first();
        $zatBesi = Nutrient::where('name', 'Zat Besi')->first();
        $omega3 = Nutrient::where('name', 'Omega-3')->first();
        $kalium = Nutrient::where('name', 'Kalium')->first();
        $serat = Nutrient::where('name', 'Serat')->first();

        // Jeruk mengandung vitamin C dan serat
        $jeruk->nutrients()->attach([
            $vitaminC->id => ['amount' => 53],
            $serat->id => ['amount' => 2.4]
        ]);

        // Bayam mengandung vitamin A, zat besi, dan serat
        $bayam->nutrients()->attach([
            $vitaminA->id => ['amount' => 469],
            $zatBesi->id => ['amount' => 2.7],
            $serat->id => ['amount' => 2.2]
        ]);

        // Salmon mengandung omega-3 dan vitamin D
        $salmon->nutrients()->attach([
            $omega3->id => ['amount' => 2.3]
        ]);

        // Almond mengandung vitamin E, magnesium, dan serat
        $almond->nutrients()->attach([
            $serat->id => ['amount' => 3.5],
            $zatBesi->id => ['amount' => 1.1]
        ]);

        // Pisang mengandung kalium, vitamin B6, dan serat
        $pisang->nutrients()->attach([
            $kalium->id => ['amount' => 422],
            $serat->id => ['amount' => 3.1]
        ]);

        // Brokoli mengandung vitamin C, vitamin K, dan serat
        $brokoli->nutrients()->attach([
            $vitaminC->id => ['amount' => 89],
            $serat->id => ['amount' => 2.6],
            $vitaminA->id => ['amount' => 120]
        ]);
    }
}