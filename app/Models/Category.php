<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\{BelongsTo, HasMany};
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
class Category extends Model {
    use HasFactory, SoftDeletes;
    protected $fillable = ['name','slug','description','image','parent_id','is_active','sort_order'];
    protected $casts = ['is_active'=>'boolean'];
    protected static function booted(): void { static::creating(fn ($c) => $c->slug ??= Str::slug($c->name)); }
    public function scopeActive($q) { return $q->where('is_active', true); }
    public function products(): HasMany { return $this->hasMany(Product::class); }
    public function children(): HasMany { return $this->hasMany(self::class, 'parent_id'); }
    public function parent(): BelongsTo { return $this->belongsTo(self::class, 'parent_id'); }
}
