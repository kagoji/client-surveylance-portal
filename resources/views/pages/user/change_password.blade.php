@extends('layouts.master')
@section('css')
    <link rel="stylesheet" href="{{asset('plugins/daterangepicker/daterangepicker.css')}}">
@endsection
@section('content')

    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="default-colour">Change Password</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            {{--<li class="breadcrumb-item"><a href="/home">Home</a></li>--}}
                            {{--<li class="breadcrumb-item active">User</li>--}}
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
                            {{--<div class="card-header">
                                <h3 class="card-title">Profile Edit</h3>
                            </div>--}}

                        @include('layouts.msg')

                        <!-- /.card-header -->
                            <div class="card-body">
                                <div class="row justify-content-center">
                                    <div class="card col-md-6" style="margin: 10px">
                                        {{--<div class="card-header">
                                            <h3>General Info</h3>
                                        </div>--}}
                                        <form id="campaign_data" action="/update-password" method="post" enctype="multipart/form-data">
                                            <div class="modal-body">
                                                {!! csrf_field() !!}
                                                {{--<input type="hidden" name="campaign_id" value="{{$user->id}}">--}}
                                                <div class="form-group row">
                                                    <label class="col-sm-4 col-form-label" for="inputSuccess"> Old Password <span style="color: red">*</span></label>
                                                    <div class="col-sm-8">
                                                        <input type="password" value="{{ old('old_password')}}" name="old_password" class="form-control" id="old_password" placeholder="Old Password" required>
                                                        @error('old_password')
                                                        <div class="alert alert-danger">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="form-group row">
                                                    <label class="col-sm-4 col-form-label" for="inputSuccess"> Password <span style="color: red">*</span></label>
                                                    <div class="col-sm-8">
                                                        <input type="password" value="{{ old('password')}}" name="password" class="form-control" id="password" placeholder="Password" required>
                                                        @error('password')
                                                        <div class="alert alert-danger">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="form-group row">
                                                    <label class="col-sm-4 col-form-label" for="inputSuccess"> Confirm Password <span style="color: red">*</span></label>
                                                    <div class="col-sm-8">
                                                        <input type="password" value="{{ old('confirm_password')}}" name="confirm_password" class="form-control" id="confirm_password" placeholder="Confirm Password" required>
                                                        @error('confirm_password')
                                                        <div class="alert alert-danger">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>


                                            </div>
                                            <div class="modal-footer justify-content-between">
                                                <button type="submit" id="survey_info" class="btn custom-btn float-right">Update</button>
                                            </div>
                                        </form>
                                    </div>

                                </div>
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

@section('js')

    <script src="{{asset('plugins/select2/js/select2.full.min.js')}}"></script>
    <script src="{{asset('plugins/daterangepicker/daterangepicker.js')}}"></script>
    {{--<script src="{{asset('plugins/bootstrap4-duallistbox/jquery.bootstrap-duallistbox.min.js')}}"></script>
    <script src="{{asset('plugins/inputmask/jquery.inputmask.min.js')}}"></script>
    <script src="{{asset('plugins/bootstrap-colorpicker/js/bootstrap-colorpicker.min.js')}}"></script>
    <script src="{{asset('plugins/bootstrap-switch/js/bootstrap-switch.min.js')}}"></script>
    <script src="{{asset('plugins/bs-stepper/js/bs-stepper.min.js')}}"></script>
    <script src="{{asset('plugins/dropzone/min/dropzone.min.js')}}"></script>
    <script src="{{asset('dist/js/adminlte.min.js')}}"></script>
    <script src="{{asset('dist/js/demo.js')}}"></script>--}}

    <script type="text/javascript">

        $('#reservationdate').datetimepicker({
            format: 'L'
        });
        $('#reservationdate2').datetimepicker({
            format: 'L'
        });

        user_profile_image.onchange = evt => {
            const [file] = user_profile_image.files
            if (file) {
                profile_image.src = URL.createObjectURL(file)
            }
        }

        $(document).ready(function() {

            $("#campaign_start_date").change(function () {
                var campaign_start_date = $("#campaign_start_date").val();
                $("#campaign_end_date").attr("min", campaign_start_date);
            });
        });

    </script>


@endsection
