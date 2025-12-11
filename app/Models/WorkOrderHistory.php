<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkOrderHistory extends Model
{
    protected $fillable = [
        'work_order_id',
        'status',
        'note',
        'changed_by',
    ];

    // Relasi ke WorkOrder
    public function workOrder()
    {
        return $this->belongsTo(WorkOrder::class, 'work_order_id');
    }

    // Relasi ke User (yang melakukan perubahan)
    public function user()
    {
        return $this->belongsTo(\App\Models\User::class, 'changed_by');
    }
}
