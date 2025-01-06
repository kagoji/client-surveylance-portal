
@extends('layouts.master')
@section('css')
    <link rel="stylesheet" href="{{asset('assets/css/custom-new.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/custom-modal.css')}}">
    <style>
        .createSurveyWrap .createSurveySingleItem .itemInner .itemInfo h5 {
            font-size: 19px;
            font-weight: 600;
            line-height: 33px;
            color: #bf4488;
            margin-bottom: 5px;
        }
    </style>
@endsection
@section('content')

    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        {{--<h1>Question</h1>--}}
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            {{--<li class="breadcrumb-item"><a href="/home">Home</a></li>--}}
                            {{--<li class="breadcrumb-item active">Question</li>--}}
                        </ol>
                    </div>
                </div>
            </div>
            <!-- /.container-fluid -->
        </section>

        <style>
            .signUpWrap {
                min-height: auto;
            }
            .createSurveyWrap .createSurveyTop {
                margin-bottom: 40px;
            }
            .createSurveyWrap .createSurveyTop h4 {
                padding-bottom: 5px;
            }
            .createSurveyWrap .createSurveyTop h2 {
                margin: 10px 0  20px;
            }
            .signUpWrap .container {
                max-width: 1140px;
            }
            .createSurveyWrap .createSurveyRow  {
                margin: 0 -7.5px;
            }
            .createSurveyWrap .createSurveyRow  .createSurveyCol {
                padding: 0 7.5px;
            }
            .createSurveyWrap .createSurveySingleItem{
                min-height: 125px;
            }
            @media (max-width: 991px) {
                .createSurveyWrap .createSurveySingleItem {
                    min-height: 230px;
                }
            }
            @media (max-width: 767px) {
                .createSurveyWrap .createSurveySingleItem {
                    min-height: auto ;
                }
                .createSurveyWrap .createSurveyRow .createSurveyCol.pt-5 {
                    padding-top: 0 !important;
                }
                .signUpWrap {
                    padding-top: 0;
                }
            }
        </style>

        <div class="signUpWrap createSurveyWrap">
            <div class="container">
                <div class="createSurveyTop">
                    <h4 class="text-center">Template List</h4>
                    {{--<h2 class="text-center">You May create update or delete question</h2>--}}
                </div>
                <div class="row createSurveyRow">
                    @forelse($categories as $key=>$categorie)
                        @if($categorie->TOTAL==0)
                            @continue
                        @endif

                        <div class="col-md-4 col-sm-4 col-xs-12 createSurveyCol">
                            <div class="createSurveySingleItem mb-2">

                                <div class="itemInner">
                                    <div class="itemIcon">
                                        <img src="{{asset('assets/img/signup/icon_2.svg')}}" alt="icon">
                                        {{--<img src="{{asset('assets/images/bg_3.png')}}" alt="icon">--}}
                                    </div>
                                    <div class="itemInfo">
                                        <h5><b>Type:</b> {{$categorie->category_name}}</h5>
                                        <span><b>Question Total:</b>  {{$categorie->TOTAL}}</span><br>
                                    </div>
                                </div>
                                {{--<a href="/demo-question-modal/{{$categorie->id}}">--}}
                                    <div class="card" style="margin-top: 10px" onclick="getQuestion({{$categorie->id}})">
                                    {{--<div class="card" style="margin-top: 10px">--}}
                                        <button class="custom-btn">Detail</button>
                                    </div>
                                {{--</a>--}}
                            </div>
                        </div>
                    @empty
                        <tr><td colspan="12">No data found!</td></tr>
                    @endforelse

                </div>
            </div>

        </div>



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
        // $('button#survey_continue').on('click', function() {
        // $('#modalSuccess').modal('hide');
        // $("#modalComplete").css({
        // "display": "block"
        // });
        // });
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
        function getQuestion(id) {
            // alert(id)
            $.ajax({
                url: '/template-question-modal/'+id,
                type: "GET",
                success: function(data) {
                    console.log(data);

                    // $("#all_question").html(data);
                    $('#all_question').html(data);
                    $("#myModal").modal();
                }
            });
        }
    </script>
@endsection

