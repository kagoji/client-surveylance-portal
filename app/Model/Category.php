<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
//use Illuminate\Database\Eloquent\SoftDeletes;

class Category extends Model
{
//    use SoftDeletes;
    protected $table='category_tbl';

    protected $guarded = [];

    /**
     * get all active content.
     *
     * @return mixed
     */
    public static function getAllActiveContent()
    {
        $data = Category::where('category_status',1)
            ->orderBy('id','desc')
            ->get();
        return $data;
    }
    
}
