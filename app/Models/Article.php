<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Article extends Model
{
    /** @use HasFactory<\Database\Factories\ArticleFactory> */
    use HasFactory;
    

    protected $fillable = ['sku', 'name', 'description', 'price'];

    protected function casts(): array
    {
        return ['price' => 'integer'];
    }

    public function stocks(): HasMany
    {
        return $this->hasMany(Stock::class);
    }
}
