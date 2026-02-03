<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    //
    use SoftDeletes;
    protected $fillable = [
        "vendor_id","category_id","name","slug","price","stock","description","images","discounts","ratings","is_deleted"
    ];
}
