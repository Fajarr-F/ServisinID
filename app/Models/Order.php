<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Order extends Model
{
    protected $fillable = [
        'order_code', 'customer_name', 'customer_phone', 'address', 'service_id', 'complaint',
        'latitude', 'longitude', 'status', 'technician_id', 'estimated_price', 'damage_report',
        'estimated_duration', 'workshop_estimate_price', 'final_price', 'technician_fee',
        'company_fee', 'completed_at',
    ];

    protected function casts(): array
    {
        return ['completed_at' => 'datetime', 'latitude' => 'float', 'longitude' => 'float'];
    }

    public function service(): BelongsTo { return $this->belongsTo(Service::class); }
    public function technician(): BelongsTo { return $this->belongsTo(User::class, 'technician_id'); }
}
