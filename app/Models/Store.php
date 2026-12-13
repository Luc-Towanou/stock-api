<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Store extends Model
{
    /** @use HasFactory<\Database\Factories\StoreFactory> */
    use HasFactory;

    protected $fillable = ['code', 'name', 'address'];

    public function sellers(): HasMany
    {
        return $this->hasMany(Seller::class);
    }

    public function stocks(): HasMany
    {
        return $this->hasMany(Stock::class);
    }   
}
