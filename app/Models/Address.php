<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class Address extends Model {
    protected $fillable = ['user_id','label','full_name','phone','address_line','city','district','zone','is_default'];
    protected $casts = ['is_default'=>'boolean'];
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function isInsideValley(): bool { return $this->zone === 'inside_valley'; }
}
