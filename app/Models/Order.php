<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\{BelongsTo, HasMany};
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
class Order extends Model {
    use SoftDeletes;
    protected $fillable = ['order_number','user_id','address_id','coupon_id','status','subtotal','discount','delivery_charge','total','payment_method','payment_status','notes'];
    protected $casts = ['subtotal'=>'decimal:2','discount'=>'decimal:2','delivery_charge'=>'decimal:2','total'=>'decimal:2'];
    public const STATUSES = ['pending','confirmed','processing','shipped','delivered','cancelled'];
    protected static function booted(): void { static::creating(fn ($o) => $o->order_number ??= 'BB-'.strtoupper(Str::random(8))); }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function address(): BelongsTo { return $this->belongsTo(Address::class); }
    public function coupon(): BelongsTo { return $this->belongsTo(Coupon::class); }
    public function items(): HasMany { return $this->hasMany(OrderItem::class); }
    public function payments(): HasMany { return $this->hasMany(Payment::class); }
    public function scopeForUser($q, $userId) { return $q->where('user_id', $userId); }
}
