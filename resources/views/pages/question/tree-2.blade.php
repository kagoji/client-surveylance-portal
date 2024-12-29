<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Interactive Decision Tree</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }

        ul {
            list-style-type: none;
            margin: 0;
            padding: 0;
        }

        li {
            margin: 5px 0;
            padding-left: 20px;
            position: relative;
        }

        li::before {
            content: '';
            position: absolute;
            top: 12px;
            left: 0;
            width: 10px;
            height: 1px;
            background-color: #000;
        }

        li::after {
            content: '';
            position: absolute;
            top: 12px;
            left: 5px;
            width: 1px;
            height: 100%;
            background-color: #000;
        }

        li:last-child::after {
            height: 12px;
        }

        .hidden {
            display: none;
        }

        .toggle {
            cursor: pointer;
            color: blue;
            text-decoration: underline;
            margin-right: 5px;
        }
    </style>
</head>

<body>
    <h1>Interactive Decision Tree</h1>

    <ul>
        @php
        $exits_array = [];
        @endphp

        @foreach($all_questions as $key => $question)

        @if(!in_array($question->conditional_question_level,$exits_array))
        <li>{{ $question->question_title }}</li>
        <ul>
            @if($question->answer_type != 'text' )
            @for($op = 1; $op <= 11; $op++) @php $optionCol='question_for_option_' . $op; $optionName='name_of_option_'
                . $op; @endphp @if(!empty($question->$optionName) && $question->$optionName)
                <li>
                    {{ $question->$optionName }}
                    @if($question->conditional_question_child != 0)
                    <span class="toggle">[+]</span>
                    <ul class="hidden">
                        {{-- Add child questions recursively or other nested content here --}}
                    </ul>
                    @endif
                </li>
                @endif
                @endfor
        </ul>
        @else
        <li>{{ $question->question_for_option_text }}</li>
        @endif
    </ul>
    @php
    $exits_array []= $question->conditional_question_level;
    print_r($exits_array);
    @endphp
    @endif
    @endforeach
    </ul>





    <li><span class="caret caret-down">আপনার প্রিয় মুভি ঘরানা কী?</span>
        <ul class="nested active">
            <li><span class="caret" onclick="treeView(1647,78)">? রোম্যান্স</span>
                <ul class="nested">
                    <li id="nest_tree_78"></li>

                </ul>
            </li>
            <li><span class="caret" onclick="treeView(1647,194)">? কমেডি</span>
                <ul class="nested">
                    <li id="nest_tree_194"></li>

                </ul>
            </li>
            <li><span class="caret" onclick="treeView(1647,230)">?️ থ্রিলার</span>
                <ul class="nested">
                    <li id="nest_tree_230"></li>

                </ul>
            </li>

        </ul>
    </li>


</body>

</html>