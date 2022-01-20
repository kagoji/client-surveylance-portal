@extends('layouts_login.master')

@section('content')
    {{--<div class="content-wrapper">--}}
        <!-- Content Header (Page header) -->

        <!-- Main content -->
        <section class="content">
            <div class="container-fluid col-md-8" style="margin-top: 150px">


                <!-- /.row -->


                <div class="row">

                    <div class="col-md-12">


                                <div class="col-md-12">

                                    <img height="240px" src="{{asset('image/welcome2.jpg')}}">

                                </div>
                                <div class="col-md-12">

                                </div>
                                {{--<button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modal-primary">
                                    Launch Primary Modal
                                </button>--}}
                            </div>
                            <!-- /.card-body -->

                </div>
                <!-- /.row -->


                <!-- /.row -->

                <!-- /.row -->
                <!-- END TYPOGRAPHY -->
            </div><!-- /.container-fluid -->
        </section>

     
@endsection

@section('js')

     <script>
         setTimeout(function () {
             window.location.replace('{{ url('survey') }}');
         }, 5000);
     </script>


@endsection
