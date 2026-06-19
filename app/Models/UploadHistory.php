<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UploadHistory extends Model
{
    // Tentukan nama tabel secara eksplisit
    protected $table = 'upload_history';

    protected $fillable = [
        'file_name',
        'file_hash',
        'channel_type',
        'total_rows',
        'success_rows',
        'failed_rows',
        'errors',
        'status',
        'uploaded_by',
        'deleted_at',
    ];

    protected $casts = [
        'errors' => 'array',
        'deleted_at' => 'datetime',
    ];

    public function salesReports()
    {
        return $this->hasMany(SalesReport::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}
