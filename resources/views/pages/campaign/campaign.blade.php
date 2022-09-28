@extends('layouts.master')

@section('content')

<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="default-colour">Campaign List</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        {{--<li class="breadcrumb-item"><a href="/home">Home</a></li>
                            <li class="breadcrumb-item active">Campaign</li>--}}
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
                            <div class="row d-flex align-items-center">
                                <div class="col-md-6">
                                    <div class="card-body">
                                        <form id="campaign_data" action="/campaign-search" method="get" enctype="multipart/form-data">
                                            {!! csrf_field() !!}

                                            <div class="row" style="margin-left:-27px ">
                                                <?php
                                                $status = isset($_GET['campaign_status']) ? $_GET['campaign_status'] : '';
                                                ?>
                                                    <div class="col-md-3">
                                                        <label><h5>Select Status: </h5></label>
                                                    </div>
                                                <div class="col-md-4">
                                                    <select class="custom-select" onchange="campaignSearch(this)" name="campaign_status" id="campaign_status">
                                                        <option value="">All</option>
                                                        <option value="{{ old('campaign_status','1') }}" {{ $status == '1' ? 'selected' : '' }}>Published</option>
                                                        <option value="{{ old('campaign_status','0') }}" {{ $status == '0' ? 'selected' : '' }}>Unpublished</option>
                                                    </select>
                                                </div>
                                                {{--<div class="col-md-2">
                                                        <button type="submit" id="survey_info" class="btn custom-btn-search float-right">SEARCH</button>
                                                    </div>--}}
                                            </div>

                                        </form>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="createBtnItemWrap d-flex align-items-center justify-content-end nh-background" style="display: inline-block">
                                        <a href="/campaign/create"><button class="btn custom-btn  float-right"><b>+</b> CREATE NEW CAMPAIGN</button></a>
                                        {{--<?php if (count($campaigns) > 0) { ?>--}}
                                            {{--<a href="/question-create">--}}
                                                {{--<button class="custom-btn float-left"><b>+</b> CREATE QUESTIONNAIRE</button>--}}
                                            {{--</a>--}}
                                        {{--<?php } else { ?>--}}
                                            {{--<a onclick="return confirmCampaign()">--}}
                                                {{--<button class="custom-btn float-left"><b>+</b> CREATE QUESTIONNAIRE</button>--}}
                                            {{--</a>--}}
                                        {{--<?php } ?>--}}
                                    </div>

                                </div>
                            </div>

                        </div>
                        @include('layouts.msg')
                        <!-- /.card-header -->
                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="dtHorizontalExample" class="table table-striped table-bordered table-sm <?php echo count($campaigns) < 2 ? 'table_min_height' : ''  ?>" cellspacing="0" width="100%">
                                    <thead>
                                        <tr>
                                            <th style="width: 10px">SERIAL</th>
                                            {{--<th>CAMPAIGN NAME</th>--}}
                                            <th>CAMPAIGN TITLE</th>
                                            <th>CATEGORY</th>
                                            <th>START DATE</th>
                                            <th>END DATE</th>
                                            <th>STATUS</th>
                                            <th style="width: 80px">Preview</th>
                                            <th style="width: 160px">ACTION</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $i = 1; ?>
                                        @forelse($campaigns as $key=>$campaign)
                                        <tr>
                                            <td>{{ $campaigns->firstItem() + $key }}</td>
                                            {{--<td>{{$campaign->campaign_name}}</td>--}}
                                            <td><span style="color: #CE367F"><a href="/campaign-question-list/campaign/{{$campaign->id}}">{{$campaign->campaign_title}}</a></span><br>{{date("F j, Y, g:i a",strtotime($campaign->created_at))}}</td>
                                            <td>{{$campaign->getCategory->category_name??''}}</td>
                                            <td>{{date("d/m/Y", strtotime($campaign->campaign_start_date))}}</td>
                                            <td>{{date("d/m/Y", strtotime($campaign->campaign_end_date))}}</td>
                                            <td style="color:{{$campaign->campaign_status==1?'Green':'Red'}} ">{{$campaign->campaign_status==1?'Publish':'Unpublish'}}</td>
                                            <td>
                                                <div class="card" style="margin-top: 10px" onclick="getQuestion({{$campaign->id}})">
                                                    <button class="btn-purple btn-sm"><i class="fa fa-eye"></i></button>
                                                </div>
                                            </td>
                                            <td>
                                                <form action="/campaign/{{$campaign->id}}" id="delete_form_{{$key}}" method="POST">
                                                    @csrf
                                                    @method('delete')

                                                    <div class="nav-item dropdown">
                                                        <a class="nav-link" data-toggle="dropdown" href="#">
                                                            <button class="btn-sm btn-purple dropdown-toggle"><i class="fa fa-wrench"></i> Action<span class="caret"></span></button>

                                                        </a>
                                                        <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">

                                                            <a href="/campaign/{{$campaign->id}}/edit" class="dropdown-item">
                                                                <i class="fa fa-edit"></i> Edit
                                                            </a>

                                                            <div class="dropdown-divider"></div>

                                                            @if($campaign->campaign_status == 1)
                                                            <a class="dropdown-item" style="cursor: pointer" onclick="return publishbox('{{$campaign->id}}?active=1','You Want To Unpublish!')" title="Click for Unpublish">
                                                                <i class="fa fa-unlock"></i> UnPublish
                                                            </a>
                                                            @else
                                                            <a class="dropdown-item" style="cursor: pointer" onclick="return publishbox('{{$campaign->id}}?active=0','You Want To Publish!')" title="Click for Publish">
                                                                <i class="fa fa-lock"></i> Published
                                                            </a>
                                                            @endif

                                                            <div class="dropdown-divider"></div>

                                                            <a class="dropdown-item submit" onclick="deleteBox({{$key}})" type="submit">
                                                                <i class="fa fa-trash"></i> Delete
                                                            </a>
                                                        </div>
                                                    </div>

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
                                        <tr>
                                            <td colspan="8">No data found!</td>
                                        </tr>
                                        @endforelse

                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="card-footer clearfix">
                            {{ $campaigns->links() }}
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
                    <!-- 
                        <div class="inh-background" style="margin-left: 21px;display: inline-block">
                            <?php if (count($campaigns) > 0) { ?>
                            <a href="/question-create">
                                <div class="card">
                                    <button class="custom-btn float-left"><b>+</b> CREATE QUESTIONNAIRE</button>
                                </div>
                            </a>
                            <?php } else { ?>
                                <a onclick="return confirmCampaign()">
                                    <div class="card">
                                        <button class="custom-btn float-left"><b>+</b> CREATE QUESTIONNAIRE</button>
                                    </div>
                                </a>
                            <?php } ?>
                        </div> -->
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
</div>

