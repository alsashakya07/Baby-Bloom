<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\{BelongsTo, HasMany};
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
class Product extends Model {
    use HasFactory, SoftDeletes;
    protected $fillable = ['category_id','name','slug','description','short_description','price','compare_price','sku','brand','stock','is_featured','is_active','age_group'];
    protected $casts = ['price'=>'decimal:2','compare_price'=>'decimal:2','is_featured'=>'boolean','is_active'=>'boolean'];
    protected static function booted(): void { static::creating(fn ($p) => $p->slug ??= Str::slug($p->name)); }
    public function scopeActive($q) { return $q->where('is_active', true); }
    public function scopeFeatured($q) { return $q->where('is_featured', true); }
    public function scopeInStock($q) { return $q->where('stock', '>', 0); }
    public function category(): BelongsTo { return $this->belongsTo(Category::class); }
    public function images(): HasMany { return $this->hasMany(ProductImage::class)->orderBy('sort_order'); }
    public function variants(): HasMany { return $this->hasMany(ProductVariant::class); }
    public function reviews(): HasMany { return $this->hasMany(Review::class); }
    public function primaryImage() { return $this->hasOne(ProductImage::class)->where('is_primary', true); }
    public function getDiscountPercentAttribute(): ?int { return $this->compare_price && $this->compare_price > $this->price ? (int) round(100 * (1 - $this->price / $this->compare_price)) : null; }
    public function getAverageRatingAttribute(): float { return (float) $this->reviews()->where('is_approved', true)->avg('rating') ?: 0; }
    public function isInStock(): bool { return $this->stock > 0 || $this->variants()->where('stock','>',0)->exists(); }
}
