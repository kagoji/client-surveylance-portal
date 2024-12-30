
<link rel="stylesheet" href="{{asset('assets/css/various-question.css')}}">
        @if(count($demo_question_list)>0)

            <div class="signUpWrap createSurveyWrap" style="padding: 0px">
                <div class="container">
                    <div class="createSurveyTop" style="margin-bottom: 20px">
                        <h4 class="text-center">Question List</h4>
                        {{--<h2 class="text-center">You May create update or delete question</h2>--}}
                    </div>
                    <div class="row createSurveyRow">
                        @forelse($demo_question_list as $key=>$demo_question)
                            <div class="col-md-12 col-sm-12 col-xs-12 createSurveyCol">
                                <div class="createSurveySingleItem mb-2">




                                    {{--@for($i = 0; $i<=2; $i++)
                                        <?php echo $options = 'question_option_' . $i; ?>
                                    @endfor--}}




                                    <div class="itemInner">
                                        <div class="itemInfo">
                                            <h5><b>{{$key+1}}.</b> {{$demo_question->question_title }}</h5>
                                            @if($demo_question->answer_type=='mcq' && $demo_question->question_type=='single')
                                                {{--@for ($i = 11; $i >= 1; $i--)--}}
                                                    @for ($i = 1; $i <= 11; $i++)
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
                                                {{--@for ($i = 11; $i >= 1; $i--)--}}
                                                @for ($i = 1; $i <= 11; $i++)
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
                                                <select class="form-control" id="cars" name="cars">
                                                    <option value="">Select One</option>
                                                    {{--@for ($i = 11; $i >= 1; $i--)--}}
                                                    @for ($i = 1; $i <= 11; $i++)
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
                                                                                        for="question_{{ $demo_question->id }}_{{ $i }}">{{ $i }}</label>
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
                                                                           id="myRange_{{ $demo_question->question_position }}">

                                                                    <input name="question_{{ $demo_question->id }}[]"
                                                                           value=""
                                                                           id="question_range_{{ $demo_question->question_position }}"
                                                                           value=""
                                                                           type="hidden"
                                                                           class="checkbox-button-input ">

                                                                </div>
                                                                <p class="rangeValue"><span
                                                                            id="demo_{{ $demo_question->question_position }}"></span>
                                                                </p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <script>
                                                    $(document).ready(function () {
                                                        $("#campaign_{{ $demo_question->question_campaign_id }}_{{ $demo_question->question_position }} input[type=range]").on(
                                                            "change",
                                                            function () {
                                                                var option = $("#myRange_{{ $demo_question->question_position }}").val();
                                                                $("#question_range_{{ $demo_question->question_position }}").val(option + '_' + option);
                                                                $("#campaign_{{ $demo_question->question_campaign_id }}_{{ $demo_question->question_position }}_range_ok")
                                                                    .removeClass('hide');
                                                            });
                                                    });
                                                    var slider = document.getElementById("myRange_{{ $demo_question->question_position }}");
                                                    var output = document.getElementById("demo_{{ $demo_question->question_position }}");
                                                    output.innerHTML = slider.value;

                                                    slider.oninput = function () {
                                                        output.innerHTML = this.value;
                                                    }
                                                </script>

                                            @endif

                                            @if($demo_question->answer_type=='image')
                                                <div class="question-body clearfix notranslate">
                                                    <div class="answer-option-colanswer-option-col-2">
                                                        <div class="imgSelectQuestion">
                                                            @for ($i = 1; $i <= 11; $i++)
                                                                @php
                                                                    $currentURL = Request::root();
                                                                    $options = 'question_option_' . $i;
                                                                    $options_image = 'question_option_' . $i . '_image';

                                                                @endphp
                                                                @if (isset($demo_question->$options) && !empty($demo_question->$options)
                                                                && isset($demo_question->$options_image) && !empty($demo_question->$options_image))
                                                                    <div class="imgSelectItem gallerySelectItem">
                                                                        <input type="radio" hidden
                                                                               name="question_{{ $demo_question->id }}[]"
                                                                               value="{{ $demo_question->$options }}_{{ $i }}"
                                                                               id="question_{{ $demo_question->id }}_{{ $i }}">
                                                                        <label for="question_{{ $demo_question->id }}_{{ $i }}">
                                                                            <img style="height: 80px"
                                                                                    {{--src="{{$currentURL}}/{{ $demo_question->$options_image }}"--}}
                                                                                    src="{{ $demo_question->$options_image }}"
                                                                                    alt="{{ $demo_question->$options }}"
                                                                                    class="img-fluid">
                                                                        </label>
                                                                    </div> @endif
                                                            @endfor

                                                        </div>
                                                    </div>
                                                </div>
                                            @endif

                                            @if($demo_question->answer_type=='flash_image2')
                                                <div class="question-body clearfix notranslate ">
                                                    <div class="answer-option-colanswer-option-col-2">
                                                        <div class="flashImgWrap">
                                                            <div class="flashImgInner">
                                                                <div class="flashImg">
                                                                    @php
                                                                        $currentURL = Request::root();

                                                                    @endphp

                                                                    @if (!empty($demo_question->question_image))
                                                                        <img src="{{ $demo_question->question_image }}"
                                                                             alt="{{ $demo_question->question_title }}"
                                                                             class="img-fluid">
                                                                    @else
                                                                        {{ $demo_question->question_title }}
                                                                    @endif
                                                                </div>
                                                            </div>
                                                            <div id="countdown">
                                                                <div id="countdown-number"></div>
                                                                <svg>
                                                                    <circle r="18" cx="20"
                                                                            cy="20"></circle>
                                                                </svg>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif

                                            @if($demo_question->answer_type=='text')
                                                <input type="text" class="form-control"
                                                       name="question_{{ $demo_question->id }}[]"
                                                       value=""
                                                       id="question_{{ $demo_question->id }}_{{ $i }}">

                                            @endif

                                            @if($demo_question->answer_type=='audio')                                            
                                            <audio controls id="audioPlayer_{{$demo_question->id}}"></audio>
                                            @endif

                                            @if($demo_question->answer_type=='emoji')                                            
                                            <div class="imgSelectQuestion clearfix">
                                            <label
                                                        data-sm-radio-button-label
                                                        class="imgSelectItem img emojiSelectItem"
                                                        for="question_1">

                                                    
                                                    <img style="max-width: 10%"
                                                            src="/assets/images/emoji_5.png"
                                                            alt="Emoji image"
                                                            class="">

                                                       
                                                            <img style="max-width: 10%"
                                                                    src="/assets/images/emoji_4.png"
                                                                    alt="Emoji image"
                                                                    class="">

                                                        
                                                            <img  style="max-width: 10%"
                                                                    src="/assets/images/emoji_3.png"
                                                                    alt="Emoji image"
                                                                    class="">

                                                            
                                                                <img style="max-width: 10%"
                                                                        src="/assets/images/emoji_2.png"
                                                                        alt="Emoji image"
                                                                        class="">

                                                                
                                                                    <img style="max-width: 10%"
                                                                            src="/assets/images/emoji_1.png"
                                                                            alt="Emoji image"
                                                                            class="">
                                                        
                                                </label>
                                            </div>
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

                        <div class="col-md-12 col-sm-12 col-xs-12 float-right text-right createSurveyCol inh-background pt-5">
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
                <div class="signUpWrap createSurveyWrap" style="padding: 0px; min-height: 0vh">
                    <div class="container">
                        <div class="createSurveyTop" style="margin-bottom: 20px">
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






