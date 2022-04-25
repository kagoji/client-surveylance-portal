@extends('layouts.master')

@section('content')

    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-md-6">
                        <h1 class="default-colour">Profile</h1>
                    </div>
                    <div class="col-md-6">
                        <ol class="breadcrumb float-sm-right">
                            {{--<li class="breadcrumb-item"><a href="/home">Home</a></li>
                            <li class="breadcrumb-item active">Profile</li>--}}
                        </ol>
                    </div>
                </div>
            </div><!-- /.container-fluid -->
        </section>

        <!-- Main content -->
        <section class="content profile-content">
            <div class="container-fluid">
                @include('layouts.msg')
                {{--<div class="row">--}}
                {{--<div class="col-md-12">--}}

                <div class="row">
                    <div class="col-md-4 col-sm-12">
                        <div class="card">


                            <!-- /.card-header -->
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-12 d-flex justify-content-center text-center">
                                        <div class="image" >
                                            <img src="{{asset(isset($user->user_profile_image)?$user->user_profile_image:'/assets/images/profile.png')}}" height="172px" width="172px" class="img-circle elevation-2" style="margin-bottom: 28px" alt="User Image">
                                        </div>
                                    </div>

                                    <div class="col-md-12  text-center">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <label class="col-md-12 col-form-label pl-0 default-colour" for="inputSuccess"><h5>{{ ucwords(strtolower($user->name))  }}</h5></label>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <label class="col-md-12 col-form-label pl-0" for="inputSuccess"><h5>{{$user->user_mobile}}</h5></label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                            <!-- /.card-body -->

                        </div>
                    </div>
                    <div class="col-md-8 col-sm-12">
                        <div class="card">
                            <div class="card-header">
                                <div class="row">
                                    <div class="col-md-6">
                                        <h3 class="card-title">Profile Detail</h3>
                                    </div>
                                    <div class="col-md-6">
                                        <a href="/edit-profile/{{$user->id}}"><button class="custom-btn float-right">Edit Profile</button></a>
                                    </div>
                                </div>
                            </div>

                            <!-- /.card-header -->
                            <div class="card-body">
                                <div class="row">


                                    <div class="col-md-12">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="row">
                                                    <label class="col-md-3 col-form-label" for="inputSuccess"> <h5>User Name:</h5> </label>
                                                    <div class="col-md-8">
                                                        <input type="text" class="form-control profileInputField" value="{{ucwords(strtolower($user->name))}}" readonly>
                                                        {{--<label class="col-md-12 col-form-label pl-0" for="inputSuccess"><h5>{{$user->name}}</h5></label>--}}
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="row">
                                                    <label class="col-md-3 col-form-label" for="inputSuccess"> <h5>Email:</h5> </label>
                                                    <div class="col-md-8">
                                                        <input type="text" class="form-control profileInputField" value="{{$user->email}}" readonly>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="row">
                                                    <label class="col-md-3 col-form-label" for="inputSuccess"> <h5>Phone Number:</h5> </label>
                                                    <div class="col-md-8">
                                                        <input type="text" class="form-control profileInputField" value="{{$user->user_mobile}}" readonly>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="row">
                                                    <label class="col-md-3 col-form-label" for="inputSuccess"> <h5>Designation:</h5> </label>
                                                    <div class="col-md-8">
                                                        <input type="text" class="form-control profileInputField" value="{{isset($user->designation)?$user->designation:''}}" readonly>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="row">
                                                    <label class="col-md-3 col-form-label" for="inputSuccess"> <h5>Company:</h5> </label>
                                                    <div class="col-md-8">
                                                        <input type="text" class="form-control profileInputField" value="{{isset($user->company)?$user->company:''}}" readonly>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- /.card-body -->

                        </div>
                    </div>
                </div>
                {{--</div>--}}
                {{--</div>--}}
            </div><!-- /.container-fluid -->
        </section>
        <!-- /.content -->
    </div>

@endsection
