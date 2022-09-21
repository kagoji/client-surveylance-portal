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
                        <h4 class="text-center">Question List</h4>
                        {{--<h2 class="text-center">You May create update or delete question</h2>--}}
                    </div>
                    <div class="row createSurveyRow">
                        @forelse($demo_question_list as $key=>$demo_question)
                            <div class="col-md-12 col-sm-12 col-xs-12 createSurveyCol">
                                <div class="createSurveySingleItem mb-2">

                                    <div class="itemInner">
                                        {{--<div class="itemIcon">--}}
                                            {{--<img src="{{asset('assets/img/signup/icon_2.svg')}}" alt="icon">--}}
                                            {{--<img src="{{asset('assets/images/bg_3.png')}}" alt="icon">--}}
                                        {{--</div>--}}
                                        <div class="itemInfo">
                                            <h5><b>{{$key+1}}.</b> {{$demo_question->question_title}}</h5>
                                            @if($demo_question->answer_type=='mcq')
                                                @for ($i = 11; $i >= 1; $i--)
                                                    @php
                                                        $options = 'question_option_' . $i;
                                                    @endphp
                                                    @if (isset($demo_question->$options) && !empty($demo_question->$options))

                                                        <input type="radio"
                                                               name="question_{{ $demo_question->id }}[]"
                                                               value="{{ $demo_question->$options }}_{{ $i }}"
                                                               id="question_{{ $demo_question->id }}_{{ $i }}">
                                                        <label for="question_{{ $demo_question->id }}_{{ $i }}">{{ $demo_question->$options }}</label><br>

                                                    @endif
                                                @endfor

                                            @endif
                                            @if($demo_question->answer_type=='matrix')
                                                @for ($i = 11; $i >= 1; $i--)
                                                    @php
                                                        $options = 'question_option_' . $i;
                                                    @endphp
                                                    @if (isset($demo_question->$options) && !empty($demo_question->$options))

                                                        <input type="checkbox"
                                                               name="question_{{ $demo_question->id }}[]"
                                                               value="{{ $demo_question->$options }}_{{ $i }}"
                                                               id="question_{{ $demo_question->id }}_{{ $i }}">
                                                        <label for="question_{{ $demo_question->id }}_{{ $i }}">{{ $demo_question->$options }}</label><br>

                                                    @endif
                                                @endfor
                                                {{--<input type="checkbox" id="scales" name="scales"--}}
                                                       {{--checked>--}}
                                                {{--<label for="scales">Scales</label><br>--}}
                                            @endif
                                            @if($demo_question->answer_type=='dropdown')
                                                <select id="cars" name="cars">
                                                    <option value="">Select One</option>
                                                    @for ($i = 11; $i >= 1; $i--)
                                                        @php
                                                            $options = 'question_option_' . $i;
                                                        @endphp
                                                        @if (isset($demo_question->$options) && !empty($demo_question->$options))
                                                                <option value="{{ $demo_question->$options }}_{{ $i }}">{{ $demo_question->$options }}</option>
                                                        @endif
                                                    @endfor
                                                </select>
                                            @endif
                                            @if($demo_question->answer_type=='rating')

                                            @endif

                                        </div>

                                    </div>

                                </div>
                            </div>
                        @empty
                            <tr><td colspan="12">No data found!</td></tr>
                        @endforelse

                    </div>
                    <div class="col-md-12 col-sm-12 col-xs-12 createSurveyCol inh-background pt-5">
                        <a href="/demo-campaign-create">
                            <div class="card">
                                <button class="custom-btn">Campaign Create</button>
                            </div>
                        </a>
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
        </script>
    @endsection


