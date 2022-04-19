
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these tags -->
    <title>SurveyLancer</title>
    <!-- Bootstrap -->
    <link rel="stylesheet" href="{{asset('plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css')}}">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="{{asset('assets/css/custom-new.css')}}">

</head>
<body>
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
                                        <h3 class="signupTitle text-center"> <span>OTP Verification</span> </h3>
                                        <p class="text-center signupPara">OTP Expires After 5 Minutes </p>
                                        <div class=""> @include('layouts.msg')</div>
                                        <div class="signupForm">
                                            <form action="/otp-verify" method="post" role="form">
                                            {!! csrf_field() !!}
                                                <div class="row">
                                                    <div class="col-md-12 col-sm-12 col-xs-12">
                                                        <div class="form-group">
                                                            <div class="customInput">
                                                            <input type="text" name="otp_number" class="form-control" id="inputSuccess" value="{{ old('otp_number') }}" placeholder="OTP" required>
                                                            @error('otp_number')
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
                                                    <div class="alreadyHaveAnAccount text-center"> <a href="/">Back Page</a></div>
                                                    <div class="alreadyHaveAnAccount text-center">OTP not sent? <a href="/resend-register-otp">click here</a></div>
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

    <script src="{{asset('plugins/jquery/jquery.min.js')}}" ></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@3.4.1/dist/js/bootstrap.min.j"></script>

    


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
</script>

</body>
</html>






