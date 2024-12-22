<div class="row justify-content-center"><!-- Level row -->
    <div class="col-md-12 justify-content-center">
        <div class="card"><!-- main card -->
            <div class="row">
                <div class="col-md-12">
                    <p style="text-align: center; margin-top: 10px">Branch : {{$branch+1}}</p>
                    <p style="text-align: center; margin-top: 10px">Question : {{$Questionary->question_title }}</p>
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
                                    <select class="form-control select2" name="campaign_category" id="level_question_{{$level}}_{{$branch+1}}_{{$op}}" required>
                                        <option value="">Choose Question</option>
                                        @if(!empty($all_question_list) && $all_question_list->isNotEmpty())
                                            @foreach($all_question_list as $question_list)
                                                <option value="{{ $question_list->id }}_{{$question_list->answer_type}}">{{ $question_list->question_title }}</option>
                                            @endforeach
                                        @endif
                                    </select>
                                </div>
                                  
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
                                        <input type="checkbox" class="custom-control-input branchswithchCheck" id="customSwitch_{{$campaign_id}}_{{$level}}_{{$branch+1}}_{{$op}}" data-level="{{$level}}" data-branch="{{$branch+1}}" data-option="{{$op}}">
                                        <label class="custom-control-label" for="customSwitch_{{$campaign_id}}_{{$level}}_{{$branch+1}}_{{$op}}">Question  branching with option</label>
                                    </div>
                                </div>
                                  
                                @endif
                            @endfor
                            
                        </div>
                    </div>
                </div>
            </div>
            <!-- Leval Row End -->
              
        </div>
    </div>
</div>