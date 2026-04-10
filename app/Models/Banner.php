<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Banner extends Model
{
    use HasFactory;

    protected $fillable = [
	'title',
	'subtitle',
	'cta',
	'original_price',
	'discount_price',
	'note',
	'image',
	'color',
    ];
}
