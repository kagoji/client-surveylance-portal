@extends('layouts.master')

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
            color : black;
            /*background-color: #428bca;*/
            padding : 5px 15px;
        }
        .tab-menu .card-body{
            padding: 20px 0;
        }
        .tab-menu{
            max-width: 100%;
            padding-top: 30px;
        }

        .formInput h4{
            color: #000;
        }
        .tab-menu ul{
            margin: 0 -5px;
            padding-left: 14px;
        }
        /*.tab-menu ul li{*/
        /*padding: 0 5px;*/
        /*}*/
        .tab-menu ul li a {
            font-size: 14px;
            line-height: 1;
            color: #fff;
            background: #ce367f;
            padding: 8px 10px;
            border-radius:0 !important;
            border: 1px solid;
        }
        .tab-menu ul li.active a{
            background: #4169e1;
        }
        .pagination{
            padding:0 !important;
        }
        .pagination li span,
        .pagination li {
            width: 30px;
            height: 30px;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        @media(max-width:767px){
            .question__btn ul {
                margin: 0 -5px;
                padding-left: 14px;
                display: block;
                text-align: center;
            }
            .question__btn li {
                padding-bottom: 10px;
                width: 50%;
                float: left;
            }
            .tab-menu ul li a,
            .question__btn li a{
                display: block;
                font-size:13px;
            }
        }



        /*tree view css*/
        ul, #myUL {
            list-style-type: none;
        }

        #myUL {
            margin: 0;
            padding: 0;
        }

        .caret {
            cursor: pointer;
            -webkit-user-select: none; /* Safari 3.1+ */
            -moz-user-select: none; /* Firefox 2+ */
            -ms-user-select: none; /* IE 10+ */
            user-select: none;
            position: relative;
            padding-left: 25px;
        }

        /*.caret::before {*/
        /*    content: "\25B6";*/
        /*    color: black;*/
        /*    display: inline-block;*/
        /*    margin-right: 6px;*/
        /*}*/
        .caret::before{
            content: "\f0da"!important;
            font-family: 'Font Awesome 5 Free';
            font-weight: 600;
            color: #fff;
            font-size: 14px;
            position: absolute;
            top: 1px;
            left: 2px;
            line-height: 18px;
            width: 17px;
            height: 17px;
            background: #ce367f;
            /*background: #fdb827;*/
            text-align: center;
        }

        .caret-down::before {
            -ms-transform: rotate(90deg); /* IE 9 */
            -webkit-transform: rotate(90deg); /* Safari */'
        transform: rotate(90deg);
        }

        .nested {
            display: none;
        }

        .active {
            display: block;
        }
        .notActive {
            position: relative;
            padding-left: 25px;
        }
        .notActive::before {
            content:none;
        }
        .notActive::after {
            content: "\f0da"!important;
            font-family: 'Font Awesome 5 Free';
            font-weight: 600;
            color: #fff;
            font-size: 14px;
            position: absolute;
            top: 1px;
            left: 2px;
            line-height: 18px;
            width: 17px;
            height: 17px;
            background: #fcb603;
            /*background: #fdb827;*/
            text-align: center;
        }
        #myUL li ul{
            padding: 5px 0 5px 40px !important;
        }


    </style>

    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="default-colour">Question List</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            {{--<li class="breadcrumb-item"><a href="/home">Home</a></li>
                            <li class="breadcrumb-item active">Question</li>--}}
                        </ol>
                    </div>
                </div>
            </div><!-- /.container-fluid -->
        </section>

        <!-- Main content -->
        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <div class="row d-flex align-items-center">
                                    <div class="col-md-6">

                                        <div class="card-body" style="margin-left: -20px;">
                                            <form id="campaign_data" action="/search-conditional-question" method="get" enctype="multipart/form-data">
                                                {!! csrf_field() !!}

                                                <div class="row">
                                                    <div class="col-md-4">
                                                        <?php
                                                        $status = isset($_GET['question_published_status'])?$_GET['question_published_status']:'' ;
                                                        $campaign_id = isset($_GET['campaign_id'])?$_GET['campaign_id']:'' ;
                                                        ?>

                                                        <select class="form-control search-select" name="question_published_status" id="question_published_status">
                                                            <option value="">Select All Status </option>
                                                            <option value="{{ old('question_published_status','1') }}" {{ $status == '1' ? 'selected' : '' }}>Published</option>
                                                            <option value="{{ old('question_published_status','0') }}" {{ $status == '0' ? 'selected' : '' }}>Unpublished</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <select class="custom-select search-select" name="campaign_id" id="campaign_id">
                                                            <option value="">Select All Campaign</option>
                                                            @foreach($campaigns as $campaign)
                                                                <option value="{{ old('campaign_id',$campaign->id) }}" {{ $campaign_id == $campaign->id ? 'selected' : '' }}>{{$campaign->campaign_title}}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    <div class="col-md-2 left" style="max-width: inherit !important;">
                                                        <button type="submit" id="survey_info" class="btn custom-btn-search float-right mbMargin">SEARCH</button>
                                                    </div>
                                                </div>

                                            </form>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        {{--<a href="/question-create"><button class="custom-btn btn float-right"><b>+</b> CREATE QUESTIONNAIRE</button></a>--}}
                                        {{--<a href="/question-campaign"><button class="custom-btn btn float-right"><b>+</b> CREATE QUESTIONNAIRE</button></a>--}}
                                        <a href="/question/create?campaign_category={{isset($campaign_detail->id)?$campaign_detail->id:''}}"><button class="custom-btn btn float-right"><b>+</b> CREATE QUESTIONNAIRE</button></a>
                                    </div>
                                </div>
                            </div>
                        @include('layouts.msg')
                            <!-- /.card-header -->
                            <div id="exTab3" class="container tab-menu clearfix">
                            <ul  class="nav nav-pills question__btn clearfix">
                                <li class="active">
                                    <a  href="#1b" data-toggle="tab">Question</a>
                                </li>
                                <li>
                                    <a href="#2b" data-toggle="tab">Conditional Question</a>
                                </li>
                                <li>
                                    <a href="#3b" data-toggle="tab">Conditional Question Tree View</a>
                                </li>

                            </ul>


                                <div class="card-body">
                                <div class="tab-content clearfix">

                                    {{--QUESTION TAB--}}

                                    <div class="row tab-pane active" id="1b">


                                        <div class="table-responsive">
                                <table id="dtHorizontalExample" class="table table-striped table-bordered table-sm <?php echo count($questions) < 2 ? 'table_min_height':''  ?>" cellspacing="0" width="100%">
                                    <thead style="white-space: nowrap;">
                                    <tr>
                                        <th style="width: 10px">SERIAL</th>
                                        <th>CAMPAIGN NAME</th>
                                        <th>QUESTION TITLE</th>
                                        <th>QUESTION TYPE</th>
                                        <th>ANSWER TYPE</th>
                                        <th>QUESTION POSITION</th>
                                        <th>QUESTION POINT</th>
                                        <th>CSAT</th>
                                        <th>NPS</th>
                                        <th>CES</th>
                                        <th>STATUS</th>
                                        <th style="width: 160px">OPTION</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @forelse($questions as $key=>$question)
                                    <tr>
                                        <td>{{ $questions->firstItem() + $key }}</td>
                                        <td><span style="color: #CE367F">{{$question->campaign_name }}</span></td>
                                        <td>{{$question->question_title}}</td>
                                        <td>{{$question->question_type}}</td>
                                        <td>{{$question->answer_type}}</td>
                                        <td>{{$question->question_position}}</td>
                                        <td>{{$question->question_points}}</td>
                                        <td>{{$question->is_csat==0?'No':'Yes'}}</td>
                                        <td>{{$question->is_nps==0?'No':'Yes'}}</td>
                                        <td>{{$question->is_ces==0?'No':'Yes'}}</td>
                                        <td style="color:{{$question->question_published_status==1?'Green':'Red'}} ">{{$question->question_published_status==1?'Publish':'Unpublish'}}</td>

                                        <td>
                                            <form action="/question/{{$question->id}}" id="delete_form_{{$key}}" method="POST">
                                                @csrf
                                                @method('delete')




                                                <div class="nav-item dropdown">
                                                    <a class="nav-link" data-toggle="dropdown" href="#">
                                                        <button class="btn-sm btn-purple dropdown-toggle">
                                                            {{--<i class="fa fa-wrench"></i>--}}
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-gear" viewBox="0 0 16 16">
                                                                <path d="M8 4.754a3.246 3.246 0 1 0 0 6.492 3.246 3.246 0 0 0 0-6.492zM5.754 8a2.246 2.246 0 1 1 4.492 0 2.246 2.246 0 0 1-4.492 0z"></path>
                                                                <path d="M9.796 1.343c-.527-1.79-3.065-1.79-3.592 0l-.094.319a.873.873 0 0 1-1.255.52l-.292-.16c-1.64-.892-3.433.902-2.54 2.541l.159.292a.873.873 0 0 1-.52 1.255l-.319.094c-1.79.527-1.79 3.065 0 3.592l.319.094a.873.873 0 0 1 .52 1.255l-.16.292c-.892 1.64.901 3.434 2.541 2.54l.292-.159a.873.873 0 0 1 1.255.52l.094.319c.527 1.79 3.065 1.79 3.592 0l.094-.319a.873.873 0 0 1 1.255-.52l.292.16c1.64.893 3.434-.902 2.54-2.541l-.159-.292a.873.873 0 0 1 .52-1.255l.319-.094c1.79-.527 1.79-3.065 0-3.592l-.319-.094a.873.873 0 0 1-.52-1.255l.16-.292c.893-1.64-.902-3.433-2.541-2.54l-.292.159a.873.873 0 0 1-1.255-.52l-.094-.319zm-2.633.283c.246-.835 1.428-.835 1.674 0l.094.319a1.873 1.873 0 0 0 2.693 1.115l.291-.16c.764-.415 1.6.42 1.184 1.185l-.159.292a1.873 1.873 0 0 0 1.116 2.692l.318.094c.835.246.835 1.428 0 1.674l-.319.094a1.873 1.873 0 0 0-1.115 2.693l.16.291c.415.764-.42 1.6-1.185 1.184l-.291-.159a1.873 1.873 0 0 0-2.693 1.116l-.094.318c-.246.835-1.428.835-1.674 0l-.094-.319a1.873 1.873 0 0 0-2.692-1.115l-.292.16c-.764.415-1.6-.42-1.184-1.185l.159-.291A1.873 1.873 0 0 0 1.945 8.93l-.319-.094c-.835-.246-.835-1.428 0-1.674l.319-.094A1.873 1.873 0 0 0 3.06 4.377l-.16-.292c-.415-.764.42-1.6 1.185-1.184l.292.159a1.873 1.873 0 0 0 2.692-1.115l.094-.319z"></path>
                                                            </svg>
                                                            Action <span class="caret"></span></button>

                                                    </a>
                                                    <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">

                                                        <a href="/question-edit/{{$question->id}}" class="dropdown-item">
                                                            <i class="fa fa-edit"></i> Edit
                                                        </a>

                                                        <div class="dropdown-divider"></div>

                                                        @if($question->question_published_status == 0)
                                                            <a class="dropdown-item" style="cursor: pointer" onclick="return publishbox('{{$question->id}}?active=0','Do you want to publish the item!')"  title="Click for Publish">
                                                                <i class="fa fa-unlock"></i> Published
                                                            </a>
                                                        @else
                                                            <a class="dropdown-item" style="cursor: pointer" onclick="return publishbox('{{$question->id}}?active=1','Do you want to unpublish the item!')" title="Click for Unpublish">
                                                                <i class="fa fa-lock"></i> Unpublished
                                                            </a>
                                                        @endif

                                                        <div class="dropdown-divider"></div>

                                                        <a class="dropdown-item submit" onclick="deleteBox({{$key}})" type="submit">
                                                            <i class="fa fa-trash"></i> Delete
                                                        </a>

                                                        <div class="dropdown-divider"></div>

                                                        @if(isset($question->is_conditional_question) && ($question->is_conditional_question == "1"))
                                                            <a class="dropdown-item submit" href="{{url('/conditional/question/create/'.$question->question_campaign_id.'/'.$question->id)}}"><i class="fa fa-edit"></i> Conditional Question</a>
                                                        @endif
                                                    </div>
                                                </div>


                                            </form>
                                        </td>
                                    </tr>
                                    @empty
                                        <tr><td colspan="12">No data found!</td></tr>
                                    @endforelse

                                    </tbody>
                                </table>
                                </div>
                                        {{--</div>--}}
                                        <div class="card-footer clearfix">
                                            {{-- {{ $questions->links() }} --}}
                                            {{ $questions->appends(['query' => request('query')])->links() }}
                                        </div>

                                    </div>

                                    {{--Conditional QUESTION TAB--}}

                                    <div class="row tab-pane" id="2b">
                                        {{--<div class="card-body">--}}

                                        <div class="table-responsive">
                                            <table id="dtHorizontalExample" class="table table-striped table-bordered table-sm <?php echo count($questions) < 2 ? 'table_min_height':''  ?>" cellspacing="0" width="100%">
                                                <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>Campaign Name</th>
                                                    <th>Question Title</th>
                                                    <th>Option 1</th>
                                                    <th>Question 1</th>
                                                    <th>Option 2</th>
                                                    <th>Question 2</th>
                                                    <th>Option 3</th>
                                                    <th>Question 3</th>
                                                    <th>Option 4</th>
                                                    <th>Question 4</th>
                                                    <th>Option 5</th>
                                                    <th>Question 5</th>
                                                    <th>Option 6</th>
                                                    <th>Question 6</th>
                                                    <!-- <th>Option 7</th>
                                                    <th>Question 7</th>
                                                    <th>Option 8</th>
                                                    <th>Question 8</th>
                                                    <th>Option 9</th>
                                                    <th>Question 9</th>
                                                    <th>Option 10</th>
                                                    <th>Question 10</th>
                                                    <th>Option 11</th>
                                                    <th>Question 11</th> -->
                                                    <th>Status</th>
                                                    <th>Action</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                @if(!empty($all_content) && count($all_content) > 0)
                                                    @foreach($all_content as $key => $question)
                                                        <tr>
                                                            <td>{{($key+1)}}</td>
                                                            <td>{{$question->question_campaign_name}}</td>
                                                            <td>{{$question->question_title}}</td>
                                                            <td>{{$question->question_option_1}}</td>
                                                            @if(!empty($question->question_for_option_1))
                                                                @php
                                                                    $question_1_info =\App\Question::getSingleQuestion($question->question_for_option_1);
                                                                @endphp
                                                            @endif
                                                            <td>{{isset($question_1_info->question_title)? $question_1_info->question_title : ''}}</td>
                                                            <td>{{$question->question_option_2}}</td>
                                                            @if(!empty($question->question_for_option_2))
                                                                @php
                                                                    $question_2_info =\App\Question::getSingleQuestion($question->question_for_option_2);
                                                                @endphp
                                                            @endif
                                                            <td>{{isset($question_2_info->question_title)? $question_2_info->question_title : ''}}</td>
                                                            <td>{{$question->question_option_3}}</td>
                                                            @if(!empty($question->question_for_option_3))
                                                                @php
                                                                    $question_3_info =\App\Question::getSingleQuestion($question->question_for_option_3);
                                                                @endphp
                                                            @endif
                                                            <td>{{isset($question_3_info->question_title)? $question_3_info->question_title : ''}}</td>
                                                            <td>{{$question->question_option_4}}</td>
                                                            @if(!empty($question->question_for_option_4))
                                                                @php
                                                                    $question_4_info =\App\Question::getSingleQuestion($question->question_for_option_4);
                                                                @endphp
                                                            @endif
                                                            <td>{{isset($question_4_info->question_title)? $question_4_info->question_title : ''}}</td>
                                                            <td>{{$question->question_option_5}}</td>
                                                            @if(!empty($question->question_for_option_5))
                                                                @php
                                                                    $question_5_info =\App\Question::getSingleQuestion($question->question_for_option_5);
                                                                @endphp
                                                            @endif
                                                            <td>{{isset($question_5_info->question_title)? $question_5_info->question_title : ''}}</td>
                                                            <td>{{$question->question_option_6}}</td>
                                                            @if(!empty($question->question_for_option_6))
                                                                @php
                                                                    $question_6_info =\App\Question::getSingleQuestion($question->question_for_option_6);
                                                                @endphp
                                                            @endif
                                                            <td>{{isset($question_6_info->question_title)? $question_6_info->question_title : ''}}</td>
                                                        <!-- <td>{{$question->question_option_7}}</td>
                                        @if(!empty($question->question_for_option_7))
                                                            @php
                                                                $question_7_info =\App\Question::getSingleQuestion($question->question_for_option_7);
                                                            @endphp
                                                        @endif
                                                                <td>{{isset($question_7_info->question_title)? $question_7_info->question_title : ''}}</td>
                                        <td>{{$question->question_option_8}}</td>
                                        @if(!empty($question->question_for_option_8))
                                                            @php
                                                                $question_8_info =\App\Question::getSingleQuestion($question->question_for_option_8);
                                                            @endphp
                                                        @endif
                                                                <td>{{isset($question_8_info->question_title)? $question_8_info->question_title : ''}}</td>
                                        <td>{{$question->question_option_9}}</td>
                                        @if(!empty($question->question_for_option_9))
                                                            @php
                                                                $question_9_info =\App\Question::getSingleQuestion($question->question_for_option_9);
                                                            @endphp
                                                        @endif
                                                                <td>{{isset($question_9_info->question_title)? $question_9_info->question_title : ''}}</td>
                                        <td>{{$question->question_option_10}}</td>
                                        @if(!empty($question->question_for_option_10))
                                                            @php
                                                                $question_10_info =\App\Question::getSingleQuestion($question->question_for_option_10);
                                                            @endphp
                                                        @endif
                                                                <td>{{isset($question_10_info->question_title)? $question_10_info->question_title : ''}}</td>
                                        <td>{{$question->question_option_11}}</td>
                                        @if(!empty($question->question_for_option_11))
                                                            @php
                                                                $question_11_info =\App\Question::getSingleQuestion($question->question_for_option_11);
                                                            @endphp
                                                        @endif
                                                                <td>{{isset($question_11_info->question_title)? $question_11_info->question_title : ''}}</td> -->
                                                            <td>
                                                                @if($question->conditional_question_status == 1)
                                                                    <span class="label label-success">
                                                                        Published
                                                                    </span>
                                                                @else
                                                                    <span class="label label-danger">
                                                                        Un-published
                                                                    </span>
                                                                @endif
                                                            </td>

                                                            <td>
                                                                <form action="/conditional/question/delete/id-{{$question->id}}" id="delete_form_{{$key}}" method="POST">
                                                                    @csrf
                                                                    @method('delete')




                                                                    <div class="nav-item dropdown">
                                                                        <a class="nav-link" data-toggle="dropdown" href="#">
                                                                            <button class="btn-sm btn-purple dropdown-toggle">
                                                                                {{--<i class="fa fa-wrench"></i>--}}
                                                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-gear" viewBox="0 0 16 16">
                                                                                    <path d="M8 4.754a3.246 3.246 0 1 0 0 6.492 3.246 3.246 0 0 0 0-6.492zM5.754 8a2.246 2.246 0 1 1 4.492 0 2.246 2.246 0 0 1-4.492 0z"></path>
                                                                                    <path d="M9.796 1.343c-.527-1.79-3.065-1.79-3.592 0l-.094.319a.873.873 0 0 1-1.255.52l-.292-.16c-1.64-.892-3.433.902-2.54 2.541l.159.292a.873.873 0 0 1-.52 1.255l-.319.094c-1.79.527-1.79 3.065 0 3.592l.319.094a.873.873 0 0 1 .52 1.255l-.16.292c-.892 1.64.901 3.434 2.541 2.54l.292-.159a.873.873 0 0 1 1.255.52l.094.319c.527 1.79 3.065 1.79 3.592 0l.094-.319a.873.873 0 0 1 1.255-.52l.292.16c1.64.893 3.434-.902 2.54-2.541l-.159-.292a.873.873 0 0 1 .52-1.255l.319-.094c1.79-.527 1.79-3.065 0-3.592l-.319-.094a.873.873 0 0 1-.52-1.255l.16-.292c.893-1.64-.902-3.433-2.541-2.54l-.292.159a.873.873 0 0 1-1.255-.52l-.094-.319zm-2.633.283c.246-.835 1.428-.835 1.674 0l.094.319a1.873 1.873 0 0 0 2.693 1.115l.291-.16c.764-.415 1.6.42 1.184 1.185l-.159.292a1.873 1.873 0 0 0 1.116 2.692l.318.094c.835.246.835 1.428 0 1.674l-.319.094a1.873 1.873 0 0 0-1.115 2.693l.16.291c.415.764-.42 1.6-1.185 1.184l-.291-.159a1.873 1.873 0 0 0-2.693 1.116l-.094.318c-.246.835-1.428.835-1.674 0l-.094-.319a1.873 1.873 0 0 0-2.692-1.115l-.292.16c-.764.415-1.6-.42-1.184-1.185l.159-.291A1.873 1.873 0 0 0 1.945 8.93l-.319-.094c-.835-.246-.835-1.428 0-1.674l.319-.094A1.873 1.873 0 0 0 3.06 4.377l-.16-.292c-.415-.764.42-1.6 1.185-1.184l.292.159a1.873 1.873 0 0 0 2.692-1.115l.094-.319z"></path>
                                                                                </svg>
                                                                                Action <span class="caret"></span></button>

                                                                        </a>
                                                                        <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">


                                                                            <a href="{{url('/conditional/question/edit/id-'.$question->id.'/'.$question->conditional_question_campaign_id.'/'.$question->conditional_question_id)}}" class="dropdown-item">
                                                                                <i class="fa fa-edit"></i> Edit
                                                                            </a>
                                                                            <div class="dropdown-divider"></div>




                                                                            @if($question->conditional_question_status == 0)
                                                                                <a class="dropdown-item" style="cursor: pointer" onclick="return conditionPublishbox('{{$question->id}}','1','Do you want to publish the item!')"  title="Click for Publish">
                                                                                    <i class="fa fa-unlock"></i> Published
                                                                                </a>
                                                                            @else
                                                                                <a class="dropdown-item" style="cursor: pointer" onclick="return conditionPublishbox('{{$question->id}}','0','Do you want to unpublish the item!')" title="Click for Unpublish">
                                                                                    <i class="fa fa-lock"></i> Unpublished
                                                                                </a>
                                                                            @endif




                                                                            <div class="dropdown-divider"></div>

                                                                            <a class="dropdown-item" style="cursor: pointer" onclick="return conditionDeleteBox('{{$question->id}}','Do you want to delete the item!')" title="Click for Delete">
                                                                                <i class="fa fa-trash"></i> Delete
                                                                            </a>

                                                                            {{--<a class="dropdown-item submit" onclick="conditionDeleteBox({{$key}})" type="submit">
                                                                                <i class="fa fa-trash"></i> Delete
                                                                            </a>--}}


                                                                        </div>
                                                                    </div>


                                                                </form>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                @else
                                                    <tr class="text-center">
                                                        <td colspan="17">No Data available</td>
                                                    </tr>
                                                @endif
                                                </tbody>
                                            </table>
                                        </div>
                                        {{--</div>--}}
                                        <div class="card-footer clearfix">
                                            {{ $all_content->links() }}
                                        </div>

                                    </div>

                                    {{--Conditional QUESTION TREE VIEW TAB--}}

                                    <div class="row tab-pane" id="3b">

                                        <button hidden type="button" class="btn btn-success addnewOption mr-2" id="mydiv" data-myval="20000">Add</button>
                                        {{--<div class="card-body">--}}

                                        {{--<ul id="myUL">
                                            <li><span class="caret">Beverages</span>
                                                <ul class="nested">
                                                    <li>Water</li>
                                                    <li>Coffee</li>
                                                    <li><span class="caret">Tea</span>
                                                        <ul class="nested">
                                                            <li>Black Tea</li>
                                                            <li>White Tea</li>
                                                            <li><span class="caret">Green Tea</span>
                                                                <ul class="nested">
                                                                    <li>Sencha</li>
                                                                    <li>Gyokuro</li>
                                                                    <li>Matcha</li>
                                                                    <li>Pi Lo Chun</li>
                                                                </ul>
                                                            </li>
                                                        </ul>
                                                    </li>
                                                </ul>
                                            </li>
                                        </ul>--}}
                                        <ul id="myUL">
                                            @if(!empty($all_content_map) && count($all_content_map) > 0)
                                                @foreach($all_content_map as $key => $question)


                                                    <?php 
                                                    $new_key = rand(1, 100);
                                                    
                                                    // $new_key = (200*($key+1));
                                                     ?>
                                            <li><span class="caret">{{$question->question_title}}</span>
                                                <ul class="nested">
                                                    @if(empty($question->question_for_option_1))
                                                        <li class="<?php echo ($question->name_of_option_1 != NULL)? 'notActive':'' ?>">{{$question->name_of_option_1}}</li>
                                                    @else
                                                        <li><span class="caret" onclick="treeView({{$question->question_for_option_1}},{{$new_key}})">{{$question->name_of_option_1}}</span>
                                                            <ul class="nested">
                                                                <li id="nest_tree_{{$new_key}}" ></li>

                                                            </ul>
                                                        </li>
                                                    @endif
                                                        @if(empty($question->question_for_option_2))
                                                            <li class="<?php echo ($question->name_of_option_2 != NULL)? 'notActive':'' ?>">{{$question->name_of_option_2}}</li>
                                                        @else
                                                        <?php 
                                                            $new_key2 = rand(101, 200);
                                                            
                                                            // $new_key = (200*($key+1));
                                                            ?>
                                                            <li><span class="caret" onclick="treeView({{$question->question_for_option_2}},{{$new_key2}})">{{$question->name_of_option_2}}</span>
                                                                <ul class="nested">
                                                                    <li id="nest_tree_{{$new_key2}}"></li>

                                                                </ul>
                                                            </li>
                                                        @endif
                                                        @if(empty($question->question_for_option_3))
                                                            <li class="<?php echo ($question->name_of_option_3 != NULL)? 'notActive':'' ?>">{{$question->name_of_option_3}}</li>
                                                        @else
                                                        <?php
                                                            $new_key3 = rand(201, 300);
                                                        ?>
                                                            <li><span class="caret" onclick="treeView({{$question->question_for_option_3}},{{$new_key3}})">{{$question->name_of_option_3}}</span>
                                                                <ul class="nested">
                                                                    <li id="nest_tree_{{$new_key3}}"></li>

                                                                </ul>
                                                            </li>
                                                        @endif
                                                        @if(empty($question->question_for_option_4))
                                                            <li class="<?php echo ($question->name_of_option_4 != NULL)? 'notActive':'' ?>">{{$question->name_of_option_4}}</li>
                                                        @else
                                                        <?php
                                                            $new_key4 = rand(301, 400);
                                                        ?>
                                                            <li><span class="caret" onclick="treeView({{$question->question_for_option_4}},{{$new_key4}})">{{$question->name_of_option_4}}</span>
                                                                <ul class="nested">
                                                                    <li id="nest_tree_{{$new_key4}}"></li>

                                                                </ul>
                                                            </li>
                                                        @endif
                                                        @if(empty($question->question_for_option_5))
                                                            <li class="<?php echo ($question->name_of_option_5 != NULL)? 'notActive':'' ?>">{{$question->name_of_option_5}}</li>
                                                        @else
                                                        <?php
                                                            $new_key5 = rand(401, 500);
                                                        ?>
                                                            <li><span class="caret" onclick="treeView({{$question->question_for_option_5}},{{$new_key5}})">{{$question->name_of_option_5}}</span>
                                                                <ul class="nested">
                                                                    <li id="nest_tree_{{$new_key5}}"></li>

                                                                </ul>
                                                            </li>
                                                        @endif
                                                        @if(empty($question->question_for_option_6))
                                                            <li class="<?php echo ($question->name_of_option_6 != NULL)? 'notActive':'' ?>">{{$question->name_of_option_6}}</li>
                                                        @else
                                                        <?php
                                                            $new_key6 = rand(501, 600);
                                                        ?>
                                                            <li><span class="caret" onclick="treeView({{$question->question_for_option_6}},{{$new_key6}})">{{$question->name_of_option_6}}</span>
                                                                <ul class="nested">
                                                                    <li id="nest_tree_{{$new_key6}}"></li>

                                                                </ul>
                                                            </li>
                                                        @endif
                                                        @if(empty($question->question_for_option_7))
                                                            <li class="<?php echo ($question->name_of_option_7 != NULL)? 'notActive':'' ?>">{{$question->name_of_option_7}}</li>
                                                        @else
                                                        <?php
                                                            $new_key7 = rand(601, 700);
                                                        ?>
                                                            <li><span class="caret" onclick="treeView({{$question->question_for_option_7}},{{$new_key7}})">{{$question->name_of_option_7}}</span>
                                                                <ul class="nested">
                                                                    <li id="nest_tree_{{$new_key7}}"></li>

                                                                </ul>
                                                            </li>
                                                        @endif
                                                        @if(empty($question->question_for_option_8))
                                                            <li class="<?php echo ($question->name_of_option_8 != NULL)? 'notActive':'' ?>">{{$question->name_of_option_8}}</li>
                                                        @else
                                                        <?php
                                                            $new_key8 = rand(701, 800);
                                                        ?>
                                                            <li><span class="caret" onclick="treeView({{$question->question_for_option_8}},{{$new_key8}})">{{$question->name_of_option_8}}</span>
                                                                <ul class="nested">
                                                                    <li id="nest_tree_{{$new_key8}}"></li>

                                                                </ul>
                                                            </li>
                                                        @endif
                                                        @if(empty($question->question_for_option_9))
                                                            <li class="<?php echo ($question->name_of_option_9 != NULL)? 'notActive':'' ?>">{{$question->name_of_option_9}}</li>
                                                        @else
                                                        <?php
                                                            $new_key9 = rand(801, 900);
                                                        ?>
                                                            <li><span class="caret" onclick="treeView({{$question->question_for_option_9}},{{$new_key9}})">{{$question->name_of_option_9}}</span>
                                                                <ul class="nested">
                                                                    <li id="nest_tree_{{$new_key9}}"></li>

                                                                </ul>
                                                            </li>
                                                        @endif
                                                        @if(empty($question->question_for_option_10))
                                                            <li class="<?php echo ($question->name_of_option_10 != NULL)? 'notActive':'' ?>">{{$question->name_of_option_10}}</li>
                                                        @else
                                                        <?php
                                                            $new_key10 = rand(901, 1000);
                                                        ?>
                                                            <li><span class="caret" onclick="treeView({{$question->question_for_option_10}},{{$new_key10}})">{{$question->name_of_option_10}}</span>
                                                                <ul class="nested">
                                                                    <li id="nest_tree_{{$new_key10}}"></li>

                                                                </ul>
                                                            </li>
                                                        @endif
                                                        @if(empty($question->question_for_option_11))
                                                            <li class="<?php echo ($question->name_of_option_11 != NULL)? 'notActive':'' ?>">{{$question->name_of_option_11}}</li>
                                                        @else
                                                        <?php
                                                            $new_key11 = rand(1001, 1100);
                                                        ?>
                                                            <li><span class="caret" onclick="treeView({{$question->question_for_option_11}},{{$new_key11}})">{{$question->name_of_option_11}}</span>
                                                                <ul class="nested">
                                                                    <li id="nest_tree_{{$new_key11}}"></li>

                                                                </ul>
                                                            </li>
                                                        @endif
                                                </ul>
                                            </li>
                                                @endforeach
                                                    @else
                                                        <li class="text-center">
                                                            No Data available
                                                        </li>
                                                    @endif
                                        </ul>
                                        {{--</div>--}}
                                        {{--<div class="card-footer clearfix">
                                            {{ $all_content->links() }}
                                        </div>--}}

                                    </div>


                                </div>
                                </div>
                            </div>
                            <!-- /.card-body -->

                        </div>
                    </div>
                </div>
            </div><!-- /.container-fluid -->
        </section>
        <!-- /.content -->
    </div>

