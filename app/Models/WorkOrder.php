<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WorkOrder extends Model
{
    use HasFactory;

    // Karena ID custom (string) → disable increment
    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id',                    // custom ID
        'custom_id',
        'title',
        'description',
        'priority',
        'category',              // ← DITAMBAHKAN
        'status',
        'pending_status',
        'status_note',
        'requested_by_technician',
        'due_date',
        'technician_id',
    ];

    /**
     * Relasi teknisi utama
     */
    public function technician()
    {
        return $this->belongsTo(User::class, 'technician_id');
    }

    /**
     * Relasi Many-to-Many → banyak teknisi
     */
    public function technicians()
    {
        return $this->belongsToMany(User::class, 'work_order_technician', 'work_order_id', 'technician_id')
                    ->withTimestamps();
    }

    /**
     * Riwayat status
     */
    public function histories()
    {
        return $this->hasMany(\App\Models\WorkOrderHistory::class, 'work_order_id');
    }

    /**
     * Teknisi yang meminta perubahan status
     */
    public function requestedBy()
    {
        return $this->belongsTo(User::class, 'requested_by_technician');
    }
}
