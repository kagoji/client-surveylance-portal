@extends('layouts.master')
@section('css')
    {{--<link rel="stylesheet" href="{{asset('assets/css/custom-new.css')}}">--}}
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

        <!-- Main content -->
        <section class="content">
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
        </section>
        <!-- /.content -->
    </div>

@endsection