@endsection

@section('js')
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.1/jquery.min.js"></script>
    <script src="//maxcdn.bootstrapcdn.com/bootstrap/3.2.0/js/bootstrap.min.js"></script>
    <script>

        $(document).ready( function () {
            treeLoad();
        });

        function treeLoad(){
            var toggler = document.getElementsByClassName("caret");
            var i;
            console.log(toggler.length);

            for (i = 0; i < toggler.length; i++) {
                toggler[i].addEventListener("click", function() {
                    this.parentElement.querySelector(".nested").classList.toggle("active");
                    this.classList.toggle("caret-down");
                });
            }
        }

    </script>
    <script>
        function treeView(id,ad_div_id) {
            // var div_id = $('#mydiv').data('myval');
            var div_id = ad_div_id;
            var new_div_id = div_id + 1;
            // $('#mydiv').data('myval', a);
            // alert(ad_div_id);



            $.ajax({
                url: '/conditional/question/treeView',
                type: "GET",
                data: {
                    id: id,
                    div_id: new_div_id
                    // Add more key-value pairs as needed
                },
                success: function(data) {
                    console.log(data);

                    $('#mydiv').data('myval', new_div_id);

                    let main_div_id = '#nest_tree_' + ad_div_id;
                    $(main_div_id).html(data);

                    // treeLoad();


                    /*let toggler = document.getElementsByClassName("caret");
                    let i;
                    console.log(toggler);
                    console.log(toggler.length);

                    for (i = 0; i < toggler.length; i++) {
                        toggler[i].addEventListener("click", function() {
                            this.parentElement.querySelector(".nested").classList.toggle("active");
                            this.classList.toggle("caret-down");
                        });
                    }*/

                    // treeLoad();

                }
            });
        }
    function treeView1(id,ad_div_id) {
            // var div_id = $('#mydiv').data('myval');
            var div_id = ad_div_id;
            div_id += 1;

            $.ajax({
                url: '/conditional/question/treeView',
                type: "GET",
                data: {
                    id: id,
                    div_id: div_id
                    // Add more key-value pairs as needed
                },
                success: function(data) {
                    console.log(data);
                    $('#mydiv').data('myval', div_id);
                    $('#nest_tree_1').html(data);
                    // this.parentElement.querySelector(".nested").classList.toggle("active");
                    // this.classList.toggle("caret-down");
                    // $("#myModal").modal();
                }
            });
        }
    function treeView2(id,ad_div_id) {
            // var div_id = $('#mydiv').data('myval');
            var div_id = ad_div_id;
            div_id += 1;

            $.ajax({
                url: '/conditional/question/treeView',
                type: "GET",
                data: {
                    id: id,
                    div_id: div_id
                    // Add more key-value pairs as needed
                },
                success: function(data) {
                    console.log(data);
                    $('#mydiv').data('myval', div_id);
                    $('#nest_tree_2').html(data);
                    // $("#myModal").modal();
                }
            });
        }
    function treeView3(id,ad_div_id) {
            // var div_id = $('#mydiv').data('myval');
            var div_id = ad_div_id;
            div_id += 1;

            $.ajax({
                url: '/conditional/question/treeView',
                type: "GET",
                data: {
                    id: id,
                    div_id: div_id
                    // Add more key-value pairs as needed
                },
                success: function(data) {
                    console.log(data);
                    $('#mydiv').data('myval', div_id);
                    $('#nest_tree_3').html(data);
                    // $("#myModal").modal();
                }
            });
        }
    function treeView4(id,ad_div_id) {
            // var div_id = $('#mydiv').data('myval');
            var div_id = ad_div_id;
            div_id += 1;

            $.ajax({
                url: '/conditional/question/treeView',
                type: "GET",
                data: {
                    id: id,
                    div_id: div_id
                    // Add more key-value pairs as needed
                },
                success: function(data) {
                    console.log(data);
                    $('#mydiv').data('myval', div_id);
                    $('#nest_tree_4').html(data);
                    // $("#myModal").modal();
                }
            });
        }
    function treeView5(id,ad_div_id) {
            // var div_id = $('#mydiv').data('myval');
            var div_id = ad_div_id;
            div_id += 1;

            $.ajax({
                url: '/conditional/question/treeView',
                type: "GET",
                data: {
                    id: id,
                    div_id: div_id
                    // Add more key-value pairs as needed
                },
                success: function(data) {
                    console.log(data);
                    $('#mydiv').data('myval', div_id);
                    $('#nest_tree_5').html(data);
                    // $("#myModal").modal();
                }
            });
        }
    function treeView6(id,ad_div_id) {
            // var div_id = $('#mydiv').data('myval');
            var div_id = ad_div_id;
            div_id += 1;

            $.ajax({
                url: '/conditional/question/treeView',
                type: "GET",
                data: {
                    id: id,
                    div_id: div_id
                    // Add more key-value pairs as needed
                },
                success: function(data) {
                    console.log(data);
                    $('#mydiv').data('myval', div_id);
                    $('#nest_tree_6').html(data);
                    // $("#myModal").modal();
                }
            });
        }
    function treeView7(id,ad_div_id) {
            // var div_id = $('#mydiv').data('myval');
            var div_id = ad_div_id;
            div_id += 1;

            $.ajax({
                url: '/conditional/question/treeView',
                type: "GET",
                data: {
                    id: id,
                    div_id: div_id
                    // Add more key-value pairs as needed
                },
                success: function(data) {
                    console.log(data);
                    $('#mydiv').data('myval', div_id);
                    $('#nest_tree_7').html(data);
                    // $("#myModal").modal();
                }
            });
        }
    function treeView8(id,ad_div_id) {
            // var div_id = $('#mydiv').data('myval');
            var div_id = ad_div_id;
            div_id += 1;

            $.ajax({
                url: '/conditional/question/treeView',
                type: "GET",
                data: {
                    id: id,
                    div_id: div_id
                    // Add more key-value pairs as needed
                },
                success: function(data) {
                    console.log(data);
                    $('#mydiv').data('myval', div_id);
                    $('#nest_tree_8').html(data);
                    // $("#myModal").modal();
                }
            });
        }
    function treeView9(id,ad_div_id) {
            // var div_id = $('#mydiv').data('myval');
            var div_id = ad_div_id;
            div_id += 1;

            $.ajax({
                url: '/conditional/question/treeView',
                type: "GET",
                data: {
                    id: id,
                    div_id: div_id
                    // Add more key-value pairs as needed
                },
                success: function(data) {
                    console.log(data);
                    $('#mydiv').data('myval', div_id);
                    $('#nest_tree_9').html(data);
                    // $("#myModal").modal();
                }
            });
        }
    function treeView10(id,ad_div_id) {
            // var div_id = $('#mydiv').data('myval');
            var div_id = ad_div_id;
            div_id += 1;

            $.ajax({
                url: '/conditional/question/treeView',
                type: "GET",
                data: {
                    id: id,
                    div_id: div_id
                    // Add more key-value pairs as needed
                },
                success: function(data) {
                    console.log(data);
                    $('#mydiv').data('myval', div_id);
                    $('#nest_tree_10').html(data);
                    // $("#myModal").modal();
                }
            });
        }
    function treeView11(id,ad_div_id) {
            // var div_id = $('#mydiv').data('myval');
            var div_id = ad_div_id;
            div_id += 1;

            $.ajax({
                url: '/conditional/question/treeView',
                type: "GET",
                data: {
                    id: id,
                    div_id: div_id
                    // Add more key-value pairs as needed
                },
                success: function(data) {
                    console.log(data);
                    $('#mydiv').data('myval', div_id);
                    $('#nest_tree_11').html(data);
                    // $("#myModal").modal();
                }
            });
        }
    </script>
    <script>
        $(document).ready(function () {
            $('#dtHorizontalExample').DataTable({
                "scrollX": true
            });

        });


        function deleteBox(id) {
            var myForm_id = id;
            var file_id = '#delete_form_'+myForm_id;
            const myForm = $(file_id);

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
            }).then(function (isConfirm) {
                if (isConfirm) {
                    myForm.submit();
                } else {
                    // swal("Cancelled", "", "error");
                }
            })
        };


        function publishbox(url,msg) {
            swal({
                title: "Are you sure?",
                text: msg,
                icon: "success",
                buttons: [
                    'No',
                    'Yes, I am sure!'
                ],
                dangerMode: true,
            }).then(function (isConfirm) {
                if (isConfirm) {
                    // swal({
                    //     title: 'Shortlisted!',
                    //     text: 'Candidates are successfully shortlisted!',
                    //     icon: 'success'
                    // }).then(function () {
                    window.location = "/question/"+url;
                    // });
                } else {

                }
            })
        }

        function conditionPublishbox(id,status,msg) {
            swal({
                title: "Are you sure?",
                text: msg,
                icon: "success",
                buttons: [
                    'No',
                    'Yes, I am sure!'
                ],
                dangerMode: true,
            }).then(function (isConfirm) {
                if (isConfirm) {
                    // swal({
                    //     title: 'Shortlisted!',
                    //     text: 'Candidates are successfully shortlisted!',
                    //     icon: 'success'
                    // }).then(function () {
                    window.location = '/conditional/question/change/status/'+id+'/'+status
                    // });
                } else {

                }
            })
        }

        function conditionDeleteBox(id,msg) {
            swal({
                title: "Are you sure?",
                text: msg,
                icon: "success",
                buttons: [
                    'No',
                    'Yes, I am sure!'
                ],
                dangerMode: true,
            }).then(function (isConfirm) {
                if (isConfirm) {
                    // swal({
                    //     title: 'Shortlisted!',
                    //     text: 'Candidates are successfully shortlisted!',
                    //     icon: 'success'
                    // }).then(function () {
                    window.location = '/conditional/question/delete/id-'+id
                    // });
                } else {

                }
            })
        };
    </script>

    {{--tree view js--}}

@endsection
