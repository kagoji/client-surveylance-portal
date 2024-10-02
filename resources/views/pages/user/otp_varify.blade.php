@extends('layouts_login.master')

@section('content')
    {{--<section class="content" style="margin-top: 100px">
        <div class="container-fluid">
            <!-- COLOR PALETTE -->
            @include('layouts.msg')

            <div class="card card-warning">
                <div class="card-header" >
                    <h3 style="text-align: center">OTP Verification: {{$success}}</h3>
                    @if(session('error')!='error')
                    <div class="otp-color">Opt Expired After <span class="countdown"></span> Minutes</div>
                    <div>OTP Expires After 5 Minutes</div>
                    @endif
                </div>
                <!-- /.card-header -->
                <div class="card-body">
                    <form action="/password-otp-verify" method="post" role="form">
                        {!! csrf_field() !!}
                        <!-- input states -->
                        <div class="form-group">
                            <label class="col-form-label" for="inputSuccess"> OTP </label>
                            <input type="text" name="otp_number" class="form-control" id="inputSuccess" value="{{ old('otp_number') }}" placeholder="OTP" required>
                            @error('otp_number')
                            <div class="alert alert-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="text-center form-group mt-3"><button class="form-control bg-success" type="submit">Submit</button></div>
                    </form>
                    <div class="text-center form-group mt-3"><a href="/forget-password"><button class="form-control bg-success" type="submit">Back</button></a></div>
                    <p class="text-center form-group mt-3">OTP not sent? <a href="/resent-otp">click here</a></p>
                </div>
                <!-- /.card-body -->
            </div>
            <!-- /.card -->

            <!-- END TYPOGRAPHY -->
        </div><!-- /.container-fluid -->
    </section>--}}




    <div class="signUpWrap">
        <div class="icon_top">
            <img class="" src="{{asset('assets/img/signup/icon_top.png')}}" alt="icon">
        </div>
        <div class="icon_bottom">
            <img class="" src="{{asset('assets/img/signup/icon_bottom.png')}}" alt="icon">
        </div>
        <div class="container">
            <div class="row centerContent">
                <div class="col-xs-10">
                    <div class="signupContent">
                        <div class="row">
                            <div class="col-md-12 col-sm-12 col-sx-12">
                                <div class="signupFormContent">
                                    <div class="signupFormContentInner">
                                        <h3 class="signupTitle text-center"> <span>OTP Verification : {{$success}}</span> </h3>
                                        {{-- <p class="text-center signupPara">OTP Expires After 3 Minutes </p> --}}
                                        <div class=""> @include('layouts.msg')</div>
                                        <div class="signupForm">
                                            <input type="hidden" id="otpMobileNum" value="{{$success}}">
                                            <form action="/password-otp-verify" method="post" role="form">
                                                {!! csrf_field() !!}
                                                <div class="row">
                                                    <div class="col-md-12 col-sm-12 col-xs-12">
                                                        <div class="form-group">
                                                            <div class="customInput">
                                                                <input type="number" name="otp_number" max="9999" class="form-control" id="inputSuccess" value="{{ old('otp_number') }}" placeholder="OTP" required oninput="if(this.value.length > 4) this.value = this.value.slice(0, 4);">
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
                                                    <div class="alreadyHaveAnAccount text-center"> <a href="/forget-password">Back Page</a></div>
                                                    <div class="alreadyHaveAnAccount text-center">OTP not sent? <span style="color: #bf4488; font-weight: 600" id="countdown" class="countdown"></span><span class="re-send" id="re-send" hidden><a href="/resent-otp">click here</a></span></div>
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
        var mob = $("#otpMobileNum").val();
            $.ajax({ 
            url: '/otp-time-review',
            method: 'GET',
            data: {
                mobile: mob
            },
            success: function(response) {
                // alert(response.message); // Display success message
                console.log(response); // Log the returned data
                if(response=='expired'){
                    $('#countdown').hide();
                    $('#re-send').show();             
                }else{
                    $('#re-send').hide();
                    $('#countdown').show();        

                }
            },
            error: function(xhr, status, error) {
                console.error(xhr.responseText); // Handle errors
            }
            });
        });
    </script>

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

        console.log(realOtpTime);

        

    });
</script>
    
    
    {{-- <script>

        var timer1 = "0:00";
        var timer2 = "3:01";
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

    </script> --}}

    {{--<script>

        function pretty_time_string(num) {
            return ( num < 10 ? "0" : "" ) + num;
        }

        var start = new Date;

        setInterval(function() {
            var total_seconds = (new Date - start) / 1000;

            var hours = Math.floor(total_seconds / 3600);
            total_seconds = total_seconds % 3600;

            var minutes = Math.floor(total_seconds / 60);
            total_seconds = total_seconds % 60;

            var seconds = Math.floor(total_seconds);

            hours = pretty_time_string(hours);
            minutes = pretty_time_string(minutes);
            seconds = pretty_time_string(seconds);

            var currentTimeString = hours + ":" + minutes + ":" + seconds;

            $('.timer').text(currentTimeString);
        }, 1000);
    </script>--}}

@endsection
