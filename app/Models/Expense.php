<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    use HasFactory;

    protected $fillable = [
        'activity_id',
        'date',
        'description',
        'amount',
        'receipt_photo',
    ];

    protected $casts = [
        'date' => 'date',
        'amount' => 'decimal:2',
    ];

    // Relasi: 1 pengeluaran milik 1 kegiatan
    public function activity()
    {
        return $this->belongsTo(Activity::class);
    }
}