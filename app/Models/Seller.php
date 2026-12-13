<?php

namespace App\Models;

use App\Exceptions\Stock\InactiveSellerException;
use App\Exceptions\Stock\SellerNotInStoreException;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Laravel\Sanctum\HasApiTokens;

class Seller extends Model
{
    /** @use HasFactory<\Database\Factories\SellerFactory> */
    use HasApiTokens, HasFactory;

    protected $fillable = ['store_id', 'first_name', 'last_name', 'email', 'password', 'is_active'];

    protected $hidden = ['password'];
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'store_id' => 'integer',
            'password' => 'hashed',
            ];
    }
    public function assertCanOperateIn(int $storeId): void
    {
        if ($this->store_id !== $storeId) {
            throw new SellerNotInStoreException($this->id, $storeId);
        }

        if (! $this->is_active) {
            throw new InactiveSellerException($this->id);
        }
    }

    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }
}
