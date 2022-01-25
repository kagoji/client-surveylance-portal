@extends('layouts.master')

@section('content')

    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>Campaign</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="/home">Home</a></li>
                            <li class="breadcrumb-item active">Campaign</li>
                        </ol>
                    </div>
                </div>
            </div><!-- /.container-fluid -->
        </section>

        <!-- Main content -->
        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Campaign List</h3>
                                <a href="/campaign/create"><button class="form-control bg-success float-right col-md-2">Create New</button></a>
                            </div>
                        @include('layouts.msg')
                            <!-- /.card-header -->
                            <div class="card-body">
                                <table class="table table-bordered">
                                    <thead>
                                    <tr>
                                        <th style="width: 10px">#</th>
                                        <th>Name</th>
                                        <th>Title</th>
                                        <th>Category</th>
                                        <th>Start date</th>
                                        <th>End date</th>
                                        <th style="width: 160px">Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @forelse($campaigns as $campaign)
                                    <tr>
                                        <td>1.</td>
                                        <td>{{$campaign->campaign_name}}</td>
                                        <td>{{$campaign->campaign_title}}</td>
                                        <td>{{$campaign->getCategory->category_name??''}}</td>
                                        <td>{{$campaign->campaign_start_date}}</td>
                                        <td>{{$campaign->campaign_end_date}}</td>
                                        <td>
                                            <form action="/campaign/{{$campaign->id}}" method="POST">
                                                @csrf
                                                @method('delete')
                                                @if($campaign->campaign_status==1)
                                                    <a class="btn-sm btn-success" href="/campaign/{{$campaign->id}}?active=1">Active</a>
                                                @else
                                                    <a class="btn-sm btn-warning" href="/campaign/{{$campaign->id}}?active=0">Inactive</a>
                                                @endif
                                                <a class="btn btn-sm btn-primary" href="/campaign/{{$campaign->id}}/edit"><i class="fa fa-edit "></i></a>
                                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Do you want to delete the item?')"><i class="fa fa-trash "></i></button>
                                            </form>
                                        </td>
                                        {{--<td>--}}
                                            {{--<form action="/question/{{$question->id}}" method="POST">--}}
                                                {{--@csrf--}}
                                                {{--@method('delete')--}}
                                                {{--@if($question->question_published_status=='1')--}}
                                                    {{--<a class="btn-sm btn-success" href="/question/{{$question->id}}?active=1">Active</a>--}}
                                                {{--@else--}}
                                                    {{--<a class="btn-sm btn-warning" href="/question/{{$question->id}}?active=0">Inactive</a>--}}
                                                {{--@endif--}}
                                                {{--<a class="btn btn-sm btn-primary" href="/question-edit/{{$question->id}}"><i class="fa fa-edit "></i></a>--}}
                                                {{--<button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Do you want to delete the item?')"><i class="fa fa-trash "></i></button>--}}
                                            {{--</form>--}}
                                        {{--</td>--}}
                                    </tr>
                                    @empty
                                        <tr><td colspan="6">No data found!</td></tr>
                                    @endforelse

                                    </tbody>
                                </table>
                            </div>
                            <!-- /.card-body -->
                            {{--<div class="card-footer clearfix">
                                <ul class="pagination pagination-sm m-0 float-right">
                                    <li class="page-item"><a class="page-link" href="#">&laquo;</a></li>
                                    <li class="page-item"><a class="page-link" href="#">1</a></li>
                                    <li class="page-item"><a class="page-link" href="#">2</a></li>
                                    <li class="page-item"><a class="page-link" href="#">3</a></li>
                                    <li class="page-item"><a class="page-link" href="#">&raquo;</a></li>
                                </ul>
                            </div>--}}
                        </div>
                    </div>
                </div>
            </div><!-- /.container-fluid -->
        </section>
        <!-- /.content -->
    </div>

@endsection
