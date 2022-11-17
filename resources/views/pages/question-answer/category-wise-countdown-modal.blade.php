{{--@extends('layouts.master')--}}

{{--@section('content')--}}

    {{--<div class="content-wrapper">--}}
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-12">
                        <h1>Campaign Wise Participate Count</h1>
                    </div>
                    {{--<div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="/home">Home</a></li>
                            <li class="breadcrumb-item active">Campaign Wise Participate Count</li>
                        </ol>
                    </div>--}}
                </div>
            </div><!-- /.container-fluid -->
        </section>
    @include('layouts.msg')
        <!-- Main content -->
        <section class="content">
                <div class="card card-primary card-outline">

                    <div class="card-body">

                        <ul class="nav nav-tabs" id="custom-content-above-tab" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" id="age-tab" data-toggle="pill" href="#age" role="tab" aria-controls="age" aria-selected="true">Age Wise</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="profession-tab" data-toggle="pill" href="#profession" role="tab" aria-controls="profession" aria-selected="false">Profession Wise</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="gender-tab" data-toggle="pill" href="#gender" role="tab" aria-controls="gender" aria-selected="false">Gender</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="location-tab" data-toggle="pill" href="#location" role="tab" aria-controls="location" aria-selected="false">Location</a>
                            </li>
                        </ul>
                        <div class="tab-custom-content">
                            <div class="col-md-12 text-center" style="color: #000000;"><strong><a> Question : {{isset($question_info->question_title)? $question_info->question_title : ''}}<br/> Option : {{isset($question_option)? $question_option : ''}}</a></strong></div>
                        </div>
                        <div class="tab-content" id="custom-content-above-tabContent">

                            @if(!empty($question_answer_option_by_age))
                                @foreach ($question_answer_option_by_age as $key => $value)

                                    {{--<div class="col-md-3" style="margin-top: 20px; padding-left: 50px;">--}}
                                        {{--<div class="report_view reprt_color_1 cursor dashborad_menus centered">--}}

                                            {{--<p class="report_name">--}}
                                                {{--<a href="#">Age : {{$value->participate_age}}</a>--}}
                                            {{--</p><br>--}}
                                            @php
                                                $age_count=$value->total;
                                                $category_percent = round((($age_count / $question_answer_count)*100), 2);
                                            @endphp
                                            {{--<p class="report_name">--}}
                                                {{--<a href="#">{{$category_percent}}%</a>--}}
                                            {{--</p>--}}
                                        {{--</div>--}}
                                    {{--</div>--}}

                                @endforeach
                            @endif


                            @if(!empty($question_answer_anonymous_count))

                                {{--<div class="col-md-3" style="margin-top: 20px; padding-left: 50px;">--}}
                                    {{--<div class="report_view reprt_color_1 cursor dashborad_menus centered">--}}

                                        {{--<p class="report_name">--}}
                                            {{--<a href="#">Anonymous</a>--}}
                                        {{--</p><br>--}}
                                        @php
                                            $category_percent = round((($question_answer_anonymous_count / $question_answer_count)*100), 2);
                                        @endphp
                                        {{--<p class="report_name">--}}
                                            {{--<a href="#">{{$category_percent}}%</a>--}}
                                        {{--</p>--}}
                                    {{--</div>--}}
                                {{--</div>--}}

                            @endif

                            <div class="tab-pane fade show active" id="age" role="tabpanel" aria-labelledby="age-tab">
                                <div class="row">

                                    <div class="col-md-12">
                                        <div class="panel panel-default">
                                            <div class="panel-heading">
                                                <i class="fa fa-external-link-square"></i>                                                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                                {{--<div class="panel-tools">
                                                    <a class="btn btn-xs btn-link panel-collapse collapses" href="#"> </a>
                                                    <a class="btn btn-xs btn-link panel-close" href="#"> <i class="fa fa-times"></i> </a>
                                                </div>--}}
                                            </div>
                                            <div class="panel-body">


                                                <table class="table table-striped table-bordered table-hover table-full-width" id="sample_4">
                                                    <thead>
                                                    <tr>
                                                        <th class="hidden-xs">Sl</th>
                                                        <th>Option</th>
                                                        <th>Answer Percantage</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody>

                                                    @if(!empty($question_answer_option_by_age))
                                                        @foreach ($question_answer_option_by_age as $key => $value)
                                                            @php
                                                                $age_count=$value->total;
                                                                $category_percent = round((($age_count / $question_answer_count)*100), 2);
                                                            @endphp
                                                            <tr>
                                                                <td class="hidden-xs">{{$key+1}}</td>
                                                                <td>Age : {{$value->participate_age}}</td>
                                                                <td>{{isset($category_percent)? $category_percent : ''}}%</td>
                                                            </tr>

                                                        @endforeach
                                                    @endif

                                                    @if(!empty($question_answer_anonymous_count))

                                                        <tr>
                                                            @php
                                                                $category_percent = round((($question_answer_anonymous_count / $question_answer_count)*100), 2);
                                                            @endphp
                                                            <td class="hidden-xs">{{isset($key)? $key+2 : ''}}</td>
                                                            <td>Anonymous</td>
                                                            <td>{{isset($category_percent)? $category_percent : ''}}%</td>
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

                            <div class="tab-pane fade" id="profession" role="tabpanel" aria-labelledby="profession-tab">
                                <div class="row page_row">
                                    <div class="col-md-12  alert-default dash_pad_0">



                                        <div class="row">

                                            <div class="col-md-12">
                                                <div class="panel panel-default">
                                                    <div class="panel-heading">
                                                        <i class="fa fa-external-link-square"></i>
                                                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                                        {{--<div class="panel-tools">
                                                            <a class="btn btn-xs btn-link panel-collapse collapses" href="#"> </a>
                                                            <a class="btn btn-xs btn-link panel-close" href="#"> <i class="fa fa-times"></i> </a>
                                                        </div>--}}
                                                    </div>
                                                    <div class="panel-body">


                                                        <table class="table table-striped table-bordered table-hover table-full-width" id="sample_5">
                                                            <thead>
                                                            <tr>
                                                                <th class="hidden-xs">Sl</th>
                                                                <th>Option</th>
                                                                <th>Answer Percantage</th>
                                                            </tr>
                                                            </thead>
                                                            <tbody>

                                                            @if(!empty($question_answer_option_by_profession))
                                                                @foreach ($question_answer_option_by_profession as $key => $value)
                                                                    @php
                                                                        $age_count=$value->total;
                                                                        $category_percent = round((($age_count / $question_answer_count)*100), 2);
                                                                    @endphp
                                                                    <tr>
                                                                        <td class="hidden-xs">{{$key+1}}</td>
                                                                        <td>Occupation : {{$value->participate_occupation}}</td>
                                                                        <td>{{isset($category_percent)? $category_percent : ''}}%</td>
                                                                    </tr>

                                                                @endforeach
                                                            @endif

                                                            @if(!empty($question_answer_anonymous_count))

                                                                <tr>
                                                                    @php
                                                                        $category_percent2 = round((($question_answer_anonymous_count / $question_answer_count)*100), 2);
                                                                    @endphp
                                                                    <td class="hidden-xs">{{isset($key)? $key+2 : ''}}</td>
                                                                    <td>Anonymous</td>
                                                                    <td>{{isset($category_percent2)? $category_percent2 : ''}}%</td>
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

                            <div class="tab-pane fade" id="gender" role="tabpanel" aria-labelledby="gender-tab">
                                <div class="row page_row">
                                    <div class="col-md-12  alert-default dash_pad_0">



                                        <div class="row">

                                            <div class="col-md-12">
                                                <div class="panel panel-default">
                                                    <div class="panel-heading">
                                                        <i class="fa fa-external-link-square"></i>
                                                        {{--<div class="panel-tools">
                                                            <a class="btn btn-xs btn-link panel-collapse collapses" href="#"> </a>
                                                            <a class="btn btn-xs btn-link panel-close" href="#"> <i class="fa fa-times"></i> </a>
                                                        </div>--}}
                                                    </div>
                                                    <div class="panel-body">


                                                        <table class="table table-striped table-bordered table-hover table-full-width" id="sample_6">
                                                            <thead>
                                                            <tr>
                                                                <th class="hidden-xs">Sl</th>
                                                                <th>Option</th>
                                                                <th>Answer Percantage</th>
                                                            </tr>
                                                            </thead>
                                                            <tbody>

                                                            @if(!empty($question_answer_option_by_gender))
                                                                @foreach ($question_answer_option_by_gender as $key => $value)
                                                                    @php
                                                                        $age_count=$value->total;
                                                                        $category_percent = round((($age_count / $question_answer_count)*100), 2);
                                                                    @endphp
                                                                    <tr>
                                                                        <td class="hidden-xs">{{$key+1}}</td>
                                                                        <td>Gender : {{$value->participate_gender}}</td>
                                                                        <td>{{isset($category_percent)? $category_percent : ''}}%</td>
                                                                    </tr>

                                                                @endforeach
                                                            @endif

                                                            @if(!empty($question_answer_anonymous_count))

                                                                <tr>
                                                                    @php
                                                                        $category_percent = round((($question_answer_anonymous_count / $question_answer_count)*100), 2);
                                                                    @endphp
                                                                    <td class="hidden-xs">{{isset($key)? $key+2 : ''}}</td>
                                                                    <td>Anonymous</td>
                                                                    <td>{{isset($category_percent)? $category_percent : ''}}%</td>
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

                            <div class="tab-pane fade" id="location" role="tabpanel" aria-labelledby="location-tab">
                                <div class="row page_row">
                                    <div class="col-md-12  alert-default dash_pad_0">

                                        <div class="row">

                                            <div class="col-md-12">
                                                <div class="panel panel-default">
                                                    <div class="panel-heading">
                                                        <i class="fa fa-external-link-square"></i>
                                                        {{--<div class="panel-tools">
                                                            <a class="btn btn-xs btn-link panel-collapse collapses" href="#"> </a>
                                                            <a class="btn btn-xs btn-link panel-close" href="#"> <i class="fa fa-times"></i> </a>
                                                        </div>--}}
                                                    </div>
                                                    <div class="panel-body">


                                                        <table class="table table-striped table-bordered table-hover table-full-width" id="sample_7">
                                                            <thead>
                                                            <tr>
                                                                <th class="hidden-xs">Sl</th>
                                                                <th>Option</th>
                                                                <th>Answer Percantage</th>
                                                            </tr>
                                                            </thead>
                                                            <tbody>

                                                            @if(!empty($question_answer_option_by_district))
                                                                @foreach ($question_answer_option_by_district as $key => $value)
                                                                    @php
                                                                        $age_count=$value->total;
                                                                        $category_percent = round((($age_count / $question_answer_count)*100), 2);
                                                                    @endphp
                                                                    <tr>
                                                                        <td class="hidden-xs">{{$key+1}}</td>
                                                                        <td>District : {{$value->participate_district}}</td>
                                                                        <td>{{isset($category_percent)? $category_percent : ''}}%</td>
                                                                    </tr>

                                                                @endforeach
                                                            @endif

                                                            @if(!empty($question_answer_anonymous_count))

                                                                <tr>
                                                                    @php
                                                                        $category_percent = round((($question_answer_anonymous_count / $question_answer_count)*100), 2);
                                                                    @endphp
                                                                    <td class="hidden-xs">{{isset($key)? $key+2 : ''}}</td>
                                                                    <td>Anonymous</td>
                                                                    <td>{{isset($category_percent)? $category_percent : ''}}%</td>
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
                    <!-- /.card -->
                </div>
                <!-- /.card -->
            </div>
            <!-- /.container-fluid -->
        </section>
        <!-- /.content -->
    {{--</div>--}}

{{--@endsection--}}
