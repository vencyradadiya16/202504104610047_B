<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['amount', 'description', 'date'])]
class Expense extends Model
{
    use HasFactory;

    protected $fillable = ['amount', 'description', 'date'];

    protected $casts = [
        'amount' => 'decimal:2',
        'date' => 'date',
    ];
}
