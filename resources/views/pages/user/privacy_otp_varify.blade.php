@extends('layouts_login.master')

@section('content')
    <section class="content" style="margin-top: 100px">
        <div class="container-fluid">
            <!-- COLOR PALETTE -->
            @include('layouts.msg')

            <div class="card card-warning">
                <div class="card-header" >
                    <h3 style="text-align: center">OTP Verification: {{$otp}}</h3>
                    <h3 style="text-align: center">OTP Send To {{$mob}}</h3>
                    @if(session('error')!='error')
                    {{--<div class="otp-color">Opt Expired After <span class="countdown"></span> Minutes</div>--}}
                        @endif
                    <div>Opt Expired After 5 Minutes</div>
                </div>
                <!-- /.card-header -->
                <div class="card-body">
                    <form action="/submit-privacy-profile-update" method="post" role="form">
                        {!! csrf_field() !!}
                        <!-- input states -->
                        <div class="form-group">
                            <label class="col-form-label" for="inputSuccess"> OTP </label>
                            <input type="text" name="otp_number" class="form-control is-valid" id="inputSuccess" value="{{ old('otp_number') }}" placeholder="Otp" required>
                            @error('otp_number')
                            <div class="alert alert-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="text-center form-group mt-3"><button class="form-control bg-success" type="submit">Submit</button></div>
                    </form>
                    <div class="text-center form-group mt-3"><a href="/edit-profile/{{Auth::user()->id}}"><button class="form-control bg-success" type="submit">Back</button></a></div>
                    <p class="text-center form-group mt-3">Otp not send click here  <a href="/resend-profile-otp">click</a></p>
                </div>
                <!-- /.card-body -->
            </div>
            <!-- /.card -->

            <!-- END TYPOGRAPHY -->
        </div><!-- /.container-fluid -->
    </section>

@endsection

@section('js')
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
    <script>
        var timer2 = "5:00";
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
            //minutes = (minutes < 10) ?  minutes : minutes;
            $('.countdown').html(minutes + ':' + seconds);
            timer2 = minutes + ':' + seconds;
        }, 1000);
    </script>

@endsection
