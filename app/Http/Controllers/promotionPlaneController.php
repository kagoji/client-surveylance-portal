<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class promotionPlaneController extends Controller
{
    public function index(){
        return view('pages.promotion.index');
    }
}
