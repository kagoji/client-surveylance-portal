@extends('layouts_login.master')

@section('content')
    <section class="content" style="margin-top: 100px">
        <div class="container-fluid">
            <!-- COLOR PALETTE -->
            @include('layouts.msg')

            <div class="card card-warning">
                <div class="card-header" >
                    <h3 style="text-align: center">OTP Verification: {{$success}}</h3>

                </div>
                <!-- /.card-header -->
                <div class="card-body">
                    <form action="/password-otp-verify" method="post" role="form">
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
                    <div class="text-center form-group mt-3"><a href="/forget-password"><button class="form-control bg-success" type="submit">Back</button></a></div>
                    <p class="text-center form-group mt-3">Otp not send click here  <a href="/resent-otp">click</a></p>
                </div>
                <!-- /.card-body -->
            </div>
            <!-- /.card -->

            <!-- END TYPOGRAPHY -->
        </div><!-- /.container-fluid -->
    </section>

@endsection


