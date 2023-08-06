@extends('layouts.master')
{{--<style>
    .main-content .container {
        border-left: none;
        border-bottom: none;
    }

    .container {
        max-width: none !important;
        width: auto !important;
    }
</style>--}}
@section('content')
    <link rel="stylesheet" href="{{ asset('assets/css/chartCustom.css') }}" type="text/css" />
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="default-colour">Correlation Question Participate List</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            {{--<li class="breadcrumb-item"><a href="/home">Home</a></li>--}}
                            {{--<li class="breadcrumb-item active">CES Report</li>--}}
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
            @if(Session::has('message'))
                <div class="alert alert-success btn-squared" role="alert">
                    <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                    {{ Session::get('message') }}
                </div>
            @endif
            @if(Session::has('errormessage'))
                <div class="alert alert-danger btn-squared" role="alert">
                    <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                    {{ Session::get('errormessage') }}
                </div>
            @endif
            <div class="panel panel-default btn-squared">
                {{--<div class="panel-heading">
                    <i class="fa fa-external-link-square"></i>
                    Correlation Question Participate List
                    <div class="panel-tools">
                        <a class="btn btn-xs btn-link panel-collapse collapses" href="#">
                        </a>
                        <a class="btn btn-xs btn-link panel-close" href="#">
                            <i class="fa fa-times"></i>
                        </a>
                    </div>
                </div>--}}
                <div class="panel-body">

                    <div class="table-responsive">
                        <table class="table table-hover table-bordered table-striped nopadding" id="sample_5">
                            <thead>
                            <tr>
                                <th class="text-center">#</th>
                                <th class="text-center">Campaign Name</th>
                                <th class="text-center">Participate Mobile</th>
                                <th class="text-center">Question Title</th>
                                <th class="text-center" class="text-center">Option 1</th>
                                <th class="text-center" class="text-center">Option 2</th>
                                <th class="text-center" class="text-center">Option 3</th>
                                <th class="text-center" class="text-center">Option 4</th>
                            </tr>
                            </thead>
                            <tbody>
                            @if(!empty($answer_user_info) && count($answer_user_info) > 0)
                                @foreach($answer_user_info as $key => $question)
                                    <tr>
                                        <td class="text-center">{{$key+1}}</td>
                                        <td class="text-center">{{isset($campaign_info->campaign_name)? $campaign_info->campaign_name : ''}}</td>
                                        <td class="text-center">{{$question->answer_participate_mobile}}</td>
                                        <td class="text-center">{{$question->question_answer_title}}</td>
                                        <td class="text-center">{{$question->question_answer_option_1}}</td>
                                        <td class="text-center">{{$question->question_answer_option_2}}</td>
                                        <td class="text-center">{{$question->question_answer_option_3}}</td>
                                        <td class="text-center">{{$question->question_answer_option_4}}</td>

                                    </tr>
                                @endforeach
                            @else
                                <tr class="text-center">
                                    <td colspan="13">No Data available</td>
                                </tr>
                            @endif
                            </tbody>
                        </table>
                        {{isset($pagination)? $pagination:""}}
                    </div>

                </div>
            </div>
        </div>
    </div>
            </div><!-- /.container-fluid -->
        </section>
        <!-- /.content -->
    </div>
    <style type="text/css">
        .table .tbl_image {
            width: 10%;
        }
        .table .tbl_image img {
            width: 50%;
        }
    </style>
@endsection

@section('JScript')
    <script>
        $(function () {
            var site_url = $('.site_url').val();
        });
    </script>
@endsection