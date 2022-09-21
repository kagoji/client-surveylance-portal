<?php

namespace App\Http\Controllers;

use App\Model\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class categoryController extends Controller
{
    public function index(){
//        $categories = Category::paginate(15);
        $categories = DB::select(DB::raw("SELECT category_tbl.*,(SELECT COUNT(*) FROM demo_question_tbl
                      WHERE demo_question_tbl.question_category = category_tbl.id) AS TOTAL FROM category_tbl"));

//        return $categories;

        return view('pages/category/index',compact('categories'));
    }

    public function demoQuestion($id){
//        echo $id;

        Session::push('campaign_category',$id);
        $demo_question_list = DB::table('demo_question_tbl')->where('question_category',$id)->paginate(15);
        return view('pages/demo-question/demo_question_list',compact('demo_question_list'));
    }

    public function demoQuestionModal($id){
//        echo $id;

        Session::push('campaign_category',$id);
        $demo_question_list = DB::table('demo_question_tbl')->where('question_category',$id)->get();
        $test = 'jjjj';

        $data = '<div class="signUpWrap createSurveyWrap">
                <div class="container">
                    <div class="createSurveyTop">
                        <h4 class="text-center">Question List</h4>                        
                    </div>
                    <div class="row createSurveyRow">'.
        foreach($demo_question_list as $key=>$demo_question) {

        }
        };
        return $data;




        /*$data = '<div class="signUpWrap createSurveyWrap">
                <div class="container">
                    <div class="createSurveyTop">
                        <h4 class="text-center">Question List</h4>
                    </div>
                    <div class="row createSurveyRow">
                     foreach($demo_question_list as $key=>$demo_question){
                         <div class="col-md-12 col-sm-12 col-xs-12 createSurveyCol">
                                <div class="createSurveySingleItem mb-2">

                                    <div class="itemInner">
                                        
                                        <div class="itemInfo">
                                            <h5><b>{{$key+1}}.</b> {{$demo_question->question_title}}</h5>
                                                @if($demo_question->answer_type=="mcq")
                                                    @for ($i = 11; $i >= 1; $i--)
                                                    @php
                                                        $options = "question_option_" . $i;
                                                    @endphp
                                                    @if (isset($demo_question->$options) && !empty($demo_question->$options))

                                                        <input type="radio"
                                                               name="question_{{ $demo_question->id }}[]"
                                                               value="{{ $demo_question->$options }}_{{ $i }}"
                                                               id="question_{{ $demo_question->id }}_{{ $i }}">
                                                        <label for="question_{{ $demo_question->id }}_{{ $i }}">{{ $demo_question->$options }}</label><br>

        @endif
                                                @endfor

                                            @endif
                                            @if($demo_question->answer_type=="matrix")
            @for ($i = 11; $i >= 1; $i--)
            @php
                                                        $options = "question_option_" . $i;
                                                    @endphp
                                                    @if (isset($demo_question->$options) && !empty($demo_question->$options))

                                                        <input type="checkbox"
                                                               name="question_{{ $demo_question->id }}[]"
                                                               value="{{ $demo_question->$options }}_{{ $i }}"
                                                               id="question_{{ $demo_question->id }}_{{ $i }}">
                                                        <label for="question_{{ $demo_question->id }}_{{ $i }}">{{ $demo_question->$options }}</label><br>

        @endif
                                                @endfor
                                                {{--<input type="checkbox" id="scales" name="scales"--}}
                                                       {{--checked>--}}
                                                {{--<label for="scales">Scales</label><br>--}}
                                            @endif
                                            @if($demo_question->answer_type=="dropdown")
                                                <select id="cars" name="cars">
                                                    <option value="">Select One</option>
        @for ($i = 11; $i >= 1; $i--)
            @php
                                                            $options = "question_option_" . $i;
                                                        @endphp
                                                        @if (isset($demo_question->$options) && !empty($demo_question->$options))
                                                                <option value="{{ $demo_question->$options }}_{{ $i }}">{{ $demo_question->$options }}</option>
        @endif
                                                    @endfor
                                                </select>
        @endif
                                            @if($demo_question->answer_type=="rating")

            @endif

                                        </div>

                                    </div>

                                </div>
                            </div>
        }

                    </div>
                    <div class="col-md-12 col-sm-12 col-xs-12 createSurveyCol inh-background pt-5">
                        <a href="/demo-campaign-create">
                            <div class="card">
                                <button class="custom-btn">Campaign Create</button>
                            </div>
                        </a>
                    </div>
                </div>


            </div>';*/







//        return view('pages/demo-question/demo_question_list',compact('demo_question_list'));
    }
}
