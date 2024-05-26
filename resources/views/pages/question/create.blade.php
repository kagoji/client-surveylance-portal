@extends('layouts.master')

@section('css')
<link rel="stylesheet" href="{{asset('assets/css/custom-modal.css')}}">
@endsection

@section('content')

    <style>
        body {
            padding : 10px ;

        }

        #exTab1 .tab-content {
            color : white;
            /*background-color: #428bca;*/
            padding : 5px 15px;
        }

        #exTab2 h3 {
            color : white;
            /*background-color: #428bca;*/
            padding : 5px 15px;
        }

        /* remove border radius for the tab */

        #exTab1 .nav-pills > li > a {
            border-radius: 0;
        }

        /* change border radius for the tab , apply corners on top*/

        #exTab3 .nav-pills > li > a {
            border-radius: 4px 4px 0 0 ;
        }

        #exTab3 .tab-content {
            color : white;
            /*background-color: #428bca;*/
            padding : 5px 15px;
        }
        .formInput h4{
            color: #000;
        }
        .tab-menu ul {
            margin: 0 20px;
            padding-left: 0;
            border-bottom: 1px solid#000;
            padding-bottom: 5px;
        }
        .tab-menu ul li{
            padding: 0;
            padding-right: 2px;
        }
        .tab-menu ul li a {
            font-size: 14px;
            line-height: 1;
            color: #4169e1;
            /* background: #ce367f; */
            background: transparent;
            padding: 8px 10px;
            border-radius:5px 5px 0px 0px !important;
            border: 1px solid#000;
            border-bottom: 0;
        }
        .tab-menu ul li.active a{
            /*background: #4169e1;*/
            color: #000;
            border-bottom: 1px solid#fff;
            position: relative;
        }
        .tab-menu ul li.active a:after{
            content: '';
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            background: #fff;
            width: 100%;
            height: 1px;
        }
        .form-check-label{
            color: black;
        }
        .modal{
            opacity: 1 !important;
        }
    </style>

