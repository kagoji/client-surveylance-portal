@extends('layouts.master')

@section('content')

    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="default-colour">Design Campaign FLow</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            {{--<li class="breadcrumb-item"><a href="#">Home</a></li>
                            <li class="breadcrumb-item active">Question</li>--}}
                        </ol>
                    </div>
                </div>
            </div><!-- /.container-fluid -->
        </section>

        <!-- Main content -->
        <section class="content">
            <div class="container-fluid">
                @if (session()->has('message') || session()->has('status') || $errors->any() || session('error_msg'))
                    <div class="row justify-content-center">
                        <div class="col-md-12 justify-content-center">
                            <div class="card">
                                <div class="card-body">
                                    @include('layouts.msg')
                                </div>
                            </div>
                        </div>
                    </div>
                @endif


                @if(isset($campaign_level) && $campaign_level>0)
                    @for($i=1;$i<=$campaign_level;$i++)
                    <div class="row justify-content-center"><!-- Level row -->
                        <div class="col-md-12 justify-content-center">
                            <div class="card"><!-- main card -->
                              
                                <div class="row">
                                    <div class="col-md-12">
                                        <p style="text-align: center; margin-top: 10px">LEVEL : {{$i}}</p>
                                    </div>
                                </div>
                                  
                                <!-- Leval Row start -->
                                <div class="row"> 
                                    <div class="col-md-6" style="padding: 10px">
                                        <div class="cardw" style="padding: 10px">
                                            <div class="form-group formBox">
                                                
                                                <label class="col-form-label" for="inputSuccess">Level {{$i}}. Question: <span style="color: red">*</span></label>
                                                <div class="formInput">
                                                    <select class="form-control select2" name="campaign_category" id="level_question_{{$i}}" required>
                                                        <option value="">Choose Question</option>
                                                        @if(!empty($all_question_list) && $all_question_list->isNotEmpty())
                                                            @foreach($all_question_list as $question_list)
                                                                <option value="{{ $question_list->id }}">{{ $question_list->question_title }}</option>
                                                            @endforeach
                                                        @endif
                                                    </select>
                                                </div>
                                                
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6" style="padding: 10px">
                                        <div class="cardw" style="padding: 10px">
                                            <div class="form-group formBox">
                                                <label class="col-form-label"> Choose Option<span style="color: red">*</span></label>
                                                <div class="formInput">
                                                    <div class="custom-control custom-switch custom-switch-off-default custom-switch-on-success">
                                                        <input type="checkbox" class="custom-control-input brachswithchCheck" id="customSwitch{{$i}}" data-level="{{$i}}" data-child="1">
                                                        <label class="custom-control-label" for="customSwitch{{$i}}">Question  branching with option</label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- Leval Row End -->
                                 @php
                                    $question_id = 1640;
                                    $Questionary = App\Model\Question::find($question_id);
                                 @endphp
                                 <!-- Level Child Row start -->
                                 <div class="row justify-content-center"><!-- Level row -->
                                    <div class="col-md-12 justify-content-center">
                                        <div class="card"><!-- main card -->
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <p style="text-align: center; margin-top: 10px">Branch : 1</p>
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
                                                                    <select class="form-control select2" name="campaign_category" id="level_question_{{$i}}" required>
                                                                        <option value="">Choose Question</option>
                                                                        @if(!empty($all_question_list) && $all_question_list->isNotEmpty())
                                                                            @foreach($all_question_list as $question_list)
                                                                                <option value="{{ $question_list->id }}">{{ $question_list->question_title }}</option>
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
                                                                        <input type="checkbox" class="custom-control-input brachswithchCheck" id="customSwitch{{$op}}" data-level="{{$i}}" data-child="2">
                                                                        <label class="custom-control-label" for="customSwitch{{$op}}">Question  branching with option</label>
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
                                  <!-- Level Child Row end -->
                                  
                            </div>
                        </div>
                    </div><!-- /.main row --><!-- /Level row -->
                    @endfor
                @else
                <div class="row justify-content-center"><!-- Level row -->
                    <div class="col-md-12 justify-content-center">
                        <div class="card"><!-- main card -->
                            @include('layouts.msg')
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="card-body"> <!-- .main card-body -->
                                        <P>Campaign Level need to be defined</P>
                                    </div>
                                    <!-- /.main card-body -->
                                </div>
                            </div><!-- /Level row -->
                            <!-- /.main card -->
                        </div>
                    </div>
                </div><!-- /.main row --><!-- /Level row -->
                @endif
                


            </div><!-- /.container-fluid -->
        </section>
        <!-- /.content -->
    </div>

@endsection
@section('js')
<script>
    $(document).ready(function(){
        $('.brachswithchCheck').change(function(){
            alert("DDD");
        });
    });
</script>
@endsection
