
<link rel="stylesheet" href="{{asset('assets/css/various-question.css')}}">
        @if(count($demo_question_list)>0)

            <div class="signUpWrap createSurveyWrap">
                <div class="container">
                    <div class="createSurveyTop">
                        <h4 class="text-center"> Question List</h4>
                        {{--<h2 class="text-center">You May create update or delete question</h2>--}}
                    </div>
                    <div class="row createSurveyRow">
                        @forelse($demo_question_list as $key=>$demo_question)
                            <div class="col-md-12 col-sm-12 col-xs-12 createSurveyCol">
                                <div class="createSurveySingleItem mb-2">

                                    <div class="itemInner">
                                        <div class="itemInfo">
                                            <h5><b>{{$key+1}}.</b> {{$demo_question->question_title}}</h5>
                                            @if($demo_question->answer_type=='mcq' && $demo_question->question_type=='single')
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

                                            @if($demo_question->answer_type=='mcq' && $demo_question->question_type=='multi')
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

                                            @if($demo_question->answer_type=='text')
                                                <input type="text" class="form-control"
                                                       name="question_{{ $demo_question->id }}[]"
                                                       value=""
                                                       id="question_{{ $demo_question->id }}_{{ $i }}">

                                            @endif

                                            @if($demo_question->answer_type=='dropdown')
                                                <select class="form-control" id="cars" name="cars">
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
                                                <div class="question-row clearfix" tabindex="-1">
                                                    <div id="campaign_question-field"
                                                         data-question-type="single_choice_vertical_two_col"
                                                         data-rq-question-type="single_choice_vertical_two_col"
                                                         class="question-container">
                                                        <div class="likelyQuestion">
                                                            <div class="likelyQuestionInner">
                                                                <h6 class="likelyPara">
                                                                    <span>NOT AT ALL LIKELY</span>
                                                                    <span>EXTREMELY LIKELY</span>
                                                                </h6>
                                                                <div class="likelyWrap">
                                                                    <div class="likeItem">

                                                                        @for ($i = 11; $i >= 1; $i--)
                                                                            @php
                                                                                $options = 'question_option_' . $i;
                                                                            @endphp
                                                                            @if (isset($demo_question->$options) && !empty($demo_question->$options))
                                                                                <input hidden type="radio"
                                                                                       name="question_{{ $demo_question->id }}[]"
                                                                                       value="{{ $demo_question->$options }}_{{ $i }}"
                                                                                       id="question_{{ $demo_question->id }}_{{ $i }}">
                                                                                <label style="min-width:55px"
                                                                                        for="question_{{ $demo_question->id }}_{{ $i }}">{{ $i - 1 }}</label>
                                                                            @endif
                                                                        @endfor

                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                            @endif

                                            @if($demo_question->answer_type=='ratwing')

                                            @endif

                                        </div>

                                    </div>

                                </div>
                            </div>
                        @empty
                            <tr><td colspan="12">No data found!</td></tr>
                        @endforelse

                    </div>
                    {{--<div class="col-md-12 col-sm-12 col-xs-12 createSurveyCol inh-background pt-5">
                        <a href="/demo-campaign-create">
                            <div class="card">
                                <button class="custom-btn">Campaign Create</button>
                            </div>
                        </a>
                    </div>--}}
                    <div class="row">
                        <div class="col-md-6 col-sm-6 col-xs-12 createSurveyCol inh-background pt-5">
                            <a href="/demo-campaign-create">
                                <div class="card">
                                    <button class="custom-btn">Choose as a campaign</button>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-6 col-sm-6 col-xs-12 createSurveyCol inh-background pt-5">
                            <a href="/demo-campaign-create">
                                <div class="card">
                                    <button type="button" class="custom-btn" data-dismiss="modal" aria-label="Close">Close</button>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>


            </div>
        @else
                <div class="signUpWrap createSurveyWrap">
                    <div class="container">
                        <div class="createSurveyTop">
                            <h4 class="text-center">Question List</h4>
                        </div>
                        <div class="row createSurveyRow">
                            <div class="col-md-12 col-sm-12 col-xs-12 createSurveyCol">
                                <div class="createSurveySingleItem mb-2">
                                    <div class="itemInner">
                                        <div class="itemInfo"><h1>No Question Available</h1>

                                            </div>
                                    </div>
                                </div>
                            </div>

                        </div>

                    </div>
                </div>
        @endif






