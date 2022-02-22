@extends('layouts.master')

@section('content')

    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="default-colour">Create Question</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            {{--<li class="breadcrumb-item"><a href="#">Home</a></li>
                            <li class="breadcrumb-item active">Question</li>--}}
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
                            @include('layouts.msg')
                            <div class="row">
                                <div class="col-md-12">
                                    <p style="text-align: center; margin-top: 10px">Please Select Campaign</p>

                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-12">
                                    <div class="card-body">
                                        <form id="campaign_data" action="/question/create" method="get" enctype="multipart/form-data">
                                            <div class="modal-body">
                                                {!! csrf_field() !!}

                                                <div class="form-group row">
                                                    <label class="col-sm-4 col-form-label" for="inputSuccess"> Campaign <span style="color: red">*</span></label>
                                                    <div class="col-sm-8">
                                                        <select class="custom-select" name="campaign_category" id="campaign_category" required>
                                                            <option value="">Select</option>
                                                            @foreach($campaigns as $campaign)
                                                                <option value="{{$campaign->id}}">{{$campaign->campaign_title}}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    <input type="hidden" value="new_campaign" name="new_campaign">
                                                </div>
                                            </div>
                                            <div class="right" style="margin-right: 15px;">
                                                <button type="submit" id="survey_info" class="btn custom-btn float-right">Create</button>
                                            </div>
                                        </form>
                                    </div>
                                    <!-- /.card -->
                                </div>
                                <!-- ./col -->

                                <!-- ./col -->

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
