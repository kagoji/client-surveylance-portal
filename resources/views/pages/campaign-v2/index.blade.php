@extends('layouts.master')
@section('css')
    <link rel="stylesheet" href="{{asset('assets/css/custom-new.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/custom-modal.css')}}">
    <style>
        .createSurveyWrap .createSurveySingleItem .itemInner .itemInfo h5 {
            font-size: 16px;
            font-weight: 600;
            line-height: 33px;
            color: #bf4488;
            margin-bottom: 5px;
        }
    </style>
@endsection
@section('content')

    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        {{--<h1>Question</h1>--}}
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            {{--<li class="breadcrumb-item"><a href="/home">Home</a></li>--}}
                            {{--<li class="breadcrumb-item active">Question</li>--}}
                        </ol>
                    </div>
                </div>
            </div>
            <!-- /.container-fluid -->
        </section>

        <style>
            .signUpWrap {
                min-height: auto;
            }
            .createSurveyWrap .createSurveyTop {
                margin-bottom: 40px;
            }
            .createSurveyWrap .createSurveyTop h4 {
                padding-bottom: 5px;
            }
            .createSurveyWrap .createSurveyTop h2 {
                margin: 10px 0  20px;
            }
            .signUpWrap .container {
                max-width: 1140px;
            }
            .createSurveyWrap .createSurveyRow  {
                margin: 0 -7.5px;
            }
            .createSurveyWrap .createSurveyRow  .createSurveyCol {
                padding: 0 7.5px;
            }
            @media (max-width: 991px) {
                .createSurveyWrap .createSurveySingleItem {
                    min-height: 230px;
                }
            }
            @media (max-width: 767px) {
                .createSurveyWrap .createSurveySingleItem {
                    min-height: auto ;
                }
                .createSurveyWrap .createSurveyRow .createSurveyCol.pt-5 {
                    padding-top: 0 !important;
                }
                .signUpWrap {
                    padding-top: 0;
                }
            }
        </style>

        <div class="signUpWrap createSurveyWrap">
            <div class="container">
                <div class="createSurveyTop">
                    <h4 class="text-center">Create A Campaign</h4>
                    <h2 class="text-center">How would you like to get start?</h2>
                </div>
                <div class="row createSurveyRow justify-content-center">
                    <div class="col-md-4 col-sm-6 col-xs-12 createSurveyCol">
                        <a href="{{route('campaign-build')}}">
                            <div class="createSurveySingleItem" data-toggle="modal" data-target="#modal-primary">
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
                        </a>
                    </div>
                    <div class="col-md-4 col-sm-6 col-xs-12 createSurveyCol">
                        <a href="/template">
                        {{--<a href="/demo-campaign-create">--}}
                        <div class="createSurveySingleItem">
                            <div class="itemInner">
                                <div class="itemIcon">
                                    <img src="{{asset('assets/img/signup/icon_2.svg')}}" alt="icon">
                                </div>
                                <div class="itemInfo">
                                    <h5>Create Your Survey</h5>
                                    <p>Build your survey from ready template.</p>
                                </div>
                            </div>
                        </div>
                        </a>
                    </div>
                    <div class="col-md-4 col-sm-6 col-xs-12 createSurveyCol">
                        <div class="createSurveySingleItem" data-toggle="modal" data-target="#modalSuccess">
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
                    {{--<div class="col-md-12 col-sm-12 col-xs-12 createSurveyCol inh-background pt-5">
                        <a href="/campaign">
                            <div class="card">
                                <button class="custom-btn">Campaign List</button>
                            </div>
                        </a>
                    </div>--}}
                </div>
            </div>
            <div class="modal fade modal-bk-hide" id="modalSuccess" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
                <div class="modal-dialog modal-log" role="document" style="display: table; margin: 0 auto;">
                    <div class="modal-content" style="padding: 4px 17px 6px 16px;">
                        <div class="modal-header modal-head">
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                        </div>
                        <div class="modal-body modal-mainbody">
                            <div class="awesome-button-section">
                                <div class="awesome-button">
                                    <span class="fa fa-check checked-icon"></span>
                                    <h2 class="awesome-heaading">Contact Information</h2>
                                    <p class="booking-text default-colour">
                                        Please Contact To: +88018-47184424<br>
                                        Or Email Us To: info@live-techonologies.net
                                    </p>
                                    <button type="submit" id="survey_continue" class="ok-button custom-btn">OK</button>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <!-- Main content -->
        {{--<section class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12 col-sm-12">
                        <div class="">
                            <div class="row">
                                <div class="col-md-12">
                                    <p style="text-align: center; margin-top: 10px">CREATE CAMPAIGN</p>
                                    <p class="default-colour" style="text-align: center"><b>How do you want to create campaign?</b></p>

                                </div>
                            </div>


                            <!-- /.card-body -->
                            <div class="row justify-content-center" >
                                <div class="col-md-7 col-sm-12 d-flex justify-content-center" >

                                    <div class="col-md-4 col-sm-12">
                                        <a href="/campaign/create">
                                            <div class="ourFeatureItem">
                                                <div class="row">
                                                    <div class="col-md-12 center">
                                                        <h5>Start from scratch</h5>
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
                                    <div class="col-md-4 col-sm-12">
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
                                    <div class="col-md-4 col-sm-12">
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

                                </div>
                                <div class="col-md-7 inh-background ">
                                    <a href="/campaign">
                                        <div class="card">
                                            <button class="custom-btn">Campaign List</button>
                                        </div>
                                    </a>
                                </div>
                            </div>

                            <!-- ./col -->

                            <!-- /.card-body -->

                        </div>
                    </div>
                </div>
            </div><!-- /.container-fluid -->
        </section>--}}
        <!-- /.content -->
    </div>

@endsection

@section('js')
<script>
    $('button#survey_continue').on('click', function() {
    $('#modalSuccess').modal('hide');
    $("#modalComplete").css({
    "display": "block"
    });
    });
</script>
@endsection
