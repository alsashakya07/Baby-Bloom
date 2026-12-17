<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class ProductVariant extends Model {
    protected $fillable = ['product_id','size','color','price','stock','sku'];
    protected $casts = ['price'=>'decimal:2'];
    public function product(): BelongsTo { return $this->belongsTo(Product::class); }
    public function getLabelAttribute(): string { return trim(($this->size ?? '').' / '.($this->color ?? ''), ' /'); }
    public function scopeInStock($q) { return $q->where('stock','>',0); }
}
