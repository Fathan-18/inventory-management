<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Inventory extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'code',
        'serial_number',
        'description',
        'category_id',
        'inventory_status_id',
        'member_id',
        'quantity',
        'purchase_date',
        'purchase_price',
        'notes',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'purchase_date' => 'date',
        'purchase_price' => 'decimal:2',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function inventoryStatus(): BelongsTo
    {
        return $this->belongsTo(InventoryStatus::class);
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(InventoryImage::class)->orderBy('order', 'asc');
    }
}
