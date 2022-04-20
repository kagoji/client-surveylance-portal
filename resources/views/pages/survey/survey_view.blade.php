@extends('layouts_login.master')
@section('css')
    <link rel="stylesheet" href="{{asset('plugins/daterangepicker/daterangepicker.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/custom-modal.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/custom.css')}}">
@endsection
<style>
    .modal-bk-hide{
        width: inherit !important;
        left: inherit !important;
        padding: 20px;
    }
</style>
@section('content')
    {{--<div class="content-wrapper">--}}
    <!-- Content Header (Page header) -->

    <!-- Main content -->
    {{--<section class="content">
        <div class="container-fluid col-md-8" style="margin-top: 150px">


            <!-- /.row -->
            <div class="row">
                <div class="col-md-12">
                    <p style="text-align: center; margin-top: 10px">Create a survey</p>
                    <p class="default-colour" style="text-align: center"><b>How would you like to get start?</b></p>

                </div>
            </div>

            <div class="row justify-content-center" style="margin: 2px">
                <div class="col-md-9 col-sm-12 d-flex justify-content-center">
                <div class="col-md-4">
                    <a href="#" data-toggle="modal" data-target="#modal-primary">
                        <div class="ourFeatureItem">
                            <div class="row">
                                <div class="col-md-12 center">
                                    <h5 class="default-black">Start from scratch</h5>
                                </div>
                                <div class="icon col-md-3">
                                    <img src="{{asset('/image/scratch.png')}}" class="img-responsive" alt="Image" width="55px" height="55px">
                                </div>
                                <div class="col-md-12">
                                    <p style="color: #555555; margin-top: 5px">Receive survey invitations and participate in open surveys based on
                                        your interest.</p>
                                </div>
                            </div>
                        </div>
                    </a>
                    <!-- /.card -->
                </div>
                <!-- ./col -->
                <div class="col-md-4">
                    <a href="#">
                        <div class="ourFeatureItem">
                            <div class="row">
                                <div class="col-md-12 center">
                                    <h5>Start from template</h5>
                                </div>
                                <div class="icon col-md-3">
                                    <img src="{{asset('/image/templates.png')}}" class="img-responsive" alt="Image" width="55px" height="55px">
                                </div>
                                <div class="col-md-12">
                                    <p style="color: #555555; margin-top: 5px">Receive survey invitations and participate in open surveys based on
                                        your interest.</p>
                                </div>
                            </div>
                        </div>
                    </a>
                    <!-- /.card -->
                </div>
                <!-- ./col -->
                <div class="col-md-4">
                    <a href="#">
                        <div class="ourFeatureItem">
                            <div class="row">
                                <div class="col-md-12 center">
                                    <h5>Build it for me</h5>
                                </div>
                                <div class="icon col-md-3">
                                    <img src="{{asset('/image/help.png')}}" class="img-responsive" alt="Image" width="55px" height="55px">
                                </div>
                                <div class="col-md-12">
                                    <p style="color: #555555; margin-top: 5px">Receive survey invitations and participate in open surveys based on
                                        your interest.</p>
                                </div>
                            </div>
                        </div>
                    </a>
                    <!-- /.card -->
                </div>
                <!-- ./col -->
                </div>
            </div>
            <!-- /.row -->


            <!-- /.row -->

            <!-- /.row -->
            <!-- END TYPOGRAPHY -->
        </div><!-- /.container-fluid -->

    </section>--}}


    <div class="signUpWrap createSurveyWrap">
        <div class="container">
            <div class="createSurveyTop">
                <h4 class="text-center">Create A Survey</h4>
                <h2 class="text-center">How would you like to get start?</h2>
            </div>
            <div class="row createSurveyRow">
                <div class="col-md-4 col-sm-4 col-xs-12 createSurveyCol">
                    <a href="#" data-toggle="modal" data-target="#modal-primary">
                    <div class="createSurveySingleItem">
                        <div class="itemInner">
                            <div class="itemIcon">
                                <img src="{{asset('assets/img/signup/icon_1.svg')}}" alt="icon">
                            </div>
                            <div class="itemInfo">
                                <h5 class="text-center">Start from scratch</h5>
                                <p class="text-center">Receive survey invitations and participate in open surveys based on
                                    your interest.</p>
                            </div>
                        </div>
                    </div>
                    </a>
                </div>
                <div class="col-md-4 col-sm-4 col-xs-12 createSurveyCol">
                    <div class="createSurveySingleItem">
                        <div class="itemInner">
                            <div class="itemIcon">
                                <img src="{{asset('assets/img/signup/icon_1.svg')}}" alt="icon">
                            </div>
                            <div class="itemInfo">
                                <h5 class="text-center">Create Your Survey</h5>
                                <p class="text-center">Build your survey from scratch or copy and paste a survey that you've already written.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-sm-4 col-xs-12 createSurveyCol">
                    <div class="createSurveySingleItem">
                        <div class="itemInner">
                            <div class="itemIcon">
                                <img src="{{asset('assets/img/signup/icon_1.svg')}}" alt="icon">
                            </div>
                            <div class="itemInfo">
                                <h5 class="text-center">Create Your Survey</h5>
                                <p class="text-center">Build your survey from scratch or copy and paste a survey that you've already written.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{--Modal--}}
    <div class="modal fade" id="modal-primary" style="overflow-y:scroll;">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title default-colour" style="text-align: center">CREATE SURVEY</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form name="newModalForm" id="newModalForm">
                    <div class="modal-body">
                        {!! csrf_field() !!}

                        <div class="form-group row">
                            <div class="col-md-6">
                                <label class="col-md-12 col-form-label" for="inputSuccess"> Campaign Title <span style="color: red">*</span></label>
                                <div class="col-sm-12">
                                    <input type="text" value="" name="campaign_title" class="form-control" id="campaign_title" placeholder="Campaign Title" required>
                                    <span id="campaign_title_status" style="color: red"></span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="col-md-12 col-form-label" for="inputSuccess"> Campaign Category <span style="color: red">*</span></label>
                                <div class="col-sm-12 camp">
                                    <select class="custom-select campaign_category form-control" name="campaign_category" id="campaign_category" required>
                                        <option value="">Select</option>
                                        @foreach($categorys as $category)
                                            <option value="{{$category->id}}">{{$category->category_name}}</option>
                                        @endforeach
                                    </select>
                                    <span id="campaign_category_status" style="color: red"></span>
                                </div>
                            </div>
                        </div>

                        <div class="form-group row">
                            <div class="col-md-6">
                                <label class="col-md-12">Start Date <span style="color: red">*</span></label>
                                <div class="col-sm-12">
                                    <input type="date" onkeydown="return false" value="" name="campaign_start_date" id="campaign_start_date" class="form-control datetimepicker-input" data-target="#reservationdate"/>
                                    <span id="campaign_start_date_status" style="color: red"></span>

                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="col-md-12">End Date <span style="color: red">*</span></label>
                                <div class="col-sm-12">
                                    <input type="date" onkeydown="return false" value="" disabled name="campaign_end_date" disabled id="campaign_end_date" class="form-control datetimepicker-input" data-target="#reservationdate"/>
                                    <span id="campaign_end_date_status" style="color: red"></span>
                                </div>
                            </div>
                        </div>

                        <div class="form-group row">
                            <div class="col-md-6">
                                <label class="col-md-12 col-form-label" for="inputSuccess"> Campaign Number Of Days <span style="color: red">*</span></label>
                                <div class="col-sm-12">
                                    <input type="number" min="1" step="0.00" value="" name="campaign_num_of_days" class="form-control " id="campaign_num_of_days" placeholder="Campaign Number Of Days" required>
                                    <span id="campaign_num_of_days_status" style="color: red"></span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="col-form-label col-md-12" for="inputSuccess"> Campaign Total Cost <span style="color: red">*</span></label>
                                <div class="col-sm-12">
                                    <input type="number" min="0" value="" name="campaign_total_cost" class="form-control " id="campaign_total_cost" placeholder="Campaign total cost in BDT" required>
                                    <span id="campaign_total_cost_status" style="color: red"></span>
                                </div>
                            </div>
                        </div>

                        <div class="form-group row">
                            <div class="col-md-6">
                                <label class="col-form-label col-md-12" for="inputSuccess"> Campaign For <span style="color: red">*</span></label>
                                <div class="col-sm-12">
                                    <select class="custom-select campaign_for form-control" name="campaign_for" id="campaign_for">
                                        <option value="">Select</option>
                                        <option value="1">Both</option>
                                        <option value="2">Surveyor</option>
                                        <option value="3">Individual</option>
                                    </select>
                                    <span id="campaign_for_status" style="color: red"></span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="col-md-12 col-form-label" for="inputSuccess"> Targer User Type <span style="color: red">*</span></label>
                                <div class="col-sm-12">
                                    <select class="custom-select target_user_type form-control" name="target_user_type" id="target_user_type">
                                        <option value="">Select</option>
                                        <option value="1">All</option>
                                        <option value="2">MSISDN</option>
                                        <option value="3">Verified MSISDN</option>
                                    </select>
                                    <span id="target_user_type_status" style="color: red"></span>
                                </div>
                            </div>
                        </div>

                        <div class="form-group row">
                            <div class="col-md-6">
                                <label class="col-md-12 col-form-label" for="inputSuccess"> Campaign Target User <span style="color: red">*</span></label>
                                <div class="col-sm-12">
                                    <input type="number" min="1" step="0.00" value="" name="campaign_target_user" class="form-control " id="campaign_target_user" placeholder="Campaign Target User" required>
                                    <span id="campaign_target_user_status" style="color: red"></span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="col-form-label col-md-12" for="inputSuccess"> Campaign Physical Price </label>
                                <div class="col-sm-12">
                                    <input type="text" value="" name="campaign_physical_prize" class="form-control " id="campaign_physical_prize" placeholder="Cap/Mug/T-Shirt etc...." required>
                                </div>
                            </div>
                        </div>

                        <div class="form-group row">
                            <div class="col-md-6">
                                <label class=" col-md-12 col-form-label" for="inputSuccess"> Campaign Zone Detail </label>
                                <div class="col-sm-12">
                                    <input type="text" value="" name="campaign_zone" class="form-control " id="campaign_zone" placeholder="Campaign Zone Detail" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class=" col-md-12 col-form-label" for="inputSuccess"> Campaign Number Of Zone </label>
                                <div class="col-sm-12">
                                    <input type="number" min="0" value="" name="campaign_total_num_of_zone" class="form-control " id="campaign_total_num_of_zone" placeholder="Campaign Number Of Zone" required>
                                    <span id="campaign_total_num_of_zone_status" style="color: red"></span>
                                </div>
                            </div>
                        </div>

                        <div class="modal-footer justify-content-end">
                            <button type="button" id="survey_info" class="btn custom-btn float-right">Next</button>
                        </div>
                    </div>
                </form>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>
    <!-- /.content -->
    {{--</div>--}}

    {{-- modal for data submit--}}

    <div class="modal fade" id="modalDescription">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title default-colour" style="text-align: center">CREATE SURVEY</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="campaign_data" action="campaign-store" method="post" enctype="multipart/form-data">
                    <div class="modal-body">
                        {!! csrf_field() !!}

                        <input type="hidden" value="" name="campaign_title"  id="campaign_title2">
                        <input type="hidden" value="" name="campaign_category"  id="campaign_category2">
                        <input type="hidden" value="" name="campaign_start_date"  id="campaign_start_date2">
                        <input type="hidden" value="" name="campaign_end_date"  id="campaign_end_date2" >
                        <input type="hidden" value="" name="campaign_num_of_days"  id="campaign_num_of_days2" >
                        <input type="hidden" value="" name="campaign_total_cost"  id="campaign_total_cost2" >
                        <input type="hidden" value="" name="campaign_for"  id="campaign_for2" >
                        <input type="hidden" value="" name="target_user_type"  id="target_user_type2" >
                        <input type="hidden" value="" name="campaign_target_user"  id="campaign_target_user2" >
                        <input type="hidden" value="" name="campaign_physical_prize"  id="campaign_physical_prize2" >
                        <input type="hidden" value="" name="campaign_zone"  id="campaign_zone2" >
                        <input type="hidden" value="" name="campaign_total_num_of_zone"  id="campaign_total_num_of_zone2">

                        <div class="form-group row">
                            <label class="col-sm-4 col-form-label" for="inputSuccess"> Description </label>
                            <div class="col-sm-8">
                                <textarea class="form-control" name="campaign_description" id="campaign_description" placeholder="Campaign Description"></textarea>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-sm-4 col-form-label" for="inputSuccess"> Campaign Image <span style="color: red">*</span></label>
                            <div class="col-sm-4">
                                <input type="file" name="campaign_image" class="form-control" id="campaign_image" accept="image/png, image/gif, image/jpeg" placeholder="Campaign Title" required>
                            </div>
                            <div class="col-sm-4">
                                <div class="image" >
                                    <img src="{{asset('/assets/images/no_image.png')}}" height="80px" width="80px" id="blah" class="img-circle elevation-2" alt="User Image" >

                                </div>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-form-label col-sm-4" for="inputSuccess"> </label>
                            <div class="col-sm-8">
                                <div class="col-sm-4">
                                    <!-- checkbox -->
                                    <div class="form-group">
                                        <div class="form-check">
                                            <input name="is_conditional_question" class="form-check-input" value="1" type="checkbox">
                                            <label class="form-check-label">Conditional?</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" name="is_paid_campaign" value="1" type="checkbox">
                                            <label class="form-check-label">Paid Campaign?</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" name="is_hidden_campaign" value="1" type="checkbox">
                                            <label class="form-check-label">Hidden Campaign?</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" name="campaign_is_in_general" value="1" type="checkbox">
                                            <label class="form-check-label">in general</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox">
                                            <label class="form-check-label">anonymous?</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" name="is_kiosk" value="1" type="checkbox">
                                            <label class="form-check-label">For Kiosk?</label>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>


                    </div>
                    <div class="modal-footer justify-content-between">
                        <button type="button" id="survey_info_back" class="btn custom-btn" data-dismiss="modal">Back</button>
                        <button type="submit" class="btn custom-btn">Create</button>
                    </div>
                </form>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>

    {{--Success Modal--}}



    <div class="modal fade modal-bk-hide" id="modalSuccess" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
        <div class="modal-dialog modal-log" role="document">
            <div class="modal-content" style="padding: 4px 17px 6px 16px;">
                <div class="modal-header modal-head">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                </div>
                <div class="modal-body modal-mainbody">
                    <div class="awesome-button-section">
                        <div class="awesome-button">
                            <span class="fa fa-check checked-icon"></span>
                            <h2 class="awesome-heaading">Awesome</h2>
                            <p class="booking-text default-colour">Campaign Created Successfully</p>

                            <button type="submit" id="survey_continue" class="ok-button custom-btn">OK</button>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade modal-bk-hide" id="modalComplete" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
        <div class="modal-dialog modal-log" role="document">
            <div class="modal-content">
                <div class="modal-header modal-head">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                </div>
                <div class="modal-body modal-mainbody">
                    <div class="awesome-button-section">
                        <div class="awesome-button">
                            <span class="fa fa-check checked-icon"></span>
                            {{--<h2 class="awesome-heaading">Awesome</h2>--}}
                            <p class="booking-text default-colour">Please Go To My Campaign List<br> And Publish The Campaign</p>

                            <a href="/campaign" style="padding: 0px 10px 0px 10px"><button type="submit" class="ok-button custom-btn">Continue</button></a>

                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>


