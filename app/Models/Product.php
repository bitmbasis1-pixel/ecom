<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    public static $products = [
        0 => [
            'id'            => 1,
            'name'          => 'Smart T Shirt',
            'price'         => 1800,
            'description'   => 'Smart T Shirt Desacription',
            'image'         => 'img/1.webp'
        ],
        1 => [
            'id'            => 2,
            'name'          => 'Smart Pant',
            'price'         => 2200,
            'description'   => 'Smart Pant Desacription',
            'image'         => 'img/2.jpg'
        ],
    ];

    public static function getAllProduct()
    {
        return self::$products;
    }
}
