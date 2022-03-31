@if (session()->has('message') || session()->has('status'))
    <div class="alert alert-success">{{ session()->get('message') }}</div>
@endif

{{--@if ($errors->count() > 0)
    @foreach ($errors->all() as $error)
        <div class="alert alert-danger">{{ $error }}</div>
    @endforeach
@endif--}}

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show text-success mt-2" role="alert">
    <span class="text-msg" style="color: #ffffff !important">
        <strong><i class="icon fa fa-check"></i> Success!</strong> {{session('success')}}</span>
    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
</div>
@endif

@if(session('warning'))
<div class="alert alert-warning alert-dismissible fade show text-warning mt-2" role="alert">
    <strong><i class="icon fa fa-warning"></i> <span style="color: white">Warning!</span> </strong> <span style="color: white">{{session('warning')}}</span>
    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
</div>
@endif

@if(session('error_msg'))
<div class="alert alert-danger alert-dismissible fade show text-danger mt-2" role="alert">
    <strong><i class="icon fa fa-ban"></i> <span style="color: white">Error! </span></strong> <span style="color: white">{{session('error_msg')}}</span>
    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
</div>
@endif

<script>
    setTimeout(function(){
        $('.alert').delay(5000).fadeOut('slow');
    }, 1000);
</script>
