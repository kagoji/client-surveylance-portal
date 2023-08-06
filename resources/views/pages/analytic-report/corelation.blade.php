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

    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="default-colour">Correlation Report</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            {{--<li class="breadcrumb-item"><a href="/home">Home</a></li>
                            <li class="breadcrumb-item active">Correlation Report</li>--}}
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
                            <div class="card-header">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="card-body">
                                            <div class="container">
                                                <div class="row" style="justify-content: center">
                                                    <div class="col-xs-12">
                                                        <div class="AnalyticalReportMenueItemWrap">
                                                            <div class="graphTabContent">
                                                                <a href="{{url('/nps/report')}}" class="btn graphTabItem"><span data-toggle="tooltip" title="Net Promoter Score.">Net Promoter Score (NPS)</span></a>
                                                                <a href="{{url('/ces/report')}}" class="btn graphTabItem"><span data-toggle="tooltip" title="Customer Effort Score.">Customer Satisfaction (CES)</span></a>
                                                                <a href="{{url('/csat/report')}}" class="btn graphTabItem"><span data-toggle="tooltip" title="Customer Satisfaction Score">Customer Satisfaction (CSAT)</span></a>
                                                                <a href="{{url('/corelation/report?search_campaign_id='.(isset($_GET['search_campaign_id']) ? $_GET['search_campaign_id'] : ''))}}" class="btn graphTabItem active"><span data-toggle="tooltip" title="Relation between 2 questions.">Correlation</span></a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- /.card-header -->
                            <div class="card-body">
                                <div class="row page_row">
                                    <div class="col-md-12">
                                        @if ($errors->count() > 0 )
                                            <div class="alert alert-danger">
                                                <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                                                <h6>The following errors have occurred:</h6>
                                                <ul>
                                                    @foreach( $errors->all() as $message )
                                                        <li>{{ $message }}</li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                        @endif
                                        @if (Session::has('message'))
                                            <div class="alert alert-success" role="alert">
                                                <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                                                {{ Session::get('message') }}
                                            </div>
                                        @endif
                                        @if (Session::has('errormessage'))
                                            <div class="alert alert-danger" role="alert">
                                                <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                                                {{ Session::get('errormessage') }}
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                <!--END ERROR MESSAGE DIV-->

                                @if(empty($_GET['search_campaign_id']))

                                    <div class="campTabBody">
                                        <div class="container">
                                            <div class="row m-35 pc-40 align-items-end">
                                                <div class="col-sm-6 col-xs-12 p-35 pc-40">
                                                    <div class="tabbable">
                                                        <div class="panel-body">
                                                            <form method="get" action="{{url('/corelation/report')}}">
                                                                <div class="row">
                                                                    <div class="col-md-12">

                                                                            <label for="search_from">
                                                                                <strong>Search by Campaign : </strong>
                                                                            </label>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="form-group has-feedback ">
                                                                            <select class="form-control custom-select" name="search_campaign_id">
                                                                                <option {{(isset($_GET['search_campaign_id']) && ($_GET['search_campaign_id']==0)) ? 'selected' : ''}} value="0">Select Campaign</option>

                                                                                @if(!empty($all_campaign) && count($all_campaign) > 0)
                                                                                    @foreach($all_campaign as $key => $list)
                                                                                        <option {{(isset($_GET['search_campaign_id']) && ($_GET['search_campaign_id'] == $list->id)) ? 'selected' : ''}} value="{{$list->id}}">{{$list->campaign_name}}</option>
                                                                                    @endforeach
                                                                                @endif
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-2">
                                                                        <div class="form-group" style="padding-bottom: 10px">
                                                                            <input type="submit" class="btn custom-btn" value="Search">
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-sm-6 col-xs-12 p-35 pc-40">
                                                    <div class="panel-body campainTab">
                                                        <div class="form-group">
                                                            <label for="search_from">
                                                                <strong> &nbsp; </strong>
                                                            </label>
                                                            <ul class="nav nav-tabs">
                                                                <li role="presentation"><a href="{{url('question/campaign/participate/countdown')}}"><span data-toggle="tooltip" title="Overall report of the survey.">General</span></a></li>
{{--                                                                <li role="presentation"><a href="{{url('question/campaign/participate/countdown?search_campaign_id='.(isset($_GET['search_campaign_id']) ? $_GET['search_campaign_id'] : ''))}}"><span data-toggle="tooltip" title="Overall report of the survey.">General</span></a></li>--}}
                                                                <li role="presentation" class="active"><a href="{{url('nps/report')}}"><span data-toggle="tooltip" title="Several analytical reports.">Analytical</span></a></li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                @else

                                    <div class="campTabBody">
                                        <div class="container">
                                            <div class="row m-35 pc-40 align-items-end">
                                                <div class="col-lg-8 col-md-12 col-sm-12 col-xs-12 p-35 pc-40">
                                                    <div class="tabbable">
                                                        <div class="panel-body">
                                                            <form method="get" action="{{url('/corelation/report')}}">
                                                                <div class="row">

                                                                    <div class="col-md-4">
                                                                        <div class="form-group has-feedback ">
                                                                            <input type="hidden" name="search_campaign_id" value="{{$_GET['search_campaign_id']}}">
                                                                            <label class="form-group-label" for="search_from">
                                                                                <strong>Search by Question : </strong>
                                                                            </label>
                                                                            <select class="form-control search-select current_question" name="search_question_id">
                                                                                <option {{(isset($_GET['search_question_id']) && ($_GET['search_question_id']==0)) ? 'selected' : ''}} value="0">Select Question</option>

                                                                                @if(!empty($all_question_info) && count($all_question_info) > 0)
                                                                                    @foreach($all_question_info as $key => $question)
                                                                                        <option {{(isset($_GET['search_question_id']) && ($_GET['search_question_id'] == $question->id)) ? 'selected' : ''}} value="{{$question->id}}">{{$question->question_title}}</option>
                                                                                    @endforeach
                                                                                @endif
                                                                            </select>
                                                                        </div>
                                                                    </div>

                                                                    <div class="col-md-4">
                                                                        <div class="form-group has-feedback ">
                                                                            <label class="form-group-label" for="search_from">
                                                                                <strong>Search by Answer : </strong>
                                                                            </label>
                                                                            <select class="form-control search-select select_answer" name="search_answer" required="">
                                                                                <option value="{{isset($_GET['search_answer'])? $_GET['search_answer'] : ''}}">{{isset($_GET['search_answer'])? $_GET['search_answer'] : ''}}</option>
                                                                            </select>
                                                                        </div>
                                                                    </div>

                                                                    {{--<div class="col-md-1"></div>--}}
                                                                    <!-- <div class="col-md-1">
                                                                        <label for="search_from">
                                                                            <strong> </strong>
                                                                        </label>
                                                                        <i class="fa fa-arrow-right" aria-hidden="true"></i>
                                                                    </div> -->

                                                                    <div class="col-md-4">
                                                                        <div class="form-group has-feedback ">
                                                                            <label class="form-group-label" for="search_from">
                                                                                <strong>Independent by Question : </strong>
                                                                            </label>
                                                                            <select class="form-control search-select" name="independent_question">
                                                                                @if(!empty($all_question_info) && count($all_question_info) > 0)
                                                                                    @foreach($all_question_info as $key => $question)
                                                                                        <option {{(isset($_GET['independent_question']) && ($_GET['independent_question'] == $question->id)) ? 'selected' : ''}} value="{{$question->id}}">{{$question->question_title}}</option>
                                                                                    @endforeach
                                                                                @endif
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="row">

                                                                    <div class="col-md-2 prd-xs-btm-10">
                                                                        <input style="width: 100%" type="submit" class="btn custom-btn" value="Search">
                                                                    </div>

                                                                    <div class="col-md-2 ml-2 ml-xs-0">
                                                                        <a  href="{{url('corelation/report?search_campaign_id='.(isset($_GET['search_campaign_id']) ? $_GET['search_campaign_id'] : ''))}}"><input style="width: 100%" type="button" class="btn custom-btn" value="Reset"></a>
                                                                    </div>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-4 col-md-12 col-sm-12 col-xs-12 p-35 pc-40">

                                                    <div class="panel-body campainTab prd-xs-10">

                                                        <div class="form-group">

                                                            <div class="nav-tabs-new-list clearfix">
                                                                <ul class="nav nav-tabs nav-tabs-new">
                                                                    {{--<li role="presentation"><a href="{{url('question/campaign/participate/countdown')}}">General</a></li>--}}
                                                                    <li role="presentation"><a href="{{url('question/campaign/participate/countdown?search_campaign_id='.(isset($_GET['search_campaign_id']) ? $_GET['search_campaign_id'] : ''))}}"><span data-toggle="tooltip" title="Overall report of the survey.">General</span></a></li>
                                                                    <li role="presentation" class="active"><a href="{{url('nps/report')}}">Analytical</a></li>
                                                                </ul>
                                                            </div>
                                                            <label class='mbHide'>
                                                                <strong> &nbsp; </strong>
                                                            </label>
                                                            <div class="row pc-35 float-right" >
                                                                {{--                                                        <a style="margin-right: 1px" href="{{url('campaign/excel/'.(isset($_GET['search_campaign_id']) ? $_GET['search_campaign_id'] : '').'&'.(isset($_GET['search_question_id']) ? $_GET['search_question_id'] : '').'&'.(isset($_GET['search_answer']) ? $_GET['search_answer'] : '').'&'.(isset($_GET['independent_question']) ? $_GET['independent_question'] : ''))}}"><button class="btn-export"><i class="fa fa-file-excel"></i>   Export This Report To Excel</button></a>--}}
                                                                <a style="margin-right: 1px; margin-top: 5px;" href="{{url('corelation/report/excel?search_campaign_id='.(isset($_GET['search_campaign_id']) ? $_GET['search_campaign_id'] : '').'&search_question_id='.(isset($_GET['search_question_id']) ? $_GET['search_question_id'] : '').'&search_answer='.(isset($_GET['search_answer']) ? $_GET['search_answer'] : '').'&independent_question='.(isset($_GET['independent_question']) ? $_GET['independent_question'] : ''))}}"><button class="btn-export"><i class="fa fa-file-excel"></i>   Export This Report To Excel</button></a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                            @endif

                            @if(!empty($_GET['search_campaign_id']) && !empty($_GET['search_question_id']) && !empty($_GET['independent_question']))

                                <!-- ####columnbarchart###### -->


                                    <!-- <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script> -->
                                    <script src="{{asset('charts/loader.js')}}"></script>
                                    <script type="text/javascript">
                                        google.charts.load('current', {
                                            'packages': ['bar']
                                        });
                                        google.charts.setOnLoadCallback(drawStuff);

                                        function drawStuff() {
                                            var data = new google.visualization.arrayToDataTable([
                                                ['Opening Move', 'Users'],
                                                [" ", 0],
                                                ["<?php echo isset($question_summery['question_option_11']) ? $question_summery['question_option_11'] : 0; ?>", <?php echo isset($question_summery['question_answer_option_11']) ? $question_summery['question_answer_option_11'] : 0; ?>],
                                                [" ", 0],
                                                ["<?php echo isset($question_summery['question_option_10']) ? $question_summery['question_option_10'] : 0; ?>", <?php echo isset($question_summery['question_answer_option_10']) ? $question_summery['question_answer_option_10'] : 0; ?>],
                                                [" ", 0],
                                                ["<?php echo isset($question_summery['question_option_9']) ? $question_summery['question_option_9'] : 0; ?>", <?php echo isset($question_summery['question_answer_option_9']) ? $question_summery['question_answer_option_9'] : 0; ?>],
                                                [" ", 0],
                                                ["<?php echo isset($question_summery['question_option_8']) ? $question_summery['question_option_8'] : 0; ?>", <?php echo isset($question_summery['question_answer_option_8']) ? $question_summery['question_answer_option_8'] : 0; ?>],
                                                [" ", 0],
                                                ["<?php echo isset($question_summery['question_option_7']) ? $question_summery['question_option_7'] : 0; ?>", <?php echo isset($question_summery['question_answer_option_7']) ? $question_summery['question_answer_option_7'] : 0; ?>],
                                                [" ", 0],
                                                ["<?php echo isset($question_summery['question_option_6']) ? $question_summery['question_option_6'] : 0; ?>", <?php echo isset($question_summery['question_answer_option_6']) ? $question_summery['question_answer_option_6'] : 0; ?>],
                                                [" ", 0],
                                                ["<?php echo isset($question_summery['question_option_5']) ? $question_summery['question_option_5'] : 0; ?>", <?php echo isset($question_summery['question_answer_option_5']) ? $question_summery['question_answer_option_5'] : 0; ?>],
                                                [" ", 0],
                                                ["<?php echo isset($question_summery['question_option_4']) ? $question_summery['question_option_4'] : 0; ?>", <?php echo isset($question_summery['question_answer_option_4']) ? $question_summery['question_answer_option_4'] : 0; ?>],
                                                [" ", 0],
                                                ["<?php echo isset($question_summery['question_option_3']) ? $question_summery['question_option_3'] : 0; ?>", <?php echo isset($question_summery['question_answer_option_3']) ? $question_summery['question_answer_option_3'] : 0; ?>],
                                                [" ", 0],
                                                ["<?php echo isset($question_summery['question_option_2']) ? $question_summery['question_option_2'] : 0; ?>", <?php echo isset($question_summery['question_answer_option_2']) ? $question_summery['question_answer_option_2'] : 0; ?>],
                                                [" ", 0],
                                                ["<?php echo isset($question_summery['question_option_1']) ? $question_summery['question_option_1'] : 0; ?>", <?php echo isset($question_summery['question_answer_option_1']) ? $question_summery['question_answer_option_1'] : 0; ?>],
                                                [" ", 0],
                                            ]);

                                            var options = {
                                                width: '70%',
                                                height: 280,
                                                legend: {
                                                    position: 'none'
                                                },
                                                chart: {
                                                },
                                                axes: {
                                                    x: {
                                                        0: {
                                                            side: 'bottom',
                                                            label: ''
                                                        }
                                                    }
                                                },
                                                bar: {
                                                    groupWidth: "95%"
                                                }
                                            };

                                            var chart = new google.charts.Bar(document.getElementById('top_x_div'));
                                            chart.draw(data, options);
                                        };
                                    </script>

                                    <div class="npsWrap mt-5">
                                        <div class="container">
                                            <div class="row m-35 pc-40">
                                                <div class="col-md-12 col-sm-12 col-xs-12 p-35 pc-40">
                                                    <h5><b>Campaign Name :</b> {{isset($campaign_info->campaign_title)? $campaign_info->campaign_title : ''}}</h5>
                                                    <h5><b>Main Question :</b> {{isset($question_info->question_title)? $question_info->question_title : ''}}</h5>
                                                    <h5><b>Main Question Answer :</b> {{isset($_GET['search_answer'])? $_GET['search_answer'] : ''}}</h5>
                                                    <h5><b>Compare Question :</b> {{isset($compare_question_info->question_title)? $compare_question_info->question_title : ''}}</h5>
                                                    <p>&nbsp;</p>
                                                </div>
                                            </div>
                                            <div class="row m-35 pc-40">
                                            </div>
                                            <div class="row">

                                            <div class="col-lg-6 col-md-12 col-sm-12 col-xs-12 p-35 pc-40">
                                            <h3 class="qTitle text-center">
                                                        Correlation <?php echo$question_summery['question_option_11']; ?>
                                                    </h3>
                                                <div class="npsSingleBox borderGray br20 p20">

                                                    <div class="npsBarChartWrap">
                                                        <div id="top_x_div" style="width: 70%; height: 28px;"></div>
                                                    </div>
                                                </div>

                                            <!-- <div class="row">
						<div class="col-md-12">
							<div class="panel panel-default chartBody" style=" border-radius: 15px;">
								<div class="panel-body">

									<table class="table table-striped table-bordered table-hover table-full-width">
										<thead>
											<tr>
												<th class="hidden-xs">Sl</th>
												<th>Option</th>
												<th>Answered ({{isset($question_summery['total_check_content'])? $question_summery['total_check_content'] : ''}})</th>
												<th>Answer Percentage</th>
											</tr>
										</thead>
										<tbody>

											@if(isset($question_summery['question_option_1']) && !empty($question_summery['question_option_1']))

                                                <tr>
                                                    <td class="hidden-xs">1</td>
                                                    <td><a href="{{url('/corelation/user/details/'.$_GET['search_campaign_id'].'/'.$_GET['search_question_id'].'/'.$_GET['search_answer'].'/'.$_GET['independent_question'].'/'.$question_summery['question_option_1'])}}" target="_blank">{{isset($question_summery['question_option_1'])? $question_summery['question_option_1'] : ''}}</a></td>
													<td>{{isset($question_summery['question_answer_option_1'])? $question_summery['question_answer_option_1'] : ''}}</td>
													<td>
														<div class="ansPercen">
															<p style="width: {{isset($question_summery['option_1_percent'])? $question_summery['option_1_percent'] : '0'}}%;">&nbsp;</p> {{isset($question_summery['option_1_percent'])? $question_summery['option_1_percent'] : '0'}}%
														</div>
													</td>
												</tr>

											@endif

                                            @if(isset($question_summery['question_option_2']) && !empty($question_summery['question_option_2']))

                                                <tr>
                                                    <td class="hidden-xs">2</td>
                                                    <td><a href="{{url('/corelation/user/details/'.$_GET['search_campaign_id'].'/'.$_GET['search_question_id'].'/'.$_GET['search_answer'].'/'.$_GET['independent_question'].'/'.$question_summery['question_option_2'])}}" target="_blank">{{isset($question_summery['question_option_2'])? $question_summery['question_option_2'] : ''}}</a></td>
													<td>{{isset($question_summery['question_answer_option_2'])? $question_summery['question_answer_option_2'] : ''}}</td>
													<td>
														<div class="ansPercen">
															<p style="width: {{isset($question_summery['option_2_percent'])? $question_summery['option_2_percent'] : '0'}}%;">&nbsp;</p> {{isset($question_summery['option_2_percent'])? $question_summery['option_2_percent'] : '0'}}%
														</div>
													</td>
												</tr>

											@endif

                                            @if(isset($question_summery['question_option_3']) && !empty($question_summery['question_option_3']))

                                                <tr>
                                                    <td class="hidden-xs">3</td>
                                                    <td><a href="{{url('/corelation/user/details/'.$_GET['search_campaign_id'].'/'.$_GET['search_question_id'].'/'.$_GET['search_answer'].'/'.$_GET['independent_question'].'/'.$question_summery['question_option_3'])}}" target="_blank">{{isset($question_summery['question_option_3'])? $question_summery['question_option_3'] : ''}}</a></td>
													<td>{{isset($question_summery['question_answer_option_3'])? $question_summery['question_answer_option_3'] : ''}}</td>
													<td>
														<div class="ansPercen">
															<p style="width: {{isset($question_summery['option_3_percent'])? $question_summery['option_3_percent'] : '0'}}%;">&nbsp;</p> {{isset($question_summery['option_3_percent'])? $question_summery['option_3_percent'] : '0'}}%
														</div>
													</td>
												</tr>

											@endif

                                            @if(isset($question_summery['question_option_4']) && !empty($question_summery['question_option_4']))

                                                <tr>
                                                    <td class="hidden-xs">4</td>
                                                    <td><a href="{{url('/corelation/user/details/'.$_GET['search_campaign_id'].'/'.$_GET['search_question_id'].'/'.$_GET['search_answer'].'/'.$_GET['independent_question'].'/'.$question_summery['question_option_4'])}}" target="_blank">{{isset($question_summery['question_option_4'])? $question_summery['question_option_4'] : ''}}</a></td>
													<td>{{isset($question_summery['question_answer_option_4'])? $question_summery['question_answer_option_4'] : ''}}</td>
													<td>
														<div class="ansPercen">
															<p style="width: {{isset($question_summery['option_4_percent'])? $question_summery['option_4_percent'] : '0'}}%;">&nbsp;</p> {{isset($question_summery['option_4_percent'])? $question_summery['option_4_percent'] : '0'}}%
														</div>
													</td>
												</tr>

											@endif

                                            @if(isset($question_summery['question_option_5']) && !empty($question_summery['question_option_5']))

                                                <tr>
                                                    <td class="hidden-xs">5</td>
                                                    <td><a href="{{url('/corelation/user/details/'.$_GET['search_campaign_id'].'/'.$_GET['search_question_id'].'/'.$_GET['search_answer'].'/'.$_GET['independent_question'].'/'.$question_summery['question_option_5'])}}" target="_blank">{{isset($question_summery['question_option_5'])? $question_summery['question_option_5'] : ''}}</a></td>
													<td>{{isset($question_summery['question_answer_option_5'])? $question_summery['question_answer_option_5'] : ''}}</td>
													<td>
														<div class="ansPercen">
															<p style="width: {{isset($question_summery['option_5_percent'])? $question_summery['option_5_percent'] : '0'}}%;">&nbsp;</p> {{isset($question_summery['option_5_percent'])? $question_summery['option_5_percent'] : '0'}}%
														</div>
													</td>
												</tr>

											@endif

                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div> -->

                                            </div>

                                            <div class="col-lg-6 col-md-12 col-sm-12 col-xs-6 p-35 pc-40">

                                                <div class="row">
                                                    <div class="col-md-12">

                                                        <div class="panel panel-default chartBody" style=" border-radius: 15px;">

                                                            <div class="panel-head">
                                                                <h3 class="qTitle text-center">
                                                                    Correlation Answer List
                                                                </h3>
                                                            </div>

                                                            <div class="panel-body">

                                                                <table class="table table-striped table-bordered table-hover table-full-width">
                                                                    <thead>
                                                                    <tr>
                                                                        <th class="hidden-xs">Sl</th>
                                                                        <th>Option</th>
                                                                        <th>Answered
                                                                        <!-- ({{isset($question_summery['total_check_content'])? $question_summery['total_check_content'] : ''}}) -->
                                                                        </th>
                                                                        <th>Answer Percentage</th>
                                                                    </tr>
                                                                    </thead>
                                                                    <tbody>

                                                                    @if(isset($question_summery['question_option_1']) && !empty($question_summery['question_option_1']))

                                                                        <tr>
                                                                            <td class="hidden-xs">1</td>
                                                                            <td>
                                                                                @if(isset($question_summery['question_answer_option_1']) && ($question_summery['question_answer_option_1'] != 0))
                                                                                    <a href="{{url('/corelation/user/details/'.$_GET['search_campaign_id'].'/'.$_GET['search_question_id'].'/'.$_GET['search_answer'].'/'.$_GET['independent_question'].'/'.$question_summery['question_option_1'])}}" target="_blank">
                                                                                        {{isset($question_summery['question_option_1'])? $question_summery['question_option_1'] : ''}}
                                                                                    </a>
                                                                                @else
                                                                                    {{isset($question_summery['question_option_1'])? $question_summery['question_option_1'] : ''}}
                                                                                @endif
                                                                            </td>
                                                                            <td>{{isset($question_summery['question_answer_option_1'])? $question_summery['question_answer_option_1'] : ''}}</td>
                                                                            <td>
                                                                                <div class="ansPercen">
                                                                                    <p style="width: {{isset($question_summery['option_1_percent'])? $question_summery['option_1_percent'] : '0'}}%;">&nbsp;</p> {{isset($question_summery['option_1_percent'])? $question_summery['option_1_percent'] : '0'}}%
                                                                                </div>
                                                                            </td>
                                                                        </tr>

                                                                    @endif

                                                                    @if(isset($question_summery['question_option_2']) && !empty($question_summery['question_option_2']))

                                                                        <tr>
                                                                            <td class="hidden-xs">2</td>
                                                                            <td>
                                                                                @if(isset($question_summery['question_answer_option_2']) && ($question_summery['question_answer_option_2'] != 0))
                                                                                    <a href="{{url('/corelation/user/details/'.$_GET['search_campaign_id'].'/'.$_GET['search_question_id'].'/'.$_GET['search_answer'].'/'.$_GET['independent_question'].'/'.$question_summery['question_option_2'])}}" target="_blank">
                                                                                        {{isset($question_summery['question_option_2'])? $question_summery['question_option_2'] : ''}}
                                                                                    </a>
                                                                                @else
                                                                                    {{isset($question_summery['question_option_2'])? $question_summery['question_option_2'] : ''}}
                                                                                @endif
                                                                            </td>
                                                                            <td>{{isset($question_summery['question_answer_option_2'])? $question_summery['question_answer_option_2'] : ''}}</td>
                                                                            <td>
                                                                                <div class="ansPercen">
                                                                                    <p style="width: {{isset($question_summery['option_2_percent'])? $question_summery['option_2_percent'] : '0'}}%;">&nbsp;</p> {{isset($question_summery['option_2_percent'])? $question_summery['option_2_percent'] : '0'}}%
                                                                                </div>
                                                                            </td>
                                                                        </tr>

                                                                    @endif

                                                                    @if(isset($question_summery['question_option_3']) && !empty($question_summery['question_option_3']))

                                                                        <tr>
                                                                            <td class="hidden-xs">3</td>
                                                                            <td>
                                                                                @if(isset($question_summery['question_answer_option_3']) && ($question_summery['question_answer_option_3'] != 0))
                                                                                    <a href="{{url('/corelation/user/details/'.$_GET['search_campaign_id'].'/'.$_GET['search_question_id'].'/'.$_GET['search_answer'].'/'.$_GET['independent_question'].'/'.$question_summery['question_option_3'])}}" target="_blank">
                                                                                        {{isset($question_summery['question_option_3'])? $question_summery['question_option_3'] : ''}}
                                                                                    </a>
                                                                                @else
                                                                                    {{isset($question_summery['question_option_3'])? $question_summery['question_option_3'] : ''}}
                                                                                @endif
                                                                            </td>
                                                                            <td>{{isset($question_summery['question_answer_option_3'])? $question_summery['question_answer_option_3'] : ''}}</td>
                                                                            <td>
                                                                                <div class="ansPercen">
                                                                                    <p style="width: {{isset($question_summery['option_3_percent'])? $question_summery['option_3_percent'] : '0'}}%;">&nbsp;</p> {{isset($question_summery['option_3_percent'])? $question_summery['option_3_percent'] : '0'}}%
                                                                                </div>
                                                                            </td>
                                                                        </tr>

                                                                    @endif

                                                                    @if(isset($question_summery['question_option_4']) && !empty($question_summery['question_option_4']))

                                                                        <tr>
                                                                            <td class="hidden-xs">4</td>
                                                                            <td>
                                                                                @if(isset($question_summery['question_answer_option_4']) && ($question_summery['question_answer_option_4'] != 0))
                                                                                    <a href="{{url('/corelation/user/details/'.$_GET['search_campaign_id'].'/'.$_GET['search_question_id'].'/'.$_GET['search_answer'].'/'.$_GET['independent_question'].'/'.$question_summery['question_option_4'])}}" target="_blank">
                                                                                        {{isset($question_summery['question_option_4'])? $question_summery['question_option_4'] : ''}}
                                                                                    </a>
                                                                                @else
                                                                                    {{isset($question_summery['question_option_4'])? $question_summery['question_option_4'] : ''}}
                                                                                @endif
                                                                            </td>
                                                                            <td>{{isset($question_summery['question_answer_option_4'])? $question_summery['question_answer_option_4'] : ''}}</td>
                                                                            <td>
                                                                                <div class="ansPercen">
                                                                                    <p style="width: {{isset($question_summery['option_4_percent'])? $question_summery['option_4_percent'] : '0'}}%;">&nbsp;</p> {{isset($question_summery['option_4_percent'])? $question_summery['option_4_percent'] : '0'}}%
                                                                                </div>
                                                                            </td>
                                                                        </tr>

                                                                    @endif

                                                                    @if(isset($question_summery['question_option_5']) && !empty($question_summery['question_option_5']))

                                                                        <tr>
                                                                            <td class="hidden-xs">5</td>
                                                                            <td>
                                                                                @if(isset($question_summery['question_answer_option_5']) && ($question_summery['question_answer_option_5'] != 0))
                                                                                    <a href="{{url('/corelation/user/details/'.$_GET['search_campaign_id'].'/'.$_GET['search_question_id'].'/'.$_GET['search_answer'].'/'.$_GET['independent_question'].'/'.$question_summery['question_option_5'])}}" target="_blank">
                                                                                        {{isset($question_summery['question_option_5'])? $question_summery['question_option_5'] : ''}}
                                                                                    </a>
                                                                                @else
                                                                                    {{isset($question_summery['question_option_5'])? $question_summery['question_option_5'] : ''}}
                                                                                @endif
                                                                            </td>
                                                                            <td>{{isset($question_summery['question_answer_option_5'])? $question_summery['question_answer_option_5'] : ''}}</td>
                                                                            <td>
                                                                                <div class="ansPercen">
                                                                                    <p style="width: {{isset($question_summery['option_4_percent'])? $question_summery['option_4_percent'] : '0'}}%;">&nbsp;</p> {{isset($question_summery['option_5_percent'])? $question_summery['option_5_percent'] : '0'}}%
                                                                                </div>
                                                                            </td>
                                                                        </tr>

                                                                    @endif

                                                                    @if(isset($question_summery['question_option_6']) && !empty($question_summery['question_option_6']))

                                                                        <tr>
                                                                            <td class="hidden-xs">6</td>
                                                                            <td>
                                                                                @if(isset($question_summery['question_answer_option_6']) && ($question_summery['question_answer_option_6'] != 0))
                                                                                    <a href="{{url('/corelation/user/details/'.$_GET['search_campaign_id'].'/'.$_GET['search_question_id'].'/'.$_GET['search_answer'].'/'.$_GET['independent_question'].'/'.$question_summery['question_option_6'])}}" target="_blank">
                                                                                        {{isset($question_summery['question_option_6'])? $question_summery['question_option_6'] : ''}}
                                                                                    </a>
                                                                                @else
                                                                                    {{isset($question_summery['question_option_6'])? $question_summery['question_option_6'] : ''}}
                                                                                @endif
                                                                            </td>
                                                                            <td>{{isset($question_summery['question_answer_option_6'])? $question_summery['question_answer_option_6'] : ''}}</td>
                                                                            <td>
                                                                                <div class="ansPercen">
                                                                                    <p style="width: {{isset($question_summery['option_4_percent'])? $question_summery['option_4_percent'] : '0'}}%;">&nbsp;</p> {{isset($question_summery['option_6_percent'])? $question_summery['option_6_percent'] : '0'}}%
                                                                                </div>
                                                                            </td>
                                                                        </tr>

                                                                    @endif

                                                                    @if(isset($question_summery['question_option_7']) && !empty($question_summery['question_option_7']))

                                                                        <tr>
                                                                            <td class="hidden-xs">7</td>
                                                                            <td>
                                                                                @if(isset($question_summery['question_answer_option_7']) && ($question_summery['question_answer_option_7'] != 0))
                                                                                    <a href="{{url('/corelation/user/details/'.$_GET['search_campaign_id'].'/'.$_GET['search_question_id'].'/'.$_GET['search_answer'].'/'.$_GET['independent_question'].'/'.$question_summery['question_option_7'])}}" target="_blank">
                                                                                        {{isset($question_summery['question_option_7'])? $question_summery['question_option_7'] : ''}}
                                                                                    </a>
                                                                                @else
                                                                                    {{isset($question_summery['question_option_7'])? $question_summery['question_option_7'] : ''}}
                                                                                @endif
                                                                            </td>
                                                                            <td>{{isset($question_summery['question_answer_option_7'])? $question_summery['question_answer_option_7'] : ''}}</td>
                                                                            <td>
                                                                                <div class="ansPercen">
                                                                                    <p style="width: {{isset($question_summery['option_4_percent'])? $question_summery['option_4_percent'] : '0'}}%;">&nbsp;</p> {{isset($question_summery['option_7_percent'])? $question_summery['option_7_percent'] : '0'}}%
                                                                                </div>
                                                                            </td>
                                                                        </tr>

                                                                    @endif

                                                                    @if(isset($question_summery['question_option_8']) && !empty($question_summery['question_option_8']))

                                                                        <tr>
                                                                            <td class="hidden-xs">8</td>
                                                                            <td>
                                                                                @if(isset($question_summery['question_answer_option_8']) && ($question_summery['question_answer_option_8'] != 0))
                                                                                    <a href="{{url('/corelation/user/details/'.$_GET['search_campaign_id'].'/'.$_GET['search_question_id'].'/'.$_GET['search_answer'].'/'.$_GET['independent_question'].'/'.$question_summery['question_option_8'])}}" target="_blank">
                                                                                        {{isset($question_summery['question_option_8'])? $question_summery['question_option_8'] : ''}}
                                                                                    </a>
                                                                                @else
                                                                                    {{isset($question_summery['question_option_8'])? $question_summery['question_option_8'] : ''}}
                                                                                @endif
                                                                            </td>
                                                                            <td>{{isset($question_summery['question_answer_option_8'])? $question_summery['question_answer_option_8'] : ''}}</td>
                                                                            <td>
                                                                                <div class="ansPercen">
                                                                                    <p style="width: {{isset($question_summery['option_4_percent'])? $question_summery['option_4_percent'] : '0'}}%;">&nbsp;</p> {{isset($question_summery['option_8_percent'])? $question_summery['option_8_percent'] : '0'}}%
                                                                                </div>
                                                                            </td>
                                                                        </tr>

                                                                    @endif

                                                                    @if(isset($question_summery['question_option_9']) && !empty($question_summery['question_option_9']))

                                                                        <tr>
                                                                            <td class="hidden-xs">9</td>
                                                                            <td>
                                                                                @if(isset($question_summery['question_answer_option_9']) && ($question_summery['question_answer_option_9'] != 0))
                                                                                    <a href="{{url('/corelation/user/details/'.$_GET['search_campaign_id'].'/'.$_GET['search_question_id'].'/'.$_GET['search_answer'].'/'.$_GET['independent_question'].'/'.$question_summery['question_option_9'])}}" target="_blank">
                                                                                        {{isset($question_summery['question_option_9'])? $question_summery['question_option_9'] : ''}}
                                                                                    </a>
                                                                                @else
                                                                                    {{isset($question_summery['question_option_9'])? $question_summery['question_option_9'] : ''}}
                                                                                @endif
                                                                            </td>
                                                                            <td>{{isset($question_summery['question_answer_option_9'])? $question_summery['question_answer_option_9'] : ''}}</td>
                                                                            <td>
                                                                                <div class="ansPercen">
                                                                                    <p style="width: {{isset($question_summery['option_4_percent'])? $question_summery['option_4_percent'] : '0'}}%;">&nbsp;</p> {{isset($question_summery['option_9_percent'])? $question_summery['option_9_percent'] : '0'}}%
                                                                                </div>
                                                                            </td>
                                                                        </tr>

                                                                    @endif

                                                                    @if(isset($question_summery['question_option_10']) && !empty($question_summery['question_option_10']))

                                                                        <tr>
                                                                            <td class="hidden-xs">10</td>
                                                                            <td>
                                                                                @if(isset($question_summery['question_answer_option_10']) && ($question_summery['question_answer_option_10'] != 0))
                                                                                    <a href="{{url('/corelation/user/details/'.$_GET['search_campaign_id'].'/'.$_GET['search_question_id'].'/'.$_GET['search_answer'].'/'.$_GET['independent_question'].'/'.$question_summery['question_option_10'])}}" target="_blank">
                                                                                        {{isset($question_summery['question_option_10'])? $question_summery['question_option_10'] : ''}}
                                                                                    </a>
                                                                                @else
                                                                                    {{isset($question_summery['question_option_10'])? $question_summery['question_option_10'] : ''}}
                                                                                @endif
                                                                            </td>
                                                                            <td>{{isset($question_summery['question_answer_option_10'])? $question_summery['question_answer_option_10'] : ''}}</td>
                                                                            <td>
                                                                                <div class="ansPercen">
                                                                                    <p style="width: {{isset($question_summery['option_4_percent'])? $question_summery['option_4_percent'] : '0'}}%;">&nbsp;</p> {{isset($question_summery['option_10_percent'])? $question_summery['option_10_percent'] : '0'}}%
                                                                                </div>
                                                                            </td>
                                                                        </tr>

                                                                    @endif

                                                                    @if(isset($question_summery['question_option_11']) && !empty($question_summery['question_option_11']))

                                                                        <tr>
                                                                            <td class="hidden-xs">11</td>
                                                                            <td>
                                                                                @if(isset($question_summery['question_answer_option_11']) && ($question_summery['question_answer_option_11'] != 0))
                                                                                    <a href="{{url('/corelation/user/details/'.$_GET['search_campaign_id'].'/'.$_GET['search_question_id'].'/'.$_GET['search_answer'].'/'.$_GET['independent_question'].'/'.$question_summery['question_option_11'])}}" target="_blank">
                                                                                        {{isset($question_summery['question_option_11'])? $question_summery['question_option_11'] : ''}}
                                                                                    </a>
                                                                                @else
                                                                                    {{isset($question_summery['question_option_11'])? $question_summery['question_option_11'] : ''}}
                                                                                @endif
                                                                            </td>
                                                                            <td>{{isset($question_summery['question_answer_option_11'])? $question_summery['question_answer_option_11'] : ''}}</td>
                                                                            <td>
                                                                                <div class="ansPercen">
                                                                                    <p style="width: {{isset($question_summery['option_4_percent'])? $question_summery['option_4_percent'] : '0'}}%;">&nbsp;</p> {{isset($question_summery['option_11_percent'])? $question_summery['option_11_percent'] : '0'}}%
                                                                                </div>
                                                                            </td>
                                                                        </tr>

                                                                    @endif


                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>
                                                        <!-- end: DYNAMIC TABLE PANEL -->
                                                    </div>
                                                </div>

                                            </div>
                                            </div>

                                        </div>
                                    </div>
                            </div>

                            @elseif(!empty($_GET['search_campaign_id']) && !empty($_GET['search_question_id']))

                                <div class="row page_row">
                                    <div class="col-md-12">
                                        <div class="col-md-12 alert alert-success dash_pad_0">
                                            <div class="row page_row_dash">
                                                <div class="col-md-12 text-center" style="color: #000000;">
                                                    <p class="text-center">No question available, please select question.</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            @endif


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

    <script src="https://cdn.zingchart.com/zingchart.min.js"></script>
    <script>
        $(document).ready(function() {
            function speedMeter() {
                window.feed = function(callback) {
                    var tick = {};
                    tick.plot0 = Math.ceil(350 + (Math.random() * 500));
                    callback(JSON.stringify(tick));
                };

                var myConfig = {
                    type: "gauge",
                    globals: {
                        fontSize: 16
                    },
                    plotarea: {
                        marginTop: 80
                    },
                    plot: {
                        size: '100%',
                        valueBox: {
                            placement: 'center',
                            text: '%v', //default
                            fontSize: 16,
                            rules: [{
                                rule: '%v >= 100',
                                text: '%v<br>NPS'
                            },
                                {
                                    rule: '%v <=  0',
                                    text: '%v<br>NPS'
                                },
                                {
                                    rule: '%v >=  -100',
                                    text: '%v<br>NPS'
                                }
                            ]
                        }
                    },
                    tooltip: {
                        borderRadius: 5
                    },
                    scaleR: {
                        aperture: 180,
                        minValue: -100,
                        maxValue: 100,
                        step: 100,
                        center: {
                            visible: false
                        },
                        tick: {
                            visible: false
                        },
                        item: {
                            offsetR: 0,
                            rules: [{
                                rule: '%i == 3',
                                offsetX: 15
                            }]
                        },
                        labels: ['-100', '0', '100'],
                        ring: {
                            size: 50,
                            rules: [{
                                rule: '%v <= -100',
                                backgroundColor: '#F16E64'
                            },
                                {
                                    rule: '%v >= 0',
                                    backgroundColor: '#3CC273'
                                },
                                {
                                    rule: '%v >= 100',
                                    backgroundColor: '#29B6F6'
                                }
                            ]
                        }
                    },
                    // refresh:{
                    //     type:"feed",
                    //     transport:"js",
                    //     url:"feed()",
                    //     interval:1500,
                    //     resetTimeout:1000
                    // },
                    series: [{
                        values: [<?php echo isset($question_summery['nps_percent_value']) ? $question_summery['nps_percent_value'] : 0; ?>], // starting value
                        backgroundColor: 'black',
                        indicator: [5, 0.5, 5, 5, 0.5],
                        animation: {
                            effect: 2,
                            method: 1,
                            sequence: 4,
                            speed: 900
                        },
                    }]
                };

                zingchart.render({
                    id: 'myChart',
                    data: myConfig,
                    height: 350,
                    width: '100%'
                });


            }
            speedMeter();
        });
    </script>
    <script>
        $(function() {
            var site_url = $('.site_url').val();

            $(document).ready(function(){
                $('[data-toggle="tooltip"]').tooltip();
            });

            jQuery('.select_campaign').change(function() {

                var campaign = jQuery(this).val();
                var site_url = jQuery('.site_url').val();

                if (campaign.length != 0) {

                    var request_url = '/ajax/get/question/by/campaign-' + campaign;

                    jQuery.ajax({
                        url: request_url,
                        type: "get",
                        success: function(data) {

                            jQuery('.select_question').html(data);
                        }
                    });

                } else alert("Please Select Question");

            });

            jQuery('.current_question').change(function() {

                var question = jQuery(this).val();
                var site_url = jQuery('.site_url').val();

                if (question.length != 0) {

                    var request_url = '/ajax/get/answer/by/question-' + question;

                    jQuery.ajax({
                        url: request_url,
                        type: "get",
                        success: function(data) {

                            jQuery('.select_answer').html(data);
                        }
                    });

                } else alert("Please Select Question");

            });

        })
    </script>
@endsection
