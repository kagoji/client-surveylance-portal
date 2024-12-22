<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;


class Utility extends Model
{

    /**
     * get all active content.
     *
     * @return mixed
     */
    public static function getAllAnswertypeOption()
    {
        $answeroptionlist =[
            "mcq" => "Question with single answer",
            "checkbox" => "Question With multiple answer",
            "rating" => "Classification according to grade between 1 to 10",
            "dropdown" => "List Option With Drop-down",
            "slider" => "Range Between 1 to 10",
            "emoji" => "Emoji",
            "text" => "Text"
        ];
        return $answeroptionlist;
    }
}