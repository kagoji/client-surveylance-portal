@extends('layouts.master')

@section('css')
    <link rel="stylesheet" href="{{asset('assets/css/custom-modal.css')}}">
@endsection

@section('content')

    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <div class="container-fluid">
                
            </div><!-- /.container-fluid -->
        </section>

    <?php
    $last_question = Session::get('last_question')== null?0:Session::get('last_question');
    $question_array = Session::get('question_array')== null?0:Session::get('question_array');
    $position =  $question_array!=null?array_search($question_detail->id, $question_array):0;
    $campaign_id = $question_detail->question_campaign_id;
    ?>

    <!-- Main content -->
        <section class="content">
            <div class="container crfeateCampainContainer">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="default-colour">Edit Question</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            {{--<li class="breadcrumb-item"><a href="/home">Home</a></li>
                            <li class="breadcrumb-item active">Question</li>--}}
                        </ol>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="row">
                                <div class="col-md-12">
                                    <p style="text-align: center; margin-top: 10px">QUESTION : {{$question_detail->question_position}}</p>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    {{--<div class="card-body">--}}
                                    <div class="card">
                                        <form id="campaign_data" action="{{route('campaign-question-update',[$campaign_id,$question_detail->id])}}" method="post" enctype="multipart/form-data">
                                            <div class="row">
                                                <div class="col-md-6" style="padding: 10px">
                                                    <div class="cardw" style="padding: 10px">
                                                        {!! csrf_field() !!}
                                                       
                                                        <div class="form-group formBox">
                                                            <label class="col-form-label" for="inputSuccess"> Campaign Name </label>
                                                            <div class="formInput">
                                                                <h3>{{$question_detail->question_campaign_name}}</h3>
                                                            </div>
                                                        </div>
                                                        <input type="hidden" value="{{$question_detail->question_campaign_name}}" name="question_campaign_name" class="form-control " id="campaign_total_cost" placeholder="Campaign Total Cost">
                                                        <input type="hidden" value="{{$question_detail->question_campaign_id}}" name="question_campaign_id" class="form-control " id="campaign_total_cost" placeholder="Campaign Total Cost">
                                                        <!-- input states -->


                                                        <div class="form-group formBox">
                                                            <label class="col-form-label" for="inputSuccess"> Question Position </label>
                                                            <div class="formInput">
                                                                <input type="number" readonly value="{{$question_detail->question_position}}" name="question_position" class="form-control " id="campaign_total_cost" placeholder="Question Position">

                                                            </div>
                                                        </div>
                                                        <div class="form-group formBox">
                                                            <label class="col-form-label" for="inputSuccess"> Question Point<span style="color: red">*</span> </label>
                                                            <div class="formInput">
                                                                <input type="number" value="{{$question_detail->question_points}}" name="question_points" class="form-control " id="question_points" placeholder="Question Point" required>
                                                            </div>
                                                        </div>

                                                        {{--<div class="form-group formBox">
                                                            <label class="col-form-label" for="inputSuccess"> Question Image </label>
                                                            <div class="formInput">
                                                                <input type="file" accept="image/*" name="question_image" class="form-control " id="question_image" accept="image/png, image/gif, image/jpeg">
                                                            </div>
                                                        </div>--}}

                                                        {{--<div class="form-group row">
                                                            <label class="col-sm-8 col-form-label" for="inputSuccess"> Surveyor can skip this question </label>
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
                                                            <label class="col-sm-8 col-form-label" for="inputSuccess"> Surveyor can edit his/her answer: </label>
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
                                                            <label class="col-form-label" for="inputSuccess"> Treat this question as: </label>
                                                            <div class="formInput">
                                                                <div class="form-group">
                                                                    <div class="form-check">
                                                                        <input name="is_nps" class="form-check-input" value="1" {{ $question_detail->is_nps == 1 ? 'checked' : '' }} type="checkbox">
                                                                        <label class="form-check-label">NPS</label>
                                                                    </div>
                                                                    <div class="form-check">
                                                                        <input class="form-check-input" name="is_ces" value="1" {{ $question_detail->is_ces == 1 ? 'checked' : '' }} type="checkbox">
                                                                        <label class="form-check-label">CES</label>
                                                                    </div>
                                                                    <div class="form-check">
                                                                        <input class="form-check-input" name="is_csat" value="1" {{ $question_detail->is_csat == 1 ? 'checked' : '' }} type="checkbox">
                                                                        <label class="form-check-label">CSAT</label>
                                                                    </div>

                                                                </div>
                                                            </div>
                                                        </div>


                                                    </div>
                                                </div>
                                                <div class="col-md-6" style="padding: 10px">
                                                    <div class="cardw" style="padding: 10px">
                                                        <div class="form-group formBox">
                                                            <label class="col-form-label" for="inputSuccess"> Question Title<span style="color: red">*</span> </label>
                                                            <div class="formInput">
                                                                <input type="text" value="{{$question_detail->question_title}}" name="question_title" class="form-control" id="campaign_title" placeholder="Question Title" required>
                                                            </div>
                                                        </div>




                                                        <!-- input states -->

                                                        @if($campaign_detail->is_conditional_question==1)

                                                        <div class="form-group formBox">
                                                            <label class="col-form-label" for="inputSuccess"> Answer Type
                                                                <span onclick="getHint()"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-question-circle" viewBox="0 0 16 16">
                                                                    <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"></path>
                                                                    <path d="M5.255 5.786a.237.237 0 0 0 .241.247h.825c.138 0 .248-.113.266-.25.09-.656.54-1.134 1.342-1.134.686 0 1.314.343 1.314 1.168 0 .635-.374.927-.965 1.371-.673.489-1.206 1.06-1.168 1.987l.003.217a.25.25 0 0 0 .25.246h.811a.25.25 0 0 0 .25-.25v-.105c0-.718.273-.927 1.01-1.486.609-.463 1.244-.977 1.244-2.056 0-1.511-1.276-2.241-2.673-2.241-1.267 0-2.655.59-2.75 2.286zm1.557 5.763c0 .533.425.927 1.01.927.609 0 1.028-.394 1.028-.927 0-.552-.42-.94-1.029-.94-.584 0-1.009.388-1.009.94z"></path>
                                                                </svg></span>
                                                            </label>
                                                            <div class="formInput">
                                                                <select class="custom-select" name="answer_type" id="answer_type" required>
                                                                    <option value="">Select</option>
                                                                    <option value="mcq" {{ $question_detail->answer_type == 'mcq' && $question_detail->question_type == 'single' ? 'selected' : '' }}>Question with single answer</option>
                                                                    <option value="rating" {{ $question_detail->answer_type == 'rating' ? 'selected' : '' }}>Classification according to grade between 1 to 10</option>
{{--                                                                    <option value="matrix" {{ $question_detail->answer_type == 'matrix' ? 'selected' : '' }}>Matrix</option>--}}
                                                                    <option value="dropdown" {{ $question_detail->answer_type == 'dropdown' ? 'selected' : '' }}>List Option With Drop-down</option>
                                                                    <option value="image" {{ $question_detail->answer_type == 'image' ? 'selected' : '' }}>Quuestion Option With Image</option>
                                                                    {{--<option value="flash_image" {{ $question_detail->answer_type == 'flash_image' ? 'selected' : '' }}>Flash Image</option>--}}
                                                                    <option value="slider" {{ $question_detail->answer_type == 'slider' ? 'selected' : '' }}>Range Between 1 to 10</option>
                                                                    <option value="emoji" {{ $question_detail->answer_type == 'emoji' ? 'selected' : '' }}>Emoji</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        @else
                                                        <div class="form-group formBox">
                                                            <label class="col-form-label" for="inputSuccess"> Answer Type
                                                                <span onclick="getHint()"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-question-circle" viewBox="0 0 16 16">
                                                                    <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"></path>
                                                                    <path d="M5.255 5.786a.237.237 0 0 0 .241.247h.825c.138 0 .248-.113.266-.25.09-.656.54-1.134 1.342-1.134.686 0 1.314.343 1.314 1.168 0 .635-.374.927-.965 1.371-.673.489-1.206 1.06-1.168 1.987l.003.217a.25.25 0 0 0 .25.246h.811a.25.25 0 0 0 .25-.25v-.105c0-.718.273-.927 1.01-1.486.609-.463 1.244-.977 1.244-2.056 0-1.511-1.276-2.241-2.673-2.241-1.267 0-2.655.59-2.75 2.286zm1.557 5.763c0 .533.425.927 1.01.927.609 0 1.028-.394 1.028-.927 0-.552-.42-.94-1.029-.94-.584 0-1.009.388-1.009.94z"></path>
                                                                </svg></span>
                                                            </label>
                                                            <div class="formInput">
                                                                <select class="custom-select" name="answer_type" id="answer_type" required>
                                                                    <option value="">Select</option>
                                                                    <option value="mcq" {{ $question_detail->answer_type == 'mcq' && $question_detail->question_type == 'single' ? 'selected' : '' }}>Question with single answer</option>
                                                                    <!-- <option value="checkbox" {{ $question_detail->answer_type == 'mcq' && $question_detail->question_type == 'multi' ? 'selected' : '' }}>Question With multiple answer</option> -->
                                                                    <option value="rating" {{ $question_detail->answer_type == 'rating' ? 'selected' : '' }}>Classification according to grade between 1 to 10</option>
{{--                                                                    <option value="matrix" {{ $question_detail->answer_type == 'matrix' ? 'selected' : '' }}>Matrix</option>--}}
                                                                    <option value="dropdown" {{ $question_detail->answer_type == 'dropdown' ? 'selected' : '' }}>List Option With Drop-down</option>
                                                                    <!-- <option value="image" {{ $question_detail->answer_type == 'image' ? 'selected' : '' }}>Quuestion Option With Image</option> -->
                                                                    {{--<option value="flash_image" {{ $question_detail->answer_type == 'flash_image' ? 'selected' : '' }}>Flash Image</option>--}}
                                                                    <option value="slider" {{ $question_detail->answer_type == 'slider' ? 'selected' : '' }}>Range Between 1 to 10</option>
                                                                    <option value="emoji" {{ $question_detail->answer_type == 'emoji' ? 'selected' : '' }}>Emoji</option>
                                                                    <!-- <option value="text" {{ $question_detail->answer_type == 'text' ? 'selected' : '' }}>Text</option>
                                                                    <option value="audio" {{ $question_detail->answer_type == 'audio' ? 'selected' : '' }}>Audio</option> -->
                                                                </select>
                                                            </div>
                                                        </div>
                                                        @endif
                                                        {{--<div class="form-group row">
                                                            <label class="col-form-label col-sm-4" for="inputSuccess"> Question Type<span style="color: red">*</span> </label>
                                                            <div class="col-sm-8" id="question_type_div">
                                                                <select class="custom-select" name="question_type" id="question_type" required>
                                                                    <option value="">Select</option>
                                                                    @if($question_detail->answer_type != 'rating' && $question_detail->answer_type != 'dropdown' && $question_detail->answer_type != 'slider')
                                                                    <option value="multi" {{ $question_detail->question_type == 'multi' ? 'selected' : '' }}>Multi</option>
                                                                    @endif
                                                                    <option value="single" {{ $question_detail->question_type == 'single' ? 'selected' : '' }}>Single</option>
                                                                </select>
                                                            </div>
                                                        </div>--}}

                                                        <?php
                                                        $btn_value = 1; ?>
                                                        @if($question_detail->question_option_2!=null)
                                                            <?php $btn_value+=1 ?>
                                                        @endif
                                                        @if($question_detail->question_option_3!=null)
                                                            <?php $btn_value+=1 ?>
                                                        @endif
                                                        @if($question_detail->question_option_4!=null)
                                                            <?php $btn_value+=1 ?>
                                                        @endif
                                                        @if($question_detail->question_option_5!=null)
                                                            <?php $btn_value+=1 ?>
                                                        @endif
                                                        @if($question_detail->question_option_6!=null)
                                                            <?php $btn_value+=1 ?>
                                                        @endif
                                                        @if($question_detail->question_option_7!=null)
                                                            <?php $btn_value+=1 ?>
                                                        @endif
                                                        @if($question_detail->question_option_8!=null)
                                                            <?php $btn_value+=1 ?>
                                                        @endif
                                                        @if($question_detail->question_option_9!=null)
                                                            <?php $btn_value+=1 ?>
                                                        @endif
                                                        @if($question_detail->question_option_10!=null)
                                                            <?php $btn_value+=1 ?>
                                                        @endif
                                                        @if($question_detail->question_option_11!=null)
                                                            <?php $btn_value+=1 ?>
                                                        @endif


                                                        <div id="op_div">
                                                            <?php if($question_detail->answer_type == 'image' || $question_detail->answer_type == 'flash_image'){ ?>
                                                            <div class="optionSectionImage" id="optionSectionImage">


                                                                <div class="form-group formBox">
                                                                    <label class="col-form-label" for="inputSuccess"> Option 1<span style="color: red">*</span></label>
                                                                    <div class="formInput">
                                                                        <input type="text" value="{{$question_detail->question_option_1}}" name="question_option_1" class="form-control" id="question_option_1" placeholder="Question Option 1" required>
                                                                    </div>
                                                                </div>

                                                                <div class="form-group formBox">
                                                                    <label class="col-form-label" for="inputSuccess"> Image<span style="color: red">*</span> </label>
                                                                    <div class="row">
                                                                        <div class="formInput col-md-8">
                                                                            <div class="input-fld-img-upload">
                                                                                <input type="file" accept="image/*" value="" name="question_option_1_image" onchange="show_image(1)" class="form-control" id="question_option_image_1" placeholder="Question Image 1" {{isset($question_detail->question_option_1_image)?'':'required'}}>
                                                                                <label for="question_option_image_1" class="campaign_image_label">
                                                                                    <span>Upload Image</span>
                                                                                </label>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-sm-4 formInput">
                                                                            <div class="form-group formBox">
                                                                                <div class="image elevation-2">
                                                                                    <img src="{{asset(isset($question_detail->question_option_1_image)?$question_detail->question_option_1_image:'/assets/images/no_image.png')}}" id="blah_1" class=" img-fluid" alt="Option Image">
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>

                                                                {{--<div class="form-group formBox">
                                                                    <label class="col-form-label" for="inputSuccess"> Image <span style="color: red">*</span></label>
                                                                    <div class="formInput">
                                                                        <input type="file" accept="image/*" value="" name="question_option_1_image" onchange="show_image(1)" class="form-control" id="question_option_image_1" placeholder="Question Image 1" {{isset($question_detail->question_option_1_image)?'':'required'}}>
                                                                    </div>
                                                                    --}}{{--<div class="col-md-4"></div>--}}{{--
                                                                    <div class="formInput">
                                                                        <div class="image" >
                                                                            --}}{{--<img src="{{asset(isset($question_detail->question_option_1_image)?$question_detail->question_option_1_image:'/assets/images/no_image.png')}}" height="80px" width="80px" id="blah_1" class="img-circle elevation-2" alt="Option Image" >--}}{{--
                                                                            <img src="{{asset(isset($question_detail->question_option_1_image)?$question_detail->question_option_1_image:'/assets/images/no_image.png')}}" height="80px" width="80px" id="blah_1" class="img-circle elevation-2" alt="Option Image" >
                                                                        </div>
                                                                    </div>
                                                                </div>--}}



                                                                @if($question_detail->question_option_2!=null)
                                                                    <div  class="optionSectionImage_2" id="optionSectionImage_2">
                                                                    <div class="form-group formBox">
                                                                        <label class="col-form-label" for="inputSuccess"> Option 2 </label>
                                                                        <div class="formInput">
                                                                            <input type="text" value="{{$question_detail->question_option_2}}" name="question_option_2" class="form-control" id="campaign_title" placeholder="Question Option 2">
                                                                        </div>
                                                                    </div>
                                                                        <div class="form-group formBox">
                                                                            <label class="col-form-label" for="inputSuccess"> Image<span style="color: red">*</span> </label>
                                                                            <div class="row">
                                                                                <div class="formInput col-md-8">
                                                                                    <div class="input-fld-img-upload">
                                                                                        <input type="file" accept="image/*" value="" name="question_option_2_image" onchange="show_image(2)" class="form-control" id="question_option_image_2" placeholder="Question Image 1" >
                                                                                        <label for="question_option_image_2" class="campaign_image_label">
                                                                                            <span>Upload Image</span>
                                                                                        </label>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-sm-4 formInput">
                                                                                    <div class="form-group formBox">
                                                                                        <div class="image elevation-2">
                                                                                            <img src="{{asset(isset($question_detail->question_option_2_image)?$question_detail->question_option_2_image:'/assets/images/no_image.png')}}" id="blah_2" class=" img-fluid" alt="Option Image">
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>

                                                                    </div>
                                                                @endif
                                                                @if($question_detail->question_option_3!=null)
                                                                    <div  class="optionSectionImage_3" id="optionSectionImage_3">
                                                                    <div id="optionParents_3" class="form-group formBox">
                                                                        <label class="col-form-label" for="inputSuccess"> Option 3 </label>
                                                                        <div class="formInput">
                                                                            <input type="text" value="{{$question_detail->question_option_3}}" name="question_option_3" class="form-control" id="campaign_title" placeholder="Question Option 3">
                                                                        </div>
                                                                    </div>

                                                                        <div class="form-group formBox">
                                                                            <label class="col-form-label" for="inputSuccess"> Image<span style="color: red">*</span> </label>
                                                                            <div class="row">
                                                                                <div class="formInput col-md-8">
                                                                                    <div class="input-fld-img-upload">
                                                                                        <input type="file" accept="image/*" value="" name="question_option_3_image" onchange="show_image(3)" class="form-control" id="question_option_image_3" placeholder="Question Image 1" >
                                                                                        <label for="question_option_image_3" class="campaign_image_label">
                                                                                            <span>Upload Image</span>
                                                                                        </label>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-sm-4 formInput">
                                                                                    <div class="form-group formBox">
                                                                                        <div class="image elevation-2">
                                                                                            <img src="{{asset(isset($question_detail->question_option_3_image)?$question_detail->question_option_3_image:'/assets/images/no_image.png')}}" id="blah_3" class=" img-fluid" alt="Option Image">
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                @endif
                                                                @if($question_detail->question_option_4!=null)
                                                                    <div  class="optionSectionImage_4" id="optionSectionImage_4">
                                                                    <div id="optionParents_4" class="form-group formBox">
                                                                        <label class="col-form-label" for="inputSuccess"> Option 4 </label>
                                                                        <div class="formInput">
                                                                            <input type="text" value="{{$question_detail->question_option_4}}" name="question_option_4" class="form-control" id="campaign_title" placeholder="Question Option 4">
                                                                        </div>
                                                                    </div>


                                                                        <div class="form-group formBox">
                                                                            <label class="col-form-label" for="inputSuccess"> Image<span style="color: red">*</span> </label>
                                                                            <div class="row">
                                                                                <div class="formInput col-md-8">
                                                                                    <div class="input-fld-img-upload">
                                                                                        <input type="file" accept="image/*" value="" name="question_option_4_image" onchange="show_image(4)" class="form-control" id="question_option_image_4" placeholder="Question Image 4" >
                                                                                        <label for="question_option_image_4" class="campaign_image_label">
                                                                                            <span>Upload Image</span>
                                                                                        </label>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-sm-4 formInput">
                                                                                    <div class="form-group formBox">
                                                                                        <div class="image elevation-2">
                                                                                            <img src="{{asset(isset($question_detail->question_option_4_image)?$question_detail->question_option_4_image:'/assets/images/no_image.png')}}" id="blah_4" class=" img-fluid" alt="Option Image">
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>

                                                                        {{--<div class="form-group formBox">
                                                                        <label class="col-form-label" for="inputSuccess"> Image </label>
                                                                        <div class="formInput">
                                                                            <input type="file" accept="image/*" value="" name="question_option_4_image" onchange="show_image(4)" class="form-control" id="question_option_image_4" placeholder="Question Image 4" >
                                                                        </div>
                                                                        --}}{{--<div class="col-md-4"></div>--}}{{--
                                                                        <div class="formInput">
                                                                            <div class="image" >
                                                                                <img src="{{asset(isset($question_detail->question_option_4_image)?$question_detail->question_option_4_image:'/assets/images/no_image.png')}}" height="80px" width="80px" id="blah_4" class="img-circle elevation-2" alt="Option Image" >

                                                                            </div>
                                                                        </div>
                                                                    </div>--}}
                                                                    </div>
                                                                @endif
                                                                @if($question_detail->question_option_5!=null)
                                                                    <div  class="optionSectionImage_5" id="optionSectionImage_5">
                                                                    <div id="optionParents_5" class="form-group formBox">
                                                                        <label class="col-form-label" for="inputSuccess"> Option 5 </label>
                                                                        <div class="formInput">
                                                                            <input type="text" value="{{$question_detail->question_option_5}}" name="question_option_5" class="form-control" id="campaign_title" placeholder="Question Option 5">
                                                                        </div>
                                                                    </div>



                                                                        <div class="form-group formBox">
                                                                            <label class="col-form-label" for="inputSuccess"> Image<span style="color: red">*</span> </label>
                                                                            <div class="row">
                                                                                <div class="formInput col-md-8">
                                                                                    <div class="input-fld-img-upload">
                                                                                        <input type="file" accept="image/*" value="" name="question_option_5_image" class="form-control" onchange="show_image(5)" id="question_option_image_5" placeholder="Question Image 5" >
                                                                                        <label for="question_option_image_5" class="campaign_image_label">
                                                                                            <span>Upload Image</span>
                                                                                        </label>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-sm-4 formInput">
                                                                                    <div class="form-group formBox">
                                                                                        <div class="image elevation-2">
                                                                                            <img src="{{asset(isset($question_detail->question_option_5_image)?$question_detail->question_option_5_image:'/assets/images/no_image.png')}}" id="blah_5" class=" img-fluid" alt="Option Image">
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>

                                                                    {{--<div class="form-group formBox">
                                                                        <label class="col-form-label" for="inputSuccess"> Image </label>
                                                                        <div class="formInput">
                                                                            <input type="file" accept="image/*" value="" name="question_option_5_image" class="form-control" onchange="show_image(5)" id="question_option_image_5" placeholder="Question Image 5" >
                                                                        </div>
                                                                        --}}{{--<div class="col-md-4"></div>--}}{{--
                                                                        <div class="formInput">
                                                                            <div class="image" >
                                                                                <img src="{{asset(isset($question_detail->question_option_5_image)?$question_detail->question_option_5_image:'/assets/images/no_image.png')}}" height="80px" width="80px" id="blah_5" class="img-circle elevation-2" alt="Option Image" >

                                                                            </div>
                                                                        </div>
                                                                    </div>--}}
                                                                    </div>
                                                                @endif
                                                                @if($question_detail->question_option_6!=null)
                                                                    <div  class="optionSectionImage_6" id="optionSectionImage_6">
                                                                    <div id="optionParents_6" class="form-group formBox">
                                                                        <label class="col-form-label" for="inputSuccess"> Option 6 </label>
                                                                        <div class="formInput">
                                                                            <input type="text" value="{{$question_detail->question_option_6}}" name="question_option_6" class="form-control" id="campaign_title" placeholder="Question Option 6">
                                                                        </div>
                                                                    </div>


                                                                        <div class="form-group formBox">
                                                                            <label class="col-form-label" for="inputSuccess"> Image<span style="color: red">*</span> </label>
                                                                            <div class="row">
                                                                                <div class="formInput col-md-8">
                                                                                    <div class="input-fld-img-upload">
                                                                                        <input type="file" accept="image/*" value="" name="question_option_6_image" class="form-control" onchange="show_image(6)" id="question_option_image_6" placeholder="Question Image 6" >
                                                                                        <label for="question_option_image_6" class="campaign_image_label">
                                                                                            <span>Upload Image</span>
                                                                                        </label>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-sm-4 formInput">
                                                                                    <div class="form-group formBox">
                                                                                        <div class="image elevation-2">
                                                                                            <img src="{{asset(isset($question_detail->question_option_6_image)?$question_detail->question_option_6_image:'/assets/images/no_image.png')}}" id="blah_6" class=" img-fluid" alt="Option Image">
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>

                                                                    {{--<div class="form-group formBox">
                                                                        <label class="col-form-label" for="inputSuccess"> Image </label>
                                                                        <div class="formInput">
                                                                            <input type="file" accept="image/*" value="" name="question_option_6_image" class="form-control" onchange="show_image(6)" id="question_option_image_6" placeholder="Question Image 6" >
                                                                        </div>
                                                                        --}}{{--<div class="col-md-4"></div>--}}{{--
                                                                        <div class="formInput">
                                                                            <div class="image" >
                                                                                <img src="{{asset(isset($question_detail->question_option_6_image)?$question_detail->question_option_6_image:'/assets/images/no_image.png')}}" height="80px" width="80px" id="blah_6" class="img-circle elevation-2" alt="Option Image" >

                                                                            </div>
                                                                        </div>
                                                                    </div>--}}
                                                                    </div>
                                                                @endif
                                                                @if($question_detail->question_option_7!=null)
                                                                    <div  class="optionSectionImage_7" id="optionSectionImage_7">
                                                                    <div id="optionParents_7" class="form-group formBox">
                                                                        <label class="col-form-label" for="inputSuccess"> Option 7 </label>
                                                                        <div class="formInput">
                                                                            <input type="text" value="{{$question_detail->question_option_7}}" name="question_option_7" class="form-control" id="campaign_title" placeholder="Question Option 7">
                                                                        </div>
                                                                    </div>


                                                                        <div class="form-group formBox">
                                                                            <label class="col-form-label" for="inputSuccess"> Image<span style="color: red">*</span> </label>
                                                                            <div class="row">
                                                                                <div class="formInput col-md-8">
                                                                                    <div class="input-fld-img-upload">
                                                                                        <input type="file" accept="image/*" value="" name="question_option_7_image" class="form-control" onchange="show_image(7)" id="question_option_image_7" placeholder="Question Image 1" >
                                                                                        <label for="question_option_image_7" class="campaign_image_label">
                                                                                            <span>Upload Image</span>
                                                                                        </label>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-sm-4 formInput">
                                                                                    <div class="form-group formBox">
                                                                                        <div class="image elevation-2">
                                                                                            <img src="{{asset(isset($question_detail->question_option_7_image)?$question_detail->question_option_7_image:'/assets/images/no_image.png')}}" id="blah_7" class=" img-fluid" alt="Option Image">
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                   {{-- <div class="form-group formBox">
                                                                        <label class="col-form-label" for="inputSuccess"> Image </label>
                                                                        <div class="formInput">
                                                                            <input type="file" accept="image/*" value="" name="question_option_7_image" class="form-control" onchange="show_image(7)" id="question_option_image_7" placeholder="Question Image 1" >
                                                                        </div>
                                                                        --}}{{--<div class="col-md-4"></div>--}}{{--
                                                                        <div class="formInput">
                                                                            <div class="image" >
                                                                                <img src="{{asset(isset($question_detail->question_option_7_image)?$question_detail->question_option_7_image:'/assets/images/no_image.png')}}" height="80px" width="80px" id="blah_7" class="img-circle elevation-2" alt="Option Image" >

                                                                            </div>
                                                                        </div>
                                                                    </div>--}}
                                                                    </div>
                                                                @endif
                                                                @if($question_detail->question_option_8!=null)
                                                                    <div  class="optionSectionImage_8" id="optionSectionImage_8">

                                                                    <div id="optionParents_8" class="form-group formBox">
                                                                        <label class="col-form-label" for="inputSuccess"> Option 8 </label>
                                                                        <div class="formInput">
                                                                            <input type="text" value="{{$question_detail->question_option_8}}" name="question_option_8" class="form-control" id="campaign_title" placeholder="Question Option 8">
                                                                        </div>
                                                                    </div>


                                                                        <div class="form-group formBox">
                                                                            <label class="col-form-label" for="inputSuccess"> Image<span style="color: red">*</span> </label>
                                                                            <div class="row">
                                                                                <div class="formInput col-md-8">
                                                                                    <div class="input-fld-img-upload">
                                                                                        <input type="file" accept="image/*" value="" name="question_option_8_image" class="form-control" onchange="show_image(8)" id="question_option_image_8" placeholder="Question Image 8" >
                                                                                        <label for="question_option_image_8" class="campaign_image_label">
                                                                                            <span>Upload Image</span>
                                                                                        </label>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-sm-4 formInput">
                                                                                    <div class="form-group formBox">
                                                                                        <div class="image elevation-2">
                                                                                            <img src="{{asset(isset($question_detail->question_option_8_image)?$question_detail->question_option_8_image:'/assets/images/no_image.png')}}" id="blah_8" class=" img-fluid" alt="Option Image">
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>

                                                                   {{-- <div class="form-group formBox">
                                                                        <label class="col-form-label" for="inputSuccess"> Image </label>
                                                                        <div class="formInput">
                                                                            <input type="file" accept="image/*" value="" name="question_option_8_image" class="form-control" onchange="show_image(8)" id="question_option_image_8" placeholder="Question Image 8" >
                                                                        </div>
                                                                        --}}{{--<div class="col-md-4"></div>--}}{{--
                                                                        <div class="formInput">
                                                                            <div class="image" >
                                                                                <img src="{{asset(isset($question_detail->question_option_8_image)?$question_detail->question_option_8_image:'/assets/images/no_image.png')}}" height="80px" width="80px" id="blah_8" class="img-circle elevation-2" alt="Option Image" >

                                                                            </div>
                                                                        </div>
                                                                    </div>--}}
                                                                    </div>
                                                                @endif
                                                                @if($question_detail->question_option_9!=null)
                                                                    <div  class="optionSectionImage_9" id="optionSectionImage_9">

                                                                    <div id="optionParents_9" class="form-group formBox">
                                                                        <label class="col-form-label" for="inputSuccess"> Option 9 </label>
                                                                        <div class="formInput">
                                                                            <input type="text" value="{{$question_detail->question_option_9}}" name="question_option_9" class="form-control" id="campaign_title" placeholder="Question Option 9">
                                                                        </div>
                                                                    </div>


                                                                        <div class="form-group formBox">
                                                                            <label class="col-form-label" for="inputSuccess"> Image<span style="color: red">*</span> </label>
                                                                            <div class="row">
                                                                                <div class="formInput col-md-8">
                                                                                    <div class="input-fld-img-upload">
                                                                                        <input type="file" accept="image/*" value="" name="question_option_9_image" class="form-control" onchange="show_image(9)" id="question_option_image_9" placeholder="Question Image 9">
                                                                                        <label for="question_option_image_9" class="campaign_image_label">
                                                                                            <span>Upload Image</span>
                                                                                        </label>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-sm-4 formInput">
                                                                                    <div class="form-group formBox">
                                                                                        <div class="image elevation-2">
                                                                                            <img src="{{asset(isset($question_detail->question_option_9_image)?$question_detail->question_option_9_image:'/assets/images/no_image.png')}}" id="blah_9" class=" img-fluid" alt="Option Image">
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    {{--<div class="form-group formBox">
                                                                        <label class="col-form-label" for="inputSuccess"> Image </label>
                                                                        <div class="formInput">
                                                                            <input type="file" accept="image/*" value="" name="question_option_9_image" class="form-control" onchange="show_image(9)" id="question_option_image_9" placeholder="Question Image 9">
                                                                        </div>
                                                                        --}}{{--<div class="col-md-4"></div>--}}{{--
                                                                        <div class="formInput">
                                                                            <div class="image" >
                                                                                <img src="{{asset(isset($question_detail->question_option_9_image)?$question_detail->question_option_9_image:'/assets/images/no_image.png')}}" height="80px" width="80px" id="blah_9" class="img-circle elevation-2" alt="Option Image" >

                                                                            </div>
                                                                        </div>
                                                                    </div>--}}
                                                                    </div>
                                                                @endif
                                                                @if($question_detail->question_option_10!=null)
                                                                    <div  class="optionSectionImage_10" id="optionSectionImage_10">

                                                                    <div id="optionParents_10" class="form-group formBox">
                                                                        <label class="col-form-label" for="inputSuccess"> Option 10 </label>
                                                                        <div class="formInput">
                                                                            <input type="text" value="{{$question_detail->question_option_10}}" name="question_option_10" class="form-control" id="campaign_title" placeholder="Question Option 10">
                                                                        </div>
                                                                    </div>

                                                                        <div class="form-group formBox">
                                                                            <label class="col-form-label" for="inputSuccess"> Image<span style="color: red">*</span> </label>
                                                                            <div class="row">
                                                                                <div class="formInput col-md-8">
                                                                                    <div class="input-fld-img-upload">
                                                                                        <input type="file" accept="image/*" value="" name="question_option_10_image" class="form-control" onchange="show_image(10)" id="question_option_image_10" placeholder="Question Image 10">
                                                                                        <label for="question_option_image_10" class="campaign_image_label">
                                                                                            <span>Upload Image</span>
                                                                                        </label>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-sm-4 formInput">
                                                                                    <div class="form-group formBox">
                                                                                        <div class="image elevation-2">
                                                                                            <img src="{{asset(isset($question_detail->question_option_10_image)?$question_detail->question_option_10_image:'/assets/images/no_image.png')}}" id="blah_10" class=" img-fluid" alt="Option Image">
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>


                                                                    {{--<div class="form-group formBox">
                                                                        <label class="col-form-label" for="inputSuccess"> Image </label>
                                                                        <div class="formInput">
                                                                            <input type="file" accept="image/*" value="" name="question_option_10_image" class="form-control" onchange="show_image(10)" id="question_option_image_10" placeholder="Question Image 10">
                                                                        </div>
                                                                        --}}{{--<div class="col-md-4"></div>--}}{{--
                                                                        <div class="formInput">
                                                                            <div class="image" >
                                                                                <img src="{{asset(isset($question_detail->question_option_10_image)?$question_detail->question_option_10_image:'/assets/images/no_image.png')}}" height="80px" width="80px" id="blah_10" class="img-circle elevation-2" alt="Option Image" >

                                                                            </div>
                                                                        </div>
                                                                    </div>--}}
                                                                    </div>
                                                                @endif
                                                                @if($question_detail->question_option_11!=null)
                                                                    <div  class="optionSectionImage_11" id="optionSectionImage_11">

                                                                    <div id="optionParents_11" class="form-group formBox">
                                                                        <label class="col-form-label" for="inputSuccess"> Option 11 </label>
                                                                        <div class="formInput">
                                                                            <input type="text" value="{{$question_detail->question_option_11}}" name="question_option_11" class="form-control" id="campaign_title" placeholder="Question Option 11">
                                                                        </div>
                                                                    </div>


                                                                        <div class="form-group formBox">
                                                                            <label class="col-form-label" for="inputSuccess"> Image<span style="color: red">*</span> </label>
                                                                            <div class="row">
                                                                                <div class="formInput col-md-8">
                                                                                    <div class="input-fld-img-upload">
                                                                                        <input type="file" accept="image/*" value="" name="question_option_11_image" class="form-control" onchange="show_image(11)" id="question_option_image_11" placeholder="Question Image 11">
                                                                                        <label for="question_option_image_11" class="campaign_image_label">
                                                                                            <span>Upload Image</span>
                                                                                        </label>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-sm-4 formInput">
                                                                                    <div class="form-group formBox">
                                                                                        <div class="image elevation-2">
                                                                                            <img src="{{asset(isset($question_detail->question_option_11_image)?$question_detail->question_option_11_image:'/assets/images/no_image.png')}}" id="blah_11" class=" img-fluid" alt="Option Image">
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    {{--<div class="form-group formBox">
                                                                        <label class="col-form-label" for="inputSuccess"> Image </label>
                                                                        <div class="formInput">
                                                                            <input type="file" accept="image/*" value="" name="question_option_11_image" class="form-control" onchange="show_image(11)" id="question_option_image_11" placeholder="Question Image 11">
                                                                        </div>
                                                                        --}}{{--<div class="col-md-4"></div>--}}{{--
                                                                        <div class="formInput">
                                                                            <div class="image" >
                                                                                <img src="{{asset(isset($question_detail->question_option_11_image)?$question_detail->question_option_11_image:'/assets/images/no_image.png')}}" height="80px" width="80px" id="blah_11" class="img-circle elevation-2" alt="Option Image" >

                                                                            </div>
                                                                        </div>
                                                                    </div>--}}
                                                                    </div>
                                                                @endif


                                                            </div>

                                                            <?php } else if($question_detail->answer_type == 'emoji'){?>

                                                                <div  class="optionSectionImage" id="optionSectionImage">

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
                                                                </div>


                                                            <?php }else if($question_detail->answer_type == 'text' || $question_detail->answer_type == 'audio'){ ?>
                                                                <div class="optionSection">

                                                                
                                                                </div>

                                                            <?php }else{ ?>

                                                            <div class="optionSection">

                                                                <div class="form-group formBox">
                                                                    <label class="col-form-label" for="inputSuccess"> Option 1<span style="color: red">*</span></label>
                                                                    <div class="formInput">
                                                                        <input type="text" value="{{$question_detail->question_option_1}}" name="question_option_1" class="form-control" id="question_option_1" placeholder="Question Option 1" required>
                                                                    </div>


                                                                </div>

                                                                @if($question_detail->question_option_2!=null)

                                                                    <div id="optionParents_2" class="form-group formBox">
                                                                        <label class="col-form-label" for="inputSuccess"> Option 2 </label>
                                                                        <div class="formInput">
                                                                            <input type="text" value="{{$question_detail->question_option_2}}" name="question_option_2" class="form-control" id="campaign_title" placeholder="Question Option 2">
                                                                        </div>
                                                                    </div>
                                                                @endif
                                                                @if($question_detail->question_option_3!=null)

                                                                    <div id="optionParents_3" class="form-group formBox">
                                                                        <label class="col-form-label" for="inputSuccess"> Option 3 </label>
                                                                        <div class="formInput">
                                                                            <input type="text" value="{{$question_detail->question_option_3}}" name="question_option_3" class="form-control" id="campaign_title" placeholder="Question Option 3">
                                                                        </div>
                                                                    </div>
                                                                @endif
                                                                @if($question_detail->question_option_4!=null)

                                                                    <div id="optionParents_4" class="form-group formBox">
                                                                        <label class="col-form-label" for="inputSuccess"> Option 4 </label>
                                                                        <div class="formInput">
                                                                            <input type="text" value="{{$question_detail->question_option_4}}" name="question_option_4" class="form-control" id="campaign_title" placeholder="Question Option 4">
                                                                        </div>
                                                                    </div>
                                                                @endif
                                                                @if($question_detail->question_option_5!=null)

                                                                    <div id="optionParents_5" class="form-group formBox">
                                                                        <label class="col-form-label" for="inputSuccess"> Option 5 </label>
                                                                        <div class="formInput">
                                                                            <input type="text" value="{{$question_detail->question_option_5}}" name="question_option_5" class="form-control" id="campaign_title" placeholder="Question Option 5">
                                                                        </div>
                                                                    </div>
                                                                @endif
                                                                @if($question_detail->question_option_6!=null)

                                                                    <div id="optionParents_6" class="form-group formBox">
                                                                        <label class="col-form-label" for="inputSuccess"> Option 6 </label>
                                                                        <div class="formInput">
                                                                            <input type="text" value="{{$question_detail->question_option_6}}" name="question_option_6" class="form-control" id="campaign_title" placeholder="Question Option 6">
                                                                        </div>
                                                                    </div>
                                                                @endif
                                                                @if($question_detail->question_option_7!=null)

                                                                    <div id="optionParents_7" class="form-group formBox">
                                                                        <label class="col-form-label" for="inputSuccess"> Option 7 </label>
                                                                        <div class="formInput">
                                                                            <input type="text" value="{{$question_detail->question_option_7}}" name="question_option_7" class="form-control" id="campaign_title" placeholder="Question Option 7">
                                                                        </div>
                                                                    </div>
                                                                @endif
                                                                @if($question_detail->question_option_8!=null)

                                                                    <div id="optionParents_8" class="form-group formBox">
                                                                        <label class="col-form-label" for="inputSuccess"> Option 8 </label>
                                                                        <div class="formInput">
                                                                            <input type="text" value="{{$question_detail->question_option_8}}" name="question_option_8" class="form-control" id="campaign_title" placeholder="Question Option 8">
                                                                        </div>
                                                                    </div>
                                                                @endif
                                                                @if($question_detail->question_option_9!=null)

                                                                    <div id="optionParents_9" class="form-group formBox">
                                                                        <label class="col-form-label" for="inputSuccess"> Option 9 </label>
                                                                        <div class="formInput">
                                                                            <input type="text" value="{{$question_detail->question_option_9}}" name="question_option_9" class="form-control" id="campaign_title" placeholder="Question Option 9">
                                                                        </div>
                                                                    </div>
                                                                @endif
                                                                @if($question_detail->question_option_10!=null)

                                                                    <div id="optionParents_10" class="form-group formBox">
                                                                        <label class="col-form-label" for="inputSuccess"> Option 10 </label>
                                                                        <div class="formInput">
                                                                            <input type="text" value="{{$question_detail->question_option_10}}" name="question_option_10" class="form-control" id="campaign_title" placeholder="Question Option 10">
                                                                        </div>
                                                                    </div>
                                                                @endif
                                                                @if($question_detail->question_option_11!=null)

                                                                    <div id="optionParents_11" class="form-group formBox">
                                                                        <label class="col-form-label" for="inputSuccess"> Option 11 </label>
                                                                        <div class="formInput">
                                                                            <input type="text" value="{{$question_detail->question_option_11}}" name="question_option_11" class="form-control" id="campaign_title" placeholder="Question Option 11">
                                                                        </div>
                                                                    </div>
                                                                @endif


                                                            </div>
                                                            <?php } ?>
                                                        </div>
                                                        <div id="op_btn">
                                                            <?php if($question_detail->answer_type == 'image' || $question_detail->answer_type == 'flash_image'){ ?>
                                                                <div class="row" id="op_btn2">
                                                                    <div class="col-md-4"></div>
                                                                    <div class="optionBtnImage" id="optionBtnImage">
                                                                        <div class="col-md-2 optionBtnImage d-flex" id="optionBtnImage">
                                                                            <button type="button" class="btn btn-success addImageOption mr-2" id="mydiv" data-myval="{{$btn_value}}">Add</button>
                                                                            <button type="button" class="btn btn-danger float-right removeImageButton" id="mydiv" data-myval="{{$btn_value}}">X</button>
                                                                        </div>
                                                                    </div>
                                                                </div>


                                                            <?php } else if($question_detail->answer_type == 'emoji'){?>

                                                                <div>

                                                                </div>



                                                            <?php }else if($question_detail->answer_type == 'text' || $question_detail->answer_type == 'audio'){ ?>
                                                                <div>

                                                                </div>
                                                            <?php }else{?>

                                                                <div class="row" id="op_btn1">
                                                                    <div class="col-md-4"></div>
                                                                    <div class="optionBtnImage" id="optionBtnImage">
                                                                        <div class="col-md-2 optionBtnImage d-flex" id="optionBtnImage">
                                                                            <button type="button" class="btn btn-success addnewOption mr-2" id="mydiv" data-myval="{{$btn_value}}">Add</button>
                                                                            <button type="button" class="btn btn-danger float-right removeButton" id="mydiv" data-myval="{{$btn_value}}">X</button>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            <?php } ?>
                                                        </div>

                                                    </div>
                                                </div>
                                                <div class="col-md-12" style="display: flex;justify-content: space-between;">
                                                    @if($last_question!=null)
                                                        <div class="btn pull-left">
                                                            <a href="{{route('campaign-question-edit',[$campaign_id,$last_question[0]])}}"><button type="button" id="survey_info" class="btn btn-primary float-right">Back</button></a>
                                                        </div>
                                                    @endif
                                                    <div class="btn text-right">
                                                        <button type="submit" id="survey_info" class="btn custom-btn float-right">Update & Next</button>
                                                    </div>
                                                </div>
                                            </div>


                                    {{--</div>--}}
                                    {{--<div class="col-md-12">
                                        <div class="card">
                                            <button class="btn custom-btn publish_qus">PUBLISH QUESTIONNAIRE</button>
                                        </div>
                                    </div>--}}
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
                                                {{--<button style="background-color: royalblue" class="btn custom-btn publish_qus1">Save & Publish</button>--}}
                                                <button type="submit" name="save_question" style="background-color: royalblue" id="question_info" class="btn custom-btn publish_qus1" value="save_publish">Save & Publish</button>
                                            </div>

                                        </div>
                                    </div>
                                    </form>


                                    <!-- /.card -->
                                    {{--</div>--}}
                                </div>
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
                            <p class="booking-text">Please Go to My Campaign List<br> And published the campaigny</p>

                            <a href="/campaign"><button type="button" class="ok-button">Continue</button></a>

                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <div class="modal fade" id="myModal2" role="dialog">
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
                    {{--<button type="button" class="btn btn-default" data-dismiss="modal">Next</button>--}}
                    <a href="/campaign-question-list/campaign/{{$campaign_id}}"><button type="button">Continue</button></a>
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
                            <img id="my_image" src="first.jpg" alt="Insert link 1 alt text here" />

                            <button type="button" class="ok-button" data-dismiss="modal" aria-label="Close" class="">Close</button>

                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>


    <div id="op_div_image" hidden>
        <?php if($question_detail->answer_type == 'image' || $question_detail->answer_type == 'flash_image'){ ?>
        <div class="optionSectionImage" id="optionSectionImage">


            <div class="form-group formBox">
                <label class="col-form-label" for="inputSuccess"> Option 1<span style="color: red">*</span></label>
                <div class="formInput">
                    <input type="text" value="{{$question_detail->question_option_1}}" name="question_option_1" class="form-control" id="question_option_1" placeholder="Question Option 1" required>
                </div>
            </div>

            <div class="form-group formBox">
                <label class="col-form-label" for="inputSuccess"> Image<span style="color: red">*</span> </label>
                <div class="row">
                    <div class="formInput col-md-8">
                        <div class="input-fld-img-upload">
                            <input type="file" accept="image/*" value="" name="question_option_1_image" onchange="show_image(1)" class="form-control" id="question_option_image_1" placeholder="Question Image 1" {{isset($question_detail->question_option_1_image)?'':'required'}}>
                            <label for="question_option_image_1" class="campaign_image_label">
                                <span>Upload Image</span>
                            </label>
                        </div>
                    </div>
                    <div class="col-sm-4 formInput">
                        <div class="form-group formBox">
                            <div class="image elevation-2">
                                <img src="{{asset(isset($question_detail->question_option_1_image)?$question_detail->question_option_1_image:'/assets/images/no_image.png')}}" id="blah_1" class=" img-fluid" alt="Option Image">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{--<div class="form-group formBox">
                <label class="col-form-label" for="inputSuccess"> Image <span style="color: red">*</span></label>
                <div class="formInput">
                    <input type="file" accept="image/*" value="" name="question_option_1_image" onchange="show_image(1)" class="form-control" id="question_option_image_1" placeholder="Question Image 1" {{isset($question_detail->question_option_1_image)?'':'required'}}>
                </div>
                --}}{{--<div class="col-md-4"></div>--}}{{--
                <div class="formInput">
                    <div class="image" >
                        --}}{{--<img src="{{asset(isset($question_detail->question_option_1_image)?$question_detail->question_option_1_image:'/assets/images/no_image.png')}}" height="80px" width="80px" id="blah_1" class="img-circle elevation-2" alt="Option Image" >--}}{{--
                        <img src="{{asset(isset($question_detail->question_option_1_image)?$question_detail->question_option_1_image:'/assets/images/no_image.png')}}" height="80px" width="80px" id="blah_1" class="img-circle elevation-2" alt="Option Image" >
                    </div>
                </div>
            </div>--}}



            @if($question_detail->question_option_2!=null)
                <div  class="optionSectionImage_2" id="optionSectionImage_2">
                    <div class="form-group formBox">
                        <label class="col-form-label" for="inputSuccess"> Option 2 </label>
                        <div class="formInput">
                            <input type="text" value="{{$question_detail->question_option_2}}" name="question_option_2" class="form-control" id="campaign_title" placeholder="Question Option 2">
                        </div>
                    </div>
                    <div class="form-group formBox">
                        <label class="col-form-label" for="inputSuccess"> Image<span style="color: red">*</span> </label>
                        <div class="row">
                            <div class="formInput col-md-8">
                                <div class="input-fld-img-upload">
                                    <input type="file" accept="image/*" value="" name="question_option_2_image" onchange="show_image(2)" class="form-control" id="question_option_image_2" placeholder="Question Image 1" >
                                    <label for="question_option_image_2" class="campaign_image_label">
                                        <span>Upload Image</span>
                                    </label>
                                </div>
                            </div>
                            <div class="col-sm-4 formInput">
                                <div class="form-group formBox">
                                    <div class="image elevation-2">
                                        <img src="{{asset(isset($question_detail->question_option_2_image)?$question_detail->question_option_2_image:'/assets/images/no_image.png')}}" id="blah_2" class=" img-fluid" alt="Option Image">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            @endif
            @if($question_detail->question_option_3!=null)
                <div  class="optionSectionImage_3" id="optionSectionImage_3">
                    <div id="optionParents_3" class="form-group formBox">
                        <label class="col-form-label" for="inputSuccess"> Option 3 </label>
                        <div class="formInput">
                            <input type="text" value="{{$question_detail->question_option_3}}" name="question_option_3" class="form-control" id="campaign_title" placeholder="Question Option 3">
                        </div>
                    </div>

                    <div class="form-group formBox">
                        <label class="col-form-label" for="inputSuccess"> Image<span style="color: red">*</span> </label>
                        <div class="row">
                            <div class="formInput col-md-8">
                                <div class="input-fld-img-upload">
                                    <input type="file" accept="image/*" value="" name="question_option_3_image" onchange="show_image(3)" class="form-control" id="question_option_image_3" placeholder="Question Image 1" >
                                    <label for="question_option_image_3" class="campaign_image_label">
                                        <span>Upload Image</span>
                                    </label>
                                </div>
                            </div>
                            <div class="col-sm-4 formInput">
                                <div class="form-group formBox">
                                    <div class="image elevation-2">
                                        <img src="{{asset(isset($question_detail->question_option_3_image)?$question_detail->question_option_3_image:'/assets/images/no_image.png')}}" id="blah_3" class=" img-fluid" alt="Option Image">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
            @if($question_detail->question_option_4!=null)
                <div  class="optionSectionImage_4" id="optionSectionImage_4">
                    <div id="optionParents_4" class="form-group formBox">
                        <label class="col-form-label" for="inputSuccess"> Option 4 </label>
                        <div class="formInput">
                            <input type="text" value="{{$question_detail->question_option_4}}" name="question_option_4" class="form-control" id="campaign_title" placeholder="Question Option 4">
                        </div>
                    </div>


                    <div class="form-group formBox">
                        <label class="col-form-label" for="inputSuccess"> Image<span style="color: red">*</span> </label>
                        <div class="row">
                            <div class="formInput col-md-8">
                                <div class="input-fld-img-upload">
                                    <input type="file" accept="image/*" value="" name="question_option_4_image" onchange="show_image(4)" class="form-control" id="question_option_image_4" placeholder="Question Image 4" >
                                    <label for="question_option_image_4" class="campaign_image_label">
                                        <span>Upload Image</span>
                                    </label>
                                </div>
                            </div>
                            <div class="col-sm-4 formInput">
                                <div class="form-group formBox">
                                    <div class="image elevation-2">
                                        <img src="{{asset(isset($question_detail->question_option_4_image)?$question_detail->question_option_4_image:'/assets/images/no_image.png')}}" id="blah_4" class=" img-fluid" alt="Option Image">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{--<div class="form-group formBox">
                    <label class="col-form-label" for="inputSuccess"> Image </label>
                    <div class="formInput">
                        <input type="file" accept="image/*" value="" name="question_option_4_image" onchange="show_image(4)" class="form-control" id="question_option_image_4" placeholder="Question Image 4" >
                    </div>
                    --}}{{--<div class="col-md-4"></div>--}}{{--
                    <div class="formInput">
                        <div class="image" >
                            <img src="{{asset(isset($question_detail->question_option_4_image)?$question_detail->question_option_4_image:'/assets/images/no_image.png')}}" height="80px" width="80px" id="blah_4" class="img-circle elevation-2" alt="Option Image" >

                        </div>
                    </div>
                </div>--}}
                </div>
            @endif
            @if($question_detail->question_option_5!=null)
                <div  class="optionSectionImage_5" id="optionSectionImage_5">
                    <div id="optionParents_5" class="form-group formBox">
                        <label class="col-form-label" for="inputSuccess"> Option 5 </label>
                        <div class="formInput">
                            <input type="text" value="{{$question_detail->question_option_5}}" name="question_option_5" class="form-control" id="campaign_title" placeholder="Question Option 5">
                        </div>
                    </div>



                    <div class="form-group formBox">
                        <label class="col-form-label" for="inputSuccess"> Image<span style="color: red">*</span> </label>
                        <div class="row">
                            <div class="formInput col-md-8">
                                <div class="input-fld-img-upload">
                                    <input type="file" accept="image/*" value="" name="question_option_5_image" class="form-control" onchange="show_image(5)" id="question_option_image_5" placeholder="Question Image 5" >
                                    <label for="question_option_image_5" class="campaign_image_label">
                                        <span>Upload Image</span>
                                    </label>
                                </div>
                            </div>
                            <div class="col-sm-4 formInput">
                                <div class="form-group formBox">
                                    <div class="image elevation-2">
                                        <img src="{{asset(isset($question_detail->question_option_5_image)?$question_detail->question_option_5_image:'/assets/images/no_image.png')}}" id="blah_5" class=" img-fluid" alt="Option Image">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{--<div class="form-group formBox">
                        <label class="col-form-label" for="inputSuccess"> Image </label>
                        <div class="formInput">
                            <input type="file" accept="image/*" value="" name="question_option_5_image" class="form-control" onchange="show_image(5)" id="question_option_image_5" placeholder="Question Image 5" >
                        </div>
                        --}}{{--<div class="col-md-4"></div>--}}{{--
                        <div class="formInput">
                            <div class="image" >
                                <img src="{{asset(isset($question_detail->question_option_5_image)?$question_detail->question_option_5_image:'/assets/images/no_image.png')}}" height="80px" width="80px" id="blah_5" class="img-circle elevation-2" alt="Option Image" >

                            </div>
                        </div>
                    </div>--}}
                </div>
            @endif
            @if($question_detail->question_option_6!=null)
                <div  class="optionSectionImage_6" id="optionSectionImage_6">
                    <div id="optionParents_6" class="form-group formBox">
                        <label class="col-form-label" for="inputSuccess"> Option 6 </label>
                        <div class="formInput">
                            <input type="text" value="{{$question_detail->question_option_6}}" name="question_option_6" class="form-control" id="campaign_title" placeholder="Question Option 6">
                        </div>
                    </div>


                    <div class="form-group formBox">
                        <label class="col-form-label" for="inputSuccess"> Image<span style="color: red">*</span> </label>
                        <div class="row">
                            <div class="formInput col-md-8">
                                <div class="input-fld-img-upload">
                                    <input type="file" accept="image/*" value="" name="question_option_6_image" class="form-control" onchange="show_image(6)" id="question_option_image_6" placeholder="Question Image 6" >
                                    <label for="question_option_image_6" class="campaign_image_label">
                                        <span>Upload Image</span>
                                    </label>
                                </div>
                            </div>
                            <div class="col-sm-4 formInput">
                                <div class="form-group formBox">
                                    <div class="image elevation-2">
                                        <img src="{{asset(isset($question_detail->question_option_6_image)?$question_detail->question_option_6_image:'/assets/images/no_image.png')}}" id="blah_6" class=" img-fluid" alt="Option Image">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{--<div class="form-group formBox">
                        <label class="col-form-label" for="inputSuccess"> Image </label>
                        <div class="formInput">
                            <input type="file" accept="image/*" value="" name="question_option_6_image" class="form-control" onchange="show_image(6)" id="question_option_image_6" placeholder="Question Image 6" >
                        </div>
                        --}}{{--<div class="col-md-4"></div>--}}{{--
                        <div class="formInput">
                            <div class="image" >
                                <img src="{{asset(isset($question_detail->question_option_6_image)?$question_detail->question_option_6_image:'/assets/images/no_image.png')}}" height="80px" width="80px" id="blah_6" class="img-circle elevation-2" alt="Option Image" >

                            </div>
                        </div>
                    </div>--}}
                </div>
            @endif
            @if($question_detail->question_option_7!=null)
                <div  class="optionSectionImage_7" id="optionSectionImage_7">
                    <div id="optionParents_7" class="form-group formBox">
                        <label class="col-form-label" for="inputSuccess"> Option 7 </label>
                        <div class="formInput">
                            <input type="text" value="{{$question_detail->question_option_7}}" name="question_option_7" class="form-control" id="campaign_title" placeholder="Question Option 7">
                        </div>
                    </div>


                    <div class="form-group formBox">
                        <label class="col-form-label" for="inputSuccess"> Image<span style="color: red">*</span> </label>
                        <div class="row">
                            <div class="formInput col-md-8">
                                <div class="input-fld-img-upload">
                                    <input type="file" accept="image/*" value="" name="question_option_7_image" class="form-control" onchange="show_image(7)" id="question_option_image_7" placeholder="Question Image 1" >
                                    <label for="question_option_image_7" class="campaign_image_label">
                                        <span>Upload Image</span>
                                    </label>
                                </div>
                            </div>
                            <div class="col-sm-4 formInput">
                                <div class="form-group formBox">
                                    <div class="image elevation-2">
                                        <img src="{{asset(isset($question_detail->question_option_7_image)?$question_detail->question_option_7_image:'/assets/images/no_image.png')}}" id="blah_7" class=" img-fluid" alt="Option Image">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- <div class="form-group formBox">
                         <label class="col-form-label" for="inputSuccess"> Image </label>
                         <div class="formInput">
                             <input type="file" accept="image/*" value="" name="question_option_7_image" class="form-control" onchange="show_image(7)" id="question_option_image_7" placeholder="Question Image 1" >
                         </div>
                         --}}{{--<div class="col-md-4"></div>--}}{{--
                         <div class="formInput">
                             <div class="image" >
                                 <img src="{{asset(isset($question_detail->question_option_7_image)?$question_detail->question_option_7_image:'/assets/images/no_image.png')}}" height="80px" width="80px" id="blah_7" class="img-circle elevation-2" alt="Option Image" >

                             </div>
                         </div>
                     </div>--}}
                </div>
            @endif
            @if($question_detail->question_option_8!=null)
                <div  class="optionSectionImage_8" id="optionSectionImage_8">

                    <div id="optionParents_8" class="form-group formBox">
                        <label class="col-form-label" for="inputSuccess"> Option 8 </label>
                        <div class="formInput">
                            <input type="text" value="{{$question_detail->question_option_8}}" name="question_option_8" class="form-control" id="campaign_title" placeholder="Question Option 8">
                        </div>
                    </div>


                    <div class="form-group formBox">
                        <label class="col-form-label" for="inputSuccess"> Image<span style="color: red">*</span> </label>
                        <div class="row">
                            <div class="formInput col-md-8">
                                <div class="input-fld-img-upload">
                                    <input type="file" accept="image/*" value="" name="question_option_8_image" class="form-control" onchange="show_image(8)" id="question_option_image_8" placeholder="Question Image 8" >
                                    <label for="question_option_image_8" class="campaign_image_label">
                                        <span>Upload Image</span>
                                    </label>
                                </div>
                            </div>
                            <div class="col-sm-4 formInput">
                                <div class="form-group formBox">
                                    <div class="image elevation-2">
                                        <img src="{{asset(isset($question_detail->question_option_8_image)?$question_detail->question_option_8_image:'/assets/images/no_image.png')}}" id="blah_8" class=" img-fluid" alt="Option Image">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- <div class="form-group formBox">
                         <label class="col-form-label" for="inputSuccess"> Image </label>
                         <div class="formInput">
                             <input type="file" accept="image/*" value="" name="question_option_8_image" class="form-control" onchange="show_image(8)" id="question_option_image_8" placeholder="Question Image 8" >
                         </div>
                         --}}{{--<div class="col-md-4"></div>--}}{{--
                         <div class="formInput">
                             <div class="image" >
                                 <img src="{{asset(isset($question_detail->question_option_8_image)?$question_detail->question_option_8_image:'/assets/images/no_image.png')}}" height="80px" width="80px" id="blah_8" class="img-circle elevation-2" alt="Option Image" >

                             </div>
                         </div>
                     </div>--}}
                </div>
            @endif
            @if($question_detail->question_option_9!=null)
                <div  class="optionSectionImage_9" id="optionSectionImage_9">

                    <div id="optionParents_9" class="form-group formBox">
                        <label class="col-form-label" for="inputSuccess"> Option 9 </label>
                        <div class="formInput">
                            <input type="text" value="{{$question_detail->question_option_9}}" name="question_option_9" class="form-control" id="campaign_title" placeholder="Question Option 9">
                        </div>
                    </div>


                    <div class="form-group formBox">
                        <label class="col-form-label" for="inputSuccess"> Image<span style="color: red">*</span> </label>
                        <div class="row">
                            <div class="formInput col-md-8">
                                <div class="input-fld-img-upload">
                                    <input type="file" accept="image/*" value="" name="question_option_9_image" class="form-control" onchange="show_image(9)" id="question_option_image_9" placeholder="Question Image 9">
                                    <label for="question_option_image_9" class="campaign_image_label">
                                        <span>Upload Image</span>
                                    </label>
                                </div>
                            </div>
                            <div class="col-sm-4 formInput">
                                <div class="form-group formBox">
                                    <div class="image elevation-2">
                                        <img src="{{asset(isset($question_detail->question_option_9_image)?$question_detail->question_option_9_image:'/assets/images/no_image.png')}}" id="blah_9" class=" img-fluid" alt="Option Image">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{--<div class="form-group formBox">
                        <label class="col-form-label" for="inputSuccess"> Image </label>
                        <div class="formInput">
                            <input type="file" accept="image/*" value="" name="question_option_9_image" class="form-control" onchange="show_image(9)" id="question_option_image_9" placeholder="Question Image 9">
                        </div>
                        --}}{{--<div class="col-md-4"></div>--}}{{--
                        <div class="formInput">
                            <div class="image" >
                                <img src="{{asset(isset($question_detail->question_option_9_image)?$question_detail->question_option_9_image:'/assets/images/no_image.png')}}" height="80px" width="80px" id="blah_9" class="img-circle elevation-2" alt="Option Image" >

                            </div>
                        </div>
                    </div>--}}
                </div>
            @endif
            @if($question_detail->question_option_10!=null)
                <div  class="optionSectionImage_10" id="optionSectionImage_10">

                    <div id="optionParents_10" class="form-group formBox">
                        <label class="col-form-label" for="inputSuccess"> Option 10 </label>
                        <div class="formInput">
                            <input type="text" value="{{$question_detail->question_option_10}}" name="question_option_10" class="form-control" id="campaign_title" placeholder="Question Option 10">
                        </div>
                    </div>

                    <div class="form-group formBox">
                        <label class="col-form-label" for="inputSuccess"> Image<span style="color: red">*</span> </label>
                        <div class="row">
                            <div class="formInput col-md-8">
                                <div class="input-fld-img-upload">
                                    <input type="file" accept="image/*" value="" name="question_option_10_image" class="form-control" onchange="show_image(10)" id="question_option_image_10" placeholder="Question Image 10">
                                    <label for="question_option_image_10" class="campaign_image_label">
                                        <span>Upload Image</span>
                                    </label>
                                </div>
                            </div>
                            <div class="col-sm-4 formInput">
                                <div class="form-group formBox">
                                    <div class="image elevation-2">
                                        <img src="{{asset(isset($question_detail->question_option_10_image)?$question_detail->question_option_10_image:'/assets/images/no_image.png')}}" id="blah_10" class=" img-fluid" alt="Option Image">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


                    {{--<div class="form-group formBox">
                        <label class="col-form-label" for="inputSuccess"> Image </label>
                        <div class="formInput">
                            <input type="file" accept="image/*" value="" name="question_option_10_image" class="form-control" onchange="show_image(10)" id="question_option_image_10" placeholder="Question Image 10">
                        </div>
                        --}}{{--<div class="col-md-4"></div>--}}{{--
                        <div class="formInput">
                            <div class="image" >
                                <img src="{{asset(isset($question_detail->question_option_10_image)?$question_detail->question_option_10_image:'/assets/images/no_image.png')}}" height="80px" width="80px" id="blah_10" class="img-circle elevation-2" alt="Option Image" >

                            </div>
                        </div>
                    </div>--}}
                </div>
            @endif
            @if($question_detail->question_option_11!=null)
                <div  class="optionSectionImage_11" id="optionSectionImage_11">

                    <div id="optionParents_11" class="form-group formBox">
                        <label class="col-form-label" for="inputSuccess"> Option 11 </label>
                        <div class="formInput">
                            <input type="text" value="{{$question_detail->question_option_11}}" name="question_option_11" class="form-control" id="campaign_title" placeholder="Question Option 11">
                        </div>
                    </div>


                    <div class="form-group formBox">
                        <label class="col-form-label" for="inputSuccess"> Image<span style="color: red">*</span> </label>
                        <div class="row">
                            <div class="formInput col-md-8">
                                <div class="input-fld-img-upload">
                                    <input type="file" accept="image/*" value="" name="question_option_11_image" class="form-control" onchange="show_image(11)" id="question_option_image_11" placeholder="Question Image 11">
                                    <label for="question_option_image_11" class="campaign_image_label">
                                        <span>Upload Image</span>
                                    </label>
                                </div>
                            </div>
                            <div class="col-sm-4 formInput">
                                <div class="form-group formBox">
                                    <div class="image elevation-2">
                                        <img src="{{asset(isset($question_detail->question_option_11_image)?$question_detail->question_option_11_image:'/assets/images/no_image.png')}}" id="blah_11" class=" img-fluid" alt="Option Image">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{--<div class="form-group formBox">
                        <label class="col-form-label" for="inputSuccess"> Image </label>
                        <div class="formInput">
                            <input type="file" accept="image/*" value="" name="question_option_11_image" class="form-control" onchange="show_image(11)" id="question_option_image_11" placeholder="Question Image 11">
                        </div>
                        --}}{{--<div class="col-md-4"></div>--}}{{--
                        <div class="formInput">
                            <div class="image" >
                                <img src="{{asset(isset($question_detail->question_option_11_image)?$question_detail->question_option_11_image:'/assets/images/no_image.png')}}" height="80px" width="80px" id="blah_11" class="img-circle elevation-2" alt="Option Image" >

                            </div>
                        </div>
                    </div>--}}
                </div>
            @endif


        </div>
            <?php } ?>
    </div>

    <div id="op_div_mcq" hidden>
        <?php if($question_detail->answer_type == 'dropdown' || $question_detail->answer_type == 'mcq'){ ?>

        <div class="optionSection">

            <div class="form-group formBox">
                <label class="col-form-label" for="inputSuccess"> Option 1<span style="color: red">*</span></label>
                <div class="formInput">
                    <input type="text" value="{{$question_detail->question_option_1}}" name="question_option_1" class="form-control" id="question_option_1" placeholder="Question Option 1" required>
                </div>


            </div>

            @if($question_detail->question_option_2!=null)

                <div id="optionParents_2" class="form-group formBox">
                    <label class="col-form-label" for="inputSuccess"> Option 2 </label>
                    <div class="formInput">
                        <input type="text" value="{{$question_detail->question_option_2}}" name="question_option_2" class="form-control" id="campaign_title" placeholder="Question Option 2">
                    </div>
                </div>
            @endif
            @if($question_detail->question_option_3!=null)

                <div id="optionParents_3" class="form-group formBox">
                    <label class="col-form-label" for="inputSuccess"> Option 3 </label>
                    <div class="formInput">
                        <input type="text" value="{{$question_detail->question_option_3}}" name="question_option_3" class="form-control" id="campaign_title" placeholder="Question Option 3">
                    </div>
                </div>
            @endif
            @if($question_detail->question_option_4!=null)

                <div id="optionParents_4" class="form-group formBox">
                    <label class="col-form-label" for="inputSuccess"> Option 4 </label>
                    <div class="formInput">
                        <input type="text" value="{{$question_detail->question_option_4}}" name="question_option_4" class="form-control" id="campaign_title" placeholder="Question Option 4">
                    </div>
                </div>
            @endif
            @if($question_detail->question_option_5!=null)

                <div id="optionParents_5" class="form-group formBox">
                    <label class="col-form-label" for="inputSuccess"> Option 5 </label>
                    <div class="formInput">
                        <input type="text" value="{{$question_detail->question_option_5}}" name="question_option_5" class="form-control" id="campaign_title" placeholder="Question Option 5">
                    </div>
                </div>
            @endif
            @if($question_detail->question_option_6!=null)

                <div id="optionParents_6" class="form-group formBox">
                    <label class="col-form-label" for="inputSuccess"> Option 6 </label>
                    <div class="formInput">
                        <input type="text" value="{{$question_detail->question_option_6}}" name="question_option_6" class="form-control" id="campaign_title" placeholder="Question Option 6">
                    </div>
                </div>
            @endif
            @if($question_detail->question_option_7!=null)

                <div id="optionParents_7" class="form-group formBox">
                    <label class="col-form-label" for="inputSuccess"> Option 7 </label>
                    <div class="formInput">
                        <input type="text" value="{{$question_detail->question_option_7}}" name="question_option_7" class="form-control" id="campaign_title" placeholder="Question Option 7">
                    </div>
                </div>
            @endif
            @if($question_detail->question_option_8!=null)

                <div id="optionParents_8" class="form-group formBox">
                    <label class="col-form-label" for="inputSuccess"> Option 8 </label>
                    <div class="formInput">
                        <input type="text" value="{{$question_detail->question_option_8}}" name="question_option_8" class="form-control" id="campaign_title" placeholder="Question Option 8">
                    </div>
                </div>
            @endif
            @if($question_detail->question_option_9!=null)

                <div id="optionParents_9" class="form-group formBox">
                    <label class="col-form-label" for="inputSuccess"> Option 9 </label>
                    <div class="formInput">
                        <input type="text" value="{{$question_detail->question_option_9}}" name="question_option_9" class="form-control" id="campaign_title" placeholder="Question Option 9">
                    </div>
                </div>
            @endif
            @if($question_detail->question_option_10!=null)

                <div id="optionParents_10" class="form-group formBox">
                    <label class="col-form-label" for="inputSuccess"> Option 10 </label>
                    <div class="formInput">
                        <input type="text" value="{{$question_detail->question_option_10}}" name="question_option_10" class="form-control" id="campaign_title" placeholder="Question Option 10">
                    </div>
                </div>
            @endif
            @if($question_detail->question_option_11!=null)

                <div id="optionParents_11" class="form-group formBox">
                    <label class="col-form-label" for="inputSuccess"> Option 11 </label>
                    <div class="formInput">
                        <input type="text" value="{{$question_detail->question_option_11}}" name="question_option_11" class="form-control" id="campaign_title" placeholder="Question Option 11">
                    </div>
                </div>
            @endif


        </div>
        <?php } ?>
    </div>

    <div id="op_div_rating" hidden>
        <?php if($question_detail->answer_type == 'rating' || $question_detail->answer_type == 'slider'){ ?>

        <div class="optionSection">

            <div class="form-group formBox">
                <label class="col-form-label" for="inputSuccess"> Option 1<span style="color: red">*</span></label>
                <div class="formInput">
                    <input type="text" value="{{$question_detail->question_option_1}}" name="question_option_1" class="form-control" id="question_option_1" placeholder="Question Option 1" required>
                </div>


            </div>

            @if($question_detail->question_option_2!=null)

                <div id="optionParents_2" class="form-group formBox">
                    <label class="col-form-label" for="inputSuccess"> Option 2 </label>
                    <div class="formInput">
                        <input type="text" value="{{$question_detail->question_option_2}}" name="question_option_2" class="form-control" id="campaign_title" placeholder="Question Option 2">
                    </div>
                </div>
            @endif
            @if($question_detail->question_option_3!=null)

                <div id="optionParents_3" class="form-group formBox">
                    <label class="col-form-label" for="inputSuccess"> Option 3 </label>
                    <div class="formInput">
                        <input type="text" value="{{$question_detail->question_option_3}}" name="question_option_3" class="form-control" id="campaign_title" placeholder="Question Option 3">
                    </div>
                </div>
            @endif
            @if($question_detail->question_option_4!=null)

                <div id="optionParents_4" class="form-group formBox">
                    <label class="col-form-label" for="inputSuccess"> Option 4 </label>
                    <div class="formInput">
                        <input type="text" value="{{$question_detail->question_option_4}}" name="question_option_4" class="form-control" id="campaign_title" placeholder="Question Option 4">
                    </div>
                </div>
            @endif
            @if($question_detail->question_option_5!=null)

                <div id="optionParents_5" class="form-group formBox">
                    <label class="col-form-label" for="inputSuccess"> Option 5 </label>
                    <div class="formInput">
                        <input type="text" value="{{$question_detail->question_option_5}}" name="question_option_5" class="form-control" id="campaign_title" placeholder="Question Option 5">
                    </div>
                </div>
            @endif
            @if($question_detail->question_option_6!=null)

                <div id="optionParents_6" class="form-group formBox">
                    <label class="col-form-label" for="inputSuccess"> Option 6 </label>
                    <div class="formInput">
                        <input type="text" value="{{$question_detail->question_option_6}}" name="question_option_6" class="form-control" id="campaign_title" placeholder="Question Option 6">
                    </div>
                </div>
            @endif
            @if($question_detail->question_option_7!=null)

                <div id="optionParents_7" class="form-group formBox">
                    <label class="col-form-label" for="inputSuccess"> Option 7 </label>
                    <div class="formInput">
                        <input type="text" value="{{$question_detail->question_option_7}}" name="question_option_7" class="form-control" id="campaign_title" placeholder="Question Option 7">
                    </div>
                </div>
            @endif
            @if($question_detail->question_option_8!=null)

                <div id="optionParents_8" class="form-group formBox">
                    <label class="col-form-label" for="inputSuccess"> Option 8 </label>
                    <div class="formInput">
                        <input type="text" value="{{$question_detail->question_option_8}}" name="question_option_8" class="form-control" id="campaign_title" placeholder="Question Option 8">
                    </div>
                </div>
            @endif
            @if($question_detail->question_option_9!=null)

                <div id="optionParents_9" class="form-group formBox">
                    <label class="col-form-label" for="inputSuccess"> Option 9 </label>
                    <div class="formInput">
                        <input type="text" value="{{$question_detail->question_option_9}}" name="question_option_9" class="form-control" id="campaign_title" placeholder="Question Option 9">
                    </div>
                </div>
            @endif
            @if($question_detail->question_option_10!=null)

                <div id="optionParents_10" class="form-group formBox">
                    <label class="col-form-label" for="inputSuccess"> Option 10 </label>
                    <div class="formInput">
                        <input type="text" value="{{$question_detail->question_option_10}}" name="question_option_10" class="form-control" id="campaign_title" placeholder="Question Option 10">
                    </div>
                </div>
            @endif
            @if($question_detail->question_option_11!=null)

                <div id="optionParents_11" class="form-group formBox">
                    <label class="col-form-label" for="inputSuccess"> Option 11 </label>
                    <div class="formInput">
                        <input type="text" value="{{$question_detail->question_option_11}}" name="question_option_11" class="form-control" id="campaign_title" placeholder="Question Option 11">
                    </div>
                </div>
            @endif


        </div>
        <?php } ?>
    </div>


