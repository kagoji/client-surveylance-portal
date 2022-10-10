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
                                                                                <h1 class="singleBoxTitle">{{isset($data['total_campaign_count'])? $data['total_campaign_count'] : 0}}</h1>
                                                                                <!-- <h5 class="singleBoxSubTitle">Response Rate</h5> -->
                                                                                <h5 class="singleBoxSubTitle"><a href="/campaign">Total Campaign</a></h5>
                                                                                <div class="icon">
                                                                                    <img src="{{asset('assets/images/sustainability.png')}}" alt="icon" class="img-responsive">
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-6 col-sm-12 col-xs-12">
                                                                            <div class="singleBox bgGray br20 p20">
                                                                                <h1 class="singleBoxTitle">{{isset($data['total_participate'])? $data['total_participate'] : ''}}</h1>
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
                                                                            <h3 class="SurveyorTitle text-center">{{isset($data['total_individual_participant'])? $data['total_individual_participant'] : ''}}</h3>
                                                                            <p class="SurveyorType text-center">Individual Surveyor</p>
                                                                        </div>
                                                                        <div class="SurveyorCountBox">
                                                                            <h3 class="SurveyorTitle text-center">{{isset($data['total_field_participate'])? $data['total_field_participate'] : ''}}</h3>
                                                                            <p class="SurveyorType text-center">Througn Field Surveyor</p>
                                                                        </div>
                                                                        <div class="SurveyorCountBox">
                                                                            <h3 class="SurveyorTitle text-center">{{isset($data['total_anonymous_participate'])? $data['total_anonymous_participate'] : ''}}</h3>
                                                                            <p class="SurveyorType text-center">Anonymous</p>
                                                                        </div>
                                                                        <div class="SurveyorCountBox">
                                                                            <h3 class="SurveyorTitle text-center">{{isset($data['total_hidden_participate'])? $data['total_hidden_participate'] : ''}}</h3>
                                                                            <p class="SurveyorType text-center">Hidden Surveyor</p>
                                                                        </div>
                                                                        <div class="SurveyorCountBox">
                                                                            <h3 class="SurveyorTitle text-center">{{isset($data['total_valid_participate'])? $data['total_valid_participate'] : ''}}</h3>
                                                                            <p class="SurveyorType text-center">Valid Surveyor</p>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>


                                                            <div class="row m-35 pc-40">
                                                                <div class="col-lg-6 col-md-12 col-sm-12 col-xs-12 p-35 pc-40">
                                                                    <div class="singleBox bgGray br20 p20">
                                                                        <div>
                                                                            <canvas id="pichart"></canvas>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-lg-6 col-md-12 col-sm-12 col-xs-12 p-35 pc-40">
                                                                    <div class="singleBox bgGray br20 p20">
                                                                        <div>
                                                                            <canvas id="barchart"></canvas>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>


                                                    {{--<script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>--}}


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
    <script src="https://cdnjs.com/libraries/Chart.js"></script>

    <script>
        const Pilabels = '<?php echo json_encode($paichart['label']);?>';
        const Pidatas = '<?php echo json_encode($paichart['data']);?>';
        const data2 = {
            labels: JSON.parse(Pilabels),
            datasets: [{
                label: 'Total Campaign Participant',
                data: JSON.parse(Pidatas),
                backgroundColor: [
                    'rgb(255, 99, 132)',
                    'rgb(54, 162, 235)',
                    'rgb(255, 205, 86)'
                ],
                hoverOffset: 4
            }]
        };

        const config2 = {
            type: 'doughnut',
            data: data2,
            options: {
                responsive: true,
                legend: {
                    position: 'right',
                },
                title: {
                    display: true,
                    text: 'Total Active Campaign Participant'
                },
            }
        };
        const pichart = new Chart(
            document.getElementById('pichart'),
            config2
        );
    </script>
    <script>

        const Barabels = '<?php echo json_encode($barchart['label']);?>';
        const Baratas = '<?php echo json_encode($barchart['data']);?>';

        const data = {
            labels: JSON.parse(Barabels),
            datasets: [{
                label: 'Running Campaign Participant',
                data: JSON.parse(Baratas),
                backgroundColor: [
                    'rgba(255, 99, 132, 0.2)',
                    'rgba(255, 159, 64, 0.2)',
                    'rgba(255, 205, 86, 0.2)',
                    'rgba(75, 192, 192, 0.2)',
                    'rgba(54, 162, 235, 0.2)',
                    'rgba(153, 102, 255, 0.2)',
                    'rgba(201, 203, 207, 0.2)'
                ],
                borderColor: [
                    'rgb(255, 99, 132)',
                    'rgb(255, 159, 64)',
                    'rgb(255, 205, 86)',
                    'rgb(75, 192, 192)',
                    'rgb(54, 162, 235)',
                    'rgb(153, 102, 255)',
                    'rgb(201, 203, 207)'
                ],
                borderWidth: 1
            }]
        };

        const config = {
            type: 'bar',
            data: data,
            options: {
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            },
        };

        const barchart = new Chart(
            document.getElementById('barchart'),
            config
        );
    </script>
    <script>

    </script>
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
