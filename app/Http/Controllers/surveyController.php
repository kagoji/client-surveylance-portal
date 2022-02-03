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
        session()->forget('url');
        Session::push('url','/survey');
    }

    public function survey(){
        $categorys = Category::where('category_status',1)->get();
        return view('pages.survey.survey_view', compact('categorys'));
    }
}
