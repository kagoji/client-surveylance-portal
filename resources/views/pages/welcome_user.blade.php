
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

<div class="welcomeWrap">
    <div class="welcomeInner">
        <div class="Flower-glad-section" style="text-align:center;">
            <img src="{{asset('assets/img/signup/welcome.svg')}}"  alt="welcome pic" class="welcomeImg">
            <div class="welText">
                <h1 class='welcomeTitle text-center'>Congratulations !!</h1>
                <p class="text-center">Your account is successfully <br> created !!</p>
            </div>
        </div>
    </div>
</div>

<script src="{{asset('plugins/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
<script src="{{asset('plugins/jquery/jquery.min.js')}}"></script>
<!-- jQuery (necessary for Bootstrap's JavaScript plugins) -->
{{--<script src="https://code.jquery.com/jquery-1.12.4.min.js" integrity="sha384-nvAa0+6Qg9clwYCGGPpDQLVpLNn0fRaROjHqs13t4Ggj3Ez50XnGQqc/r8MhnRDZ" crossorigin="anonymous"></script>--}}
{{--<!-- Include all compiled plugins (below), or include individual files as needed -->--}}
{{--<script src="https://stackpath.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js" integrity="sha384-aJ21OjlMXNL5UyIl/XNwTMqvzeRMZH2w8c5cRVpzpU8Y5bApTppSuUkhZXN0VxHd" crossorigin="anonymous"></script>--}}
<script>
    setTimeout(function () {
        // window.location.replace('{{ url('survey') }}');
    }, 5000);
</script>
</body>
</html>






