@extends('layouts_login.master')
@section('css')
<link rel="stylesheet" href="{{asset('plugins/daterangepicker/daterangepicker.css')}}">
<link rel="stylesheet" href="{{asset('assets/multiselect/jquery.multiselect.css')}}">
<link rel="stylesheet" href="{{asset('assets/css/custom-modal.css')}}">
<link rel="stylesheet" href="{{asset('assets/css/custom.css')}}">
<link rel="stylesheet" href="{{asset('assets/css/style.css')}}">

{{--<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-multiselect/0.9.13/css/bootstrap-multiselect.css" />--}}
@endsection
<style>
    /*.modal-bk-hide {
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
    }*/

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
                <div class="createSurveySingleItem" data-toggle="modal" data-target="#contactInfo">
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

    <script src="{{asset('plugins/jquery-ui/jquery-ui.min.js')}}"></script>
    <script src="http://ajax.aspnetcdn.com/ajax/jquery.validate/1.11.1/jquery.validate.min.js"></script>
<script src="{{asset('plugins/daterangepicker/daterangepicker.js')}}"></script>
{{--<script src="{{asset('plugins/select2/js/select2.full.min.js')}}"></script>--}}
<script src="{{asset('plugins/bootstrap4-duallistbox/jquery.bootstrap-duallistbox.min.js')}}"></script>
<script src="{{asset('plugins/inputmask/jquery.inputmask.min.js')}}"></script>
<script src="{{asset('plugins/bootstrap-colorpicker/js/bootstrap-colorpicker.min.js')}}"></script>
<script src="{{asset('plugins/bootstrap-switch/js/bootstrap-switch.min.js')}}"></script>
<script src="{{asset('plugins/bs-stepper/js/bs-stepper.min.js')}}"></script>
<script src="{{asset('plugins/dropzone/min/dropzone.min.js')}}"></script>
<script src="{{asset('dist/js/adminlte.min.js')}}"></script>
<script src="{{asset('dist/js/demo.js')}}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-3-typeahead/4.0.2/bootstrap3-typeahead.min.js"></script>
<script src="{{asset('assets/multiselect/jquery.multiselect.js')}}"></script>
{{--<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-multiselect/0.9.13/js/bootstrap-multiselect.js"></script>--}}
<script src="{{asset('pages/survey.js')}}"></script>
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>




<script type="text/javascript">
    $(document).ready(function() {
        // $('.campaign_zone_div').on('onload', '#campaign_zone', function (e) {
        //     $(this).multiselect({
        //         columns: 4,
        //         placeholder: 'Select Zone',
        //         search: true,
        //         selectAll: true
        //     });
        // });
        // $('.campaign_zone_div > #campaign_zone').multiselect({
        //     columns: 4,
        //     placeholder: 'Select Zone',
        //     search: true,
        //     selectAll: true
        // });
    });


</script>

@endsection