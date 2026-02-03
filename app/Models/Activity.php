<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'date',
        'description',
        'photo',
    ];

    protected $casts = [
        'date' => 'date',
    ];

    // Relasi: 1 kegiatan punya banyak pengeluaran
    public function expenses()
    {
        return $this->hasMany(Expense::class);
    }

    // Helper: total pengeluaran kegiatan ini
    public function totalExpense()
    {
        return $this->expenses()->sum('amount');
    }
}