@endsection

@section('js')
    <script src="http://ajax.aspnetcdn.com/ajax/jquery.validate/1.11.1/jquery.validate.min.js"></script>
    <script src="{{asset('plugins/daterangepicker/daterangepicker.js')}}"></script>
    <script src="{{asset('plugins/select2/js/select2.full.min.js')}}"></script>
    <script src="{{asset('plugins/bootstrap4-duallistbox/jquery.bootstrap-duallistbox.min.js')}}"></script>
    <script src="{{asset('plugins/inputmask/jquery.inputmask.min.js')}}"></script>
    <script src="{{asset('plugins/bootstrap-colorpicker/js/bootstrap-colorpicker.min.js')}}"></script>
    <script src="{{asset('plugins/bootstrap-switch/js/bootstrap-switch.min.js')}}"></script>
    <script src="{{asset('plugins/bs-stepper/js/bs-stepper.min.js')}}"></script>
    <script src="{{asset('plugins/dropzone/min/dropzone.min.js')}}"></script>
    <script src="{{asset('dist/js/adminlte.min.js')}}"></script>
    <script src="{{asset('dist/js/demo.js')}}"></script>




    <script type="text/javascript">

        $(document).ready(function(){

            campaign_image.onchange = evt => {
                const [file] = campaign_image.files
                if (file) {
                    blah.src = URL.createObjectURL(file)
                }
            };

            $(function(){
                var dtToday = new Date();

                var month = dtToday.getMonth() + 1;
                var day = dtToday.getDate();
                var year = dtToday.getFullYear();
                if(month < 10)
                    month = '0' + month.toString();
                if(day < 10)
                    day = '0' + day.toString();

                var maxDate = year + '-' + month + '-' + day;
                $('#campaign_start_date').attr('min', maxDate);
            });

            $("#campaign_start_date").change(function(){
                var campaign_start_date = $("#campaign_start_date").val();
                $("#campaign_end_date").prop('disabled', false);
                $("#campaign_end_date").attr("min", campaign_start_date);
            });



            /*window.campaign_title = $("#campaign_title").val();
        var campaign_category = $("#campaign_category").val();
        var campaign_start_date = $("#campaign_start_date").val();
        var campaign_end_date = $("#campaign_end_date").val();
        var campaign_num_of_days = $("#campaign_num_of_days").val();
        var campaign_total_cost = $("#campaign_total_cost").val();
        var campaign_for = $("#campaign_for").val();
        var target_user_type = $("#target_user_type").val();
        var campaign_target_user = $("#campaign_target_user").val();
            window.campaign_physical_prize = $("#campaign_physical_prize").val();
        var campaign_zone = $("#campaign_zone").val();
        var campaign_total_num_of_zone = $("#campaign_total_num_of_zone").val();*/

            $('button#survey_info').on('click', function () {


                /*$("#newModalForm").validate({
                    rules: {
                        campaign_title: {
                            // minlength: 6,
                            required: true
                        },
                        campaign_start_date: {
                            required: true
                            // email: true
                        },
                    },


                    highlight: function(element) {
                        console.log(element);
                        $(element).closest(element).removeClass('success').addClass('error');
                    },
                    success: function(element) {
                        element
                            .text('OK!').addClass('valid')
                            .closest(element).removeClass('error').addClass('success');
                    }

                });*/


                var campaign_title = $("#campaign_title").val();
                var campaign_category = $('#campaign_category :selected').val();
                var campaign_start_date = $("#campaign_start_date").val();
                var campaign_end_date = $("#campaign_end_date").val();
                var campaign_num_of_days = $("#campaign_num_of_days").val();
                var campaign_total_cost = $("#campaign_total_cost").val();
                var campaign_for = $('#campaign_for :selected').val();
                var target_user_type = $('#target_user_type :selected').val();
                var campaign_target_user = $("#campaign_target_user").val();
                var campaign_physical_prize = $("#campaign_physical_prize").val();
                var campaign_zone = $("#campaign_zone").val();
                var campaign_total_num_of_zone = $("#campaign_total_num_of_zone").val();

                // removeAttr( 'style' );
                $("#campaign_title").css({"border": "1px solid #ced4da"});
                $("#campaign_title_status").text('');
                $(".campaign_category").css({"border": "1px solid #ced4da"});
                $("#campaign_category_status").text('');
                $("#campaign_start_date").css({"border": "1px solid #ced4da"});
                $("#campaign_start_date_status").text('');
                $("#campaign_end_date").css({"border": "1px solid #ced4da"});
                $("#campaign_end_date_status").text('');
                $(".campaign_for").css({"border": "1px solid #ced4da"});
                $("#campaign_for_status").text('');
                $(".target_user_type").css({"border": "1px solid #ced4da"});
                $("#target_user_type_status").text('');
                $("#campaign_num_of_days").css({"border": "1px solid #ced4da"});
                $("#campaign_num_of_days_status").text('');
                $("#campaign_target_user").css({"border": "1px solid #ced4da"});
                $("#campaign_target_user_status").text('');
                $("#campaign_total_cost").css({"border": "1px solid #ced4da"});
                $("#campaign_total_cost_status").text('');




                if (campaign_title === "") {
                    $("#campaign_title").css({"border": "2px solid red"});
                    $("#campaign_title_status").text('This Field Is Required');
                }else if (campaign_category === ""){
                    $(".campaign_category").css({"border": "2px solid red"});
                    $("#campaign_category_status").text('This Field Is Required');
                }else if (campaign_start_date === ""){
                    $("#campaign_start_date").css({"border": "2px solid red"});
                    $("#campaign_start_date_status").text('This Field Is Required');
                }else if (campaign_end_date === ""){
                    $("#campaign_end_date").css({"border": "2px solid red"});
                    $("#campaign_end_date_status").text('This Field Is Required');
                }else if (campaign_num_of_days === ""){
                    $("#campaign_num_of_days").css({"border": "2px solid red"});
                    $("#campaign_num_of_days_status").text('This Field Is Required');
                }else if (campaign_for === ""){
                    $(".campaign_for").css({"border": "2px solid red"});
                    $("#campaign_for_status").text('This Field Is Required');
                }else if (target_user_type === ""){
                    $(".target_user_type").css({"border": "2px solid red"});
                    $("#target_user_type_status").text('This Field Is Required');
                }else if (campaign_target_user === ""){
                    $("#campaign_target_user").css({"border": "2px solid red"});
                    $("#campaign_target_user_status").text('This Field Is Required');
                }else if (campaign_total_cost === ""){
                    $("#campaign_total_cost").css({"border": "2px solid red"});
                    $("#campaign_total_cost_status").text('This Field Is Required');
                }else{
                    $('#modal-primary').modal('hide');
                }


                $("#campaign_title2").val(campaign_title);
                $("#campaign_category2").val(campaign_category);
                $("#campaign_start_date2").val(campaign_start_date);
                $("#campaign_end_date2").val(campaign_end_date);
                $("#campaign_num_of_days2").val(campaign_num_of_days);
                $("#campaign_total_cost2").val(campaign_total_cost);
                $("#campaign_for2").val(campaign_for);
                $("#target_user_type2").val(target_user_type);
                $("#campaign_target_user2").val(campaign_target_user);
                $("#campaign_physical_prize2").val(campaign_physical_prize);
                $("#campaign_zone2").val(campaign_zone);
                $("#campaign_total_num_of_zone2").val(campaign_total_num_of_zone);

                if (campaign_title !== "" && campaign_start_date !== "" && campaign_end_date !== "" && campaign_category !== "" && campaign_num_of_days !== "" && campaign_for !== "" && target_user_type !== "" && campaign_target_user !== "" && campaign_total_cost !== "") {
                    $('#modalDescription').modal('show');
                }
            });

            $('button#survey_info_back').on('click', function () {
                $('#modalDescription').modal('hide');
                $('#modal-primary').modal('show');
            });


            $('button#survey_continue').on('click', function () {
                $('#modalSuccess').modal('hide');
                $('#modalComplete').modal('show');
                $("#modalComplete").css({"display":"block"});
                // $("#modalComplete").css({"display":"block"});
            });

            $("#campaign_data").submit(function(e) {
                e.preventDefault(); // avoid to execute the actual submit of the form.
                var form = $(this);
                var actionUrl = form.attr('action');
                var formData = new FormData(this);

                $.ajax({
                    type: "POST",
                    url: actionUrl,
                    data: formData, // serializes the form's elements.
                    success: function(data)
                    {
                        console.log(data); // show response from the php script.
                        $('#modalDescription').modal('hide');
                        $('#modalSuccess').modal('show');
                    },
                    cache: false,
                    contentType: false,
                    processData: false
                });

            });



        });



        $('.datepicker').datepicker({
            format: 'mm/dd/yyyy',
            startDate: '-3d'
        });

        $('#sandbox-container .input-daterange').datepicker({
        });

        // $('#reservationdate').datepicker({
        //     format: 'L'
        // });
    </script>

@endsection


