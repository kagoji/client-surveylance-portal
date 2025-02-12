@extends('layouts.master')
@section('css')
<link rel="stylesheet" href="{{asset('assets/css/multi-step.css')}}">
<style type="text/css">
    .crfeateCampainContainer {
        max-width: 1500px;
        width: 100%;
    }
</style>
@endsection
@section('content')

    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <div class="container-fluid">
                
            </div><!-- /.container-fluid -->
        </section>

        <!-- Main content -->
        <section class="content flow-design crfeateCampainContainer">
            <div class="container-fluid">

                <!-- Step form -->
                <div class="row">
                    @include('layouts.multi-step')
                </div>
                <!-- end Step form -->

                <div class="row mb-2 mt-5">
                    <div class="col-sm-6">
                        <h1 class="default-colour">Design Campaign FLow</h1>
                    </div>
                    
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-body" style="margin-left: -20px;">
                                <form id="campaign_data" action="{{route('campaign-flow-design',$campaign_id)}}" method="get" enctype="multipart/form-data">
                                    {!! csrf_field() !!}
    
                                    <div class="row">
                                        <div class="col-md-3">
                                            <label>How many Label?</label>
                                        </div>
                                        <div class="col-md-4">
                                            <input type="number" class="form-control" name="campaign_level" value="{{isset($campaign_level)?$campaign_level:0}}">
                                            @if(isset($action))
                                                <input type="hidden" class="form-control" name="action" value="{{isset($action)?$action:0}}">
                                            @endif
                                            
                                        </div>
                                        
                                        <div class="col-md-4 left" style="max-width: inherit !important;">
                                            <button type="submit" id="survey_info" class="btn custom-btn-search float-left mbMargin">Submit</button>
                                            @if(isset($campaign_level))
                                            
                                            <a onclick="window.location.href='{{ route('campaign-flow-design', $campaign_id) }}'" class="btn btn-warning float-right mbMargin">Cancel</a>
                                            @endif
                                        </div>
                                    </div>
    
                                </form>
                            </div>
                        </div>
                    </div>             
                </div>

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

                @if(isset($campaign_level))

                    <form id="question_data" action="{{ route('campaign-flow-design-submit',$campaign_id) }}" method="post" enctype="multipart/form-data">
                        {!! csrf_field() !!}
                        <input type="hidden" name="campaign_id" value="{{$campaign_id}}"/>
                        <input type="hidden" name="campaign_level" value="{{isset($campaign_level)?$campaign_level:0}}"/>
                        <input type="hidden" name="action" value="{{isset($action)?$action:''}}"/>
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
                                                            <select class="form-control select2 questionSelection" name="level_question_{{$i}}_0_0" id="level_question_{{$i}}_0_0" data-level="{{$i}}" data-branch="0" data-option="0" required>
                                                                <option value="">Choose Question</option>
                                                                @if(!empty($all_question_list) && $all_question_list->isNotEmpty())
                                                                    @foreach($all_question_list as $question_list)
                                                                        <option value="{{ $question_list->id }}_{{$question_list->answer_type}}_{{$question_list->question_type}}">{{ $question_list->question_title }}</option>
                                                                    @endforeach
                                                                @endif
                                                            </select>
                                                        </div>
                                                        <input type="hidden" name="levelQuestionSelection[]" value="level_question_{{$i}}_0_0"/>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6" style="padding: 10px">
                                                <div class="cardw" style="padding: 10px">
                                                    <div class="form-group formBox">
                                                        <label class="col-form-label"> Choose Option<span style="color: red">*</span></label>
                                                        <div class="formInput">
                                                            <div class="custom-control custom-switch custom-switch-off-default custom-switch-on-success">
                                                                <!-- switch_Campaign_id}}_Level}}_branch}}_option}}-->
                                                                <input type="checkbox" data-switch="levelSwitch" class="custom-control-input branchswithchCheck" name="customSwitch_{{$campaign_id}}_{{$i}}_0_0" value="1" id="customSwitch_{{$campaign_id}}_{{$i}}_0_0" data-level="{{$i}}" data-branch="0" data-option="0">
                                                                <label class="custom-control-label" for="customSwitch_{{$campaign_id}}_{{$i}}_0_0">Question  branching with option</label>

                                                                <input type="hidden" name="levelbranchAction[]" value="customSwitch_{{$campaign_id}}_{{$i}}_0_0"/>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- Leval Row End -->
                                        <!-- Level Child Row start -->
                                            <div class="branching_{{$i}}_0">

                                            </div>
                                        <!-- Level Child Row start -->
                                        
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
                        <div class="row">
                            <div class="col-md-12">
                                <div class="btn text-left">
                                    <button type="submit" id="question_info" name="save_question" class="btn custom-btn float-left" value="save_next">Save & Next</button>
                                </div>
                            </div>
                        </div>
                    </form>

                @endif
                


            </div><!-- /.container-fluid -->
        </section>
        <!-- /.content -->
    </div>

    <input type="hidden" class="site_url" value="{{url('/')}}"/>
    <input type="hidden" class="campaign_id" value="{{$campaign_id}}"/>

