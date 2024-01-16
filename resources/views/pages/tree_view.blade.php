<ul id="myUL">
    {{--<li><span class="caret">Beverages</span>
        <ul class="nested">
            <li>Water</li>
            <li>Coffee</li>
            <li><span class="caret">tea</span>
                <ul class="nested">
                    <li>Black Tea</li>
                    <li>White Tea</li>
                    <li><span class="caret">Green Tea</span>
                        <ul class="nested">
                            <li>Sencha</li>
                            <li>Gyokuro</li>
                            <li>Matcha</li>
                            <li>Pi Lo Chun</li>
                        </ul>
                    </li>
                </ul>
            </li>
        </ul>
    </li>--}}



    @if(!empty($question))
        {{--@foreach($all_content as $key => $question)--}}
            <li><span class="caret">{{$question->question_title}}</span>
                <ul class="nested">
                    @if(empty($question->question_for_option_1))
                        <li><b>-></b>{{$question->name_of_option_1}}</li>
                    @else
                        <li><span class="caret">{{$question->name_of_option_1}}</span>
                            <ul class="nested">
                                <li>{{getTree(1)}}</li>
                                {{--<li>White Tea</li>
                                <li><span class="caret">Green Tea</span>
                                    <ul class="nested">
                                        <li>Sencha</li>
                                        <li>Gyokuro</li>
                                        <li>Matcha</li>
                                        <li>Pi Lo Chun</li>
                                    </ul>
                                </li>--}}
                            </ul>
                        </li>
                    @endif
                    @if(empty($question->question_for_option_2))
                        <li><b>-></b>{{$question->name_of_option_2}}</li>
                    @else
                        <li><span class="caret">{{$question->name_of_option_2}}</span>
                            <ul class="nested">
                                <li>{{getTree(1)}}</li>
                                {{--<li>White Tea</li>
                                <li><span class="caret">Green Tea</span>
                                    <ul class="nested">
                                        <li>Sencha</li>
                                        <li>Gyokuro</li>
                                        <li>Matcha</li>
                                        <li>Pi Lo Chun</li>
                                    </ul>
                                </li>--}}
                            </ul>
                        </li>
                    @endif
                    @if(empty($question->question_for_option_3))
                        <li><b>-></b>{{$question->name_of_option_3}}</li>
                    @else
                        <li><span class="caret">{{$question->name_of_option_3}}</span>
                            <ul class="nested">
                                <li>{{getTree(1)}}</li>
                                {{--<li>White Tea</li>
                                <li><span class="caret">Green Tea</span>
                                    <ul class="nested">
                                        <li>Sencha</li>
                                        <li>Gyokuro</li>
                                        <li>Matcha</li>
                                        <li>Pi Lo Chun</li>
                                    </ul>
                                </li>--}}
                            </ul>
                        </li>
                    @endif
                    @if(empty($question->question_for_option_4))
                        <li><b>-></b>{{$question->name_of_option_4}}</li>
                    @else
                        <li><span class="caret">{{$question->name_of_option_4}}</span>
                            <ul class="nested">
                                <li>{{getTree(1)}}</li>
                                {{--<li>White Tea</li>
                                <li><span class="caret">Green Tea</span>
                                    <ul class="nested">
                                        <li>Sencha</li>
                                        <li>Gyokuro</li>
                                        <li>Matcha</li>
                                        <li>Pi Lo Chun</li>
                                    </ul>
                                </li>--}}
                            </ul>
                        </li>
                    @endif
                    @if(empty($question->question_for_option_5))
                        <li><b>-></b>{{$question->name_of_option_5}}</li>
                    @else
                        <li><span class="caret">{{$question->name_of_option_5}}</span>
                            <ul class="nested">
                                <li>{{getTree(1)}}</li>
                                {{--<li>White Tea</li>
                                <li><span class="caret">Green Tea</span>
                                    <ul class="nested">
                                        <li>Sencha</li>
                                        <li>Gyokuro</li>
                                        <li>Matcha</li>
                                        <li>Pi Lo Chun</li>
                                    </ul>
                                </li>--}}
                            </ul>
                        </li>
                    @endif
                    @if(empty($question->question_for_option_6))
                        <li><b>-></b>{{$question->name_of_option_6}}</li>
                    @else
                        <li><span class="caret">{{$question->name_of_option_6}}</span>
                            <ul class="nested">
                                <li>{{getTree(1)}}</li>
                                {{--<li>White Tea</li>
                                <li><span class="caret">Green Tea</span>
                                    <ul class="nested">
                                        <li>Sencha</li>
                                        <li>Gyokuro</li>
                                        <li>Matcha</li>
                                        <li>Pi Lo Chun</li>
                                    </ul>
                                </li>--}}
                            </ul>
                        </li>
                    @endif
                    @if(empty($question->question_for_option_7))
                        <li><b>-></b>{{$question->name_of_option_7}}</li>
                    @else
                        <li><span class="caret">{{$question->name_of_option_7}}</span>
                            <ul class="nested">
                                <li>{{getTree(1)}}</li>
                                {{--<li>White Tea</li>
                                <li><span class="caret">Green Tea</span>
                                    <ul class="nested">
                                        <li>Sencha</li>
                                        <li>Gyokuro</li>
                                        <li>Matcha</li>
                                        <li>Pi Lo Chun</li>
                                    </ul>
                                </li>--}}
                            </ul>
                        </li>
                    @endif
                    @if(empty($question->question_for_option_8))
                        <li><b>-></b>{{$question->name_of_option_8}}</li>
                    @else
                        <li><span class="caret">{{$question->name_of_option_8}}</span>
                            <ul class="nested">
                                <li>{{getTree(1)}}</li>
                                {{--<li>White Tea</li>
                                <li><span class="caret">Green Tea</span>
                                    <ul class="nested">
                                        <li>Sencha</li>
                                        <li>Gyokuro</li>
                                        <li>Matcha</li>
                                        <li>Pi Lo Chun</li>
                                    </ul>
                                </li>--}}
                            </ul>
                        </li>
                    @endif
                    @if(empty($question->question_for_option_9))
                        <li><b>-></b>{{$question->name_of_option_9}}</li>
                    @else
                        <li><span class="caret">{{$question->name_of_option_9}}</span>
                            <ul class="nested">
                                <li>{{getTree(1)}}</li>
                                {{--<li>White Tea</li>
                                <li><span class="caret">Green Tea</span>
                                    <ul class="nested">
                                        <li>Sencha</li>
                                        <li>Gyokuro</li>
                                        <li>Matcha</li>
                                        <li>Pi Lo Chun</li>
                                    </ul>
                                </li>--}}
                            </ul>
                        </li>
                    @endif
                    @if(empty($question->question_for_option_10))
                        <li>{{isset($question->name_of_option_10)?'->'.$question->name_of_option_10:$question->name_of_option_10}}</li>
                    @else
                        <li><span class="caret">{{$question->name_of_option_10}}</span>
                            <ul class="nested">
                                <li>{{getTree(1)}}</li>
                                {{--<li>White Tea</li>
                                <li><span class="caret">Green Tea</span>
                                    <ul class="nested">
                                        <li>Sencha</li>
                                        <li>Gyokuro</li>
                                        <li>Matcha</li>
                                        <li>Pi Lo Chun</li>
                                    </ul>
                                </li>--}}
                            </ul>
                        </li>
                    @endif
                    @if(empty($question->question_for_option_11))
                        <li>{{isset($question->name_of_option_11)?'<b>-></b>'.$question->name_of_option_11:$question->name_of_option_11}}</li>
                    @else
                        <li><span class="caret">{{$question->name_of_option_11}}</span>
                            <ul class="nested">
                                <li>{{getTree(1)}}</li>
                                {{--<li>White Tea</li>
                                <li><span class="caret">Green Tea</span>
                                    <ul class="nested">
                                        <li>Sencha</li>
                                        <li>Gyokuro</li>
                                        <li>Matcha</li>
                                        <li>Pi Lo Chun</li>
                                    </ul>
                                </li>--}}
                            </ul>
                        </li>
                    @endif
                </ul>
            </li>
        {{--@endforeach--}}
    @else
        <li class="text-center">
            No Data available
        </li>
    @endif
</ul>