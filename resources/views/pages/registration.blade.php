@extends('layouts_login.master')

@section('content')
    <section class="content" style="margin-top: 100px">
        <div class="container-fluid">
            <!-- COLOR PALETTE -->
            {{--@include('layouts.msg')--}}
            <div class="card card-warning">
                <div class="card-header" >
                    <h3 style="text-align: center">Create a free account</h3>
                    <p style="text-align: center">Allrady have an account? <a href="/login" style="color: #0a53be">login</a></p>
                </div>
                <!-- /.card-header -->
                <div class="card-body">
                    <form action="/user-insert" autocomplete="off" id="register" method="post" role="form">
                        {!! csrf_field() !!}
                        <div class="row">
                            <div class="col-sm-6">
                                <!-- text input -->
                                <div class="form-group">
                                    <label>Fast Name <span style="color: red">*</span></label>
                                    <input type="text" name="fast_name" class="form-control" placeholder="Fast Name" value="{{ old('fast_name') }}" required>
                                    @error('fast_name')
                                    <p class="alert alert-danger">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label>Last Name <span style="color: red">*</span></label>
                                    <input type="text" name="last_name" class="form-control" value="{{ old('last_name') }}" placeholder="Last Name" required>
                                    @error('last_name')
                                    <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted"></small>
                                </div>
                            </div>
                        </div>


                        <!-- input states -->
                        <div class="form-group">
                            <label class="col-form-label" for="inputSuccess"> Email <span style="color: red">*</span></label>
                            <input type="email" name="email" class="form-control" id="inputSuccess" value="{{ old('email') }}" placeholder="Email" required>
                            @error('email')
                            <div class="alert alert-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label class="col-form-label" for="inputSuccess"> Mobile Number <span style="color: red">*</span></label>
                            <input type="tel" onkeypress="return onlyNumberKey(event)" name="user_mobile" class="form-control" autocomplete="off" id="user_mobile" value="{{ old('user_mobile') }}" placeholder="Mobile Number" required>

                            @error('user_mobile')
                            <div class="alert alert-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group ">
                            <label class="col-form-label" for="inputError">Password <span style="color: red">*</span></label>
                            <input type="password" name="password" class="form-control" id="password" value="{{ old('password') }}" placeholder="Password" required>
                            <span id="togglePassword1" style="color: #343a40;margin-right: 15px;float: right; margin-top: -26px;" type="checkbox" onclick="myFunction('togglePassword1','password')" class="fa fa-fw fa-eye-slash  field-icon toggle-password"></span>
                            {{--<div class="input-group-append">
                                <div class="input-group-text">
                                    <span class="fas fa-eye-slash" id="togglePassword"></span>
                                    --}}{{--<span class="fas fa-lock"></span>--}}{{--
                                </div>
                            </div>--}}

                            @error('password')
                            <div class="alert alert-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label class="col-form-label" for="inputError">Confirm Password <span style="color: red">*</span></label>
                            <input type="password" name="confirm_password" class="form-control" id="confirm_password" value="{{ old('confirm_password') }}" placeholder="Confirm Password" required>
                            <span id="togglePassword2" style="color: #343a40;margin-right: 15px;float: right; margin-top: -26px;" type="checkbox" onclick="myFunction('togglePassword2','confirm_password')" class="fa fa-fw fa-eye-slash  field-icon toggle-password"></span>
                            @error('confirm_password')
                            <div class="alert alert-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="text-center form-group mt-3"><button class="form-control bg-success" type="submit">Create Account</button></div>






                    </form>
                </div>
                <!-- /.card-body -->
            </div>
            <!-- /.card -->

            <!-- END TYPOGRAPHY -->
        </div><!-- /.container-fluid -->
    </section>



@endsection

@section('js')
<script>
    $('#user_mobile').reset();
    $('#user_mobile').val('');
    $('#password').val('');
    $('#confirm_password').val('');
    $('#password').setAttribute( "autocomplete", "off" );
</script>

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

