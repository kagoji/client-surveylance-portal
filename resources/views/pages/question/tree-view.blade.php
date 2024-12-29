@extends('layouts.master')
@section('css')
<!-- <style>
    ul {
        list-style-type: none;
    }
    li {
        margin: 5px 0;
    }
    .level {
        font-weight: bold;
    }
</style> -->
<style>
    ul {
        list-style-type: none; /* Remove bullets */
        margin: 0;
        padding: 0;
    }
    li {
        margin: 5px 0;
        position: relative;
        padding-left: 20px;
    }
    li::before {
        content: '';
        position: absolute;
        top: 10px;
        left: 0;
        width: 10px;
        height: 1px;
        background-color: #000;
    }
    li::after {
        content: '';
        position: absolute;
        top: 10px;
        left: 5px;
        width: 1px;
        height: 100%;
        background-color: #000;
    }
    li:last-child::after {
        height: 10px; /* Cut off the vertical line for the last child */
    }
    .root {
        font-weight: bold;
    }
</style>

@endsection
@section('content')

    
    <h1>Tree Structure Example</h1>
    <ul>
        <li class="root">Root Question
            <ul>
                <li>Child Question 1
                    <ul>
                        <li>Sub-child Question 1.1</li>
                        <li>Sub-child Question 1.2</li>
                    </ul>
                </li>
                <li>Child Question 2
                    <ul>
                        <li>Sub-child Question 2.1</li>
                        <li>Sub-child Question 2.2</li>
                    </ul>
                </li>
                <li>Child Question 3</li>
            </ul>
        </li>
    </ul>


<h1>Question Tree View</h1>
    <ul>
        @foreach ($groupedQuestions as $level => $questions)
            <li class="level">Level {{ $level }}
                <ul>
                    @foreach ($groupedQuestions as $level => $questions)
                        <li class="level">Level {{ $level }}
                            <ul>
                                @foreach ($questions as $question)
                                    <li>
                                        <strong>{{ $question->question_title }}</strong> 
                                        <em>({{ $question->question_for_option_text ?? 'No text' }})</em>
                                        <br>
                                        <small>{{ $question->question_description }}</small>

                                        {{-- Check for children questions --}}
                                        @php
                                            $childQuestions = $groupedQuestions->get($level + 1) ?? collect(); // Default to empty collection
                                            $filteredChildren = $childQuestions->filter(function($child) use ($question) {
                                                return $child->conditional_question_child == $question->question_id;
                                            });
                                        @endphp

                                        @if ($filteredChildren->isNotEmpty())
                                            <ul>
                                                @foreach ($filteredChildren as $child)
                                                    <li>
                                                        <strong>{{ $child->question_title }}</strong> 
                                                        <em>({{ $child->question_for_option_text ?? 'No text' }})</em>
                                                        <br>
                                                        <small>{{ $child->question_description }}</small>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                        </li>
                    @endforeach

                </ul>
            </li>
        @endforeach
    </ul>
@endsection