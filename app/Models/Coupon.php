<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
class Coupon extends Model
{
    protected $fillable = ['code', 'type', 'value', 'valid_from', 'valid_until', 'is_active'];
    protected $casts = [
        'valid_from' => 'datetime',
        'valid_until' => 'datetime',
        'is_active' => 'boolean'
    ];
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
}