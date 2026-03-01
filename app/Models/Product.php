<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @method static \Illuminate\Database\Eloquent\Builder|self query()
 * @method static self create(array $attributes = [])
 */
class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'price',
    ];
}
