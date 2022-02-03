@extends('layouts.master')

@section('content')

    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>User</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="/home">Home</a></li>
                            <li class="breadcrumb-item active">User</li>
                        </ol>
                    </div>
                </div>
            </div><!-- /.container-fluid -->
        </section>

        <!-- Main content -->
        <section class="content">
            <div class="container-fluid">
                @include('layouts.msg')
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <div class="row">
                                <div class="col-md-6">
                                <h3 class="card-title">Profile Detail</h3>
                                </div>
                                <div class="col-md-6">
                                    <a href="/edit-profile/{{$user->id}}"><button class="form-control bg-success float-right col-md-6">Edit Profile</button></a>
                                </div>
                                </div>
                            </div>

                        <!-- /.card-header -->
                            <div class="card-body">
                                <div class="form-group row">
                                    <div class="col-sm-6">
                                        <div class="image float-left" >
                                            <img src="{{asset(isset($user->user_profile_image)?$user->user_profile_image:'/dist/img/user2-160x160.jpg')}}" height="80px" width="80px" class="img-circle elevation-2" alt="User Image">

                                        </div>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="col-md-6">
                                        <div class="row">
                                            <label class="col-sm-4 col-form-label" for="inputSuccess"> <h5>User Name:</h5> </label>
                                            <div class="col-sm-8">
                                                <label class="col-sm-12 col-form-label" for="inputSuccess"><h5>{{$user->name}}</h5></label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <label class="col-sm-4 col-form-label" for="inputSuccess"> <h5>Email:</h5> </label>
                                            <div class="col-sm-8">
                                                <label class="col-sm-12 col-form-label" for="inputSuccess"><h5>{{$user->email}}</h5></label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="col-md-6">
                                        <div class="row">
                                            <label class="col-sm-4 col-form-label" for="inputSuccess"> <h5>Phone Number:</h5> </label>
                                            <div class="col-sm-8">
                                                <label class="col-sm-12 col-form-label" for="inputSuccess"><h5>{{$user->user_mobile}}</h5></label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <label class="col-sm-4 col-form-label" for="inputSuccess"> <h5>User Role:</h5> </label>
                                            <div class="col-sm-8">
                                                <label class="col-sm-12 col-form-label" for="inputSuccess"><h5>{{$user->user_role}}</h5></label>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <!-- /.card-body -->

                        </div>
                    </div>
                </div>
            </div><!-- /.container-fluid -->
        </section>
        <!-- /.content -->
    </div>

@endsection
