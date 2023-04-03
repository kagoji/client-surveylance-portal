@extends('layouts.master')
@section('css')
    {{--<link rel="stylesheet" href="{{asset('assets/css/custom-modal.css')}}">--}}
@endsection

@section('content')


    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="default-colour">Promotion List</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            {{--<li class="breadcrumb-item"><a href="/home">Home</a></li>
                            <li class="breadcrumb-item active">Question</li>--}}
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

                        @include('layouts.msg')
                        <!-- /.card-header -->
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table id="dtHorizontalExample" class="table table-striped table-bordered table-sm" cellspacing="0" width="100%">
                                        <thead style="white-space: nowrap;">
                                        <tr>
                                            <th style="width: 10px">SERIAL</th>
                                            <th>CAMPAIGN NAME</th>
                                            <th>PLANE NAME</th>
                                            <th>TARGET USER</th>
                                            {{--<th>SUB TOTAL COST</th>--}}
                                            {{--<th>SERVICE COST</th>--}}
                                            <th>GROSS TOTAL COST</th>
                                            <th>PLANE STATUS</th>
                                            <th>PAYMENT STATUS</th>
                                            <th>INVOICE</th>
                                            <th style="width: 160px">OPTION</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @forelse($allPromotions as $key=>$allPromotion)
                                            <tr>
                                                <td>{{ $key+1 }}</td>
                                                <td><span style="color: #CE367F"><a href="/promotion-print-view/{{$allPromotion->id}}">{{$allPromotion->plan_campaign_name??'' }}</a></span></td>
                                                <td>{{$allPromotion->plan_type == 'broadcast'? 'Broadcast':'Purchase Opinion' }}</td>
                                                <td>{{$allPromotion->plan_target_user??0}}</td>
                                                {{--<td>{{$allPromotion->plan_target_subtotal_cost??0}}</td>--}}
                                                {{--<td>{{$allPromotion->plan_target_service_cost??0}}</td>--}}
                                                <td>{{$allPromotion->plan_target_grand_total_cost??0}}</td>
                                                <td style="color:{{1?'Green':'Red'}} ">{{$allPromotion->	plan_status}}</td>
                                                <td style="color:{{1?'Green':'Red'}} "><?php if($allPromotion->plan_paymnet_status=='due'){?><button class="btn-purple btn-sm" onclick="makePayment(1)"><a href="#">Make Payment</a></button><?php } else{ echo 'PAID'; }?></td>
                                                <td>
                                                    <div class="card" style="margin-top: 10px;width: 50%;display: flex;justify-content: center">
                                                        <button class="btn-purple btn-sm"><a href="/promotion-print-view/{{$allPromotion->id}}"><i class="fa fa-eye"></i></a></button>
                                                    </div>
                                                </td>

                                                <td>
                                                    <form action="/promotion-delete/{{$allPromotion->id}}" id="delete_form_{{$allPromotion->id}}" method="POST">
                                                        @csrf
                                                        @method('delete')



                                                        <div class="nav-item dropdown">
                                                            <a class="nav-link" data-toggle="dropdown" href="#">
                                                                <button class="btn-sm btn-purple dropdown-toggle">
                                                                    {{--<i class="fa fa-wrench"></i>--}}
                                                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-gear" viewBox="0 0 16 16">
                                                                        <path d="M8 4.754a3.246 3.246 0 1 0 0 6.492 3.246 3.246 0 0 0 0-6.492zM5.754 8a2.246 2.246 0 1 1 4.492 0 2.246 2.246 0 0 1-4.492 0z"></path>
                                                                        <path d="M9.796 1.343c-.527-1.79-3.065-1.79-3.592 0l-.094.319a.873.873 0 0 1-1.255.52l-.292-.16c-1.64-.892-3.433.902-2.54 2.541l.159.292a.873.873 0 0 1-.52 1.255l-.319.094c-1.79.527-1.79 3.065 0 3.592l.319.094a.873.873 0 0 1 .52 1.255l-.16.292c-.892 1.64.901 3.434 2.541 2.54l.292-.159a.873.873 0 0 1 1.255.52l.094.319c.527 1.79 3.065 1.79 3.592 0l.094-.319a.873.873 0 0 1 1.255-.52l.292.16c1.64.893 3.434-.902 2.54-2.541l-.159-.292a.873.873 0 0 1 .52-1.255l.319-.094c1.79-.527 1.79-3.065 0-3.592l-.319-.094a.873.873 0 0 1-.52-1.255l.16-.292c.893-1.64-.902-3.433-2.541-2.54l-.292.159a.873.873 0 0 1-1.255-.52l-.094-.319zm-2.633.283c.246-.835 1.428-.835 1.674 0l.094.319a1.873 1.873 0 0 0 2.693 1.115l.291-.16c.764-.415 1.6.42 1.184 1.185l-.159.292a1.873 1.873 0 0 0 1.116 2.692l.318.094c.835.246.835 1.428 0 1.674l-.319.094a1.873 1.873 0 0 0-1.115 2.693l.16.291c.415.764-.42 1.6-1.185 1.184l-.291-.159a1.873 1.873 0 0 0-2.693 1.116l-.094.318c-.246.835-1.428.835-1.674 0l-.094-.319a1.873 1.873 0 0 0-2.692-1.115l-.292.16c-.764.415-1.6-.42-1.184-1.185l.159-.291A1.873 1.873 0 0 0 1.945 8.93l-.319-.094c-.835-.246-.835-1.428 0-1.674l.319-.094A1.873 1.873 0 0 0 3.06 4.377l-.16-.292c-.415-.764.42-1.6 1.185-1.184l.292.159a1.873 1.873 0 0 0 2.692-1.115l.094-.319z"></path>
                                                                    </svg>
                                                                    Action <span class="caret"></span></button>

                                                            </a>
                                                            <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">

                                                                <a href="/promotion-pdf-detail/{{$allPromotion->id}}" class="dropdown-item">
                                                                    <i class="fa fa-edit"></i> Download
                                                                </a>

                                                                <div class="dropdown-divider"></div>

                                                                {{--@if($allPromotion->plan_status == 0)
                                                                    <a class="dropdown-item" style="cursor: pointer" onclick="return publishbox('{{$allPromotion->id}}?active=0','Do you want to publish the item!')"  title="Click for Publish">
                                                                        <i class="fa fa-unlock"></i> Published
                                                                    </a>
                                                                @else
                                                                    <a class="dropdown-item" style="cursor: pointer" onclick="return publishbox('{{$allPromotion->id}}?active=1','Do you want to unpublish the item!')" title="Click for Unpublish">
                                                                        <i class="fa fa-lock"></i> Unpublished
                                                                    </a>
                                                                @endif--}}

                                                                <div class="dropdown-divider"></div>
                                                                <?php if ($allPromotion->plan_paymnet_status=='due'){ ?>
                                                                <a class="dropdown-item submit" onclick="deleteBox({{$allPromotion->id}})" type="submit">
                                                                    <i class="fa fa-trash"></i> Delete
                                                                </a>
                                                                <?php } ?>
                                                            </div>
                                                        </div>


                                                    </form>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr><td colspan="12">No data found!</td></tr>
                                        @endforelse

                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <!-- /.card-body -->
                            <div class="card-footer clearfix">
                                {{--{{ $questions->links() }}--}}
                            </div>
                        </div>
                    </div>
                </div>
            </div><!-- /.container-fluid -->
        </section>
        <!-- /.content -->
    </div>

    <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
        <div class="modal-dialog modal-log" role="document">
            <div class="modal-content" style="margin-top: 261px;">
                <div class="modal-header modal-head">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                </div>
                <div class="modal-body modal-mainbody">
                    <div class="awesome-button-section">
                        <div class="awesome-button" style="text-align: left" id="all_question">
                            {{--<span class="fa fa-check checked-icon"></span>--}}
                            <h2 class="awesome-heaading" id="all_question">Congrate</h2>
                            <p class="booking-text">You have to pay:   10000 Tk</p>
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

        function makePayment(id) {
            // alert(id)
            $("#myModal").modal();
            /*$.ajax({
                url: '/view-question-modal/'+id,
                type: "GET",
                success: function(data) {
                    console.log(data);

                    // $("#all_question").html(data);
                    $('#all_question').html(data);
                    $("#myModal").modal();
                }
            });*/
        }
        $(document).ready(function () {
            $('#dtHorizontalExample').DataTable({
                "scrollX": true
            });

        });


        function deleteBox(id) {
            var myForm_id = id;
            var file_id = '#delete_form_'+myForm_id;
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
            }).then(function (isConfirm) {
                if (isConfirm) {
                    myForm.submit();
                } else {
                    // swal("Cancelled", "", "error");
                }
            })
        };


        function publishbox(url,msg) {
            swal({
                title: "Are you sure?",
                text: msg,
                icon: "success",
                buttons: [
                    'No',
                    'Yes, I am sure!'
                ],
                dangerMode: true,
            }).then(function (isConfirm) {
                if (isConfirm) {
                    // swal({
                    //     title: 'Shortlisted!',
                    //     text: 'Candidates are successfully shortlisted!',
                    //     icon: 'success'
                    // }).then(function () {
                    // window.location = "/question/"+url;
                    // });
                } else {

                }
            })
        }


        // function getQuestion(id) {
        //     // alert(id)
        //     $("#myModal").modal();
        //     /*$.ajax({
        //         url: '/view-question-modal/'+id,
        //         type: "GET",
        //         success: function(data) {
        //             console.log(data);
        //
        //             // $("#all_question").html(data);
        //             $('#all_question').html(data);
        //             $("#myModal").modal();
        //         }
        //     });*/
        // }
    </script>
@endsection
