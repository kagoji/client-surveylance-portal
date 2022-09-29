@extends('layouts.master')

@section('css')
<link rel="stylesheet" href="{{asset('assets/css/custom-modal.css')}}">
@endsection

@section('content')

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
                        <div class="row">
                            <div class="col-md-12">
                                {{--<div class="card-body">--}}
                                <div class="cardw">
                                    <form id="campaign_data" action="{{ url('/question') }}" method="post" enctype="multipart/form-data">
                                        <div class="row">
                                            <div class="col-md-6" style="padding: 10px">
                                                <div class="cardw" style="padding: 10px">
                                                    {!! csrf_field() !!}

                                                    <div class="form-group formBox">
                                                        <label class="col-form-label" for="inputSuccess"> Campaign Name</label>
                                                        <div class="formInput">
                                                            <h4>{{$campaign_detail->campaign_name}}</h4>
                                                        </div>
                                                    </div>

                                                    <input type="hidden" value="{{$campaign_detail->campaign_name}}" name="question_campaign_name" class="form-control " id="campaign_total_cost" placeholder="Campaign Total Cost">
                                                    <input type="hidden" value="{{$campaign_detail->id}}" name="question_campaign_id" class="form-control " id="campaign_total_cost" placeholder="Campaign Total Cost">
                                                    <!-- input states -->


                                                    <div class="form-group formBox">
                                                        <label class="col-form-label" for="inputSuccess"> Question Position</label>
                                                        <div class="formInput">
                                                            <input type="number" readonly value="{{$new_possition}}" name="question_position" class="form-control " id="campaign_total_cost" placeholder="Question Position">
                                                        </div>
                                                    </div>


                                                    <div class="form-group formBox">
                                                        <label class="col-form-label" for="inputSuccess"> Question Point</label>
                                                        <div class="formInput">
                                                            <input type="number" value="0" readonly name="question_points" class="form-control " id="question_points" placeholder="Question Point" required>
                                                        </div>
                                                    </div>


                                                    <div class="form-group formBox">
                                                        <label class="col-form-label" for="inputSuccess"> Question Image</label>
                                                        <div class="formInput">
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


                                                    <div class="form-group formBox">
                                                        <label class="col-form-label" for="inputSuccess"> Treat this question as: </label>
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
                                                        <label class="col-form-label" for="inputSuccess"> Question Title </label>
                                                        <div class="formInput">
                                                            <input type="text" value="" name="question_title" class="form-control" id="campaign_title" placeholder="Question Title" required>
                                                        </div>
                                                    </div>




                                                    <!-- input states -->
                                                    <div class="form-group formBox">
                                                        <label class="col-form-label" for="inputSuccess"> Answer Type </label>
                                                        <div class="formInput">
                                                            <select class="custom-select" name="answer_type" id="answer_type" required>
                                                                <option value="">Select</option>
                                                                <option value="mcq">MCQ</option>
                                                                <option value="rating">Rating</option>
                                                                <option value="matrix">Matrix</option>
                                                                <option value="dropdown">Dropdown</option>
                                                                <option value="image">Image</option>
                                                                <option value="flash_image">Flash Image</option>
                                                                <option value="slider">Slider</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="form-group formBox">
                                                        <label class="col-form-label" for="inputSuccess"> Question Type </label>
                                                        <div class="formInput" id="question_type_div">
                                                            <select readonly class="custom-select" name="question_type" id="question_type" required>
                                                                <option value="">Select</option>
                                                                <option value="multi">Multi</option>
                                                                <option value="single">Single</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div id="op_div">
                                                        <div class="optionSection" id="optionSection">
                                                            <div class="form-group formBox">
                                                                <label class="col-form-label" for="inputSuccess"> Option 1<span style="color: red">*</span></label>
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
                                                    <button type="submit" id="survey_info" class="btn custom-btn float-right">Save & Next</button>
                                                </div>
                                            </div>
                                        </div>

                                    </form>
                                </div>
                                @if($last_question!=null)
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="card">
                                                <a href="/campaign-question-list/campaign/{{$campaign_id}}">
                                                    <button style="background-color: royalblue" class="btn custom-btn">Save & Complete</button>
                                                </a>
                                            </div>

                                        </div>
                                        <div class="col-md-6">
                                            <div class="card">
                                                <button style="background-color: royalblue" class="btn custom-btn publish_qus">Save & Publish</button>
                                            </div>

                                        </div>
                                    </div>
                                @endif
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

                        <a href="/campaign"><button type="button" class="ok-button">Continue</button></a>

                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

@endsection
@section('js')
@parent
<script>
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
                        <label class="col-form-label" for="inputSuccess"> Option 1<span style="color: red">*</span></label>
                         <div class="formInput">
                            <input type="text" value="" name="question_option_1" class="form-control" id="question_option_1" placeholder="Question Option 1" required>
                         </div>
                    </div>
                    <div class="form-group formBox">
                        <label class="col-form-label" for="inputSuccess"> Campaign Image<span style="color: red">*</span> </label>
                        <div class="row">
                            <div class="formInput col-md-8">
                                <div class="campaign_image_Wrap">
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
              </div>




`;


            // var image_opt_div = '<div class="optionSectionImage" id="optionSectionImage">' +
            //     '<div class="form-group row">' +
            //     '<label class="col-sm-4 col-form-label" for="inputSuccess"> Option 1<span style="color: red">*</span></label>' +
            //     '<div class="col-sm-4">' +
            //     '<input type="text" value="" name="question_option_1" class="form-control" id="question_option_1" placeholder="Question Option 1" required></div></div>' +
            //
            //
            //     '<div class="form-group row">' +
            //     '<label class="col-sm-4 col-form-label" for="inputSuccess"> Image<span style="color: red">*</span></label>' +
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
                <label class="col-form-label" for="inputSuccess"> Option 1<span style="color: red">*</span></label>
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
            <label class="col-form-label" for="inputSuccess"> Option ${a}<span style="color: red">*</span></label>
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
        //     '<label class="col-sm-4 col-form-label" for="inputSuccess"> Option ' + a + '</label>' +
        //     '<div class="col-sm-4">' +
        //     '<input type="text" value="" name="question_option_' + a + '" class="form-control" id="question_option_' + a + '" placeholder="Question Option ' + a + '"></div></div>' +
        //     '<div class="form-group row">' +
        //     '<label class="col-sm-4 col-form-label" for="inputSuccess"> Image</label>' +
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
                        <label class="col-form-label" for="inputSuccess"> Option ${a}<span style="color: red">*</span></label>
                         <div class="formInput">
                            <input type="text" value="" name="question_option_${a}" class="form-control" id="question_option_${a}" placeholder="Question Option ${a}" required>
                         </div>
                    </div>
                    <div class="form-group formBox">
                        <label class="col-form-label" for="inputSuccess"> Campaign Image<span style="color: red">*</span> </label>
                        <div class="row">
                            <div class="formInput col-md-8">
                                <div class="campaign_image_Wrap">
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
@endsection