<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
    <div class="modal-dialog modal-log" style="max-width: 690px" role="document">
        <div class="modal-content" style="width: 100%">
            <div class="modal-header modal-head">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body modal-mainbody">
                <div class="awesome-button-section">
                    <div class="awesome-button" style="text-align: left" id="all_question">
                        <span class="fa fa-check checked-icon"></span>
                        {{--<h2 class="awesome-heaading" id="all_question">Awesome</h2>--}}
                        {{--<p class="booking-text">Your Question <br> Has been Publish Successfully</p>--}}
                        {{--<button type="button" class="ok-button" id="myBtn">Next</button>--}}
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

@endsection

@section('js')
<script>
    function getQuestion(id) {
        // alert(id)
        $.ajax({
            url: '/view-question-modal/'+id,
            type: "GET",
            success: function(data) {
                console.log(data);

                // $("#all_question").html(data);
                $('#all_question').html(data);
                $("#myModal").modal();
            }
        });
    }
    $(document).ready(function() {
        $('#dtHorizontalExample').DataTable({
            "scrollX": true
        });

    });

    // const myForm = $("#delete_form");
    // $(".submit").click(function(){
    function deleteBox(id) {
        /*if (confirm('Do you want to delete the item?')) {
            myForm.submit();
        }*/
        var myForm_id = id;
        var file_id = '#delete_form_' + myForm_id;
        const myForm = $(file_id);

        swal({
            title: "Are you sure?",
            text: "You Want To Delete!",
            icon: "success",
            buttons: [
                'No',
                'Yes, I am sure!'
            ],
            dangerMode: true,
            confirmButtonColor: "#ce367f",
        }).then(function(isConfirm) {
            if (isConfirm) {
                myForm.submit();
            } else {
                // swal("Cancelled", "", "error");
            }
        })
    };
    // });

    function publishbox(url, msg) {
        swal({
            title: "Are you sure?",
            text: msg,
            icon: "success",
            buttons: [
                'No',
                'Yes, I am sure!'
            ],
            dangerMode: true,
        }).then(function(isConfirm) {
            if (isConfirm) {
                // swal({
                //     title: 'Shortlisted!',
                //     text: 'Candidates are successfully shortlisted!',
                //     icon: 'success'
                // }).then(function () {
                window.location = "/campaign/" + url;
                // });
            } else {

            }
        })
    }


    function confirmCampaign() {
        swal({
            title: "Please create a campaign first!!!",
            text: "Do you want to create a campaign?",
            icon: "success",
            buttons: [
                'No',
                'Yes'
            ],
            dangerMode: true,
        }).then(function(isConfirm) {
            if (isConfirm) {
                // swal({
                //     title: 'Shortlisted!',
                //     text: 'Candidates are successfully shortlisted!',
                //     icon: 'success'
                // }).then(function () {
                window.location = "/campaign/create";
                // });
            } else {

            }
        })
    }

    function campaignSearch(id) {
        var status_id = id.value;
        window.location = "/campaign-search?campaign_status=" + status_id;
        /*$.ajax({
            url: '/campaign-search',
            type: "GET",
            value:[campaign_status=status_id],
            success: function (data) {
                console.log(data);
                // $("#myModal").modal();
            }
        });*/
    }
</script>
@endsection