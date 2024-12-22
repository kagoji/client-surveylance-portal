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
                                                    <select class="form-control select2 questionSelection" name="campaign_category" id="level_question_{{$i}}_0_0" data-level="{{$i}}" data-branch="0" data-option="0" required>
                                                        <option value="">Choose Question</option>
                                                        @if(!empty($all_question_list) && $all_question_list->isNotEmpty())
                                                            @foreach($all_question_list as $question_list)
                                                                <option value="{{ $question_list->id }}_{{$question_list->answer_type}}">{{ $question_list->question_title }}</option>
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
                                                        <!-- switch_Campaign_id}}_Level}}_branch}}_option}}-->
                                                        <input type="checkbox" class="custom-control-input branchswithchCheck" id="customSwitch_{{$campaign_id}}_{{$i}}_0_0" data-level="{{$i}}" data-branch="0" data-option="0">
                                                        <label class="custom-control-label" for="customSwitch_{{$campaign_id}}_{{$i}}_0_0">Question  branching with option</label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- Leval Row End -->
                                <!-- Level Child Row start -->
                                    <div class="branching_{{$i}}_0_0">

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

       
        $('.branchswithchCheck').change(function(){

            let site_url = $('.site_url').val();
            let campaign_id = $('.campaign_id').val();

            let level = $(this).data('level');
            let branch = $(this).data('branch');
            let option = $(this).data('option');
            console.log(`Level: ${level}, Branch: ${branch}, Option: ${option}`);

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

            let branchingDiv = `.branching_${level}_${branch}_${option}`;
            console.log("branchingDiv",branchingDiv);

            let question_answer_arr = ["mcq","dropdown","emoji"];

            if(question_answer_arr.includes(question_answer_type)){

                if(question_id.length > 0 && tgr_action=='add'){
                    $.ajax({
                        url: site_url+`/campaign-design/${campaign_id}/${question_id}/${level}/${branch}/${option}/question`, // Replace with your server endpoint
                        type: 'GET', // or 'GET' depending on your API
                        
                        
                        success: function(response) {
                            // Handle the response
                            console.log("response",response);
                            $(branchingDiv).html(response);
                        },
                        error: function(xhr, status, error) {
                            // Handle errors
                            console.error('Error:', error);
                            $('#response').html('An error occurred while processing your request.');
                        }
                    });

                }else{
                    console.log("brnach div clear");
                    if(tgr_action=="remove")
                        $(branchingDiv).remove();
                }

            }else{
                console.log("branch question not");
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
