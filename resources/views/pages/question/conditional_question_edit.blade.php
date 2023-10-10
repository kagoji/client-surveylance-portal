@extends('layouts.master')
@section('css')
    <link rel="stylesheet" href="{{asset('plugins/daterangepicker/daterangepicker.css')}}">
    {{--<link rel="stylesheet" href="{{asset('assets/multiselect/jquery.multiselect.css')}}">--}}
    <link rel="stylesheet" href="{{asset('assets/multiselect-dropdown/css/bootstrap-3.3.2.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/multiselect-dropdown/css/bootstrap-multiselect.css')}}">
    {{--<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-multiselect/0.9.13/css/bootstrap-multiselect.css" />--}}
    <style>
        #framework button {
            width: inherit!important;
        }

        .campaign_zone_div .dropdown-menu.show {
            display: block;
            height: 250px;
            overflow-y: auto;
            overflow-x: hidden;
        }

        .campaign_zone_div .btn-group {
            width: 100%;

        }
        .campaign_zone_div .btn-group button {
            width: 100%;
            overflow: hidden;
            text-align: left;
        }

        .campaign_postcode_div .dropdown-menu.show {
            display: block;
            height: 250px;
            overflow-y: auto;
            overflow-x: hidden;
        }

        .campaign_postcode_div .btn-group {
            width: 100%;

        }
        .campaign_postcode_div .btn-group button {
            width: 100%;
            overflow: hidden;
            text-align: left;
        }
        .multiselect-search{
            width: 95% !important;
        }
        .input-group-btn,
        .input-group-addon{
            display: none;
        }

        .ms-options-wrap > .ms-options > ul label {
            padding: 0px 4px;
        }
        .campaign_zone_div .dropdown-toggle::after,
        .campaign_postcode_div .dropdown-toggle::after{
            content: none;
        }

        #campaign_postcode {
            display: block;
        }

        /*select{
            width: 30em;
            position: relative;
        }*/
        .form-check input[type=checkbox],
        .form-check input[type=radio]{
            margin-right: 5px !important;
            position: static !important;
            margin-top: 0 !important;
        }




    </style>