@endsection
@section('js')
    @parent
    <script>

        $('#answer_type').change(function(){
            var value = $(this).val();
            var dbValue = "<?php echo $question_detail->answer_type ?>" ;
            var a = $('#mydiv').data('myval');


            if(value == 'rating' || value == 'dropdown' || value == 'slider') {
                var ques_div = '<select class="custom-select" name="question_type" id="question_type" required>\n' +
                    '<option value="">Select</option>\n' +
                    '<option value="single">Single</option>\n' +
                    '</select>';
                $('#question_type_div').html(ques_div);
                $("#question_type").val("single");
            }
            if(value == 'image' || value == 'flash_image'){

                if(dbValue == 'image' || dbValue == 'flash_image') {
                    var image_opt_div = $('#op_div_image').html();

                    var image_btn_div = '<div class="row" id="op_btn2">' +
                        '<div class="col-md-4"></div>' +
                        '<div class="optionBtnImage" id="optionBtnImage">' +
                        '<div class="col-md-2 optionBtnImage d-flex" id="optionBtnImage">' +
                        '<button type="button" class="btn btn-success addImageOption mr-2" id="mydiv" data-myval="'+a+'">Add</button>' +
                        '<button type="button" class="btn btn-danger float-right removeButton" id="mydiv" data-myval="'+a+'">X</button>' +
                        '</div></div></div>';

                }else{
                    var image_opt_div =
                        `<div class="optionSectionImage" id="optionSectionImage">
                    <div class="form-group formBox">
                        <label class="col-form-label" for="inputSuccess"> Option 1<span style="color: red">*</span></label>
                         <div class="formInput">
                            <input type="text" value="" name="question_option_1" class="form-control" id="question_option_1" placeholder="Question Option 1" required>
                         </div>
                    </div>
                    <div class="form-group formBox">
                        <label class="col-form-label" for="inputSuccess"> Image<span style="color: red">*</span> </label>
                        <div class="row">
                            <div class="formInput col-md-8">
                                <div class="input-fld-img-upload">
                                    <input type="file" accept="image/*" value="" name="question_option_1_image" class="form-control" onchange="show_image(1)" id="question_option_image_1" placeholder="Question Option 1" required>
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

                    var image_btn_div = '<div class="row" id="op_btn2">' +
                        '<div class="col-md-4"></div>' +
                        '<div class="optionBtnImage" id="optionBtnImage">' +
                        '<div class="col-md-2 optionBtnImage d-flex" id="optionBtnImage">' +
                        '<button type="button" class="btn btn-success addImageOption mr-2" id="mydiv" data-myval="1">Add</button>' +
                        '<button type="button" class="btn btn-danger float-right removeButton" id="mydiv" data-myval="1">X</button>' +
                        '</div></div></div>';
                }




                // console.log(image_btn_div);
                $('#op_div').html(image_opt_div);
                $('#op_btn').html(image_btn_div);
                $('#optionSection').remove();
                $('#op_btn1').remove();

            }else if(value == 'dropdown' || value == 'mcq' || value == 'checkbox'){
                if(value != 'rating' && value != 'dropdown' && value != 'slider') {
                    var ques_div = '<select class="custom-select" name="question_type" id="question_type" required>\n' +
                        '<option value="">Select</option>\n' +
                        '<option value="multi">Multi</option>\n' +
                        '<option value="single">Single</option>\n' +
                        '</select>';
                    $('#question_type_div').html(ques_div);
                }


                if(dbValue == 'dropdown' || dbValue == 'mcq') {

                    var option_div = $('#op_div_mcq').html();

                    var  btn_div = '<div class="row" id="op_btn1">' +
                        '<div class="col-md-4"></div>' +
                        '<div class="optionBtnImage" id="optionBtnImage">' +
                        '<div class="col-md-2 optionBtnImage d-flex" id="optionBtnImage">' +
                        '<button type="button" class="btn btn-success addnewOption mr-2" id="mydiv" data-myval="'+a+'">Add</button>' +
                        '<button type="button" class="btn btn-danger float-right removeButton" id="mydiv" data-myval="'+a+'">X</button>' +
                        '</div></div></div>';

                }else{
                    var option_div = '<div class="optionSection" id="optionSection">' +
                        '<div class="form-group formBox">' +
                        '<label class="col-form-label" for="inputSuccess"> Option 1<span style="color: red">*</span></label>' +
                        '<div class="formInput">' +
                        '<input type="text" value="" name="question_option_1" class="form-control" id="question_option_1" placeholder="Question Option 1" required>' +
                        '</div></div></div>';

                    var  btn_div = '<div class="row" id="op_btn1">' +
                        '<div class="col-md-4"></div>' +
                        '<div class="optionBtnImage" id="optionBtnImage">' +
                        '<div class="col-md-2 optionBtnImage d-flex" id="optionBtnImage">' +
                        '<button type="button" class="btn btn-success addnewOption mr-2" id="mydiv" data-myval="1">Add</button>' +
                        '<button type="button" class="btn btn-danger float-right removeButton" id="mydiv" data-myval="1">X</button>' +
                        '</div></div></div>';
                }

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
            }else if(value == 'emoji') {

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
        }else{

                if(value != 'rating' && value != 'dropdown' && value != 'slider') {
                    var ques_div = '<select class="custom-select" name="question_type" id="question_type" required>\n' +
                        '<option value="">Select</option>\n' +
                        '<option value="multi">Multi</option>\n' +
                        '<option value="single">Single</option>\n' +
                        '</select>';
                    $('#question_type_div').html(ques_div);
                }


                if(dbValue == 'rating' || dbValue == 'slider') {
                    var option_div = $('#op_div_rating').html();

                    var  btn_div = '<div class="row" id="op_btn1">' +
                        '<div class="col-md-4"></div>' +
                        '<div class="optionBtnImage" id="optionBtnImage">' +
                        '<div class="col-md-2 optionBtnImage d-flex" id="optionBtnImage">' +
                        '<button type="button" class="btn btn-success addnewOption mr-2" id="mydiv" data-myval="'+a+'">Add</button>' +
                        '<button type="button" class="btn btn-danger float-right removeButton" id="mydiv" data-myval="'+a+'">X</button>' +
                        '</div></div></div>';

                }else{
                    var option_div = '<div class="optionSection" id="optionSection">' +
                        '<div class="form-group formBox">' +
                        '<label class="col-form-label" for="inputSuccess"> Option 1<span style="color: red">*</span></label>' +
                        '<div class="formInput">' +
                        '<input type="text" value="" name="question_option_1" class="form-control" id="question_option_1" placeholder="Question Option 1" required>' +
                        '</div></div></div>';

                    var  btn_div = '<div class="row" id="op_btn1">' +
                        '<div class="col-md-4"></div>' +
                        '<div class="optionBtnImage" id="optionBtnImage">' +
                        '<div class="col-md-2 optionBtnImage d-flex" id="optionBtnImage">' +
                        '<button type="button" class="btn btn-success addnewOption mr-2" id="mydiv" data-myval="1">Add</button>' +
                        '<button type="button" class="btn btn-danger float-right removeButton" id="mydiv" data-myval="1">X</button>' +
                        '</div></div></div>';
                }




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

        function show_image(id){
            var file_id = '#question_option_image_'+id;
            var image_id = 'blah_'+id;
            var file = $(file_id+"[type=file]").get(0).files[0];
            if (file) {
                document.getElementById(image_id).src = URL.createObjectURL(file)
            }
        }

        // function show_image(id){
        //     var file_id = '#question_option_image_'+id;
        //     var image_id = 'blah_'+id;
        //     // document.getElementById(image_id).removeAttr('src');
        //     document.getElementById(image_id).removeAttribute('src');
        //     var file = $(file_id+"[type=file]").get(0).files[0];
        //     if (file) {
        //         document.getElementById(image_id).src = URL.createObjectURL(file)
        //     }
        // }


    </script>
    <script type="text/javascript">

        // var btn_value = $('#btn_date').val();
        // $('#mydiv').data('myval',btn_value);

        var div_value = $('#mydiv').data('myval');
        if(div_value==1){
            $(".removeButton").hide();
        }else {
            $(".removeButton").show();
        }

        $(document).on('click','.addnewOption',function(){
            var a = $('#mydiv').data('myval'); //getter
            a+=1;
            $('#mydiv').data('myval',a);
            $(".removeButton").show();

            // $(".optionSection").append('<div class="form-group row optionParents"><label for="option" class="col-md-2 control-label">Option</label><div class="col-md-3"><input type="hidden" name="option_id[]"  class="option_id"><input class="form-control" name="option[]" required placeholder="Option Value"></div><div class="col-md-3"> <input type="text" class="form-control" id="weight" name="weight[]" required="required" placeholder="Weight"></div><div class="col-md-1"><button class="btn btn-danger removeButton">X</button></div></div>');
            $(".optionSection").append('<div id="optionParents_'+a+'" class="form-group formBox"><label class="col-form-label" for="inputSuccess"> Option '+a+' </label>\n' +
                '                                                            <div class="formInput">\n' +
                '                                                                <input type="text" value="" name="question_option_'+a+'" class="form-control" id="campaign_title" placeholder="Question Option '+a+'">\n' +
                '                                                            </div>\n' +
                '                                                            </div>');
            if(a==11){
                $(".addnewOption").hide();
            }

        });

        $(document).on('click','.removeButton',function(){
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
            }).then(function (isConfirm) {
                if (isConfirm) {
                    var a = $('#mydiv').data('myval'); //getter
                    // $('#optionParents_'+a).remove();
                    var contentToRemove = document.querySelectorAll('#optionParents_'+a);
                    $(contentToRemove).remove();
                    a-=1;
                    $('#mydiv').data('myval',a);
                    if(a==1){
                        $(".removeButton").hide();
                    }
                    if(a<11){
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
        if(div_value==1){
            $(".removeImageButton").hide();
        }else {
            $(".removeImageButton").show();
        }

        $(document).on('click','.addImageOption',function(){
            var a = $('#mydiv').data('myval'); //getter
            a+=1;
            $('#mydiv').data('myval',a);
            $(".removeImageButton").show();
            /*$(".optionSectionImage").append('<div class="optionSectionImage_'+a+'" id="optionSectionImage_'+a+'">'+
                '<div class="form-group formBox">'+
                '<label class="col-form-label" for="inputSuccess"> Option '+a+'</label>'+
                '<div class="formInput">'+
                '<input type="text" value="" name="question_option_'+a+'" class="form-control" id="question_option_'+a+'" placeholder="Question Option '+a+'"></div></div>'+
                '<div class="form-group formBox">'+
                '<label class="col-form-label" for="inputSuccess"> Image </label>'+
                '<div class="formInput">'+
                '<input type="file" accept="image/!*" value="" name="question_option_'+a+'_image" class="form-control question_image_'+a+'"  onchange="show_image('+a+')" id="question_option_image_'+a+'" placeholder="Question Image">'+
                '</div>'+
                '<div class="formInput">'+
                '<div class="image">'+
                '<img src="'+'/assets/images/no_image.png'+'" height="80px" width="80px" id="blah_'+a+'" class="img-circle elevation-2" alt="Option Image" >'+
                '</div></div></div></div>');*/
            $(".optionSectionImage").append(`
                    <div class="optionSectionImage_${a}" id="optionSectionImage_${a}">
                        <div class="form-group formBox">
                        <label class="col-form-label" for="inputSuccess"> Option ${a}<span style="color: red">*</span></label>
                         <div class="formInput">
                            <input type="text" value="" name="question_option_${a}" class="form-control" id="question_option_${a}" placeholder="Question Option ${a}" required>
                         </div>
                    </div>
                    <div class="form-group formBox">
                        <label class="col-form-label" for="inputSuccess"> Campaign Image<span style="color: red">*</span> </label>
                        <div class="row">
                            <div class="formInput col-md-8">
                                <div class="input-fld-img-upload">
                                    <input type="file" accept="image/*" value="" name="question_option_${a}_image" class="form-control" onchange="show_image(${a})" id="question_option_image_${a}" placeholder="Question Option ${a}" required>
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
            if(a==11){
                $(".addImageOption").hide();
            }

        });

        $(document).on('click','.removeImageButton',function(){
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
            }).then(function (isConfirm) {
                if (isConfirm) {
                    var a = $('#mydiv').data('myval'); //getter
                    // $('#optionSectionImage_'+a).remove();
                    var contentToRemove = document.querySelectorAll('#optionSectionImage_'+a);
                    $(contentToRemove).remove();
                    a-=1;
                    $('#mydiv').data('myval',a);
                    if(a==1){
                        $(".removeImageButton").hide();
                    }
                    if(a<11){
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
        $('.publish_qus').click(function (event) {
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
            }).then(function (isConfirm) {
                if (isConfirm) {
                    $.ajax({
                        url: '/publish-question',
                        type: "GET",
                        success: function (data) {
                            console.log(data);
                            $("#myModal").modal();
                        }
                    });
                } else {
                    // swal("Cancelled", "", "error");
                }
            })
        });

        $(document).ready(function(){
            $("#myBtn").click(function(){
                $('#myModal').hide();
                $("#myModal2").modal();
            });
        });

    </script>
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
            $("#hintModal").modal();
        }
    </script>
@endsection
