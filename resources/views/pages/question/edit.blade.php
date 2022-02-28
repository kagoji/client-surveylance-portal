@extends('layouts.master')

@section('css')
    <link rel="stylesheet" href="{{asset('assets/css/custom-modal.css')}}">
@endsection

@section('content')

    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <div class="container-fluid">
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
            </div><!-- /.container-fluid -->
        </section>

    <?php
    $last_question = Session::get('last_question')== null?0:Session::get('last_question');
    $question_array = Session::get('question_array')== null?0:Session::get('question_array');
    $position =  $question_array!=null?array_search($question_detail->id, $question_array):0;
    ?>

    <!-- Main content -->
        <section class="content">
            <div class="container-fluid">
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
                                        <form id="campaign_data" action="{{ url('/question/'.$question_detail->id) }}" method="post" enctype="multipart/form-data">
                                            <div class="row">
                                                <div class="col-md-6" style="padding: 10px">
                                                    <div class="card" style="padding: 10px">
                                                        {!! csrf_field() !!}
                                                        {{ method_field('PUT') }}
                                                        <div class="form-group row">
                                                            <label class="col-sm-4 col-form-label" for="inputSuccess"> Campaign Name </label>
                                                            <div class="col-sm-8">
                                                                <h3>{{$question_detail->question_campaign_name}}</h3>
                                                            </div>
                                                        </div>
                                                        <input type="hidden" value="{{$question_detail->question_campaign_name}}" name="question_campaign_name" class="form-control " id="campaign_total_cost" placeholder="Campaign Total Cost">
                                                        <input type="hidden" value="{{$question_detail->question_campaign_id}}" name="question_campaign_id" class="form-control " id="campaign_total_cost" placeholder="Campaign Total Cost">
                                                        <!-- input states -->


                                                        <div class="form-group row">
                                                            <label class="col-form-label col-sm-4" for="inputSuccess"> Question Position </label>
                                                            <div class="col-sm-8">
                                                                <input type="number" readonly value="{{$question_detail->question_position}}" name="question_position" class="form-control " id="campaign_total_cost" placeholder="Question Position">

                                                            </div>
                                                        </div>
                                                        <div class="form-group row">
                                                            <label class="col-form-label col-sm-4" for="inputSuccess"> Question Point<span style="color: red">*</span> </label>
                                                            <div class="col-sm-8">
                                                                <input type="number" value="{{$question_detail->question_points}}" name="question_points" class="form-control " id="question_points" placeholder="Question Point" required>
                                                            </div>
                                                        </div>

                                                        <div class="form-group row">
                                                            <label class="col-form-label col-sm-4" for="inputSuccess"> Question Image </label>
                                                            <div class="col-sm-8">
                                                                <input type="file" name="question_image" class="form-control " id="question_image" accept="image/png, image/gif, image/jpeg">
                                                            </div>
                                                        </div>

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

                                                        <div class="form-group row">
                                                            <label class="col-sm-4 col-form-label" for="inputSuccess"> Treat this question as: </label>
                                                            <div class="col-sm-4">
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
                                                    <div class="card" style="padding: 10px">
                                                        <div class="form-group row">
                                                            <label class="col-sm-4 col-form-label" for="inputSuccess"> Question Title<span style="color: red">*</span> </label>
                                                            <div class="col-sm-8">
                                                                <input type="text" value="{{$question_detail->question_title}}" name="question_title" class="form-control" id="campaign_title" placeholder="Question Title" required>
                                                            </div>
                                                        </div>




                                                        <!-- input states -->

                                                        <div class="form-group row">
                                                            <label class="col-sm-4 col-form-label" for="inputSuccess"> Answer Type<span style="color: red">*</span> </label>
                                                            <div class="col-sm-8">
                                                                <select class="custom-select" name="answer_type" id="answer_type" required>
                                                                    <option value="">Select</option>
                                                                    <option value="mcq" {{ $question_detail->answer_type == 'mcq' ? 'selected' : '' }}>MCQ</option>
                                                                    <option value="rating" {{ $question_detail->answer_type == 'rating' ? 'selected' : '' }}>Rating</option>
                                                                    <option value="matrix" {{ $question_detail->answer_type == 'matrix' ? 'selected' : '' }}>Matrix</option>
                                                                    <option value="dropdown" {{ $question_detail->answer_type == 'dropdown' ? 'selected' : '' }}>Dropdown</option>
                                                                    <option value="image" {{ $question_detail->answer_type == 'image' ? 'selected' : '' }}>Image</option>
                                                                    <option value="flash_image" {{ $question_detail->answer_type == 'flash_image' ? 'selected' : '' }}>Flash Image</option>
                                                                    <option value="slider" {{ $question_detail->answer_type == 'slider' ? 'selected' : '' }}>Slider</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="form-group row">
                                                            <label class="col-form-label col-sm-4" for="inputSuccess"> Question Type<span style="color: red">*</span> </label>
                                                            <div class="col-sm-8">
                                                                <select class="custom-select" name="question_type" id="question_type" required>
                                                                    <option value="">Select</option>
                                                                    <option value="multi" {{ $question_detail->question_type == 'multi' ? 'selected' : '' }}>Multi</option>
                                                                    <option value="single" {{ $question_detail->question_type == 'single' ? 'selected' : '' }}>Single</option>
                                                                </select>
                                                            </div>
                                                        </div>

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



                                                        <div class="optionSection">

                                                            <div class="form-group row">
                                                                <label class="col-sm-4 col-form-label" for="inputSuccess"> Option 1<span style="color: red">*</span></label>
                                                                <div class="col-sm-5">
                                                                    <input type="text" value="{{$question_detail->question_option_1}}" name="question_option_1" class="form-control" id="question_option_1" placeholder="Question Option 1" required>
                                                                </div>

                                                            </div>
                                                            @if($question_detail->question_option_2!=null)

                                                                <div id="optionParents_2" class="form-group row">
                                                                    <label class="col-sm-4 col-form-label" for="inputSuccess"> Option 2 </label>
                                                                    <div class="col-sm-5">
                                                                        <input type="text" value="{{$question_detail->question_option_2}}" name="question_option_2" class="form-control" id="campaign_title" placeholder="Question Option 2">
                                                                    </div>
                                                                </div>
                                                            @endif
                                                            @if($question_detail->question_option_3!=null)

                                                                <div id="optionParents_3" class="form-group row">
                                                                    <label class="col-sm-4 col-form-label" for="inputSuccess"> Option 3 </label>
                                                                    <div class="col-sm-5">
                                                                        <input type="text" value="{{$question_detail->question_option_3}}" name="question_option_3" class="form-control" id="campaign_title" placeholder="Question Option 3">
                                                                    </div>
                                                                </div>
                                                            @endif
                                                            @if($question_detail->question_option_4!=null)

                                                                <div id="optionParents_4" class="form-group row">
                                                                    <label class="col-sm-4 col-form-label" for="inputSuccess"> Option 4 </label>
                                                                    <div class="col-sm-5">
                                                                        <input type="text" value="{{$question_detail->question_option_4}}" name="question_option_4" class="form-control" id="campaign_title" placeholder="Question Option 4">
                                                                    </div>
                                                                </div>
                                                            @endif
                                                            @if($question_detail->question_option_5!=null)

                                                                <div id="optionParents_5" class="form-group row">
                                                                    <label class="col-sm-4 col-form-label" for="inputSuccess"> Option 5 </label>
                                                                    <div class="col-sm-5">
                                                                        <input type="text" value="{{$question_detail->question_option_5}}" name="question_option_5" class="form-control" id="campaign_title" placeholder="Question Option 5">
                                                                    </div>
                                                                </div>
                                                            @endif
                                                            @if($question_detail->question_option_6!=null)

                                                                <div id="optionParents_6" class="form-group row">
                                                                    <label class="col-sm-4 col-form-label" for="inputSuccess"> Option 6 </label>
                                                                    <div class="col-sm-5">
                                                                        <input type="text" value="{{$question_detail->question_option_6}}" name="question_option_6" class="form-control" id="campaign_title" placeholder="Question Option 6">
                                                                    </div>
                                                                </div>
                                                            @endif
                                                            @if($question_detail->question_option_7!=null)

                                                                <div id="optionParents_7" class="form-group row">
                                                                    <label class="col-sm-4 col-form-label" for="inputSuccess"> Option 7 </label>
                                                                    <div class="col-sm-5">
                                                                        <input type="text" value="{{$question_detail->question_option_7}}" name="question_option_7" class="form-control" id="campaign_title" placeholder="Question Option 7">
                                                                    </div>
                                                                </div>
                                                            @endif
                                                            @if($question_detail->question_option_8!=null)

                                                                <div id="optionParents_8" class="form-group row">
                                                                    <label class="col-sm-4 col-form-label" for="inputSuccess"> Option 8 </label>
                                                                    <div class="col-sm-5">
                                                                        <input type="text" value="{{$question_detail->question_option_8}}" name="question_option_8" class="form-control" id="campaign_title" placeholder="Question Option 8">
                                                                    </div>
                                                                </div>
                                                            @endif
                                                            @if($question_detail->question_option_9!=null)

                                                                <div id="optionParents_9" class="form-group row">
                                                                    <label class="col-sm-4 col-form-label" for="inputSuccess"> Option 9 </label>
                                                                    <div class="col-sm-5">
                                                                        <input type="text" value="{{$question_detail->question_option_9}}" name="question_option_9" class="form-control" id="campaign_title" placeholder="Question Option 9">
                                                                    </div>
                                                                </div>
                                                            @endif
                                                            @if($question_detail->question_option_10!=null)

                                                                <div id="optionParents_10" class="form-group row">
                                                                    <label class="col-sm-4 col-form-label" for="inputSuccess"> Option 10 </label>
                                                                    <div class="col-sm-5">
                                                                        <input type="text" value="{{$question_detail->question_option_10}}" name="question_option_10" class="form-control" id="campaign_title" placeholder="Question Option 10">
                                                                    </div>
                                                                </div>
                                                            @endif
                                                            @if($question_detail->question_option_11!=null)

                                                                <div id="optionParents_11" class="form-group row">
                                                                    <label class="col-sm-4 col-form-label" for="inputSuccess"> Option 11 </label>
                                                                    <div class="col-sm-5">
                                                                        <input type="text" value="{{$question_detail->question_option_11}}" name="question_option_11" class="form-control" id="campaign_title" placeholder="Question Option 11">
                                                                    </div>
                                                                </div>
                                                            @endif


                                                        </div>
                                                        <div class="row ">
                                                            <div class="col-sm-4"></div>
                                                            <div class="col-md-2">
                                                                <button type="button" class="btn btn-success addnewOption" id="mydiv" data-myval="{{$btn_value}}">Add</button>
                                                            </div>
                                                            <div class="col-md-1">
                                                                <button type="button" class="btn btn-danger float-right removeButton" id="mydiv" data-myval="{{$btn_value}}">X</button>
                                                            </div>
                                                        </div>

                                                    </div>
                                                </div>
                                                <div class="col-md-12" style="display: flex;justify-content: space-between;">
                                                    @if($last_question!=null)
                                                        <div class="btn pull-left">
                                                            <a href="/question/{{$last_question[0]}}/edit"><button type="button" id="survey_info" class="btn btn-primary float-right">Back</button></a>
                                                        </div>
                                                    @endif
                                                    <div class="btn text-right">
                                                        <button type="submit" id="survey_info" class="btn custom-btn float-right">Update & Next</button>
                                                    </div>
                                                </div>
                                            </div>

                                        </form>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="card">
                                            <button class="btn custom-btn publish_qus">PUBLISH QUESTIONNAIRE</button>
                                        </div>

                                    </div>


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
                            <p class="booking-text">Your Question Has been Publish Successfully</p>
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
                            <p class="booking-text">Please Go to My Campaign List<br> And publish the campaigny</p>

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
                    <a href="/campaign"><button type="button">Continue</button></a>
                </div>
            </div>

        </div>
    </div>


@endsection
@section('js')
    @parent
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
            $(".optionSection").append('<div id="optionParents_'+a+'" class="form-group row"><label class="col-sm-4 col-form-label" for="inputSuccess"> Option '+a+' </label>\n' +
                '                                                            <div class="col-sm-5">\n' +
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
                    $('#optionParents_'+a).remove();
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
@endsection
