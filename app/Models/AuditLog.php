<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'action',
        'model_type',
        'model_id',
        'old_values',
        'new_values',
        'ip_address',
        'user_agent',
        'prev_hash',
        'hash',
    ];

    protected $casts = [
        'old_values' => 'json',
        'new_values' => 'json',
    ];

    /**
     * Boot the model.
     */
    protected static function booted()
    {
        static::creating(function ($log) {
            // Forensic Chaining: Get the last hash in the chain
            $latest = static::latest('id')->first();
            $log->prev_hash = $latest ? $latest->hash : 'INITIAL_CHAIN';
            
            // Calculate current hash = sha256(prev_hash + action + user_id + payload + timestamp)
            $payload = json_encode([
                $log->user_id,
                $log->action,
                $log->model_type,
                $log->model_id,
                $log->old_values,
                $log->new_values,
                $log->ip_address,
                $log->created_at ?? now()
            ]);
            
            $log->hash = hash('sha256', $log->prev_hash . $payload);
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
