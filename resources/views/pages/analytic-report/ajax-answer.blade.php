<select class="form-control custom-select" name="search_answer" style="border: 1px solid #cccccc; margin-top: 3px;" required="">
    @if(isset($question_info) && !empty($question_info))
        @if($question_info->question_option_1!=null)
            <option {{(isset($_GET['search_answer']) && ($_GET['search_answer'] == $question_info->question_option_1)) ? 'selected' : ''}} value="{{$question_info->question_option_1}}">{{$question_info->question_option_1}}</option>
        @endif
        @if($question_info->question_option_2!=null)
            <option {{(isset($_GET['search_answer']) && ($_GET['search_answer'] == $question_info->question_option_2)) ? 'selected' : ''}} value="{{$question_info->question_option_2}}">{{$question_info->question_option_2}}</option>
        @endif
        @if($question_info->question_option_3!=null)
            <option {{(isset($_GET['search_answer']) && ($_GET['search_answer'] == $question_info->question_option_3)) ? 'selected' : ''}} value="{{$question_info->question_option_3}}">{{$question_info->question_option_3}}</option>
        @endif
        @if($question_info->question_option_4!=null)
            <option {{(isset($_GET['search_answer']) && ($_GET['search_answer'] == $question_info->question_option_4)) ? 'selected' : ''}} value="{{$question_info->question_option_4}}">{{$question_info->question_option_4}}</option>
        @endif
        @if($question_info->question_option_5!=null)
            <option {{(isset($_GET['search_answer']) && ($_GET['search_answer'] == $question_info->question_option_5)) ? 'selected' : ''}} value="{{$question_info->question_option_5}}">{{$question_info->question_option_5}}</option>
        @endif
        @if($question_info->question_option_6!=null)
            <option {{(isset($_GET['search_answer']) && ($_GET['search_answer'] == $question_info->question_option_6)) ? 'selected' : ''}} value="{{$question_info->question_option_6}}">{{$question_info->question_option_6}}</option>
        @endif
        @if($question_info->question_option_7!=null)
            <option {{(isset($_GET['search_answer']) && ($_GET['search_answer'] == $question_info->question_option_7)) ? 'selected' : ''}} value="{{$question_info->question_option_7}}">{{$question_info->question_option_7}}</option>
        @endif
        @if($question_info->question_option_8!=null)
            <option {{(isset($_GET['search_answer']) && ($_GET['search_answer'] == $question_info->question_option_8)) ? 'selected' : ''}} value="{{$question_info->question_option_8}}">{{$question_info->question_option_8}}</option>
        @endif
        @if($question_info->question_option_9!=null)
            <option {{(isset($_GET['search_answer']) && ($_GET['search_answer'] == $question_info->question_option_9)) ? 'selected' : ''}} value="{{$question_info->question_option_9}}">{{$question_info->question_option_9}}</option>
        @endif
        @if($question_info->question_option_10!=null)
            <option {{(isset($_GET['search_answer']) && ($_GET['search_answer'] == $question_info->question_option_10)) ? 'selected' : ''}} value="{{$question_info->question_option_10}}">{{$question_info->question_option_10}}</option>
        @endif
        @if($question_info->question_option_11!=null)
            <option {{(isset($_GET['search_answer']) && ($_GET['search_answer'] == $question_info->question_option_11)) ? 'selected' : ''}} value="{{$question_info->question_option_11}}">{{$question_info->question_option_11}}</option>
        @endif
    @endif
</select>
