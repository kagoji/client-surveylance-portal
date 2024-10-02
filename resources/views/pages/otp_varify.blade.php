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
                                        <h3 class="signupTitle text-center"> <span>OTP Verification</span> </h3>
                                        <?php 
                                        $data = Session::get('user_date');
                                        // print_r($data[0]['user_mobile']);exit;
                                        ?>
                                        <p class="text-center signupPara">Your OTP send to {{$data[0]['user_mobile']}} </p>
                                        {{-- <p class="text-center signupPara">OTP Expires After 5 Minutes </p> --}}
                                        <div class=""> @include('layouts.msg')</div>
                                        <div class="signupForm">
                                            <form action="/otp-verify" method="post" role="form">
                                            {!! csrf_field() !!}

                                            <input type="hidden" id="otpMobileNum" value="{{$data[0]['user_mobile']}}">
                                                <div class="row">
                                                    <div class="col-md-12 col-sm-12 col-xs-12">
                                                        <div class="form-group">
                                                            <div class="customInput">
                                                            <input type="number" name="otp_number" class="form-control" id="inputSuccess" value="{{ old('otp_number') }}" placeholder="OTP" required oninput="if(this.value.length > 4) this.value = this.value.slice(0, 4);">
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
                                                    <div class="alreadyHaveAnAccount text-center"> Resent OTP <span style="color: #bf4488; font-weight: 600" id="countdown" class="countdown"></span><span hidden class="re-send" id="re-send"><a href="/resend-register-otp">click here</a></span></div>
                                                    <div class="alreadyHaveAnAccount text-center"> <a href="/">Back Page</a></div>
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


@endsection

@section('js')

<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>

<script>
    $(document).ready(function(){
        // var realOtpTime = '';
    var mob = $("#otpMobileNum").val();
        $.ajax({ 
        url: '/otp-time-count',
        method: 'GET',
        data: {
            mobile: mob
        },
        success: function(response) {
            // alert(response.message); // Display success message
            console.log(response); // Log the returned data
            var realOtpTime = response;

            var timer1 = "0:00";
        // var timer2 = "3:01";
        var timer2 = realOtpTime;
        console.log(timer2);
        var interval = setInterval(function() {


            var timer = timer2.split(':');
            //by parsing integer, I avoid all extra string processing
            var minutes = parseInt(timer[0], 10);
            var seconds = parseInt(timer[1], 10);
            --seconds;
            minutes = (seconds < 0) ? --minutes : minutes;
            if (minutes == 0 && seconds == 0) clearInterval(interval);
            seconds = (seconds < 0) ? 59 : seconds;
            seconds = (seconds < 10) ? '0' + seconds : seconds;
            // minutes = (minutes < 10) ?  minutes : minutes;
            $('.countdown').html(minutes + ':' + seconds);
            timer2 = minutes + ':' + seconds;
        }, 1000);

        setInterval(function() {
            if(timer2 == timer1) {
                // alert('ok');
                $('#countdown').hide();
                $('#re-send').show();
            }
            $('.countdown').html(timer2);
        }, 1000);


            // if(response=='expired'){
            //     $('#countdown').hide();
            //     $('#re-send').show();             
            // }else{
            //     $('#re-send').hide();
            //     $('#countdown').show();        

            // }
        },
        error: function(xhr, status, error) {
            console.error(xhr.responseText); // Handle errors
        }
        });

        // console.log(realOtpTime);

        

    });
</script>
<script>
    /*var timer1 = "0:00";
    var timer2 = "1:01";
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
    }, 10);*/


    // var timer1 = "0:00";
    // var timer2 = "3:01";
    // var interval = setInterval(function() {


    //     var timer = timer2.split(':');
    //     //by parsing integer, I avoid all extra string processing
    //     var minutes = parseInt(timer[0], 10);
    //     var seconds = parseInt(timer[1], 10);
    //     --seconds;
    //     minutes = (seconds < 0) ? --minutes : minutes;
    //     if (minutes == 0 && seconds == 0) clearInterval(interval);
    //     seconds = (seconds < 0) ? 59 : seconds;
    //     seconds = (seconds < 10) ? '0' + seconds : seconds;
    //     // minutes = (minutes < 10) ?  minutes : minutes;
    //     $('.countdown').html(minutes + ':' + seconds);
    //     timer2 = minutes + ':' + seconds;
    // }, 1000);

    // setInterval(function() {
    //     if(timer2 == timer1) {
    //         // alert('ok');
    //         $('#countdown').hide();
    //         $('#re-send').show();
    //     }
    //     $('.countdown').html(timer2);
    // }, 1000);


</script>

@endsection






