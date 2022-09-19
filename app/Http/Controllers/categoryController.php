<?php

namespace App\Http\Controllers;

use App\Model\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class categoryController extends Controller
{
    public function index(){
        $categories = Category::paginate(15);
        return view('pages/category/index',compact('categories'));
    }

    public function demoQuestion($id){
//        echo $id;
        $questions = DB::table('demo_question_tbl')->where('question_category',$id)->paginate(15);
        return view('pages/category/question',compact('questions'));
    }
}
