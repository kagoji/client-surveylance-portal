@extends('layouts.master')
@section('css')
    <link rel="stylesheet" href="{{asset('assets/css/custom-new.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/custom-modal.css')}}">
    <style>
        .createSurveyWrap .createSurveySingleItem .itemInner .itemInfo h5 {
            font-size: 16px;
            font-weight: 600;
            line-height: 33px;
            color: #bf4488;
            margin-bottom: 5px;
        }
    </style>
@endsection
@section('content')

    <?php
    $campaign_id = Session::get('last_campaign_id');
    ?>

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
                @include('layouts.msg')

                <div class="createSurveyTop">
                    <h4 class="text-center">Question List</h4>
                    <h2 class="text-center">You May create update or delete question</h2>
                </div>
                <div class="row createSurveyRow justify-content-center">
                    @forelse($demo_question_list as $key=>$demo_question)
                        <div class="col-md-6 col-sm-6 col-xs-12 createSurveyCol">




                            <div class="createSurveySingleItem mb-2">
                                <div class="row d-flex justify-content-end">
                                    <form action="/demo-question/{{$demo_question->id}}" class="col-md-12 d-flex justify-content-end" id="delete_form_{{$key}}" method="POST">
                                        @csrf
                                        @method('delete')
                                        <a href="/demo-question/{{$demo_question->id}}/edit" class="col-md-2 float-right">
                                            <i class="fa fa-edit"></i> Edit
                                        </a>

                                        <a class="col-md-2 float-leftsubmit" onclick="deleteBox({{$key}})" type="submit">
                                            <i class="fa fa-trash"></i> Delete
                                        </a>
                                    </form>
                                </div>


                                <div class="itemInner">

                                    <div class="itemIcon">
                                        <img src="{{asset('assets/img/signup/icon_2.svg')}}" alt="icon">
                                    </div>
                                    <div class="itemInfo">
                                        <h5><b>Title:</b> {{$demo_question->question_title}}</h5>
                                        <span><b>Question Type:</b>  {{$demo_question->question_type}}</span><br>
                                        <span><b>Answer Type:</b>  {{$demo_question->answer_type}}</span><br>
                                        <span><b>Options:</b>  {{$demo_question->question_option_1!=null?$demo_question->question_option_1:''}}
                                            {{$demo_question->question_option_2!=null?' , '.$demo_question->question_option_2:''}}
                                            {{$demo_question->question_option_3!=null?' , '.$demo_question->question_option_3:''}}
                                            {{$demo_question->question_option_4!=null?' , '.$demo_question->question_option_4:''}}
                                            {{$demo_question->question_option_5!=null?' , '.$demo_question->question_option_5:''}}
                                            {{$demo_question->question_option_6!=null?' , '.$demo_question->question_option_6:''}}
                                            {{$demo_question->question_option_7!=null?' , '.$demo_question->question_option_7:''}}
                                            {{$demo_question->question_option_8!=null?' , '.$demo_question->question_option_8:''}}
                                            {{$demo_question->question_option_9!=null?' , '.$demo_question->question_option_9:''}}
                                            {{$demo_question->question_option_10!=null?' , '.$demo_question->question_option_10:''}}
                                            {{$demo_question->question_option_11!=null?' , '.$demo_question->question_option_11:''}}

                                    </span>
                                    </div>
                                </div>
                            </div>

                        </div>
                    @empty
                        <tr><td colspan="12">No data found!</td></tr>
                    @endforelse

                </div>
                @if($campaign_id!=null)
                <div class="col-md-3 col-sm-3 col-xs-12">
                    {{--<a href="/demo-question/create">--}}
                        <div class="card" onclick="getQuestion(23)">
                            <button class="custom-btn">Add More</button>
                        </div>
                    {{--</a>--}}
                </div>
                <div class="row createSurveyCol inh-background pt-2">
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <a href="/demo-question-discourage">
                            <div class="card">
                                <button class="custom-btn">Discourage</button>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <a href="/demo-question-publish">
                            <div class="card">
                                <button class="custom-btn">Publish</button>
                            </div>
                        </a>
                    </div>
                </div>
                    @endif
            </div>

        </div>



    </div>

    <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
        <div class="modal-dialog modal-log" role="document">
            <div class="modal-content" style="width: 151%">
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
                url: '/demo-question-create-modal/',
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
