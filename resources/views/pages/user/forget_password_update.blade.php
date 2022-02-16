@extends('layouts_login.master')

@section('content')

    <style>
        .pass-word{
            border-right:1px solid #ced4da!important;
        }

    </style>

<div class="login-box">
    <div class="login-logo">
        <a href="http://live-technologies.net/" target="_blank"><b>Live Technology</b></a>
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
                    <input type="password" name="password" class="form-control pass-word" id="password" value="{{ old('password') }}" placeholder="Password" required>
                    {{--@error('user_mobile')--}}
                    {{--<div class="alert alert-danger">{{ $message }}</div>--}}
                    {{--@enderror--}}
                </div>
                <div class="input-group mb-3">
                    <label>Update Password</label>
                </div>
                <div class="input-group mb-3">
                    <input type="password" name="confirm_password" class="form-control pass-word" id="confirm_password" value="{{ old('confirm_password') }}" placeholder="Confirm Password" required>
                    {{--@error('user_mobile')--}}
                    {{--<div class="alert alert-danger">{{ $message }}</div>--}}
                    {{--@enderror--}}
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
</div>
<script>
    const togglePassword = document.querySelector("#togglePassword");
    const password = document.querySelector("#password");

    togglePassword.addEventListener("click", function () {
        // toggle the type attribute
        const type = password.getAttribute("type") === "password" ? "text" : "password";
        password.setAttribute("type", type);
        if(type== "password"){
            $("#togglePassword").removeClass("fas fa-eye");
            $("#togglePassword").addClass("fas fa-eye-slash");
        }else{
            $("#togglePassword").removeClass("fas fa-eye-slash");
            $("#togglePassword").addClass("fas fa-eye");
        }
    });
</script>
