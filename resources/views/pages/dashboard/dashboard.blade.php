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
                                                                                <h5 class="singleBoxSubTitle"><a href="{{route('campaign')}}">Total <br/> Campaign</a></h5>
                                                                                <!-- <h5 class="singleBoxSubTitle">Response Rate</h5> -->
                                                                                <h1 class="singleBoxTitle">{{isset($data['total_campaign_count'])? $data['total_campaign_count'] : 0}}</h1>
                                                                                <div class="icon">
                                                                                    <img src="{{asset('assets/images/sustainability.png')}}" alt="icon" class="img-responsive">
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-6 col-sm-12 col-xs-12">
                                                                            <div class="singleBox bgGray br20 p20">
                                                                                <h5 class="singleBoxSubTitle">Number of Participants</h5>
                                                                                <h1 class="singleBoxTitle">{{isset($data['total_participate'])? $data['total_participate'] : ''}}</h1>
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
                                                                            <p class="SurveyorType text-center">Individual Surveyor</p>
                                                                            <h3 class="SurveyorTitle text-center">{{isset($data['total_individual_participant'])? $data['total_individual_participant'] : ''}}</h3>
                                                                        </div>
                                                                        <div class="SurveyorCountBox">
                                                                             <p class="SurveyorType text-center">Through Field Surveyor</p>
                                                                            <h3 class="SurveyorTitle text-center">{{isset($data['total_field_participate'])? $data['total_field_participate'] : ''}}</h3>
                                                                        </div>
                                                                        <div class="SurveyorCountBox">
                                                                            <p class="SurveyorType text-center">Anonymous</p>
                                                                            <h3 class="SurveyorTitle text-center">{{isset($data['total_anonymous_participate'])? $data['total_anonymous_participate'] : ''}}</h3>
                                                                        </div>
                                                                        {{--<div class="SurveyorCountBox">
                                                                            <p class="SurveyorType text-center">Hidden Surveyor</p>
                                                                            <h3 class="SurveyorTitle text-center">{{isset($data['total_hidden_participate'])? $data['total_hidden_participate'] : ''}}</h3>
                                                                        </div>--}}
                                                                        <div class="SurveyorCountBox">
                                                                            <p class="SurveyorType text-center">Registered Surveyor</p> 
                                                                            <h3 class="SurveyorTitle text-center">{{isset($data['total_valid_participate'])? $data['total_valid_participate'] : ''}}</h3>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>


                                                            <div class="row m-35 pc-40">
                                                                <div class="col-lg-6 col-md-12 col-sm-12 col-xs-12 p-35 pc-40">
                                                                    <div class="singleBox bgGray br20 p20">
                                                                        <div>
                                                                            {{--<canvas id="pichart"></canvas>--}}
                                                                            <div class="pichart-img" id="pichart" style="width:450px; height: 300px;"></div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-lg-6 col-md-12 col-sm-12 col-xs-12 p-35 pc-40">
                                                                    <div class="singleBox bgGray br20 p20">
                                                                        <div>
                                                                            {{--<canvas id="barchart"></canvas>--}}
                                                                            <div id="barchart" style="width: 450px; height: 300px;"></div>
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

    <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
    <script type="text/javascript">
        var Pidatas = '{{json_encode($paichart['data'])}}';
        //Function to decode HTML entities
        function decodeHtmlEntities(str) {
            const textarea = document.createElement("textarea");
            textarea.innerHTML = str;
            return textarea.value;
        }

        // Decode the BarDatas string and parse it as JSON
        Pidatas = decodeHtmlEntities(Pidatas);

        //console.log(JSON.parse(Pidatas));
        google.charts.load("current", {packages:["corechart"]});
        google.charts.setOnLoadCallback(drawChart);
        function drawChart() {
            var data = google.visualization.arrayToDataTable(JSON.parse(Pidatas));

            var options = {
                title: 'Total Campaign Participant',
                pieHole: 0.4,
            };

            var chart = new google.visualization.PieChart(document.getElementById('pichart'));
            chart.draw(data, options);
        }
    </script>


    <script type="text/javascript">
       
        var BarDatas = '{{json_encode($barchart['data'])}}';

        // Function to decode HTML entities
        function decodeHtmlEntities(str) {
            const textarea = document.createElement("textarea");
            textarea.innerHTML = str;
            return textarea.value;
        }

        // Decode the BarDatas string and parse it as JSON
        BarDatas = decodeHtmlEntities(BarDatas);

        const AllBarData = JSON.parse(BarDatas);
        AllBarData.splice(0, 0, ["Element", "Total Count", { role: "style" } ]);
        console.log(AllBarData);
        google.charts.load("current", {packages:['corechart']});
        google.charts.setOnLoadCallback(drawChart);
        function drawChart() {
            var data = google.visualization.arrayToDataTable(AllBarData);

            var view = new google.visualization.DataView(data);
            view.setColumns([0, 1,
                { calc: "stringify",
                    sourceColumn: 1,
                    type: "string",
                    role: "annotation" },
                2]);

            var options = {
                title: "Total Active Campaign Participant",
                width: 450,
                height: 300,
                bar: {groupWidth: "55%"},
                legend: { position: "none" },
                chartArea:{width:380,margin:5}

            };
            var chart = new google.visualization.ColumnChart(document.getElementById("barchart"));
            chart.draw(view, options);
        }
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
