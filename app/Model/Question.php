<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    
    protected $table='question_tbl';
    protected $guarded = [];
    
    
    /**
     * get all content.
     *
     * @param int $count
     * @return mixed
     */
    public static function getAllContent($count)
    {
        $data = Question::where('question_status',1)
            ->orderBy('id','desc')
            ->paginate($count);
        return $data;
    }


    /**
     * get single content.
     *
     * @param int $count
     * @return mixed
     */
    public static function getSingleQuestion($id)
    {

        $all_question_info = \DB::table('question_tbl')->where('id',$id)->where('question_status','1')->first();
        return $all_question_info;

    }


}
