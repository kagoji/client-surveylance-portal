<?php
/**
 * Created by PhpStorm.
 * User: anupa
 * Date: 1/9/2024
 * Time: 12:24 PM
 */

    function shout($string)
    {
        $eng_int = [1,2,3,4,5,6,7,8,9];
        return strtoupper($string);
    }

function en2bnNumber ($number){
    $search_array= array("1", "2", "3", "4", "5", "6", "7", "8", "9", "0");
    $replace_array= array("১", "২", "৩", "৪", "৫", "৬", "৭", "৮", "৯", "০");
    $bn_number = str_replace($search_array, $replace_array, $number);
    return $bn_number;
}


function getTree($q_id){

    $new_div_id= 1;

    $conditional_question = DB::table('conditional_question_details_tbl')
        ->select( 'conditional_question_details_tbl.*',
            'question_tbl.id AS original_question_id',
            'question_tbl.question_campaign_name',
            'question_tbl.question_title',
            'question_tbl.question_option_1',
            'question_tbl.question_option_2',
            'question_tbl.question_option_3',
            'question_tbl.question_option_4',
            'question_tbl.question_option_5',
            'question_tbl.question_option_6',
            'question_tbl.question_option_7',
            'question_tbl.question_option_8',
            'question_tbl.question_option_9',
            'question_tbl.question_option_10',
            'question_tbl.question_option_11'
        );
    $conditional_question = $conditional_question->join('question_tbl', 'question_tbl.id', '=', 'conditional_question_details_tbl.conditional_question_id');
    $conditional_question = $conditional_question->where('conditional_question_details_tbl.conditional_question_id',$q_id)->first();

//    $conditional_question = $conditional_question->orderBy('conditional_question_details_tbl.id','DESC')->paginate(10);
    $question = $conditional_question;


        return view('pages.tree_view',compact('question','new_div_id'));
}

