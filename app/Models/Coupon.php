<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Coupon extends Model {
    protected $fillable = ['code','type','value','min_order','max_discount','usage_limit','used_count','expires_at','is_active'];
    protected $casts = ['value'=>'decimal:2','min_order'=>'decimal:2','max_discount'=>'decimal:2','expires_at'=>'date','is_active'=>'boolean'];
    public function scopeActive($q) { return $q->where('is_active', true); }
    public function isValid(float $subtotal): bool {
        return $this->is_active && $subtotal >= $this->min_order
            && (!$this->expires_at || $this->expires_at->isFuture())
            && (!$this->usage_limit || $this->used_count < $this->usage_limit);
    }
    public function discountFor(float $subtotal): float {
        $d = $this->type === 'percent' ? $subtotal * $this->value / 100 : (float) $this->value;
        return min($d, $this->max_discount ?? $d, $subtotal);
    }
}
