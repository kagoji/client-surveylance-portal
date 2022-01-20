<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use App\Model\Category;

class surveyController extends Controller
{
    public function __construct()
    {
//        $this->middleware('check_url');
    }

    public function survey(){
        Session::push('url','/survey');
        $categorys = Category::where('category_status',1)->get();
        return view('pages.survey.survey_view', compact('categorys'));
    }
}
