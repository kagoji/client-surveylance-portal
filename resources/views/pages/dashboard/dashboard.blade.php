@extends('layouts.master')
<style>
    .main-content .container {
        border-left: none;
        border-bottom: none;
    }

        .container {
            max-width: none !important;
            width: auto !important;
        }
</style>
@section('content')
    <link rel="stylesheet" href="{{ asset('assets/css/chartCustom.css') }}" type="text/css" />

    <div class="content-wrapper" style='height: auto; overflow: hidden;'>
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="default-colour">Dashboard </h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            {{--<li class="breadcrumb-item"><a href="/home">Home</a></li>
                            <li class="breadcrumb-item active">Campaign Survey Countdown</li>--}}
                        </ol>
                    </div>
                </div>
            </div><!-- /.container-fluid -->
        </section>

        <!-- Main content -->
        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <!-- /.card-header -->
                            <div class="card-body">




                                <div class="campBody">




                                    <!-- Tab panes -->
                                        <div class="tab-content surveyResultTabContent">
                                            <div role="tabpanel" class="tab-pane generalTabContent active" id="General">
                                                <div class="tabBodyWrap">
                                                    <div class="surveyResultBody">
                                                        <div class="container">


                                                            <div class="row m-35 pc-40">
                                                                <div class="col-lg-6 col-md-12 col-sm-12 col-xs-12 p-35 pc-40">
                                                                    <div class="row">
                                                                        <div class="col-md-6 col-sm-12 col-xs-12">
                                                                            <div class="singleBox bgGray br20 p20">
                                                                                <h1 class="singleBoxTitle">{{isset($total_campaign_count)? $total_campaign_count : 0}}</h1>
                                                                                <!-- <h5 class="singleBoxSubTitle">Response Rate</h5> -->
                                                                                <h5 class="singleBoxSubTitle">Total Campaign</h5>
                                                                                <div class="icon">
                                                                                    <img src="{{asset('assets/images/sustainability.png')}}" alt="icon" class="img-responsive">
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-6 col-sm-12 col-xs-12">
                                                                            <div class="singleBox bgGray br20 p20">
                                                                                <h1 class="singleBoxTitle">{{isset($total_participate)? $total_participate : ''}}</h1>
                                                                                <h5 class="singleBoxSubTitle">Number of Participant</h5>
                                                                                <div class="icon">
                                                                                    <img src="{{asset('assets/images/Paticipatation.png')}}" alt="icon" class="img-responsive">
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-lg-6 col-md-12 col-sm-12 col-xs-12 p-35 pc-40">
                                                                    <div class="singleBox bgGray br20 SurveyorCountBoxContent">
                                                                        <div class="SurveyorCountBox">
                                                                            <h3 class="SurveyorTitle text-center">{{isset($total_individual_participant)? $total_individual_participant : ''}}</h3>
                                                                            <p class="SurveyorType text-center">Individual Surveyor</p>
                                                                        </div>
                                                                        <div class="SurveyorCountBox">
                                                                            <h3 class="SurveyorTitle text-center">{{isset($total_field_participate)? $total_field_participate : ''}}</h3>
                                                                            <p class="SurveyorType text-center">Througn Field Surveyor</p>
                                                                        </div>
                                                                        <div class="SurveyorCountBox">
                                                                            <h3 class="SurveyorTitle text-center">{{isset($total_anonymous_participate)? $total_anonymous_participate : ''}}</h3>
                                                                            <p class="SurveyorType text-center">Anonymous</p>
                                                                        </div>
                                                                        <div class="SurveyorCountBox">
                                                                            <h3 class="SurveyorTitle text-center">{{isset($total_hidden_participate)? $total_hidden_participate : ''}}</h3>
                                                                            <p class="SurveyorType text-center">Hidden Surveyor</p>
                                                                        </div>
                                                                        <div class="SurveyorCountBox">
                                                                            <h3 class="SurveyorTitle text-center">{{isset($total_valid_participate)? $total_valid_participate : ''}}</h3>
                                                                            <p class="SurveyorType text-center">Valid Surveyor</p>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>


                                                        </div>
                                                    </div>


                                                    <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>


                                                </div>
                                            </div>

                                        </div>


                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div><!-- /.container-fluid -->
        </section>
        <!-- /.content -->
    </div>

@endsection

@section('js')
    <script>

        $(function() {
            var site_url = $('.site_url').val();
        })

        $(document).ready(function(){
            $('[data-toggle="tooltip"]').tooltip();
        });

    </script>


    <script>
        $(document).ready(function() {
            $('.graphTabItem').click(function() {
                $('.graphTabItem').removeClass('active');
                $(this).addClass('active');
            });
        });
    </script>
@endsection
