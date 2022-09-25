@extends('layouts_login.master')
@section('css')
<link rel="stylesheet" href="{{asset('plugins/daterangepicker/daterangepicker.css')}}">
<link rel="stylesheet" href="{{asset('assets/css/custom-modal.css')}}">
<link rel="stylesheet" href="{{asset('assets/css/custom.css')}}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-multiselect/0.9.13/css/bootstrap-multiselect.css" />
@endsection
<style>
    .modal-bk-hide {
        width: inherit !important;
        left: inherit !important;
        padding: 20px;
    }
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
                    <a href="#" data-toggle="modal" data-target="#survey-modal">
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
                <div class="createSurveySingleItem" data-toggle="modal" data-target="#survey-modal">
                    <div class="itemInner">
                        <div class="itemIcon">
                            <img src="{{asset('assets/img/signup/icon_1.svg')}}" alt="icon">
                        </div>
                        <div class="itemInfo">
                            <h5>Start from scratch</h5>
                            <p>Receive survey invitations and participate in open surveys based on
                                your interest.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-sm-6 col-xs-12 createSurveyCol">
                {{--<a href="/template">--}}
                {{--<div class="createSurveySingleItem" onclick="getQuestion(2)">--}}
                <div class="createSurveySingleItem" onclick="getCampaign()">
                    <div class="itemInner">
                        <div class="itemIcon">
                            <img src="{{asset('assets/img/signup/icon_2.svg')}}" alt="icon">
                        </div>
                        <div class="itemInfo">
                            <h5>Create Your Survey</h5>
                            <p>Build your survey from ready Template.</p>
                        </div>
                    </div>
                </div>
                {{--</a>--}}
            </div>
            <div class="col-md-4 col-sm-4 col-xs-12 createSurveyCol">
                <div class="createSurveySingleItem"data-toggle="modal" data-target="#contactInfo">
                    <div class="itemInner">
                        <div class="itemIcon">
                            <img src="{{asset('assets/img/signup/icon_3.svg')}}" alt="icon">
                        </div>
                        <div class="itemInfo">
                            <h5>Help me to create survey</h5>
                            <p>Build your survey from scratch or copy and paste a survey that you've already written.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{--Modal--}}


@include('pages.survey.modal')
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
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-3-typeahead/4.0.2/bootstrap3-typeahead.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-multiselect/0.9.13/js/bootstrap-multiselect.js"></script>




