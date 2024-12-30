@if(isset($question) && !empty($question))
<li><span class="caret caret-down"></span>{{ $question->question_title }}
    <ul class="nested active">
        @if($question->answer_type != 'text' )
            @for($op = 1; $op <= 11; $op++) 
                @php 
                    $optionCol='question_for_option_' . $op; 
                    $optionName='name_of_option_'. $op; 
                @endphp 
                @if(!empty($question->$optionName) && $question->$optionName)
                    @if($question->$optionCol != -1)
                        <!-- <li><span class="caret">{{$question->$optionName}}</span></li> -->

                        <li><span class="caret" onclick="treeView('{{$question->conditional_question_id}}','{{$op}}','{{$question->$optionCol}}')"> {{$question->$optionName}} <span style="color: green; padding-left: 5px;">[+]</span></span>
                            <ul class="nested active">
                                <li id="nest_tree_{{$question->conditional_question_id}}_{{$op}}_{{$question->$optionCol}}"></li>
            
                            </ul>
                        </li>
                    @else
                        <li><span class="caret">{{$question->$optionName}}</span></li>
                    @endif

                    
                @endif
            @endfor
            
        @else
            <li>{{ $question->question_for_option_text }}</li>
        @endif
    </ul>
</li>
@else
<li><span class="caret caret-down"></span>No Data<span></span></li>
@endif
