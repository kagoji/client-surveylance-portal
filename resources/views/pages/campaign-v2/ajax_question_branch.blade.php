<div class="row justify-content-center"><!-- Level row -->
    <div class="col-md-12 justify-content-center">
        <div class="card"><!-- main card -->
            <div class="row">
                <div class="col-md-12">
                    @if(isset($option)&&($option==0))
                        <!-- <p style="text-align: center; margin-top: 10px">Branch : {{$branch+1}}</p> -->
                        <p style="text-align: center; margin-top: 10px;font-weight: bold;background-color: green;">L - {{$level}}</p>
                    @else
                        <p style="text-align: center; margin-top: 10px;font-weight: bold;background-color: #EF8ED2;">Branching : {{$branch}} In Level - {{$level}} from Option - {{$option}}</p>
                    @endif
                    
                    <!-- <p style="text-align: center; margin-top: 10px">Branch : {{$branch+1}}</p> -->
                    <p style="text-align: center; margin-top: 10px">Question : {{$Questionary->question_title }} ({{isset($option_name)}})</p>
                </div>
            </div>
              
            <!-- Leval Row start -->
            <div class="row"> 
                <div class="col-md-3" style="padding: 10px">
                    <div class="cardw" style="padding: 10px">
                        <div class="form-group formBox">

                            @for($op=1;$op <= 11;$op++)
                                @php
                                    $options ='question_option_'.$op;
                                @endphp
                                @if(isset($Questionary->$options) && !empty($Questionary->$options))
                                <label class="col-form-label" >Option {{$op}}</span></label>
                                <div class="formInput">
                                    <input type="text" class="form-control" value="{{$Questionary->$options}}" disabled>
                                    <input type="hidden" name="questionary_option_{{$Questionary->id}}[]" value="branch_question_{{$Questionary->id}}_{{$level}}_{{$branch+1}}_{{$op}}_{{$Questionary->$options}}" >
                                </div>  
                                @endif
                            @endfor
                        </div>
                    </div>
                </div>
                <div class="col-md-6" style="padding: 10px">
                    <div class="cardw" style="padding: 10px">
                        <div class="form-group formBox">

                            @for($op=1;$op <= 11;$op++)
                                @php
                                    $options ='question_option_'.$op;
                                @endphp
                                @if(isset($Questionary->$options) && !empty($Questionary->$options))
                                <label class="col-form-label" >For Option {{$op}} Next Question</span></label>
                                <div class="formInput">
                                    <select class="form-control select2" name="branch_question_{{$Questionary->id}}_{{$level}}_{{$branch+1}}_{{$op}}" id="level_question_{{$level}}_{{$branch+1}}_{{$op}}">
                                        <option value="">Choose Question</option>
                                        @if(!empty($all_question_list) && $all_question_list->isNotEmpty())
                                            @foreach($all_question_list as $question_list)
                                                <option value="{{ $question_list->id }}_{{$question_list->answer_type}}_{{$question_list->question_type}}">{{ $question_list->question_title }}</option>
                                            @endforeach
                                        @endif
                                    </select>
                                </div>
                                <input type="hidden" name="branchQuestionSelection[]" value="branch_question_{{$Questionary->id}}_{{$level}}_{{$branch+1}}_{{$op}}"/>
                                @endif
                            @endfor
                        </div>
                    </div>
                </div>
                <div class="col-md-3" style="padding: 10px">
                    <div class="cardw" style="padding: 10px">
                        <div class="form-group formBox">

                            @for($op=1;$op <= 11;$op++)
                                @php
                                    $options ='question_option_'.$op;
                                @endphp
                                @if(isset($Questionary->$options) && !empty($Questionary->$options))
                                
                                <label class="col-form-label"> Choose Option: {{$op}}<span style="color: red">*</span></label>
                                <div class="formInput">
                                    <div class="custom-control custom-switch custom-switch-off-default custom-switch-on-success">
                                        <!-- switch_Campaign_id}}_Level}}_branch}}_option}}-->
                                        <input type="checkbox" data-switch="branchSwitch" class="custom-control-input branchswithchCheck" name="nestSwitch_{{$Questionary->id}}_{{$level}}_{{$branch+1}}_{{$op}}" value="1" id="customSwitch_{{$Questionary->id}}_{{$level}}_{{$branch+1}}_{{$op}}" data-level="{{$level}}" data-branch="{{$branch+1}}" data-option="{{$op}}">
                                        <label class="custom-control-label" for="customSwitch_{{$Questionary->id}}_{{$level}}_{{$branch+1}}_{{$op}}">Question  branching with option</label>
                                    </div>
                                </div>
                                <input type="hidden" name="nestbranchAction[]" value="nestSwitch_{{$Questionary->id}}_{{$level}}_{{$branch+1}}_{{$op}}"/>
                                @endif
                            @endfor
                            
                        </div>
                    </div>
                </div>
            </div>
            <!-- Leval Row End -->
             <!-- Level Child Row start -->
             <div class="branching_{{$level}}_{{$branch+1}}">

             </div>
            <!-- Level Child Row start -->
              
        </div>
    </div>
</div>