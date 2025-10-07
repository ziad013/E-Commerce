<?php

namespace App\Models;
use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use Illuminate\Database\Eloquent\Model;

use Cviebrock\EloquentSluggable\SLuggable;

class Product extends Model
{
    use SLuggable;

    public function Sluggable():array
    {
        return
        [
            'slug' =>
            [
                'source' => 'title'

            ]
        ];
    }

}

