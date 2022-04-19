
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
            <div class="row">
                <div class="col-xs-12">
                    <div class="signupContent">
                        <div class="row">
                            <div class="col-md-6 col-sm-6 col-sx-12">
                                <div class="imgInner">
                                    <div class="logo">
                                        <a href="/"><img src="{{asset('assets/img/signup/logo.png')}}" alt="logo"></a>
                                    </div>
                                    <div class="signupImg">
                                        <img src="{{asset('assets/img/signup/signup.png')}}" alt="signup" class='img-responsive' />
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 col-sm-6 col-sx-12">
                                <div class="signupFormContent">
                                    <div class="signupFormContentInner">
                                        <h3 class="signupTitle text-center"> <span>Log in</span> </h3>
                                        <p class="text-center signupPara">Grow your business with a Customer Satisfaction Survey </p>
                                        <div class=""> @include('layouts.msg')</div>
                                        <div class="signupForm">
                                            {{--<form action="{{ route('login') }}" method="post">--}}
                                            <form action="/login-submit" method="post">
                                            {!! csrf_field() !!}
                                                <div class="row">
                                                    <div class="col-md-12 col-sm-12 col-xs-12">
                                                        <div class="form-group">
                                                            <div class="customInput">
                                                                <div class="icon">
                                                                    <div class="fa fa-envelope"></div>
                                                                </div>
                                                                <input id="email" type="email" placeholder="Email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>
                                                                @error('email')
                                                                <span class="invalid-feedback" role="alert">
                                                                    <strong>{{ $message }}</strong>
                                                                </span>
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
                                                                <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" id="password" value="{{ old('password') }}" placeholder="Password" required  autocomplete="current-password">
                                                                <span id="togglePassword1" style="position: absolute;    top: 0;    right: 0;    height: 100%;    margin: 0;    display: flex;    align-items: center;    width: 30px;    justify-content: center;    cursor: pointer;" type="checkbox" onclick="myFunction('togglePassword1','password')" class="fa fa-fw fa-eye-slash  field-icon toggle-password"></span>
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
                                                        </div>
                                                    </div>
                                                    <div class="col-md-12 col-sm-12 col-xs-12">
                                                        <div class="signupBtnWrap">
                                                            <button class="btn signupBtn"  type="submit">Sign In</button>
                                                        </div>
                                                    </div>
                                                    <div class="alreadyHaveAnAccount text-center">Don't have an account? <a href="/user-registration">Sign up</a></div>
                                                    <div class="alreadyHaveAnAccount text-center"> <a href="/forget-password">I forgot my password</a></div>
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

</body>
</html>






