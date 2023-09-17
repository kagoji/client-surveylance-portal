<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use App\Model\Category;
use DB;

class surveyController extends Controller
{
    public function __construct()
    {
//        $this->middleware('check_url');
        session()->forget('url');
        Session::push('url','/survey');
    }

    public function survey(){
        try{
            $categorys = Category::where('category_status',1)->get();
            $districts = DB::table('districts')->orderBy('district_name')->get();
            return view('pages.survey.survey_view', compact('categorys','districts'));
        }catch (\Exception $e) {
            dd($e->getMessage());
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return ['status' => false, 'message' => 'Something wrong!!!'];
        }
    }

}
