<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Enrollment extends Model
{
    protected $fillable = ['user_id', 'package_id', 'grade_id', 'status', 'amount', 'note', 'approved_at', 'expires_at'];

    protected $casts = ['approved_at' => 'datetime', 'expires_at' => 'datetime'];

    public const STATUSES = ['pending' => 'قيد المراجعة', 'active' => 'مفعّل', 'expired' => 'منتهي', 'rejected' => 'مرفوض'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function package()
    {
        return $this->belongsTo(Package::class);
    }

    public function grade()
    {
        return $this->belongsTo(Grade::class);
    }

    public function isActive(): bool
    {
        return $this->status === 'active' && ($this->expires_at === null || $this->expires_at->isFuture());
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }
}
