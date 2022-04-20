@extends('layouts_login.master')

@section('content')

    <style>
        .pass-word{
            border-right:1px solid #ced4da!important;
        }

    </style>

{{--<div class="login-box">
    <div class="login-logo">
        <a href="http://live-technologies.net/" target="_blank"><b>SurveyLancer</b></a>
    </div>
    <!-- /.login-logo -->
    <div class="card">
        <div class="card-body login-card-body">
            <p class="login-box-msg">@include('layouts.msg')</p>

            <form action="{{ route('update-password-submit') }}" method="post">
                @csrf
                <div class="input-group mb-3">
                    <label>New Password</label>
                </div>
                <div class="input-group mb-3">
                    <input type="password" name="password" style="position: relative;z-index: 0" class="form-control pass-word" id="password" value="{{ old('password') }}" placeholder="Password" required>
                    <span id="togglePassword1" style="color: #343a40;margin-right: 15px;float: right; margin-top: 10px;position: absolute;right: 0" type="checkbox" onclick="myFunction('togglePassword1','password')" class="fa fa-fw fa-eye-slash  field-icon toggle-password"></span>
                    --}}{{--@error('user_mobile')--}}{{--
                    --}}{{--<div class="alert alert-danger">{{ $message }}</div>--}}{{--
                    --}}{{--@enderror--}}{{--
                </div>
                <div class="input-group mb-3">
                    <label>Update Password</label>
                </div>
                <div class="input-group mb-3">
                    <input type="password" style="position: relative; z-index: 0" name="confirm_password" class="form-control pass-word" id="confirm_password" value="{{ old('confirm_password') }}" placeholder="Confirm Password" required>
                    <span id="togglePassword2" style="color: #343a40;margin-right: 15px;float: right; margin-top: 10px;position: absolute;right: 0;" type="checkbox" onclick="myFunction('togglePassword2','confirm_password')" class="fa fa-fw fa-eye-slash  field-icon toggle-password"></span>
                    --}}{{--@error('user_mobile')--}}{{--
                    --}}{{--<div class="alert alert-danger">{{ $message }}</div>--}}{{--
                    --}}{{--@enderror--}}{{--
                </div>

                <div class="row">
                    <!-- /.col -->
                    <div class="col-4">
                        <button type="submit" class="btn btn-primary btn-block">Submit</button>
                    </div>
                    <!-- /.col -->
                </div>
            </form>

        </div>
        <!-- /.login-card-body -->
    </div>
</div>--}}




    <div class="signUpWrap">
        <div class="icon_top">
            <img class="" src="{{asset('assets/img/signup/icon_top.png')}}" alt="icon">
        </div>
        <div class="icon_bottom">
            <img class="" src="{{asset('assets/img/signup/icon_bottom.png')}}" alt="icon">
        </div>
        <div class="container">
            <div class="row centerContent">
                <div class="col-xs-6">
                    <div class="signupContent">
                        <div class="row">
                            <div class="col-md-12 col-sm-12 col-sx-12">
                                <div class="signupFormContent">
                                    <div class="signupFormContentInner">
                                        <h3 class="signupTitle text-center"> <span>Forgot password </span> </h3>
                                        <p class="text-center signupPara">Enter Password </p>
                                        <div class=""> @include('layouts.msg')</div>
                                        <div class="signupForm">
                                            <form action="{{ route('update-password-submit') }}" method="post">
                                                {!! csrf_field() !!}
                                                <div class="row">
                                                    <div class="col-md-12 col-sm-12 col-xs-12">
                                                        <div class="form-group">
                                                            <div class="customInput">
                                                                <input type="password" name="password" style="position: relative;z-index: 0" class="form-control pass-word" id="password" value="{{ old('password') }}" placeholder="New Password" required>
                                                                <span id="togglePassword1" style="color: #343a40;margin-right: 15px;float: right; margin-top: -32px;position: absolute;right: 0" type="checkbox" onclick="myFunction('togglePassword1','password')" class="fa fa-fw fa-eye-slash  field-icon toggle-password"></span>
                                                                @error('password')
                                                                <div class="alert alert-danger">{{ $message }}</div>
                                                                @enderror
                                                            </div>
                                                        </div>

                                                        <div class="form-group">
                                                            <div class="customInput">
                                                                <input type="password" style="position: relative; z-index: 0" name="confirm_password" class="form-control pass-word" id="confirm_password" value="{{ old('confirm_password') }}" placeholder="Confirm Password" required>
                                                                <span id="togglePassword2" style="color: #343a40;margin-right: 15px;float: right; margin-top: -32px;position: absolute;right: 0;" type="checkbox" onclick="myFunction('togglePassword2','confirm_password')" class="fa fa-fw fa-eye-slash  field-icon toggle-password"></span>
                                                                @error('confirm_password')
                                                                <div class="alert alert-danger">{{ $message }}</div>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-12 col-sm-12 col-xs-12">
                                                        <div class="signupBtnWrap">
                                                            <button class="btn signupBtn"  type="submit">Submit</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('js')
<script>
    // toggle password

    function myFunction(togle,id) {
        var toggle = "#"+togle;
        var input_id = "#"+id;
        const togglePassword1 = document.querySelector(toggle);
        const password = document.querySelector(input_id);

        // toggle the type attribute
        const type = password.getAttribute("type") === "password" ? "text" : "password";
        password.setAttribute("type", type);
        if(type== "password"){
            $(toggle).removeClass("fas fa-eye");
            $(toggle).addClass("fas fa-eye-slash");
        }else{
            $(toggle).removeClass("fas fa-eye-slash");
            $(toggle).addClass("fas fa-eye");
        }
    }
</script>
@endsection
