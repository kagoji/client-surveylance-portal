@extends('layouts_login.master')

@section('content')

<div class="login-box">
    <div class="login-logo">
        <a href="http://live-technologies.net/" target="_blank"><b>SurveyLancer</b></a>
    </div>
    <!-- /.login-logo -->
    <div class="card">
        <div class="card-body login-card-body">
            <p class="login-box-msg">@include('layouts.msg')</p>

            <form action="{{ route('forget-password-otp') }}" method="post">
                @csrf
                <div class="input-group mb-3">
                    <label>Enter Mobile Number</label>
                </div>
                <div class="input-group mb-3">
                    <input type="tel" onkeypress="return onlyNumberKey(event)" value="{{ old('user_mobile') }}" name="user_mobile" class="form-control mob-input" id="user_mobile" placeholder="Mobile Number" required>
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