<script type="text/javascript">
    // $("a.mylink").attr("href", "http://cupcream.com");
    function getCampaign() {
        // alert(id)
        $.ajax({
            url: '/demo-campaign-modal',
            type: "GET",
            success: function(data) {
                console.log(data);

                // $("#all_question").html(data);
                $('#all_question').html(data);
                $("#templateModal").modal();
            }
        });
    }

    function createCampaign(id) {
        $('#campaign_category').val(id);
        $('#demo_question').val(1);
        $('#campaign_category').attr("disabled", true);
        $("#survey-modal").modal();
        $("#templateModal").modal('hide');
    }
    $(document).ready(function() {



        var _URL = window.URL || window.webkitURL;
        $("#campaign_image").change(function (e) {
            var file, img;
            if ((file = this.files[0])) {
                img = new Image();
                var objectUrl = _URL.createObjectURL(file);
                img.onload = function () {
                    // alert(this.width + " " + this.height);
                    if (this.width > 600 || this.height > 600) {
                        swal("File size Must Be 600/600");
                        $(campaign_image).val(''); //for clearing with Jquery
                        document.getElementById('blah').src="{{asset('/assets/images/no_image.png')}}";
                    } else {
                        const [file] = campaign_image.files
                        if (file) {
                            blah.src = URL.createObjectURL(file)
                        }
                    }
                };
                img.src = objectUrl;
            }
        });



        $(function() {
            var dtToday = new Date();

            var month = dtToday.getMonth() + 1;
            var day = dtToday.getDate();
            var year = dtToday.getFullYear();
            if (month < 10)
                month = '0' + month.toString();
            if (day < 10)
                day = '0' + day.toString();

            var maxDate = year + '-' + month + '-' + day;
            $('#campaign_start_date').attr('min', maxDate);
        });

        $("#campaign_start_date").change(function() {
            var campaign_start_date = $("#campaign_start_date").val();
            $("#campaign_end_date").prop('disabled', false);
            $("#campaign_end_date").attr("min", campaign_start_date);
        });

        $("#campaign_end_date").change(function() {
            let start_date = $('#campaign_start_date').val();
            let end_date = $('#campaign_end_date').val();
            const date1 = new Date(start_date);
            const date2 = new Date(end_date);
            const diffInMs = Math.abs(date2 - date1);
            const result = diffInMs / (1000 * 60 * 60 * 24)+1;
            $("#campaign_num_of_days").val(result);
        });

        $('#campaign_zone').multiselect({
            nonSelectedText: 'Select Zone',
            enableFiltering: true,
            enableCaseInsensitiveFiltering: true,
            // buttonWidth:'400px'
            buttonHeight:'40px'
        });



        $('button#survey_info').on('click', function() {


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
            $("#campaign_title").css({
                "border": "1px solid #ced4da"
            });
            $("#campaign_title_status").text('');
            $(".campaign_category").css({
                "border": "1px solid #ced4da"
            });
            $("#campaign_category_status").text('');
            $("#campaign_start_date").css({
                "border": "1px solid #ced4da"
            });
            $("#campaign_start_date_status").text('');
            $("#campaign_end_date").css({
                "border": "1px solid #ced4da"
            });
            $("#campaign_end_date_status").text('');
            $(".campaign_for").css({
                "border": "1px solid #ced4da"
            });
            $("#campaign_for_status").text('');
            $(".target_user_type").css({
                "border": "1px solid #ced4da"
            });
            $("#target_user_type_status").text('');
            $("#campaign_num_of_days").css({
                "border": "1px solid #ced4da"
            });
            $("#campaign_num_of_days_status").text('');
            $("#campaign_target_user").css({
                "border": "1px solid #ced4da"
            });
            $("#campaign_target_user_status").text('');
            $("#campaign_total_cost").css({
                "border": "1px solid #ced4da"
            });
            $("#campaign_total_cost_status").text('');




            if (campaign_title === "") {
                $("#campaign_title").css({
                    "border": "2px solid red"
                });
                $("#campaign_title_status").text('This Field Is Required');
            } else if (campaign_category === "") {
                $(".campaign_category").css({
                    "border": "2px solid red"
                });
                $("#campaign_category_status").text('This Field Is Required');
            } else if (campaign_start_date === "") {
                $("#campaign_start_date").css({
                    "border": "2px solid red"
                });
                $("#campaign_start_date_status").text('This Field Is Required');
            } else if (campaign_end_date === "") {
                $("#campaign_end_date").css({
                    "border": "2px solid red"
                });
                $("#campaign_end_date_status").text('This Field Is Required');
            } else if (campaign_num_of_days === "") {
                $("#campaign_num_of_days").css({
                    "border": "2px solid red"
                });
                $("#campaign_num_of_days_status").text('This Field Is Required');
            } else if (campaign_for === "") {
                $(".campaign_for").css({
                    "border": "2px solid red"
                });
                $("#campaign_for_status").text('This Field Is Required');
            } else if (target_user_type === "") {
                $(".target_user_type").css({
                    "border": "2px solid red"
                });
                $("#target_user_type_status").text('This Field Is Required');
            } else if (campaign_target_user === "") {
                $("#campaign_target_user").css({
                    "border": "2px solid red"
                });
                $("#campaign_target_user_status").text('This Field Is Required');
            } else if (campaign_total_cost === "") {
                $("#campaign_total_cost").css({
                    "border": "2px solid red"
                });
                $("#campaign_total_cost_status").text('This Field Is Required');
            } else {
                $('#survey-modal').modal('hide');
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

        $('button#survey_info_back').on('click', function() {
            $('#modalDescription').modal('hide');
            $('#survey-modal').modal('show');
        });


        $('button#survey_continue').on('click', function() {
            // $("a.mylink").attr("href", "http://cupcream.com");
            var d_ques = $('#demo_question').val();
            if(d_ques==1){
                var redirect_button = `<a href="/demo-question-list" name="redirect_campaign" style="padding: 0px 10px 0px 10px"><button type="submit" class="ok-button custom-btn">Continue</button></a>`;
            }else{
                var redirect_button = `<a href="/campaign" name="redirect_campaign" style="padding: 0px 10px 0px 10px"><button type="submit" class="ok-button custom-btn">Continue</button></a>`;
            }
            $('#redirect_op').html(redirect_button);
            $('#modalSuccess').modal('hide');
            $('#modalComplete').modal('show');
            $("#modalComplete").css({
                "display": "block"
            });
            // $("#modalComplete").css({"display":"block"});
        });

        $('button#contact_continue').on('click', function() {
            $('#contactInfo').modal('hide');
            $("#modalComplete").css({
                "display": "block"
            });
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
                success: function(data) {
                    console.log(data); // show response from the php script.
                    $('#modalDescription').modal('hide');
                    $('#modalSuccess').modal('show');
                },
                cache: false,
                contentType: false,
                processData: false
            });

        });

        // get template modal





    });



    $('.datepicker').datepicker({
        format: 'mm/dd/yyyy',
        startDate: '-3d'
    });

    $('#sandbox-container .input-daterange').datepicker({});

    // $('#reservationdate').datepicker({
    //     format: 'L'
    // });
</script>

@endsection