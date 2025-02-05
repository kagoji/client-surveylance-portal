@extends('layouts.master')

@section('content')
<style>
    #linkBtn:hover{
        color: #0dcaf0;
        /*background-color: black;*/
    }
    #linkBtn:focus {
        background-color:black;
        color:white;
    }

    .imgSelectQuestion {
        display: inline !important;
    }

    .imgSelectQuestion .imgSelectItem {
        float: left;
        /*width: 20%;*/
    }

    @media(max-width: 575px) {


        .imgSelectQuestion .gallerySelectItem{
            float: left;
            width: 33.3333%;
        }


    }
</style>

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
                                        <form id="campaign_data" action="{{route('campaign')}}" method="get" enctype="multipart/form-data">
                                            {!! csrf_field() !!}

                                            <div class="row" style="margin-left:-27px ">
                                                <?php
                                                $status = isset($_GET['campaign_status']) ? $_GET['campaign_status'] : '';
                                                //$category_id = isset($_GET['category']) ? $_GET['category'] : '';
                                   
                                                ?>
                                                <div class="col-md-3">
                                                    <label><h5>Select Status: </h5></label>
                                                </div>  
                                                <div class="col-md-4">
                                                    <select class="custom-select campaign_filter" name="campaign_status" id="campaign_status">
                                                        <option value="-1">All</option>
                                                        <option value="{{ old('campaign_status','1') }}" {{ $status == '1' ? 'selected' : '' }}>Published</option>
                                                        <option value="{{ old('campaign_status','0') }}" {{ $status == '0' ? 'selected' : '' }}>Unpublished</option>
                                                    </select>
                                                </div>
                                                <!-- <div class="col-md-4">
                                                    <select class="custom-select search-select campaign_filter" name="category" id="campaign_id">
                                                        <option value="">All Category</option>
                                                        @if(!empty($category_list))
                                                            @foreach($category_list as $category)
                                                                <option value="{{ $category->id }}" {{ $category_id == $category->id ? 'selected' : '' }}>
                                                                    {{ $category->category_name }}
                                                                </option>
                                                            @endforeach
                                                        @endif
                                                                                </select>
                                                </div>
                                                <div class="col-md-2 left" style="max-width: inherit !important;">
                                                    <button type="submit" id="survey_info" class="btn custom-btn-search float-right mbMargin">SEARCH</button>
                                                </div> -->
                                            </div>

                                        </form>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="createBtnItemWrap d-flex align-items-center justify-content-end nh-background" style="display: inline-block">
                                        <a href="{{route('campaign-create')}}"><button class="btn custom-btn  float-right"><b>+</b> CREATE NEW CAMPAIGN</button></a>
                                      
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
                                            <th>SHARE LINK</th>
                                            <th style="width: 80px">PREVIEW</th>
                                            <th style="width: 160px">OPTION</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $i = 1; ?>
                                        @forelse($campaigns as $key=>$campaign)
                                            <?php $campaign_url = base64_encode('maz_'.$campaign->id) ; ?>
                                        <tr>
                                            <td>{{ $campaigns->firstItem() + $key }}</td>
                                            {{--<td>{{$campaign->campaign_name}}</td>--}}
                                            <td><span style="color: #CE367F"><a href="{{route('campaign-question-list',$campaign->id)}}">{{$campaign->campaign_title}}</a></span><br>{{date("F j, Y, g:i a",strtotime($campaign->created_at))}}</td>
                                            <td>{{$campaign->getCategory->category_name??''}}</td>
                                            <td>{{date("d/m/Y", strtotime($campaign->campaign_start_date))}}</td>
                                            <td>{{date("d/m/Y", strtotime($campaign->campaign_end_date))}}</td>
                                            <td style="color:{{$campaign->campaign_status==1?'Green':'Red'}} ">{{$campaign->campaign_status==1?'Publish':'Unpublish'}}</td>
                                            @if($campaign->campaign_status==1)
                                            <td><button class="btn-purple btn-sm" id="linkBtn" onclick="copyUrl('{{$campaign_url}}')">Main Link</button></td>
                                            @else
                                                <td>N/A</td>
                                                <!-- {{--<td>No Link</td>--}} -->
                                                <!-- <td><button class="btn-purple btn-sm" id="linkBtn" onclick="copyUrl('{{$campaign_url}}')">Demo Link</button></td> -->
                                            @endif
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
                                                            <button class="btn-sm btn-purple dropdown-toggle">
                                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-gear" viewBox="0 0 16 16">
                                                                    <path d="M8 4.754a3.246 3.246 0 1 0 0 6.492 3.246 3.246 0 0 0 0-6.492zM5.754 8a2.246 2.246 0 1 1 4.492 0 2.246 2.246 0 0 1-4.492 0z"></path>
                                                                    <path d="M9.796 1.343c-.527-1.79-3.065-1.79-3.592 0l-.094.319a.873.873 0 0 1-1.255.52l-.292-.16c-1.64-.892-3.433.902-2.54 2.541l.159.292a.873.873 0 0 1-.52 1.255l-.319.094c-1.79.527-1.79 3.065 0 3.592l.319.094a.873.873 0 0 1 .52 1.255l-.16.292c-.892 1.64.901 3.434 2.541 2.54l.292-.159a.873.873 0 0 1 1.255.52l.094.319c.527 1.79 3.065 1.79 3.592 0l.094-.319a.873.873 0 0 1 1.255-.52l.292.16c1.64.893 3.434-.902 2.54-2.541l-.159-.292a.873.873 0 0 1 .52-1.255l.319-.094c1.79-.527 1.79-3.065 0-3.592l-.319-.094a.873.873 0 0 1-.52-1.255l.16-.292c.893-1.64-.902-3.433-2.541-2.54l-.292.159a.873.873 0 0 1-1.255-.52l-.094-.319zm-2.633.283c.246-.835 1.428-.835 1.674 0l.094.319a1.873 1.873 0 0 0 2.693 1.115l.291-.16c.764-.415 1.6.42 1.184 1.185l-.159.292a1.873 1.873 0 0 0 1.116 2.692l.318.094c.835.246.835 1.428 0 1.674l-.319.094a1.873 1.873 0 0 0-1.115 2.693l.16.291c.415.764-.42 1.6-1.185 1.184l-.291-.159a1.873 1.873 0 0 0-2.693 1.116l-.094.318c-.246.835-1.428.835-1.674 0l-.094-.319a1.873 1.873 0 0 0-2.692-1.115l-.292.16c-.764.415-1.6-.42-1.184-1.185l.159-.291A1.873 1.873 0 0 0 1.945 8.93l-.319-.094c-.835-.246-.835-1.428 0-1.674l.319-.094A1.873 1.873 0 0 0 3.06 4.377l-.16-.292c-.415-.764.42-1.6 1.185-1.184l.292.159a1.873 1.873 0 0 0 2.692-1.115l.094-.319z"></path>
                                                                </svg>
                                                                Action<span class="caret"></span></button>

                                                        </a>
                                                        <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                                                            @if($campaign->campaign_status==0)
                                                            <a href="{{route('campaign-edit',$campaign->id)}}" class="dropdown-item">
                                                                <i class="fa fa-edit"></i> Edit
                                                            </a>

                                                            <div class="dropdown-divider"></div>
                                                            <a href="{{route('campaign-flow-design',$campaign->id)}}" class="dropdown-item">
                                                                <i class="fa fa-edit"></i> Flow Design
                                                            </a>
                                                            <a href="{{route('campaign-flow-design-submit',$campaign->id)}}" class="dropdown-item">
                                                                <i class="fa fa-edit"></i> Q Tree
                                                            </a>
                                                            <div class="dropdown-divider"></div>
                                                            
                                                            @endif
                                                            
                                                            
                                                            @if($campaign->campaign_status == 1)
                                                            <a class="dropdown-item" style="cursor: pointer" onclick="return publishbox('{{$campaign->id}}','1','You Want To Unpublish!')" title="Click for Unpublish">
                                                                <i class="fa fa-lock"></i> UnPublish
                                                            </a>
                                                            @else
                                                            <a class="dropdown-item" style="cursor: pointer" onclick="return publishbox('{{$campaign->id}}','0','You Want To Publish!')" title="Click for Publish">
                                                                <i class="fa fa-unlock"></i> Published
                                                            </a>

                                                            @endif

                                                            <div class="dropdown-divider"></div>
                                                            @if($campaign->campaign_status==0)
                                                            <a class="dropdown-item submit" onclick="###deleteBox({{$key}})" type="submit">
                                                                <i class="fa fa-trash"></i> Delete
                                                            </a>
                                                            @endif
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
    <div class="modal-dialog modal-log" style="max-width: 720px" role="document">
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

<input type="hidden" class="site_url" value="{{url('/')}}" />

@endsection

@section('js')
<script>
    function copyUrl(url) {
        // alert(url);
        const fullUrl = 'https://surveylancer.com/survey/campaign/question/'+url;
        setTimeout(async()=>
            await window.navigator.clipboard.writeText(fullUrl), 1000);
    }
    function getQuestion(id) {
        // alert(id)
        var site_url = $('.site_url').val();
        var request_url = `${site_url}/campaign/view-question-modal/${id}/ajax`;
        $.ajax({
            url: request_url,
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

    function publishbox(campaign_id,status,msg) {

        var site_url = $('.site_url').val();
        var request_url = `${site_url}/campaign/${campaign_id}/publish-status/${status}`;
        console.log(request_url);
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
                window.location = request_url;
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

    $(document).ready(function () {
        $('.campaign_filter').on('change', function () {
            $('#campaign_data').submit();
        });
    });
</script>
@endsection