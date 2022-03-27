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
                        <h1 class="default-colour">Edit Profile</h1>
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
                                <div class="row">
                                    <div class="card col-md-6" style="margin: 10px">
                                        <div class="card-header">
                                            <h3>General Info</h3>
                                        </div>
                                        <form id="campaign_data" action="/profile-update" method="post" enctype="multipart/form-data">
                                            <div class="modal-body">
                                                {!! csrf_field() !!}
                                                {{--<input type="hidden" name="campaign_id" value="{{$user->id}}">--}}
                                                <div class="form-group row">
                                                    <?php
                                                    //                                                    $myName = explode(' ', $user->name);
                                                    $name = explode(' ', $user->name);
                                                    $total_name_count = count($name);
                                                    $name_count = intval(count($name)/2);
                                                    $fast_name = '';
                                                    $last_name = '';

                                                    for($i = 0; $i < $name_count; $i++) {
                                                        $fast_name .= $name[$i]." ";
                                                    }

                                                    for($i=$name_count;$i<=$total_name_count-1;$i++){
                                                        $last_name .= $name[$i]." ";
                                                    }

                                                    ?>
                                                    <label class="col-sm-4 col-form-label" for="inputSuccess"> Fast Name <span style="color: red">*</span></label>
                                                    <div class="col-sm-8">
                                                        <input type="text" value="{{ old('fast_name',isset($fast_name)?$fast_name:'') }}" name="fast_name" class="form-control" id="fast_name" placeholder="Fast Name" required>
                                                        @error('fast_name')
                                                        <div class="alert alert-danger">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>

                                                <div class="form-group row">
                                                    <label class="col-sm-4 col-form-label" for="inputSuccess"> Last Name <span style="color: red">*</span></label>
                                                    <div class="col-sm-8">
                                                        <input type="text" value="{{ old('last_name',isset($last_name)?$last_name:'') }}" name="last_name" class="form-control " id="last_name" placeholder="Last Name" required>
                                                        @error('last_name')
                                                        <div class="alert alert-danger">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="form-group row">
                                                    <label class="col-sm-4 col-form-label" for="inputSuccess"> Designation</label>
                                                    <div class="col-sm-8">
                                                        <input type="text" value="{{ old('designation',isset($user->designation)?$user->designation:'') }}" name="designation" class="form-control " id="designation" placeholder="Designation">
                                                        @error('designation')
                                                        <div class="alert alert-danger">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="form-group row">
                                                    <label class="col-sm-4 col-form-label" for="inputSuccess"> Company</label>
                                                    <div class="col-sm-8">
                                                        <input type="text" value="{{ old('company',isset($user->company)?$user->company:'') }}" name="company" class="form-control " id="company" placeholder="Company">
                                                        @error('company')
                                                        <div class="alert alert-danger">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>



                                                <div class="form-group row">
                                                    <label class="col-sm-4 col-form-label" for="inputSuccess"> Image </label>
                                                    <div class="col-sm-4">
                                                        <input type="file" name="user_profile_image" class="form-control" id="user_profile_image" placeholder="Profile Image" accept="image/png, image/gif, image/jpeg" >
                                                        @error('user_profile_image')
                                                        <div class="alert alert-danger">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                    <div class="col-sm-4">
                                                        <div class="image" >
                                                            <img src="{{asset($user->user_profile_image?$user->user_profile_image:'assets/images/profile.png')}}" height="80px" width="80px" id="profile_image" class="img-circle elevation-2" alt="User Image">

                                                        </div>
                                                    </div>
                                                </div>


                                            </div>
                                            <div class="modal-footer justify-content-end">
                                                <button type="submit" id="survey_info" class="btn custom-btn float-right">Update</button>
                                            </div>
                                        </form>
                                    </div>
                                    <div class="card col-md-5" style="margin: 10px">
                                        <div class="card-header">
                                            <h3>Cantact Info</h3>
                                        </div>
                                        <form id="campaign_data" action="/privacy-profile-update" method="post" enctype="multipart/form-data">
                                            <div class="modal-body privacy-profile-content">
                                                {!! csrf_field() !!}
                                                {{--<input type="hidden" name="campaign_id" value="{{$user->id}}">--}}

                                                <div class="form-group row">
                                                    <label class="col-form-label col-sm-4" for="inputSuccess"> Email <span style="color: red">*</span></label>
                                                    <div class="col-sm-8">
                                                        <input type="email" value="{{ old('email',$user->email) }}" name="email" class="form-control " id="email" placeholder="Email" required>
                                                        @error('email')
                                                        <div class="alert alert-danger">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>

                                                <div class="form-group row">
                                                    <label class="col-sm-4 col-form-label" for="inputSuccess"> Mobile Number <span style="color: red">*</span></label>
                                                    <div class="col-sm-8">
                                                        <input type="text" onkeypress="return onlyNumberKey(event)" value="{{ old('user_mobile',$user->user_mobile) }}" name="user_mobile" class="form-control" id="user_mobile" placeholder="Mobile Number" required>
                                                        @error('user_mobile')
                                                        <div class="alert alert-danger">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>

                                                <div class="form-group row">
                                                    <label class="col-sm-4 col-form-label" for="inputSuccess">  </label>
                                                    <div class="col-sm-8">
                                                        @error('')
                                                        <div class="alert alert-danger">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>

                                                <div class="form-group row">
                                                    <label class="col-sm-4 col-form-label" for="inputSuccess">  </label>
                                                    <div class="col-sm-8">
                                                        @error('')
                                                        <div class="alert alert-danger">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>

                                                <div class="form-group row">
                                                    <label class="col-sm-4 col-form-label" for="inputSuccess">  </label>
                                                    <div class="col-sm-8">
                                                        @error('')
                                                        <div class="alert alert-danger">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="modal-footer justify-content-end">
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