@endsection
@section('js')
<script>
    $(document).ready(function(){

       
        $('.flow-design').on('change','.branchswithchCheck',function(e){

            let site_url = $('.site_url').val();
            let campaign_id = $('.campaign_id').val();

            let switchType = $(this).data('switch');
            let level = $(this).data('level');
            let branch = $(this).data('branch');
            let option = $(this).data('option');
            console.log('switchType',switchType);
            console.log(`Level: ${level}, Branch: ${branch}, Option: ${option}`);
            // let question='';
            // if(switchType=='levelSwitch'){
            //      question = `level_question_${level}_${branch}_${option}`;
            //      console.log("levelSwitch question",question);
            // }else{
            //      question = `branch_question_${level}_${branch}_${option}`;
            //      console.log("branchSwitch question",question);
            // }

            let question = `level_question_${level}_${branch}_${option}`;
            
            let tgr_action='';
            //Switch check
            if ($(this).is(':checked')) {
                console.log("Checkbox is checked!");
                tgr_action='add';
                

            } else {
                console.log("Checkbox is unchecked!");
                tgr_action='remove';
            }

            console.log("tgr_action",tgr_action);

            let question_str = $('#'+question).val();
            console.log("question_str",question_str);

            let parts = question_str.split("_");
            let question_id = parts[0];
            let question_answer_type = parts[1];
            let question_type = parts[2];
            console.log("question_answer_type",question_answer_type);
            console.log("question_type",question_type);

            let branchingDiv = `.branching_${level}_${branch}`;
            console.log("branchingDiv",branchingDiv);


            // Ensure `nestBranchingDiv` is properly defined
            let nestBranchingDivClass = `nested_branching_${level}_${branch}_${option}`;
            let nestBranchingDivSelector = `.${nestBranchingDivClass}`;

            let question_answer_arr = ["mcq","dropdown","emoji","text"];

            if(question_type.trim()=='single'){

                if(!question_answer_arr.includes(question_answer_type)){

                    if(question_id.length > 0 && tgr_action=='add'){
                        $.ajax({
                            url: site_url+`/campaign-build/${campaign_id}/${question_id}/${level}/${branch}/${option}/question`, // Replace with your server endpoint
                            type: 'GET', // or 'GET' depending on your API
                            
                            
                            success: function(response) {
                                // Handle the response
                                //console.log("response",response);
                                console.log("response");

                                if (branch == 0) {
                                    $(branchingDiv).html(response);
                                } else {
                                    
                                    
                                    if ($(nestBranchingDivSelector).length > 0) {
                                        console.log('The nestBranchingDiv exists.');
                                    } else {
                                        console.log('The nestBranchingDiv is being created.');
                                        $(branchingDiv).append(`<div class="${nestBranchingDivClass}"></div>`);
                                    }
                                    
                                    // Update the nested div's content
                                    $(nestBranchingDivSelector).html(response);
                                }
                                

                                
                            },
                            error: function(xhr, status, error) {
                                // Handle errors
                                console.error('Error:', error);
                                $('#response').html('An error occurred while processing your request.');
                            }
                        });

                    }else{
                        console.log("brnach div clear");
                        if(tgr_action=="remove"){
                            if(branch==0){
                                $(branchingDiv).empty();

                            }else{
                                $(nestBranchingDivSelector).empty();
                            }
                        }
                            
                    }

                }else{
                    console.log("branch question not");
                    $(this).prop('checked', false);
                    noBranchingmessage()
                }
            }else{
                console.log("multiple answer branch question not");
                $(this).prop('checked', false);
                noBranchingmessage()
            }

            

            

        });

    function noBranchingmessage() {
        swal({
            title: "No branching",
            text: "This question can not create branching",
            icon: "warning",
            
            dangerMode: true,
        }).then(function() {
            
        })
    }
    });
</script>
@endsection
