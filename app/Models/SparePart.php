<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SparePart extends Model
{
    use HasFactory;

    protected $fillable = [
        'part_name',
        'part_code',
        'category',
        'stock_quantity',
        'min_stock_threshold',
        'unit',
        'purchase_price',
        'selling_price',
        'supplier_name',
    ];

    protected function casts(): array
    {
        return [
            'stock_quantity' => 'integer',
            'min_stock_threshold' => 'integer',
            'purchase_price' => 'decimal:2',
            'selling_price' => 'decimal:2',
        ];
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(SparePartTransaction::class, 'spare_part_id');
    }

    public function isLowStock(): bool
    {
        return $this->stock_quantity <= $this->min_stock_threshold;
    }
}
