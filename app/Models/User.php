<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'photo',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    // 👉 Tambahkan ini
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isTechnician()
    {
        return $this->role === 'technician';
    }

    // Relasi ke WorkOrder (jika ada)
    public function workOrders()
    {
        return $this->belongsToMany(WorkOrder::class, 'work_order_technician', 'technician_id', 'work_order_id')
                    ->withTimestamps();
    }

    public function isBusy()
    {
        return $this->workOrders()->where('status', 'In Progress')->exists();
    }


}
