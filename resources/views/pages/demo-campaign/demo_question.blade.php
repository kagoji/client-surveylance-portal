    @extends('layouts.master')
@section('css')
    <link rel="stylesheet" href="{{asset('assets/css/custom-new.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/custom-modal.css')}}">
    <style>
        .createSurveyWrap .createSurveySingleItem .itemInner .itemInfo h5 {
            font-size: 19px;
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
                    <h4 class="text-center">Campaign Created Successfully</h4>
                    <h2 class="text-center">Would you like to create demo question?</h2>
                </div>
                <div class="row createSurveyRow justify-content-center">
                    {{--<div class="col-md-4 col-sm-6 col-xs-12 createSurveyCol">
                        <a href="/campaign/create">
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
                    </div>--}}
                    <div class="col-md-6 col-sm-6 col-xs-12 createSurveyCol">
                        <a href="/demo-campaign-create">
                        <div class="createSurveySingleItem">
                            <div class="itemInner">
                                <div class="itemIcon">
                                    <img src="{{asset('assets/img/signup/icon_2.svg')}}" alt="icon">
                                </div>
                                <div class="itemInfo">
                                    <h5>Create Demo Question</h5>
                                    <p>Build your ready question for this campaign.</p>
                                </div>
                            </div>
                        </div>
                        </a>
                    </div>
                    {{--<div class="col-md-4 col-sm-6 col-xs-12 createSurveyCol">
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
                    </div>--}}
                    {{--<div class="col-md-12 col-sm-12 col-xs-12 createSurveyCol inh-background pt-5">
                        <a href="/campaign">
                            <div class="card">
                                <button class="custom-btn">Campaign List</button>
                            </div>
                        </a>
                    </div>--}}
                </div>
            </div>

        </div>



    </div>

@endsection

@section('js')
<script>
    // $('button#survey_continue').on('click', function() {
    // $('#modalSuccess').modal('hide');
    // $("#modalComplete").css({
    // "display": "block"
    // });
    // });
</script>
@endsection
