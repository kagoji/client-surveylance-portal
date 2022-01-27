<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
//use Illuminate\Database\Eloquent\SoftDeletes;

class userModel extends Model
{
//    use SoftDeletes;
    protected $table = "users";

    public $fillable = [
        'name',
        'name_slug',
        'email',
        'password'
    ];
}
