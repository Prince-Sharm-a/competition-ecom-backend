<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Vendor extends Model
{
    //
    use SoftDeletes;
    protected $fillable = [
        "name","company_name","email","phone","user_id","status","created_by","updated_by","is_deleted"
    ];
}
