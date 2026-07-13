<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Stock extends Model
{
    use HasFactory;


    protected $fillable = [
        'date',
        'warehouse_name',
        'nm_id',
        'barcode',
        'quantity',
        'payload',
    ];


    protected $casts = [
        'date' => 'date',
        'payload' => 'array',
        'quantity' => 'integer',
    ];
}
