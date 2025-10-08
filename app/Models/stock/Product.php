<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'sku',
        'name',
        'description',
        'category_id',
        'supplier_id',
        'unit_price',
        'cost_price',
        'unit_of_measure',
        'min_stock_level',
        'max_stock_level',
        'reorder_point',
        'barcode',
        'image_url',
        'is_active'
    ];

    protected $casts = [
        'unit_price' => 'decimal:2',
        'cost_price' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    // Relations
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function stocks()
    {
        return $this->hasMany(Stock::class);
    }

    public function stockMovements()
    {
        return $this->hasMany(StockMovement::class);
    }

    public function purchaseOrderItems()
    {
        return $this->hasMany(PurchaseOrderItem::class);
    }

    // Méthodes utilitaires
    public function getTotalStockAttribute()
    {
        return $this->stocks()->sum('quantity');
    }

    public function getAvailableStockAttribute()
    {
        return $this->stocks()->sum('quantity') - $this->stocks()->sum('reserved_quantity');
    }

    public function isLowStock()
    {
        return $this->getTotalStockAttribute() <= $this->reorder_point;
    }
}