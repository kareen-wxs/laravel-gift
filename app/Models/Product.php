<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * App\Models\Product
 *
 * @property int $id
 * @property string $name
 * @property string $slug
 * @property string|null $description
 * @property float $price
 * @property string|null $image_url
 */
class Product extends Model
{
    protected $fillable = ['name', 'slug', 'description', 'price', 'image_url'];
}