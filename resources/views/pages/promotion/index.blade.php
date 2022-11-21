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
                    <h4 class="text-center">Get A Promotion</h4>
                    <h2 class="text-center">How would you like to get start?</h2>
                </div>
                <div class="row createSurveyRow justify-content-center">
                    <div class="col-md-4 col-sm-6 col-xs-12 createSurveyCol">
                        <a href="/broadcast">
                            <div class="createSurveySingleItem" data-toggle="modal" data-target="#modal-primary">
                                <div class="itemInner">
                                    <div class="itemIcon">
                                        <img src="{{asset('assets/img/signup/icon_1.svg')}}" alt="icon">
                                    </div>
                                    <div class="itemInfo">
                                        <h5>Broadcast</h5>
                                        <p>Both SMS and Email depending on your interest.</p>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-4 col-sm-6 col-xs-12 createSurveyCol">
                        <a href="/purchase-opinion">
                        {{--<a href="/demo-campaign-create">--}}
                        <div class="createSurveySingleItem">
                            <div class="itemInner">
                                <div class="itemIcon">
                                    <img src="{{asset('assets/img/signup/icon_2.svg')}}" alt="icon">
                                </div>
                                <div class="itemInfo">
                                    <h5>Purchase Opinion </h5>
                                    <p>Create your package form the way you want.</p>
                                </div>
                            </div>
                        </div>
                        </a>
                    </div>


                </div>
            </div>

        </div>



    </div>

@endsection

@section('js')
<script>

</script>
@endsection
