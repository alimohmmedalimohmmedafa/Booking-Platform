<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Booking;
use App\Models\Schedule;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * الحقول القابلة للتعبئة
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'role',
    ];

    /**
     * الحقول المخفية
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * تحويل البيانات (Casting)
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    /**
     * علاقة المستخدم مع الحجوزات
     * User → hasMany → Bookings
     */
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    /**
     * (اختياري قوي 🔥)
     * جلب المواعيد عبر الحجوزات
     */
    public function schedules()
    {
        return $this->hasManyThrough(
            Schedule::class,
            Booking::class,
            'user_id',      // foreign key on bookings table
            'id',           // foreign key on schedules table
            'id',           // local key on users table
            'schedule_id'   // local key on bookings table
        );
    }

    /**
     * Scope: المستخدمين الذين لديهم حجوزات
     */
    public function scopeHasBookings($query)
    {
        return $query->whereHas('bookings');
    }
}