{{--<ul id="myUL">--}}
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
            <li><span class="caret caret-down">{{$question->question_title}}</span>
                <ul class="nested active">
                    @if(empty($question->question_for_option_1))
                        <li class="<?php echo ($question->name_of_option_1 != NULL)? 'notActive':'' ?>">{{$question->name_of_option_1}}</li>
                    @else
                        <li><span onclick="treeView({{$question->question_for_option_1}},{{$new_div_id+1}})" class="caret caret-down">{{$question->name_of_option_1}}</span>
                            <ul class="nested active">
                                <li id="nest_tree_{{$new_div_id+1}}"></li>
                                {{--<li id="nest_tree_{{$new_div_id}}"></li>--}}
                                {{--<li>{{getTree(1)}}</li>--}}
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
                        <li class="<?php echo ($question->name_of_option_2 != NULL)? 'notActive':'' ?>">{{$question->name_of_option_2}}</li>
                    @else
                        <li><span class="caret caret-down" onclick="treeView({{$question->question_for_option_2}},{{$new_div_id+2}})">{{$question->name_of_option_2}}</span>
                            <ul class="nested active">
                                <li id="nest_tree_{{$new_div_id+2}}"></li>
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
                        <li class="<?php echo ($question->name_of_option_3 != NULL)? 'notActive':'' ?>">{{$question->name_of_option_3}}</li>
                    @else
                        <li><span class="caret caret-down" onclick="treeView({{$question->question_for_option_3}},{{$new_div_id+3}})">{{$question->name_of_option_3}}</span>
                            <ul class="nested active">
                                <li id="nest_tree_{{$new_div_id+3}}"></li>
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
                        <li class="<?php echo ($question->name_of_option_4 != NULL)? 'notActive':'' ?>">{{$question->name_of_option_4}}</li>
                    @else
                        <li><span class="caret caret-down" onclick="treeView({{$question->question_for_option_4}},{{$new_div_id+4}})">{{$question->name_of_option_4}}</span>
                            <ul class="nested active">
                                <li id="nest_tree_{{$new_div_id+4}}"></li>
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
                        <li class="<?php echo ($question->name_of_option_5 != NULL)? 'notActive':'' ?>">{{$question->name_of_option_5}}</li>
                    @else
                        <li><span class="caret caret-down" onclick="treeView({{$question->question_for_option_5}},{{$new_div_id+5}})">{{$question->name_of_option_5}}</span>
                            <ul class="nested active">
                                <li id="nest_tree_{{$new_div_id+5}}"></li>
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
                        <li class="<?php echo ($question->name_of_option_6 != NULL)? 'notActive':'' ?>">{{$question->name_of_option_6}}</li>
                    @else
                        <li><span class="caret caret-down" onclick="treeView({{$question->question_for_option_6}},{{$new_div_id+6}})">{{$question->name_of_option_6}}</span>
                            <ul class="nested active">
                                <li id="nest_tree_{{$new_div_id+6}}"></li>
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
                        <li class="<?php echo ($question->name_of_option_7 != NULL)? 'notActive':'' ?>">{{$question->name_of_option_7}}</li>
                    @else
                        <li><span class="caret caret-down" onclick="treeView({{$question->question_for_option_7}},{{$new_div_id+7}})">{{$question->name_of_option_7}}</span>
                            <ul class="nested active">
                                <li id="nest_tree_{{$new_div_id+7}}"></li>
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
                        <li class="<?php echo ($question->name_of_option_8 != NULL)? 'notActive':'' ?>">{{$question->name_of_option_8}}</li>
                    @else
                        <li><span class="caret caret-down" onclick="treeView({{$question->question_for_option_8}},{{$new_div_id+8}})">{{$question->name_of_option_8}}</span>
                            <ul class="nested active">
                                <li id="nest_tree_{{$new_div_id+8}}"></li>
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
                        <li class="<?php echo ($question->name_of_option_9 != NULL)? 'notActive':'' ?>">{{$question->name_of_option_9}}</li>
                    @else
                        <li><span class="caret caret-down" onclick="treeView({{$question->question_for_option_9}},{{$new_div_id+9}})">{{$question->name_of_option_9}}</span>
                            <ul class="nested active">
                                <li id="nest_tree_{{$new_div_id+9}}"></li>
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
                        <li class="<?php echo ($question->name_of_option_10 != NULL)? 'notActive':'' ?>">{{$question->name_of_option_10}}</li>
                    @else
                        <li><span class="caret caret-down" onclick="treeView({{$question->question_for_option_10}},{{$new_div_id+10}})">{{$question->name_of_option_10}}</span>
                            <ul class="nested active">
                                <li id="nest_tree_{{$new_div_id+10}}"></li>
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
                        <li class="<?php echo ($question->name_of_option_11 != NULL)? 'notActive':'' ?>">{{$question->name_of_option_11}}</li>
                    @else
                        <li><span class="caret caret-down" onclick="treeView({{$question->question_for_option_11}},{{$new_div_id+11}})">{{$question->name_of_option_11}}</span>
                            <ul class="nested active">
                                <li id="nest_tree_{{$new_div_id+11}}"></li>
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
            No Question assign
        </li>
    @endif
{{--</ul>--}}


