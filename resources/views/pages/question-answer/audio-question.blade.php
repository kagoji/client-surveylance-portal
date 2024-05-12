@extends('layouts.master')

@section('content')
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.24/css/jquery.dataTables.css">
<style>



    .dataTables_filter input {
        width: 200px; /* Adjust the width as needed */
        height: 35px;
    }

    .dataTables thead tr {
    background-color: #f2f2f2; /* Change background color */
    color: #333; /* Change text color */
    border-bottom: 2px solid #ddd; /* Add bottom border */
}

/* Optional: Change hover effect */
    .dataTables thead tr:hover {
        background-color: #e6e6e6;
    }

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


        .imgSelectQuestion .imgSelectItem {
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
                    <h1 class="default-colour">Audio Question List</h1>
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
                                        

                                            <div class="row" style="margin-left:-27px ">                                                
                                                <div class="col-md-4">
                                                    <label><h5>Campaign Name: </h5></label>
                                                </div>
                                                <div class="col-md-6">
                                                    <p>{{$campaignDetail->campaign_name}}</p>
                                                </div>                                               
                                            </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="createBtnItemWrap d-flex align-items-center justify-content-end nh-background" style="display: inline-block">
                                        <div class="col-md-3">
                                            <label><h5>Question Title: </h5></label>
                                        </div>
                                        <div class="col-md-9">
                                            <p>{{$questionDetail->question_title}}</p>
                                            
                                        </div>   
                                    </div>
                                </div>
                            </div>

                        </div>
                        @include('layouts.msg')
                        <!-- /.card-header -->
                        <div class="card-body">
                            <div class="table-responsive">
                                {{-- <table id="dtHorizontalExample" class="table table-striped table-bordered table-sm "cellspacing="0" width="10"> --}}
                                <table id="example" class="display" style="width:100%">
                                    <thead>
                                        <tr>
                                            <th style="width: 10px">SERIAL</th>
                                            <th>Mobile Number</th>
                                            <th>Answer Audio</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $i = 1; ?>
                                        @forelse($questionAnswerValue as $key=>$answer)
                                        <tr>
                                            <td>{{ $questionAnswerValue->firstItem() + $key }}</td>
                                            <td>{{$answer->answer_participate_mobile??''}}</td>
                                            <td>
                                                <audio controls id="audioPlayer">
                                                    <source src="{{ $answer->question_answer_audio_value??''}}" type="audio/wav" >                                                                                                                                    
                                                </audio>
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="2">No data found!</td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="card-footer clearfix">
                            {{ $questionAnswerValue->links() }}
                        </div>                      
                    </div>                   
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
</div>



@endsection

@section('js')

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

<!-- DataTables library -->

<script src="https://cdn.datatables.net/1.10.24/js/jquery.dataTables.js"></script>

<script>
    $(document).ready(function() {
        $('#example').DataTable({
        paging: false // Disable pagination
    });
    });
    </script>

@endsection