<div class="content-wrapper">

    <?php
    $last_question = Session::get('last_question') == null ? 0 : Session::get('last_question');
    $question_array = Session::get('question_array') == null ? null : Session::get('question_array');
    $position =  $question_array != null ? count($question_array) : 0;
    $update_position = 1 + $question_count;
    $new_possition = Session::get('question_array') == null ? $question_count + 1 : $update_position;
    $campaign_id = $_GET['campaign_category'];
    ?>

    <!-- Main content -->
    <section class="content">
        <div class="container crfeateCampainContainer">
            <!-- Content Header (Page header) -->
            <div class="row mb-2">
                <div class="col-sm-12">
                    <h1 class="default-colour">Create Question</h1>
                </div>
            @include('layouts.msg')
                <!-- <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            {{--<li class="breadcrumb-item"><a href="#">Home</a></li>
                            <li class="breadcrumb-item active">Question</li>--}}
                        </ol>
                    </div> -->
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="row">
                            <div class="col-md-12">
                                <p style="text-align: center; margin-top: 10px">QUESTION : {{$new_possition}}</p>
                            </div>
                        </div>


                        <div id="exTab3" class="container tab-menu">
                            <ul  class="nav nav-pills">
                                <li class="active">
                                    <a  href="#1b" data-toggle="tab">Question</a>
                                </li>
                                <li><a href="#2b" data-toggle="tab">Text Question</a>
                                </li>

                            </ul>


                            <div class="tab-content clearfix">
                                <div class="row tab-pane active" id="1b">
                                    <div class="col-md-12">
                                    {{--<div class="card-body">--}}
                                    <div class="cardw">
                                        <form id="question_data" action="{{ url('/question') }}" method="post" enctype="multipart/form-data">
                                            <div class="row">
                                                <div class="col-md-6" style="padding: 10px">
                                                    <div class="cardw" style="padding: 10px">
                                                        {!! csrf_field() !!}

                                                        <div class="form-group formBox">
                                                            <label class="col-form-label" > Campaign Name</label>
                                                            <div class="formInput">
                                                                <h4>{{$campaign_detail->campaign_name}}</h4>
                                                            </div>
                                                        </div>

                                                        <input type="hidden" value="{{$campaign_detail->campaign_name}}" name="question_campaign_name" class="form-control " id="campaign_total_cost" placeholder="Campaign Total Cost">
                                                        <input type="hidden" value="{{$campaign_detail->id}}" name="question_campaign_id" class="form-control " id="campaign_total_cost" placeholder="Campaign Total Cost">
                                                        <!-- input states -->


                                                        <div class="form-group formBox">
                                                            <label class="col-form-label" > Question Position</label>
                                                            <div class="formInput">
                                                                <input type="number" readonly value="{{$new_possition}}" name="question_position" class="form-control " id="campaign_total_cost" placeholder="Question Position">
                                                            </div>
                                                        </div>


                                                        <div class="form-group formBox">
                                                            <label class="col-form-label"> Question Point</label>
                                                            <div class="formInput">
                                                                <input type="number" value="0" name="question_points" class="form-control " id="question_points" placeholder="Question Point" required>
                                                            </div>
                                                        </div>


                                                        {{--<div class="form-group formBox">
                                                            <label class="col-form-label"> Question Image</label>
                                                            <div class="formInput">
                                                                <input type="file" name="question_image" class="form-control " id="question_image" accept="image/png, image/gif, image/jpeg">
                                                            </div>
                                                        </div>--}}

                                                        {{--<div class="form-group row">
                                                                <label class="col-sm-8 col-form-label"> Surveyor can skip this question </label>
                                                                <div class="form-group">
                                                                    <div class="form-check">
                                                                        <input name="is_conditional_question" class="form-check-input" value="1" type="checkbox">
                                                                        <label class="form-check-label">Yes</label>
                                                                    </div>
                                                                    <div class="form-check">
                                                                        <input class="form-check-input" name="is_paid_campaign" value="1" type="checkbox">
                                                                        <label class="form-check-label">No</label>
                                                                    </div>

                                                                </div>
                                                            </div>

                                                            <div class="form-group row">
                                                                <label class="col-sm-8 col-form-label"> Surveyor can edit his/her answer: </label>
                                                                <div class="col-sm-4">
                                                                    <div class="form-group d-inline">
                                                                        <div class="form-check">
                                                                            <input name="is_conditional_question" class="form-check-input" value="1" type="checkbox">
                                                                            <label class="checkbox-inline">Yes</label>
                                                                        </div>
                                                                        <div class="form-check">
                                                                            <input class="form-check-input" name="is_paid_campaign" value="1" type="checkbox">
                                                                            <label class="checkbox-inline">No</label>
                                                                        </div>

                                                                    </div>
                                                                </div>
                                                            </div>--}}


                                                        <div class="form-group formBox">
                                                            <label class="col-form-label"> Treat this question as: </label>
                                                            <div class="formInput col-12">
                                                                <div class="form-group row">
                                                                    <div class="form-check col-3">
                                                                        <input name="is_nps" class="form-check-input" value="1" id="nps" type="checkbox">
                                                                        <label for="nps" class="form-check-label">NPS</label>
                                                                    </div>
                                                                    <div class="form-check col-3">
                                                                        <input id='ces' class="form-check-input" name="is_ces" value="1" type="checkbox">
                                                                        <label for="ces" class="form-check-label">CES</label>
                                                                    </div>
                                                                    <div class="form-check col-3">
                                                                        <input id='csat' class="form-check-input" name="is_csat" value="1" type="checkbox">
                                                                        <label for='csat' class="form-check-label">CSAT</label>
                                                                    </div>

                                                                </div>
                                                            </div>
                                                        </div>


                                                    </div>
                                                </div>
                                                <div class="col-md-6" style="padding: 10px">
                                                    <div class="cardw" style="padding: 10px">
                                                        <div class="form-group formBox">
                                                            <label class="col-form-label"> Question Title <span style="color: red">*</span></label>
                                                            <div class="formInput">
                                                                <input type="text" value="" name="question_title" class="form-control" id="campaign_title" placeholder="Question Title" required>
                                                            </div>
                                                        </div>



                                                        @if($campaign_detail->is_conditional_question==1)
                                                        <!-- input states -->
                                                        <div class="form-group formBox">
                                                            <label class="col-form-label"> Answer Type<span style="color: red">*</span>
                                                                <span onclick="getHint()"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-question-circle" viewBox="0 0 16 16">
                                                                        <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"></path>
                                                                        <path d="M5.255 5.786a.237.237 0 0 0 .241.247h.825c.138 0 .248-.113.266-.25.09-.656.54-1.134 1.342-1.134.686 0 1.314.343 1.314 1.168 0 .635-.374.927-.965 1.371-.673.489-1.206 1.06-1.168 1.987l.003.217a.25.25 0 0 0 .25.246h.811a.25.25 0 0 0 .25-.25v-.105c0-.718.273-.927 1.01-1.486.609-.463 1.244-.977 1.244-2.056 0-1.511-1.276-2.241-2.673-2.241-1.267 0-2.655.59-2.75 2.286zm1.557 5.763c0 .533.425.927 1.01.927.609 0 1.028-.394 1.028-.927 0-.552-.42-.94-1.029-.94-.584 0-1.009.388-1.009.94z"></path>
                                                                    </svg></span>
                                                                </label>
                                                            <div class="formInput">
                                                                <select class="custom-select" name="answer_type" id="answer_type" required>
                                                                    <option value="">Select</option>
                                                                    <option value="mcq">Question with single answer</option>
                                                                    <option value="rating">Classification according to grade between 1 to 10</option>
                                                                    <option value="dropdown">List Option With Drop-down</option>
                                                                    <option value="image">Question Option With Image</option>
                                                                    <option value="slider">Range Between 1 to 10</option>
                                                                    <option value="emoji">Emoji</option>                                                                    
                                                                </select>
                                                            </div>
                                                        </div>
                                                        @else
                                                        <div class="form-group formBox">
                                                            <label class="col-form-label"> Answer Type<span style="color: red">*</span>
                                                                <span onclick="getHint()"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-question-circle" viewBox="0 0 16 16">
                                                                        <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"></path>
                                                                        <path d="M5.255 5.786a.237.237 0 0 0 .241.247h.825c.138 0 .248-.113.266-.25.09-.656.54-1.134 1.342-1.134.686 0 1.314.343 1.314 1.168 0 .635-.374.927-.965 1.371-.673.489-1.206 1.06-1.168 1.987l.003.217a.25.25 0 0 0 .25.246h.811a.25.25 0 0 0 .25-.25v-.105c0-.718.273-.927 1.01-1.486.609-.463 1.244-.977 1.244-2.056 0-1.511-1.276-2.241-2.673-2.241-1.267 0-2.655.59-2.75 2.286zm1.557 5.763c0 .533.425.927 1.01.927.609 0 1.028-.394 1.028-.927 0-.552-.42-.94-1.029-.94-.584 0-1.009.388-1.009.94z"></path>
                                                                    </svg></span>
                                                                </label>
                                                            <div class="formInput">
                                                                <select class="custom-select" name="answer_type" id="answer_type" required>
                                                                    <option value="">Select</option>
                                                                    <option value="mcq">Question with single answer</option>
                                                                    <option value="checkbox">Question With multiple answer</option>
                                                                    <option value="rating">Classification according to grade between 1 to 10</option>
                                                                    {{--<option value="matrix">Matrix</option>--}}
                                                                    <option value="dropdown">List Option With Drop-down</option>
                                                                    <option value="image">Question Option With Image</option>
                                                                    {{--<option value="flash_image">Flash Image</option>--}}
                                                                    <option value="slider">Range Between 1 to 10</option>
                                                                    <option value="emoji">Emoji</option>
                                                                    <option value="text">Text</option>
                                                                    <option value="audio">Audio</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        @endif

                                                        {{--<div class="form-group formBox">
                                                            <label class="col-form-label"> Question Type </label>
                                                            <div class="formInput" id="question_type_div">
                                                                <select readonly class="custom-select" name="question_type" id="question_type" required>
                                                                    <option value="">Select</option>
                                                                    <option value="multi">Multi</option>
                                                                    <option value="single">Single</option>
                                                                </select>
                                                            </div>
                                                        </div>--}}

                                                        <div id="op_div">
                                                            <div class="optionSection" id="optionSection">
                                                                <div class="form-group formBox">
                                                                    <label class="col-form-label"> Option 1<span style="color: red">*</span></label>
                                                                    <div class="formInput">
                                                                        <input type="text" value="" name="question_option_1" class="form-control" id="question_option_1" placeholder="Question Option 1" required>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            {{--</div>--}}
                                                            {{--<div id="op_img_div">--}}

                                                        </div>
                                                        <div id="op_btn">
                                                            <div class="row" id="op_btn1">
                                                                <div class="col-md-4"></div>
                                                                <div class="optionBtn" id="optionBtn">
                                                                    <div class="col-md-2 optionBtn d-flex" id="optionBtn">
                                                                        <button type="button" class="btn btn-success addnewOption  mr-2" id="mydiv" data-myval="1">Add</button>
                                                                        <button type="button" class="btn btn-danger float-right removeButton" id="mydiv" data-myval="1">X</button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>

                                                    </div>
                                                </div>
                                                <div class="col-md-12" style="display: flex;justify-content: space-between;">
                                                    @if($last_question!=null)
                                                    <div class="btn pull-left">
                                                        <a href="/question/{{$last_question[0]}}/edit"><button type="button" id="survey_info" class="btn custom-btn float-left">Back</button></a>
                                                    </div>
                                                    @endif
                                                        @if($last_question==null)
                                                            <div class="btn pull-left">
                                                                <a href="/campaign"><button type="button" id="survey_info" class="btn custom-btn float-left">Exit</button></a>
                                                            </div>
                                                        @endif
                                                    <div class="btn text-right">
                                                        <button type="submit" id="question_info" name="save_question" class="btn custom-btn float-right" value="save_next">Save & Next</button>
                                                    </div>
                                                </div>
                                            </div>


                                    {{--</div>--}}
                                    @if($last_question!=null || $new_possition>1)
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="card">
                                                    {{--<a style="background-color: royalblue; text-align: center" href="/campaign-question-list/campaign/{{$campaign_id}}">--}}
                                                        <button type="submit" name="save_question" id="question_info" style="background-color: royalblue; text-align: center" class="btn custom-btn" value="save_complete">Save & Complete</button>
                                                    {{--</a>--}}
                                                </div>

                                            </div>
                                            <div class="col-md-6">
                                                <div class="card">
                                                    <button type="submit" name="save_question" style="background-color: royalblue" id="question_info" class="btn custom-btn publish_qus1" value="save_publish">Save & Publish</button>

                                                </div>

                                            </div>
                                        </div>
                                    @endif
                                    <!-- /.card -->
                                    {{--</div>--}}
                                    </form>
                                </div>
                            </div>
                                </div>


                                {{--// text question tab--}}


                                <div class="row tab-pane" id="2b">
                                    <div class="col-md-12">
                                        {{--<div class="card-body">--}}
                                        <div class="cardw">
                                            <form id="question_data" action="{{ url('/text_question_store') }}" method="post" >
                                                <div class="row">
                                                    <div class="col-md-6" style="padding: 10px">
                                                        <div class="cardw" style="padding: 10px">
                                                            {!! csrf_field() !!}

                                                            <div class="form-group formBox">
                                                                <label class="col-form-label"> Campaign Name</label>
                                                                <div class="formInput">
                                                                    <h4>{{$campaign_detail->campaign_name}}</h4>
                                                                </div>
                                                            </div>

                                                            <input type="hidden" value="{{$campaign_detail->campaign_name}}" name="question_campaign_name" class="form-control " id="campaign_total_cost" placeholder="Campaign Total Cost">
                                                            <input type="hidden" value="{{$campaign_detail->id}}" name="question_campaign_id" class="form-control " id="campaign_total_cost" placeholder="Campaign Total Cost">
                                                            <!-- input states -->


                                                            <div class="form-group formBox">
                                                                <label class="col-form-label"> Question Position</label>
                                                                <div class="formInput">
                                                                    <input type="number" readonly value="{{$new_possition}}" name="question_position" class="form-control " id="campaign_total_cost" placeholder="Question Position">
                                                                </div>
                                                            </div>


                                                            <div class="form-group formBox">
                                                                <label class="col-form-label"> Question Point</label>
                                                                <div class="formInput">
                                                                    <input type="number" value="0" readonly name="question_points" class="form-control " id="question_points" placeholder="Question Point" required>
                                                                </div>
                                                            </div>


                                                            <div class="form-group formBox">
                                                                <label class="col-form-label"> Treat this question as: </label>
                                                                <div class="formInput col-12">
                                                                    <div class="form-group row">
                                                                        <div class="form-check col-3">
                                                                            <input name="is_nps" class="form-check-input" value="1" id="nps" type="checkbox">
                                                                            <label for="nps" class="form-check-label">NPS</label>
                                                                        </div>
                                                                        <div class="form-check col-3">
                                                                            <input id='ces' class="form-check-input" name="is_ces" value="1" type="checkbox">
                                                                            <label for="ces" class="form-check-label">CES</label>
                                                                        </div>
                                                                        <div class="form-check col-3">
                                                                            <input id='csat' class="form-check-input" name="is_csat" value="1" type="checkbox">
                                                                            <label for='csat' class="form-check-label">CSAT</label>
                                                                        </div>

                                                                    </div>
                                                                </div>
                                                            </div>

                                                        </div>
                                                    </div>
                                                    <div class="col-md-6" style="padding: 10px">
                                                        <div class="cardw" style="padding: 10px">
                                                            {{--<div class="form-group formBox">
                                                                <label class="col-form-label"> Question Title <span style="color: red">*</span></label>
                                                                <div class="formInput">
                                                                    <input type="text" value="" name="question_title" class="form-control" id="campaign_title" placeholder="Question Title" required>
                                                                </div>
                                                            </div>--}}

                                                            <!-- input states -->
                                                            <div class="form-group formBox">
                                                                <label class="col-form-label"> Answer Type <span style="color: red">*</span>
                                                                    {{--<span onclick="getHint()"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-question-circle" viewBox="0 0 16 16">
                                                                        <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"></path>
                                                                        <path d="M5.255 5.786a.237.237 0 0 0 .241.247h.825c.138 0 .248-.113.266-.25.09-.656.54-1.134 1.342-1.134.686 0 1.314.343 1.314 1.168 0 .635-.374.927-.965 1.371-.673.489-1.206 1.06-1.168 1.987l.003.217a.25.25 0 0 0 .25.246h.811a.25.25 0 0 0 .25-.25v-.105c0-.718.273-.927 1.01-1.486.609-.463 1.244-.977 1.244-2.056 0-1.511-1.276-2.241-2.673-2.241-1.267 0-2.655.59-2.75 2.286zm1.557 5.763c0 .533.425.927 1.01.927.609 0 1.028-.394 1.028-.927 0-.552-.42-.94-1.029-.94-.584 0-1.009.388-1.009.94z"></path>
                                                                    </svg></span>--}}
                                                                </label>
                                                                <div class="formInput">
                                                                    <select class="custom-select" name="answer_type" id="answer_type" required>
                                                                        <option value="">Select</option>
                                                                        <option value="mcq">Question with single answer</option>
                                                                        <option value="checkbox">Question With multiple answer</option>
                                                                        <option value="rating">Classification according to grade between 1 to 10</option>
                                                                        {{--<option value="matrix">Matrix</option>--}}
                                                                        <option value="dropdown">List Option With Drop-down</option>
                                                                        {{--<option value="image">Question Option With Image</option>--}}
                                                                        {{--<option value="flash_image">Flash Image</option>--}}
                                                                        <option value="slider">Range Between 1 to 10</option>
                                                                    </select>
                                                                </div>
                                                            </div>

                                                            <div class="form-group formBox">
                                                                <label class="col-form-label"> Text Description <span style="color: red">*</span>

                                                                </label>
                                                                <div class="formInput">
                                                                    <textarea style="width: 100%; min-height: 230px" name="text_description" required>  </textarea>
                                                                </div>
                                                            </div>

                                                        </div>
                                                    </div>
                                                    <div class="col-md-12" style="display: flex;justify-content: space-between;">
                                                        @if($last_question!=null)
                                                            <div class="btn pull-left">
                                                                <a href="/question/{{$last_question[0]}}/edit"><button type="button" id="survey_info" class="btn custom-btn float-left">Back</button></a>
                                                            </div>
                                                        @endif
                                                        @if($last_question==null)
                                                            <div class="btn pull-left">
                                                                <a href="/campaign"><button type="button" id="survey_info" class="btn custom-btn float-left">Exit</button></a>
                                                            </div>
                                                        @endif
                                                        <div class="btn text-right">
                                                            <button type="submit" id="question_info" name="save_question" class="btn custom-btn float-right" value="save_next">Save & Next</button>
                                                        </div>
                                                    </div>
                                                </div>


                                                {{--</div>--}}
                                                @if($last_question!=null || $new_possition>1)
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <div class="card">
                                                                {{--<a style="background-color: royalblue; text-align: center" href="/campaign-question-list/campaign/{{$campaign_id}}">--}}
                                                                <button type="submit" name="save_question" id="question_info" style="background-color: royalblue; text-align: center" class="btn custom-btn" value="save_complete">Save & Complete</button>
                                                                {{--</a>--}}
                                                            </div>

                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="card">
                                                                <button type="submit" name="save_question" style="background-color: royalblue" id="question_info" class="btn custom-btn publish_qus1" value="save_publish">Save & Publish</button>

                                                            </div>

                                                        </div>
                                                    </div>
                                                @endif
                                            <!-- /.card -->
                                                {{--</div>--}}
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                {{--<div class="tab-pane" id="2b">
                                    <h3>We use the class nav-pills instead of nav-tabs which automatically creates a background color for the tab</h3>
                                </div>--}}
                            </div>
                        </div>
                    <!-- /.card -->
                </div>


            </div>
        </div>
        {{--</div><!-- /.container-fluid -->--}}
    </section>
    <!-- /.content -->
</div>

{{--<div class="modal fade" id="myModal" role="dialog">
        <div class="modal-dialog">

            <!-- Modal content-->
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title"></h4>
                </div>
                <div class="modal-body">
                    <p>Your Question Has been Publish Successfully</p>
                </div>
                <div class="modal-footer">
                    --}}{{--<button type="button" class="btn btn-default" data-dismiss="modal">Next</button>--}}{{--
                    <button type="button" class="btn btn-info btn-lg" id="myBtn">Next</button>
                </div>
            </div>

        </div>
    </div>--}}


<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
    <div class="modal-dialog modal-log" role="document">
        <div class="modal-content">
            <div class="modal-header modal-head">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body modal-mainbody">
                <div class="awesome-button-section">
                    <div class="awesome-button">
                        <span class="fa fa-check checked-icon"></span>
                        <h2 class="awesome-heaading">Awesome</h2>
                        <p class="booking-text">Your Question <br> Has been Publish Successfully</p>
                        <button type="button" class="ok-button" id="myBtn">Next</button>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>


{{--<div class="modal fade" id="myModal2" role="dialog">
        <div class="modal-dialog">

            <!-- Modal content-->
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title"></h4>
                </div>
                <div class="modal-body">
                    <p>Please Go to My Campaign List<br> And publish the campaign</p>
                </div>
                <div class="modal-footer">
                    --}}{{--<button type="button" class="btn btn-default" data-dismiss="modal">Next</button>--}}{{--
                    <a href="/campaign"><button type="button">Continue</button></a>
                </div>
            </div>

        </div>
    </div>--}}


<div class="modal fade" id="myModal2" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
    <div class="modal-dialog modal-log" role="document">
        <div class="modal-content">
            <div class="modal-header modal-head">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body modal-mainbody">
                <div class="awesome-button-section">
                    <div class="awesome-button">
                        <span class="fa fa-check checked-icon"></span>
                        <h2 class="awesome-heaading">Awesome</h2>
                        <p class="booking-text">Please Go to My Campaign List<br> And published the campaign</p>

                        <a href="/campaign-question-list/campaign/{{$campaign_id}}"><button type="button" class="ok-button">Continue</button></a>

                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
<div class="modal fade" id="hintModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
    <div class="modal-dialog modal-log" style="max-width: 720px" role="document">
        <div class="modal-content" style="width: 100%">
            <div class="modal-header modal-head">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body modal-mainbody">
                <div class="awesome-button-section">
                    <div class="awesome-button">
                        <span class="fa fa-check checked-icon"></span>
                        <h2 class="awesome-heaading">Sample Question</h2>
                        {{--<p class="booking-text">Please Go to My Campaign List<br> And published the campaign</p>--}}
                        <img id="my_image" src="" alt="Insert link 1 alt text here" />

                        <button type="button" class="ok-button" data-dismiss="modal" aria-label="Close" class="">Close</button>

                    </div>
                </div>
            </div>

        </div>
    </div>
</div>



@endsection
@section('js')
@parent

<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.1/jquery.min.js"></script>
<script src="//maxcdn.bootstrapcdn.com/bootstrap/3.2.0/js/bootstrap.min.js"></script>

<script>
    function getHint() {
        var answerType = $('#answer_type').val();

        if (answerType=='slider'){
            $('#my_image').attr('src','/sample_question/slide.png');
        }else if(answerType=='rating'){
            $('#my_image').attr('src','/sample_question/rating.png');
        }else if(answerType=='image'){
            $('#my_image').attr('src','/sample_question/image.png');
        }else if(answerType=='mcq'){
            $('#my_image').attr('src','/sample_question/mcq.png');
        }else if(answerType=='checkbox'){
            $('#my_image').attr('src','/sample_question/checkbox.png');
        }else if(answerType=='matrix'){
            $('#my_image').attr('src','/sample_question/matrix.png');
        }else if(answerType=='dropdown'){
            $('#my_image').attr('src','/sample_question/dropdown.png');
        }else if(answerType=='text'){
            $('#my_image').attr('src','/sample_question/text.png');
        }else{
            $('#my_image').attr('src','/sample_question/no_image.png');
        }
        $("#hintModal").modal('show');
    }
</script>

<script>

    // function validateForm() {

        // alert('dfdfdf');

        // let x = document.forms["question_data"]["question_option_1_image"].value;
        // if (x == "") {
        //     alert("Name must be filled out");
        //     return false;
        // }
    // }


    $('#answer_type').change(function() {
        var value = $(this).val();
        if (value == 'rating' || value == 'dropdown' || value == 'slider') {
            var ques_div = '<select readonly class="custom-select" name="question_type" id="question_type" required>\n' +
                '<option value="">Select</option>\n' +
                '<option value="single">Single</option>\n' +
                '</select>';
            $('#question_type_div').html(ques_div);
            $("#question_type").val("single");
        }
        if (value == 'image' || value == 'flash_image') {
            // $('.optionSectionImage').removeAttr('hidden');
            var ques_div = '<select class="custom-select" name="question_type" id="question_type" required>\n' +
                '<option value="">Select</option>\n' +
                '<option value="multi">Multi</option>\n' +
                '<option value="single">Single</option>\n' +
                '</select>';
            $('#question_type_div').html(ques_div);


            var image_opt_div =
                `<div class="optionSectionImage" id="optionSectionImage">
                    <div class="form-group formBox">
                        <label class="col-form-label"> Option 1<span style="color: red">*</span></label>
                         <div class="formInput">
                            <input type="text" value="" name="question_option_1" class="form-control" id="question_option_1" placeholder="Question Option 1" required>
                         </div>
                    </div>
                    <div class="form-group formBox">
                        <label class="col-form-label"> Image<span style="color: red">*</span> </label>
                        <div class="row">
                            <div class="formInput col-md-8">
                                <div class="input-fld-img-upload">
                                    <input type="file" accept="image/*" value="" name="question_option_1_image" class="form-control" onclick="resetImage(1)" onchange="show_image(1)" id="question_option_image_1" placeholder="Question Option 1" required>
                                    <label for="question_option_image_1" class="campaign_image_label">
                                        <span>Upload Image</span>
                                    </label>
                                </div>
                            </div>
                            <div class="col-sm-4 formInput">
                                <div class="form-group formBox">
                                    <div class="image elevation-2">
                                        <img src="/assets/images/no_image.png" id="blah_1" class=" img-fluid" alt="Option Image">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
              </div>`;


            // var image_opt_div = '<div class="optionSectionImage" id="optionSectionImage">' +
            //     '<div class="form-group row">' +
            //     '<label class="col-sm-4 col-form-label"> Option 1<span style="color: red">*</span></label>' +
            //     '<div class="col-sm-4">' +
            //     '<input type="text" value="" name="question_option_1" class="form-control" id="question_option_1" placeholder="Question Option 1" required></div></div>' +
            //
            //
            //     '<div class="form-group row">' +
            //     '<label class="col-sm-4 col-form-label"> Image<span style="color: red">*</span></label>' +
            //     '<div class="col-sm-4">' +
            //     '<input type="file" accept="image/*" value="" name="question_option_1_image" class="form-control" onchange="show_image(1)" id="question_option_image_1" placeholder="Question Option 1" required>' +
            //     '</div>' +
            //     '<div class="col-sm-4">' +
            //     '<div class="image" >' +
            //     '<img src="' + '/assets/images/no_image.png' + '" height="80px" width="80px" id="blah_1" class="img-circle elevation-2" alt="Option Image" >' +
            //     '</div></div></div></div>';

            var image_btn_div = '<div class="row" id="op_btn2">' +
                '<div class="col-md-4"></div>' +
                '<div class="optionBtnImage" id="optionBtnImage">' +
                '<div class="col-md-2 optionBtnImage d-flex" id="optionBtnImage">' +
                '<button type="button" class="btn btn-success addImageOption mr-2" id="mydiv" data-myval="1">Add</button>' +
                '<button type="button" class="btn btn-danger float-right removeImageButton" id="mydiv" data-myval="1">X</button>' +
                '</div></div></div>';

            // console.log(image_btn_div);
            $('#op_div').html(image_opt_div);
            $('#op_btn').html(image_btn_div);
            $('#optionSection').remove();
            $('#op_btn1').remove();

            var div_value = $('#mydiv').data('myval');
            if (div_value == 1) {
                $(".removeImageButton").hide();
            } else {
                $(".removeImageButton").show();
            }

        }else if (value == 'emoji') {
            // $('.optionSectionImage').removeAttr('hidden');
            var image_opt_div =
                `<div class="optionSectionImage" id="optionSectionImage">
                    <div class="form-group formBox">
                         <div class="formInput">
                            <input type="hidden" value="1" name="question_option_1" class="form-control" id="question_option_1" placeholder="Question Option 1" required>
                            <input type="hidden" value="2" name="question_option_2" class="form-control" id="question_option_2" placeholder="Question Option 2" required>
                            <input type="hidden" value="3" name="question_option_3" class="form-control" id="question_option_3" placeholder="Question Option 3" required>
                            <input type="hidden" value="4" name="question_option_4" class="form-control" id="question_option_4" placeholder="Question Option 4" required>
                            <input type="hidden" value="5" name="question_option_5" class="form-control" id="question_option_5" placeholder="Question Option 5" required>
                         </div>
                    </div>
                    <div class="form-group formBox">
                        <label class="col-form-label"> Emoji </label>
                        <div class="row">
                            <div class="col-md-12">
                               <div class="formBox-img-wrp">
                                  <ul class="clearfix">
                                     <li>
                                         <div class="form-group formBox">
                                            <div class="emoji_image">
                                                <img src="/assets/images/emoji_5.png" id="blah_1" class=" img-fluid" alt="Option Image">
                                            </div>
                                        </div>
                                    </li>
                                       <li>
                                         <div class="form-group formBox">
                                            <div class="emoji_image">
                                                <img src="/assets/images/emoji_4.png" id="blah_1" class=" img-fluid" alt="Option Image">
                                            </div>
                                        </div>
                                    </li>
                                    <li>
                                         <div class="form-group formBox">
                                            <div class="emoji_image">
                                                <img src="/assets/images/emoji_3.png" id="blah_1" class=" img-fluid" alt="Option Image">
                                            </div>
                                        </div>
                                    </li>
                                       <li>
                                         <div class="form-group formBox">
                                            <div class="emoji_image">
                                                <img src="/assets/images/emoji_2.png" id="blah_1" class=" img-fluid" alt="Option Image">
                                            </div>
                                        </div>
                                    </li>
                                       <li>
                                         <div class="form-group formBox">
                                            <div class="emoji_image">
                                                <img src="/assets/images/emoji_1.png" id="blah_1" class=" img-fluid" alt="Option Image">
                                            </div>
                                        </div>
                                    </li>
                                  </ul>
                               </div>
                            </div>
                        </div>
                    </div>
              </div>`;





            // console.log(image_btn_div);
            $('#op_div').html(image_opt_div);
            // $('#op_btn').html(image_btn_div);
            $('#optionSection').remove();
            $('#op_btn1').remove();



        }else if(value == 'text' || value == 'audio'){
            var option_div = `<div class="optionSection" id="optionSection">
                <div class="form-group formBox">                
              </div>`;

            var btn_div = '<div class="row" id="op_btn1">' +
                '<div class="col-md-4"></div>' +
                '</div>';

            console.log(btn_div);
            $('#op_div').html(option_div);
            $('#op_btn').html(btn_div);
            $('#optionSectionImage').remove();
            $('#op_btn2').remove();

            var div_value = $('#mydiv').data('myval');
            if (div_value == 1) {
                $(".removeButton").hide();
            } else {
                $(".removeButton").show();
            }
        } else {
            if (value != 'rating' && value != 'dropdown' && value != 'slider') {
                var ques_div = '<select class="custom-select" name="question_type" id="question_type" required>\n' +
                    '<option value="">Select</option>\n' +
                    '<option value="multi">Multi</option>\n' +
                    '<option value="single">Single</option>\n' +
                    '</select>';
                $('#question_type_div').html(ques_div);
            }



            var option_div = `<div class="optionSection" id="optionSection">
                <div class="form-group formBox">
                <label class="col-form-label"> Option 1<span style="color: red">*</span></label>
                 <div class="formInput">
                    <input type="text" value="" name="question_option_1" class="form-control" id="question_option_1" placeholder="Question Option 1" required>
                  </div>
                 </div>
              </div>`;

            var btn_div = '<div class="row" id="op_btn1">' +
                '<div class="col-md-4"></div>' +
                '<div class="optionBtnImage" id="optionBtnImage">' +
                '<div class="col-md-2 optionBtnImage d-flex" id="optionBtnImage">' +
                '<button type="button" class="btn btn-success addnewOption mr-2" id="mydiv" data-myval="1">Add</button>' +
                '<button type="button" class="btn btn-danger float-right removeButton" id="mydiv" data-myval="1">X</button>' +
                '</div></div></div>';

            console.log(btn_div);
            $('#op_div').html(option_div);
            $('#op_btn').html(btn_div);
            $('#optionSectionImage').remove();
            $('#op_btn2').remove();

            var div_value = $('#mydiv').data('myval');
            if (div_value == 1) {
                $(".removeButton").hide();
            } else {
                $(".removeButton").show();
            }
        }
    });

    function show_image(id) {
        var file_id = '#question_option_image_' + id;
        var image_id = 'blah_' + id;
        var file = $(file_id + "[type=file]").get(0).files[0];
        if (file) {
            document.getElementById(image_id).src = URL.createObjectURL(file)
        }
    }

    function resetImage(id) {
        var image_id = 'blah_' + id;
        document.getElementById(image_id).src="{{asset('/assets/images/no_image.png')}}";
        // alert(id);
    }
</script>



<script>
    var div_value = $('#mydiv').data('myval');
    if (div_value == 1) {
        $(".removeButton").hide();
    } else {
        $(".removeButton").show();
    }

    $(document).on('click', '.addnewOption', function() {
        var a = $('#mydiv').data('myval'); //getter
        a += 1;
        $('#mydiv').data('myval', a);
        $(".removeButton").show();


        $(".optionSection").append(`<div id='optionParents_${a}' class="form-group formBox">
            <label class="col-form-label"> Option ${a}<span style="color: red">*</span></label>
        <div class="formInput">
            <input type="text" value="" name="question_option_${a}" class="form-control" id="question_option_${a}" placeholder="Question Option ${a}" required>
        </div>
        </div>`);

        if (a == 11) {
            $(".addnewOption").hide();
        }

    });

    $(document).on('click', '.removeButton', function() {
        // var r = confirm("Are you sure you want to delete?");
        swal({
            title: "Are you sure?",
            text: "You Want To Delete!",
            icon: "success",
            buttons: [
                'No',
                'Yes, I am sure!'
            ],
            dangerMode: true,
            confirmButtonColor: "#ce367f",
        }).then(function(isConfirm) {
            if (isConfirm) {
                var a = $('#mydiv').data('myval'); //getter
                $('#optionParents_' + a).remove();
                a -= 1;
                $('#mydiv').data('myval', a);
                if (a == 1) {
                    $(".removeButton").hide();
                }
                if (a < 11) {
                    $(".addnewOption").show();
                }
            } else {
                // swal("Cancelled", "", "error");
                return false;
            }
        })
        /*if (r == false) {
            return false;
        }*/


    });
</script>
<script>
    var div_value = $('#mydiv').data('myval');
    if (div_value == 1) {
        $(".removeImageButton").hide();
    } else {
        $(".removeImageButton").show();
    }



    $(document).on('click', '.addImageOption', function() {
        var a = $('#mydiv').data('myval'); //getter
        a += 1;
        $('#mydiv').data('myval', a);
        $(".removeImageButton").show();
        // $(".optionSectionImage").append('<div class="optionSectionImage_' + a + '" id="optionSectionImage_' + a + '">' +
        //     '<div class="form-group row">' +
        //     '<label class="col-sm-4 col-form-label"> Option ' + a + '</label>' +
        //     '<div class="col-sm-4">' +
        //     '<input type="text" value="" name="question_option_' + a + '" class="form-control" id="question_option_' + a + '" placeholder="Question Option ' + a + '"></div></div>' +
        //     '<div class="form-group row">' +
        //     '<label class="col-sm-4 col-form-label"> Image</label>' +
        //     '<div class="col-sm-4">' +
        //     '<input type="file" accept="image/*" value="" name="question_option_' + a + '_image" onchange="show_image(' + a + ')" class="form-control question_image_' + a + '" id="question_option_image_' + a + '" placeholder="Question Image">' +
        //     '</div>' +
        //     '<div class="col-sm-4">' +
        //     '<div class="image">' +
        //     '<img src="' + '/assets/images/no_image.png' + '" height="80px" width="80px" id="blah_' + a + '" class="img-circle elevation-2" alt="Option Image" >' +
        //     '</div></div></div></div>');




        $(".optionSectionImage").append(`
                    <div class="optionSectionImage_${a}" id="optionSectionImage_${a}">
                        <div class="form-group formBox">
                        <label class="col-form-label"> Option ${a}<span style="color: red">*</span></label>
                         <div class="formInput">
                            <input type="text" value="" name="question_option_${a}" class="form-control" id="question_option_${a}" placeholder="Question Option ${a}" required>
                         </div>
                    </div>
                    <div class="form-group formBox">
                        <label class="col-form-label" > Campaign Image<span style="color: red">*</span> </label>
                        <div class="row">
                            <div class="formInput col-md-8">
                                <div class="input-fld-img-upload">
                                    <input type="file" accept="image/*" value="" name="question_option_${a}_image" class="form-control" onclick="resetImage(${a})" onchange="show_image(${a})" id="question_option_image_${a}" placeholder="Question Option ${a}" required>
                                    <label for="question_option_image_${a}" class="campaign_image_label">
                                        <span>Upload Image</span>
                                    </label>
                                </div>
                            </div>

                            <div class="col-sm-4 formInput">
                                <div class="form-group formBox">
                                    <div class="image elevation-2">
                                        <img src="/assets/images/no_image.png" id="blah_${a}" class=" img-fluid" alt="Option Image">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>`);




        if (a == 11) {
            $(".addImageOption").hide();
        }

    });

    $(document).on('click', '.removeImageButton', function() {
        // var r = confirm("Are you sure you want to delete?");
        swal({
            title: "Are you sure?",
            text: "You Want To Delete!",
            icon: "success",
            buttons: [
                'No',
                'Yes, I am sure!'
            ],
            dangerMode: true,
            confirmButtonColor: "#ce367f",
        }).then(function(isConfirm) {
            if (isConfirm) {
                var a = $('#mydiv').data('myval'); //getter
                $('#optionSectionImage_' + a).remove();
                a -= 1;
                $('#mydiv').data('myval', a);
                if (a == 1) {
                    $(".removeImageButton").hide();
                }
                if (a < 11) {
                    $(".addImageOption").show();
                }
            } else {
                // swal("Cancelled", "", "error");
                return false;
            }
        })
        /*if (r == false) {
            return false;
        }*/


    });
</script>
<script>
    /*$(function () {
        $('#question_data').validate({


            rules: {
                question_option_1_image: {
                    required: true
                },
                // slider_image: {
                //     required: true
                // },
                // slider_web_image: {
                //     required: true
                // },
            },



            /!*highlight: function (element) {
                $(element).closest('.form-group').removeClass('has-success').addClass('has-error');
            },
            unhighlight: function (element) {
                $(element).closest('.form-group').removeClass('has-error').addClass('has-success');
            },
            errorElement: 'span',
            errorClass: 'help-block',
            errorPlacement: function (error, element) {
                if (element.parent('.input-group').length) {
                    error.insertAfter(element.parent());
                } else {
                    error.insertAfter(element);
                    element.attr("placeholder",error.text());
                }
            }*!/
        });
    })*/
</script>
<script>
    $('.publish_qus').click(function(event) {
        // if (confirm('Are you sure you want to Publish this?')) {

        swal({
            title: "Are you sure?",
            text: "You Want To Publish!",
            icon: "success",
            buttons: [
                'No!',
                'Yes, I am sure!'
            ],
            dangerMode: true,
            confirmButtonColor: "#ce367f",
        }).then(function(isConfirm) {
            if (isConfirm) {
                $.ajax({
                    url: '/publish-question',
                    type: "GET",
                    success: function(data) {
                        console.log(data);
                        $("#myModal").modal();
                    }
                });
            } else {
                // swal("Cancelled", "", "error");
            }
        })

        // }
    });

    $(document).ready(function() {
        $("#myBtn").click(function() {
            $('#myModal').hide();
            $("#myModal2").modal();
        });
    });
</script>



    <script>
        // $("#question_data").submit(function(e) {
        //     e.preventDefault(); // avoid to execute the actual submit of the form.
        //     var form = $(this);
        //     var actionUrl = form.attr('action');
        //     var formData = new FormData(this);
        //     console.log(actionUrl);
        //
        //
        //
        //     $.ajax({
        //         type: "POST",
        //         url: actionUrl,
        //         data: formData, // serializes the form's elements.
        //         success: function(data) {
        //             console.log(data); // show response from the php script.
        //             $('#modalDescription').modal('hide');
        //             $('#modalSuccess').modal('show');
        //         },
        //         cache: false,
        //         contentType: false,
        //         processData: false
        //     });
        //
        // });
        jQuery( document ).ready( function( $ ) {

            $("#question_data button").click(function(ev){
                // var form = $(this);
                // var formData = new FormData(this);
                // ev.preventDefault()// cancel form submission
                if($(this).attr("value")=="save_next"){
                //     var url = '/question';
                //     $.ajax({
                //         type: "POST",
                //         url: actionUrl,
                //         data: formData, // serializes the form's elements.
                //         success: function(data) {
                //             console.log(data); // show response from the php script.
                //             // $('#modalDescription').modal('hide');
                //             // $('#modalSuccess').modal('show');
                //         },
                //         cache: false,
                //         contentType: false,
                //         processData: false
                //     });
                }
                if($(this).attr("value")=="save_complete"){
                    // alert('complete');
                }
                if($(this).attr("value")=="save_publish"){
                    // alert('publish');
                }
                // $("#my-form").submit(); if you want to submit the form
            });
        });

        // let form = document.getElementById("question_data");
        // form.addEventListener("submit", handleSubmit);
        //
        // function handleSubmit(event) {
        //     event.preventDefault()
        //     submitter = event.submitter.value
        //     switch (submitter) {
        //         case "save_next":
        //             alert(1)
        //             break;
        //         case "save_complete":
        //             alert(2)
        //             break;
        //         case "save_publish":
        //             alert(3)
        //             break;
        //     }
        //
        // }


    </script>
@endsection