@endsection
@section('content')

    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <div class="container-fluid">
            </div><!-- /.container-fluid -->
        </section>



        <!-- Main content -->
        <section class="content">
            <div class="container crfeateCampainContainer">
                <div class="row mb-2">
                    <div class="col-md-12">
                        <h1 class="default-colour">Edit Conditional Question</h1>
                    </div>
                <!-- <div class="col-md-6">
                        <ol class="breadcrumb float-sm-right">
                            {{--<li class="breadcrumb-item"><a href="/home">Home</a></li>
                            <li class="breadcrumb-item active">Campaign</li>--}}
                        </ol>
                    </div> -->
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">

                        @include('layouts.msg')

                        <!-- /.card-header -->
                            <div class="card-body">
                                <form role="form" class="form-horizontal" action="{{ url('/conditional/question/update/id-'.$conditional_question_info->id.'/'.$campaign_id.'/'.$question_id) }}"
                                      id="question" method="post" role="form" enctype="multipart/form-data">
                                    <input type="hidden" name="_token" value="{{csrf_token()}}">

                                    <input type="hidden" name="conditional_question_id" value="{{isset($question_id)? $question_id : ''}}">
                                    <input type="hidden" name="conditional_question_campaign_id" value="{{isset($campaign_id)? $campaign_id : ''}}">

                                    <div class="form-group">
                                        <label class="col-sm-3 control-label">
                                            <strong>Campaign Name</strong>
                                            <span class="symbol required" aria-required="true"></span>
                                        </label>
                                        <div class="col-sm-6">

                                            @if(!empty($campaign_info))
                                                <input type="text" class="form-control" name="campaign_title" value="{{isset($campaign_info->campaign_title)? $campaign_info->campaign_name : ''}}" readonly="">
                                            @else
                                                <input type="text" class="form-control" name="campaign_title" readonly="">
                                            @endif

                                        </div>
                                    </div>

                                    @if(!empty($selected_question_info))

                                        <div class="form-group">
                                            <label class="col-sm-3 control-label">
                                                <strong>Question Title</strong>
                                                <span class="symbol required" aria-required="true"></span>
                                            </label>
                                            <div class="col-sm-6">
                                                <input type="text" class="form-control" name="question_title" value="{{isset($selected_question_info->question_title)? $selected_question_info->question_title : ''}}" readonly="">
                                            </div>
                                        </div>


                                        @if(isset($selected_question_info->question_option_1) && !empty($selected_question_info->question_option_1))

                                            <div class="form-group">
                                                <label class="col-sm-3 control-label">
                                                    <strong>{{isset($selected_question_info->question_option_1)? $selected_question_info->question_option_1 : ''}}</strong>
                                                </label>
                                                <div class="col-sm-6">
                                                    <select id="form-field-select-3" class="form-control search-select" name="question_for_option_1">
                                                        <option value="">&nbsp;Please Select a Question</option>
                                                        @if(!empty($question_info))
                                                            @foreach($question_info as $key =>$question)
                                                                <option {{($conditional_question_info->question_for_option_1 == $question->id)? 'selected' : ''}} value="{{$question->id}}">{{$question->question_title}}</option>
                                                            @endforeach
                                                        @endif
                                                    </select>
                                                </div>

                                            </div>

                                        @endif

                                        @if(isset($selected_question_info->question_option_2) && !empty($selected_question_info->question_option_2))

                                            <div class="form-group">
                                                <label class="col-sm-3 control-label">
                                                    <strong>{{isset($selected_question_info->question_option_2)? $selected_question_info->question_option_2 : ''}}</strong>
                                                </label>
                                                <div class="col-sm-6">
                                                    <select id="form-field-select-3" class="form-control search-select" name="question_for_option_2">
                                                        <option value="">&nbsp;Please Select a Question</option>
                                                        @if(!empty($question_info))
                                                            @foreach($question_info as $key =>$question)
                                                                <option {{($conditional_question_info->question_for_option_2 == $question->id)? 'selected' : ''}}  value="{{$question->id}}">{{$question->question_title}}</option>
                                                            @endforeach
                                                        @endif
                                                    </select>
                                                </div>

                                            </div>

                                        @endif

                                        @if(isset($selected_question_info->question_option_3) && !empty($selected_question_info->question_option_3))

                                            <div class="form-group">
                                                <label class="col-sm-3 control-label">
                                                    <strong>{{isset($selected_question_info->question_option_3)? $selected_question_info->question_option_3 : ''}}</strong>
                                                </label>
                                                <div class="col-sm-6">
                                                    <select id="form-field-select-3" class="form-control search-select" name="question_for_option_3">
                                                        <option value="">&nbsp;Please Select a Question</option>
                                                        @if(!empty($question_info))
                                                            @foreach($question_info as $key =>$question)
                                                                <option {{($conditional_question_info->question_for_option_3 == $question->id)? 'selected' : ''}}  value="{{$question->id}}">{{$question->question_title}}</option>
                                                            @endforeach
                                                        @endif
                                                    </select>
                                                </div>

                                            </div>

                                        @endif

                                        @if(isset($selected_question_info->question_option_4) && !empty($selected_question_info->question_option_4))

                                            <div class="form-group">
                                                <label class="col-sm-3 control-label">
                                                    <strong>{{isset($selected_question_info->question_option_4)? $selected_question_info->question_option_4 : ''}}</strong>
                                                </label>
                                                <div class="col-sm-6">
                                                    <select id="form-field-select-3" class="form-control search-select" name="question_for_option_4">
                                                        <option value="">&nbsp;Please Select a Question</option>
                                                        @if(!empty($question_info))
                                                            @foreach($question_info as $key =>$question)
                                                                <option {{($conditional_question_info->question_for_option_4 == $question->id)? 'selected' : ''}}  value="{{$question->id}}">{{$question->question_title}}</option>
                                                            @endforeach
                                                        @endif
                                                    </select>
                                                </div>

                                            </div>

                                        @endif

                                        @if(isset($selected_question_info->question_option_5) && !empty($selected_question_info->question_option_5))

                                            <div class="form-group">
                                                <label class="col-sm-3 control-label">
                                                    <strong>{{isset($selected_question_info->question_option_5)? $selected_question_info->question_option_5 : ''}}</strong>
                                                </label>
                                                <div class="col-sm-6">
                                                    <select id="form-field-select-3" class="form-control search-select" name="question_for_option_5">
                                                        <option value="">&nbsp;Please Select a Question</option>
                                                        @if(!empty($question_info))
                                                            @foreach($question_info as $key =>$question)
                                                                <option {{($conditional_question_info->question_for_option_5 == $question->id)? 'selected' : ''}}  value="{{$question->id}}">{{$question->question_title}}</option>
                                                            @endforeach
                                                        @endif
                                                    </select>
                                                </div>

                                            </div>

                                        @endif

                                        @if(isset($selected_question_info->question_option_6) && !empty($selected_question_info->question_option_6))

                                            <div class="form-group">
                                                <label class="col-sm-3 control-label">
                                                    <strong>{{isset($selected_question_info->question_option_6)? $selected_question_info->question_option_6 : ''}}</strong>
                                                </label>
                                                <div class="col-sm-6">
                                                    <select id="form-field-select-3" class="form-control search-select" name="question_for_option_6">
                                                        <option value="">&nbsp;Please Select a Question</option>
                                                        @if(!empty($question_info))
                                                            @foreach($question_info as $key =>$question)
                                                                <option {{($conditional_question_info->question_for_option_6 == $question->id)? 'selected' : ''}}  value="{{$question->id}}">{{$question->question_title}}</option>
                                                            @endforeach
                                                        @endif
                                                    </select>
                                                </div>

                                            </div>

                                        @endif

                                        @if(isset($selected_question_info->question_option_7) && !empty($selected_question_info->question_option_7))

                                            <div class="form-group">
                                                <label class="col-sm-3 control-label">
                                                    <strong>{{isset($selected_question_info->question_option_7)? $selected_question_info->question_option_7 : ''}}</strong>
                                                </label>
                                                <div class="col-sm-6">
                                                    <select id="form-field-select-3" class="form-control search-select" name="question_for_option_7">
                                                        <option value="">&nbsp;Please Select a Question</option>
                                                        @if(!empty($question_info))
                                                            @foreach($question_info as $key =>$question)
                                                                <option {{($conditional_question_info->question_for_option_7 == $question->id)? 'selected' : ''}}  value="{{$question->id}}">{{$question->question_title}}</option>
                                                            @endforeach
                                                        @endif
                                                    </select>
                                                </div>

                                            </div>

                                        @endif

                                        @if(isset($selected_question_info->question_option_8) && !empty($selected_question_info->question_option_8))

                                            <div class="form-group">
                                                <label class="col-sm-3 control-label">
                                                    <strong>{{isset($selected_question_info->question_option_8)? $selected_question_info->question_option_8 : ''}}</strong>
                                                </label>
                                                <div class="col-sm-6">
                                                    <select id="form-field-select-3" class="form-control search-select" name="question_for_option_8">
                                                        <option value="">&nbsp;Please Select a Question</option>
                                                        @if(!empty($question_info))
                                                            @foreach($question_info as $key =>$question)
                                                                <option {{($conditional_question_info->question_for_option_8 == $question->id)? 'selected' : ''}}  value="{{$question->id}}">{{$question->question_title}}</option>
                                                            @endforeach
                                                        @endif
                                                    </select>
                                                </div>

                                            </div>

                                        @endif

                                        @if(isset($selected_question_info->question_option_9) && !empty($selected_question_info->question_option_9))

                                            <div class="form-group">
                                                <label class="col-sm-3 control-label">
                                                    <strong>{{isset($selected_question_info->question_option_9)? $selected_question_info->question_option_9 : ''}}</strong>
                                                </label>
                                                <div class="col-sm-6">
                                                    <select id="form-field-select-3" class="form-control search-select" name="question_for_option_9">
                                                        <option value="">&nbsp;Please Select a Question</option>
                                                        @if(!empty($question_info))
                                                            @foreach($question_info as $key =>$question)
                                                                <option {{($conditional_question_info->question_for_option_9 == $question->id)? 'selected' : ''}}  value="{{$question->id}}">{{$question->question_title}}</option>
                                                            @endforeach
                                                        @endif
                                                    </select>
                                                </div>

                                            </div>

                                        @endif

                                        @if(isset($selected_question_info->question_option_10) && !empty($selected_question_info->question_option_10))

                                            <div class="form-group">
                                                <label class="col-sm-3 control-label">
                                                    <strong>{{isset($selected_question_info->question_option_10)? $selected_question_info->question_option_10 : ''}}</strong>
                                                </label>
                                                <div class="col-sm-6">
                                                    <select id="form-field-select-3" class="form-control search-select" name="question_for_option_10">
                                                        <option value="">&nbsp;Please Select a Question</option>
                                                        @if(!empty($question_info))
                                                            @foreach($question_info as $key =>$question)
                                                                <option {{($conditional_question_info->question_for_option_10 == $question->id)? 'selected' : ''}}  value="{{$question->id}}">{{$question->question_title}}</option>
                                                            @endforeach
                                                        @endif
                                                    </select>
                                                </div>

                                            </div>

                                        @endif

                                        @if(isset($selected_question_info->question_option_11) && !empty($selected_question_info->question_option_11))

                                            <div class="form-group">
                                                <label class="col-sm-3 control-label">
                                                    <strong>{{isset($selected_question_info->question_option_11)? $selected_question_info->question_option_11 : ''}}</strong>
                                                </label>
                                                <div class="col-sm-6">
                                                    <select id="form-field-select-3" class="form-control search-select" name="question_for_option_11">
                                                        <option value="">&nbsp;Please Select a Question</option>
                                                        @if(!empty($question_info))
                                                            @foreach($question_info as $key =>$question)
                                                                <option {{($conditional_question_info->question_for_option_11 == $question->id)? 'selected' : ''}}  value="{{$question->id}}">{{$question->question_title}}</option>
                                                            @endforeach
                                                        @endif
                                                    </select>
                                                </div>

                                            </div>

                                        @endif


                                    @endif


                                    <div class="form-group">
                                        <div class="col-sm-4">
                                        </div>
                                        <div class="col-sm-4">
                                            <input class="btn btn-danger btn-squared" name="reset" value="Reset" type="reset">
                                            <input class="btn btn-success btn-squared" name="submit" value="Update" type="submit">
                                        </div>
                                        <div class="col-sm-4">
                                        </div>
                                    </div>
                                </form>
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




    <script src="{{asset('plugins/daterangepicker/daterangepicker.js')}}"></script>
    <script src="http://ajax.aspnetcdn.com/ajax/jquery.validate/1.11.1/jquery.validate.min.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-3-typeahead/4.0.2/bootstrap3-typeahead.min.js"></script>




@endsection