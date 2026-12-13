<?php

namespace Database\Seeders;

use App\Models\Article;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ArticleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $articles = [
        ['sku' => 'TSH-001', 'name' => 'Cotton T-shirt', 'description' => 'Unisex, 100% cotton', 'price' => 1999],
        ['sku' => 'MUG-001', 'name' => 'Ceramic mug', 'description' => null, 'price' => 1250],
        ['sku' => 'BAG-001', 'name' => 'Canvas tote bag', 'description' => 'Reinforced handles', 'price' => 3450],
        ['sku' => 'BOT-001', 'name' => 'Steel water bottle', 'description' => '750 ml, insulated', 'price' => 2800],
    ];

    foreach ($articles as $article) {
        Article::updateOrCreate(['sku' => $article['sku']], $article);
    }
    }
    
    
}
