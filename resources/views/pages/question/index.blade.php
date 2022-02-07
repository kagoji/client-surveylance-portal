@extends('layouts.master')

@section('content')

    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>Question</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="/home">Home</a></li>
                            <li class="breadcrumb-item active">Question</li>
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
                            <div class="row">
                                <div class="col-md-12">
                                    <p style="text-align: center; margin-top: 10px">CREATE QUESTIONNAIRE</p>
                                    <p style="text-align: center"><b>How do you want to create questionnaire?</b></p>

                                </div>
                            </div>

                            <div class="row">

                                <div class="col-md-4">
                                    <a href="/question-campaign">
                                        <div class="card">
                                            <div class="card-header">
                                                <h3 class="card-title">
                                                    <i class="fas fa-text-width"></i>
                                                    Start from scratch
                                                </h3>
                                            </div>
                                            <!-- /.card-header -->
                                            <div class="card-body">
                                                <p>
                                    <span>A wonderful serenity has taken possession of my entire soul,
                                        like these sweet mornings of spring which I enjoy with my whole heart.</span>
                                                </p>
                                                {{--<button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modal-primary">
                                                    Launch Primary Modal
                                                </button>--}}
                                            </div>
                                            <!-- /.card-body -->
                                        </div>
                                    </a>
                                    <!-- /.card -->
                                </div>
                                <!-- ./col -->
                                <div class="col-md-4">
                                    <a href="#">
                                        <div class="card">
                                            <div class="card-header">
                                                <h3 class="card-title">
                                                    <i class="fas fa-text-width"></i>
                                                    Strat from template
                                                </h3>
                                            </div>
                                            <!-- /.card-header -->
                                            <div class="card-body">
                                                <p>
                                    <span>A wonderful serenity has taken possession of my entire soul,
                                        like these sweet mornings of spring which I enjoy with my whole heart.</span>
                                                </p>
                                            </div>
                                            <!-- /.card-body -->
                                        </div>
                                    </a>
                                    <!-- /.card -->
                                </div>
                                <!-- ./col -->
                                <div class="col-md-4">
                                    <a href="#">
                                        <div class="card">
                                            <div class="card-header">
                                                <h3 class="card-title">
                                                    <i class="fas fa-text-width"></i>
                                                    Build it for me
                                                </h3>
                                            </div>
                                            <!-- /.card-header -->
                                            <div class="card-body">
                                                <p>
                                    <span>A wonderful serenity has taken possession of my entire soul,
                                        like these sweet mornings of spring which I enjoy with my whole heart.</span>
                                                </p>

                                            </div>
                                            <!-- /.card-body -->
                                        </div>
                                    </a>
                                    <!-- /.card -->
                                </div>

                                <div class="col-md-12 inh-background">
                                    <a href="/question">
                                    <div class="card">
                                        <button class="custom-btn">Question List</button>
                                    </div>
                                    </a>
                                </div>

                                <!-- ./col -->
                            </div>
                            <!-- /.card-body -->

                        </div>
                    </div>
                </div>
            </div><!-- /.container-fluid -->
        </section>
        <!-- /.content -->
    </div>

@endsection
