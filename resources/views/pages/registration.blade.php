@extends('layouts_login.master')

@section('content')
    <div class="signUpWrap">
        <div class="icon_top">
            <img class="" src="{{asset('assets/img/signup/icon_top.png')}}" alt="icon">
        </div>
        <div class="icon_bottom">
            <img class="" src="{{asset('assets/img/signup/icon_bottom.png')}}" alt="icon">
        </div>
        <div class="container">
            <div class="row">
                <div class="col-xs-12">
                    <div class="signupContent">
                        <div class="row">
                            <div class="col-md-6 col-sm-6 col-sx-12">
                                <div class="imgInner">
                                    <div class="logo">
                                        <a href="/"><img src="{{asset('assets/img/signup/logo_old.png')}}" alt="logo"></a>
                                    </div>
                                    <div class="signupImg">
                                        <img src="{{asset('assets/img/signup/signup.png')}}" alt="signup" class='img-responsive' />
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 col-sm-6 col-sx-12">
                                <div class="signupFormContent">
                                <div class="signupFormContentInner">
                                    <h3 class="signupTitle text-center">Create a <span>Free</span> account</h3>
                                    <p class="text-center signupPara">Grow your business with a Customer Satisfaction Survey</p>
                                    <style>
                                        .res-alert-wrap .alert.alert-danger{
                                            position: static !important;
                                            padding-bottom: 20px;
                                        }
                                    </style>
                                    <div class="res-alert-wrap"> @include('layouts.msg')</div>

                                    <div class="signupForm">
                                        <form action="{{route('user-insert')}}" autocomplete="off" id="register" method="post" role="form">
                                        {!! csrf_field() !!}
                                            <div class="row">
                                                <div class="col-md-6 col-sm-12 col-xs-12">
                                                    <div class="form-group">
                                                        <div class="customInput">
                                                            <div class="icon">
                                                                <i class="fa fa-user"></i>
                                                            </div>
                                                            <input type="text" name="fast_name" class="form-control" placeholder="Fast Name" value="{{ old('fast_name') }}" required>
                                                            @error('fast_name')
                                                            <p class="alert alert-danger error-text">{{ $message }}</p>
                                                            @enderror
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-6 col-sm-12 col-xs-12">
                                                    <div class="form-group">
                                                        <div class="customInput">
                                                            <div class="icon">
                                                                <i class="fa fa-user"></i>
                                                            </div>
                                                            <input type="text" name="last_name" class="form-control" value="{{ old('last_name') }}" placeholder="Last Name" required>
                                                            @error('last_name')
                                                            <div class="alert alert-danger">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-12 col-sm-12 col-xs-12">
                                                    <div class="form-group">
                                                        <div class="customInput">
                                                            <div class="icon">
                                                                <div class="fa fa-envelope"></div>
                                                            </div>
                                                            <input type="text" name="email" class="form-control" id="email_mobile" onchange="myInputMobEmail($(this).val())" value="{{ old('email') }}" placeholder="E-mail Or Mobile Number" required>
                                                            @error('email')
                                                            <div class="alert alert-danger">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-12 col-sm-12 col-xs-12" hidden>
                                                    <div class="form-group">
                                                        <div class="customInput">
                                                            <div class="icon">
                                                                <div class="fa fa-envelope"></div>
                                                            </div>
                                                            <input type="email" name="email" class="form-control" id="email" value="{{ old('email') }}" placeholder="E-mail">
                                                            @error('email')
                                                            <div class="alert alert-danger">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-12 col-sm-12 col-xs-12">
                                                    <div class="form-group">
                                                        <div class="customInput">
                                                            <div class="icon">
                                                                <div class="fa fa-phone"></div>
                                                            </div>
                                                            <input type="number" onkeypress="return onlyNumberKey(event)" name="user_mobile" class="form-control" autocomplete="off" id="user_mobile" value="{{ old('user_mobile') }}" placeholder="Mobile Number" required>

                                                            @error('user_mobile')
                                                            <div class="alert alert-danger">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-12 col-sm-12 col-xs-12">
                                                    <div class="form-group">
                                                        <div class="customInput">
                                                            <div class="icon">
                                                                <div class="fa fa-lock"></div>
                                                            </div>
                                                            
                                                            <input type="password" name="password" class="form-control" id="password" value="{{ old('password') }}" placeholder="Password" required>
                                                            <span style="color: red; margin-left: 15px; font-size: 10px; position: absolute;left:0; bottom:-15px">8 character with number, uper & lower case and special character</span>
                                                            <span id="togglePassword1" style="position: absolute;    top: 0;    right: 0;    height: 100%;    margin: 0;    display: flex;    align-items: center;    width: 30px;    justify-content: center;    cursor: pointer;" type="checkbox" onclick="myFunction('togglePassword1','password')" class="fa fa-fw fa-eye-slash  field-icon toggle-password"></span>
                                                            {{--<div class="input-group-append">
                                                                <div class="input-group-text">
                                                                    <span class="fas fa-eye-slash" id="togglePassword"></span>
                                                                    --}}{{--<span class="fas fa-lock"></span>--}}{{--
                                                                </div>
                                                            </div>--}}

                                                            {{-- @error('password')
                                                            <div class="alert alert-danger">{{ $message }}</div>
                                                            @enderror --}}
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-12 col-sm-12 col-xs-12">
                                                    <div class="form-group">
                                                        <div class="customInput">
                                                            <div class="icon">
                                                                <div class="fa fa-lock"></div>
                                                            </div>
                                                            <input type="password" name="confirm_password" class="form-control" id="confirm_password" value="{{ old('confirm_password') }}" placeholder="Confirm Password" required>
                                                            <span id="togglePassword2" style="position: absolute;    top: 0;    right: 0;    height: 100%;    margin: 0;    display: flex;    align-items: center;    width: 30px;    justify-content: center;    cursor: pointer;" type="checkbox" onclick="myFunction('togglePassword2','confirm_password')" class="fa fa-fw fa-eye-slash  field-icon toggle-password"></span>
                                                            @error('confirm_password')
                                                            <div class="alert alert-dangephp r">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-12 col-sm-12 col-xs-12">
                                                    <div class="signupBtnWrap">
                                                        <button class="btn signupBtn"  type="submit">Sign Up</button>
                                                    </div>
                                                </div>
                                                <div class="alreadyHaveAnAccount text-center">All ready have an account? <a href="{{route('login')}}">Sign in</a></div>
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
    <script src="{{asset('plugins/bootstrap/js/bootstrap.bundle.min.js')}}"></script>

@endsection

@section('js')
<script>
    $('#user_mobile').reset();
    $('#user_mobile').val('');
    $('#password').val('');
    $('#confirm_password').val('');
    $('#password').setAttribute( "autocomplete", "off" );

    
    function myInputMobEmail(lkl) {
        var valuee = $('#email_mobile').val();
        // let typr = typeof(lkl);
        // var last4 = valuee.slice(-4);
        let ourSubstring = "@";
        let ourSubstring2 = ".com";
        if (valuee.includes(ourSubstring) && valuee.includes(ourSubstring2)) {
            $('#email').val(valuee);
            $('#user_mobile').val('');
            $('#user_mobile').removeAttr('readonly');
        } else {
            $('#user_mobile').val(valuee);
            $("#user_mobile").attr("readonly",true);
            $('#email').val('');
        }

    }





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






