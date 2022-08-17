@extends('layouts_login.master')

@section('content')
<div class="signUpWrap forgotPassWrap">
    <div class="icon_top">
        <img class="" src="{{asset('assets/img/signup/icon_top.png')}}" alt="icon">
    </div>
    <div class="icon_bottom">
        <img class="" src="{{asset('assets/img/signup/icon_bottom.png')}}" alt="icon">
    </div>
    <div class="container">
        <div class="logo text-center">
            <a href="/"><img src="{{asset('assets/img/signup/logo.png')}}" alt="logo"></a>
        </div>
        <div class="row centerContent">
            <div class="col-xs-10">
                <div class="signupContent">
                    <div class="row">
                        <div class="col-md-12 col-sm-12 col-sx-12">
                            <div class="signupFormContent">
                                <div class="signupFormContentInner">
                                    <h3 class="signupTitle text-center"> <span>Forgot password </span> </h3>
                                    <p class="text-center signupPara">Select Email Or Mobile Number </p>
                                    <div class=""> @include('layouts.msg')</div>
                                    <div class="signupForm">
                                        <form action="{{ route('forget-password-otp') }}" method="post">
                                            {!! csrf_field() !!}
                                            <div class="row">
                                                <div class="col-md-12 col-sm-12 col-xs-12">
                                                    <div class="form-group">
                                                        <div class="customInput text-center">
                                                            <input type="radio" onclick="myInputMobEmail($(this).val())" id="age1" name="age" value="email" checked>
                                                            <label for="age1">Email</label>
                                                            <input type="radio" onclick="myInputMobEmail($(this).val())" id="age2" name="age" value="user_mobile">
                                                            <label for="age2">Phone Number</label>

                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-12 col-sm-12 col-xs-12" id="email-content">
                                                    <div class="form-group">
                                                        <div class="customInput">
                                                            <input type="email" onkeypress="return onlyNumberKey(event)"  value="{{ old('email') }}" name="email" class="form-control mob-input" id="email" placeholder="Enter Email" required>
                                                            @error('email')
                                                            <div class="alert alert-danger">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-12 col-sm-12 col-xs-12" id="phone-content" hidden>
                                                    <div class="form-group">
                                                        <div class="customInput">
                                                            <input type="tel" onkeypress="return onlyNumberKey(event)" value="{{ old('user_mobile') }}" name="user_mobile" class="form-control mob-input" id="user_mobile" placeholder="Enter Mobile Number">
                                                            @error('user_mobile')
                                                            <div class="alert alert-danger">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-12 col-sm-12 col-xs-12">
                                                    <div class="signupBtnWrap">
                                                        <button class="btn signupBtn" type="submit">Submit</button>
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
        <p class="gotoLogin text-center">
            <a href="/login"> <i class="fa fa-angle-left"></i> Go to login </a>
        </p>
    </div>
</div>


@endsection

@section('js')

<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
<script>
    var timer2 = "5:01";
    var interval = setInterval(function() {


        var timer = timer2.split(':');
        //by parsing integer, I avoid all extra string processing
        var minutes = parseInt(timer[0], 10);
        var seconds = parseInt(timer[1], 10);
        --seconds;
        minutes = (seconds < 0) ? --minutes : minutes;
        if (minutes == 0 && seconds == 0)
            // {
            clearInterval(interval);
        // }
        seconds = (seconds < 0) ? 59 : seconds;
        seconds = (seconds < 10) ? '0' + seconds : seconds;
        //minutes = (minutes < 10) ?  minutes : minutes;
        $('.countdown').html(minutes + ':' + seconds);
        timer2 = minutes + ':' + seconds;
    }, 10);


    function myInputMobEmail(data) {
        if (data == 'email') {
            $('#email-content').removeAttr('hidden');
            $("#phone-content").attr("hidden",true);
            $('#user_mobile').removeAttr('required');
            $("#email").attr("required",true);
            $("#user_mobile").val("");
        } else {
            $('#phone-content').removeAttr('hidden');
            $("#email-content").attr("hidden",true);
            $('#email').removeAttr('required');
            $("#user_mobile").attr("required",true);
            $("#email").val("");
        }

    }
</script>

@endsection