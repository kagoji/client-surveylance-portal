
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
                                                       id="question_{{ $demo_question->id }}">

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

                                            @if($demo_question->answer_type=='slider')

                                                {{--<div class="question-row clearfix overlay" tabindex="-1">--}}
                                                    {{--<div id="campaign_{{ 2 }}_{{ 10 }}"--}}
                                                         {{--data-question-type="single_choice_vertical_two_col"--}}
                                                         {{--data-rq-question-type="single_choice_vertical_two_col"--}}
                                                         {{--class="question-container">--}}
                                                        {{--<div data-qnumber="{{ 10000 }}"--}}
                                                             {{--data-qdispnumber="{{ 10000 }}"--}}
                                                             {{--data-question-id="617913915"--}}
                                                             {{--class=" question-single-choice-radio qn question vertical_two_col">--}}
                                                            {{--<h3 class="screenreader-only">Question Title</h3>--}}
                                                            {{--<fieldset class=" question-fieldset" data-radio-button-group="">--}}
                                                                {{--<p class="quenstionCountdown">{{ 10000 }}
                                                                    / {{ 100 }}</p>
                                                                <legend class="question-legend">
                                                                    <h4 class="question-title-container">
                                                                        <span class="required-asterisk notranslate">*</span><span
                                                                                class="question-number notranslate">{{ 10000 }}
                                                                        <span
                                                                                class="question-dot">.</span></span><span
                                                                                class="user-generated notranslate">&nbsp;{{ $demo_question->question_title }}</span>
                                                                    </h4>
                                                                </legend>--}}
                                                                <div class="question-body clearfix notranslate ">
                                                                    <div class="answer-option-colanswer-option-col-2">
                                                                        <div class="rangeSelect">
                                                                            @php
                                                                                #MaxRangeCalculate
                                                                                $max_range = 0;
                                                                            @endphp
                                                                            @for ($i = 1; $i <= 11; $i++)
                                                                                @php
                                                                                    $options = 'question_option_' . $i;
                                                                                @endphp
                                                                                @if (isset($demo_question->$options) &&
                                                                                !empty($demo_question->$options)) @php
                                                                                    $max_range++;
                                                                                @endphp @endif
                                                                            @endfor

                                                                            <div class="slideContainer">
                                                                                <div class="rangeInner">
                                                                                    <h6 class="range d-flex justify-content-between">
                                                                                        <span>1</span>
                                                                                        <span>{{ $max_range }}</span>
                                                                                    </h6>
                                                                                    <input type="range" min="1"
                                                                                           max="{{ $max_range }}"
                                                                                           value="{{ $max_range > 1 ? ceil($max_range / 2) : $max_range }}"
                                                                                           class="slider"
                                                                                           id="myRange_{{ 10000 }}">

                                                                                    {{--<input name="question_{{ $demo_question->id }}[]"--}}
                                                                                           {{--value=""--}}
                                                                                           {{--id="question_range_{{ 10000 }}"--}}
                                                                                           {{--value=""--}}
                                                                                           {{--type="hidden"--}}
                                                                                           {{--class="checkbox-button-input ">--}}

                                                                                </div>
                                                                                {{--<p class="rangeValue"><span--}}
                                                                                            {{--id="demo_{{ 10000 }}"></span>--}}
                                                                                {{--</p>--}}
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                {{--</div>--}}
                                                            {{--</fieldset>--}}
                                                        {{--</div>--}}
                                                    {{--</div>--}}
                                                    {{--<button id="campaign_{{ 1 }}_{{ 10000 }}_range_ok"--}}
                                                            {{--class="new-button ok-button user-generated notranslate hide">--}}
                                                        {{--OK--}}
                                                    {{--</button>--}}
                                                </div>

                                            @endif

                                            {{--<script>--}}
                                                {{--$(document).ready(function () {--}}
                                                    {{--$("#campaign_{{ 2 }}_{{ 1000 }} input[type=range]").on(--}}
                                                        {{--"change",--}}
                                                        {{--function () {--}}
                                                            {{--var option = $("#myRange_{{ 1000 }}").val();--}}
                                                            {{--$("#question_range_{{ 1000 }}").val(option + '_' + option);--}}
                                                            {{--$("#campaign_{{ 2 }}_{{ 1000 }}_range_ok")--}}
                                                                {{--.removeClass('hide');--}}
                                                        {{--});--}}
                                                {{--});--}}
                                                {{--var slider = document.getElementById("myRange_{{ 1000 }}");--}}
                                                {{--var output = document.getElementById("demo_{{ 1000 }}");--}}
                                                {{--output.innerHTML = slider.value;--}}

                                                {{--slider.oninput = function () {--}}
                                                    {{--output.innerHTML = this.value;--}}
                                                {{--}--}}
                                            {{--</script>--}}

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






