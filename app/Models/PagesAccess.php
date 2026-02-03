<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PagesAccess extends Model
{
    //
    use SoftDeletes;
    protected $fillable = [
        "page_name","user","vendor","admin","created_by","updated_by","is_deleted"
    ];
}
