@extends('layouts.master')

@section('css')
    <link rel="stylesheet" href="{{asset('assets/css/custom-modal.css')}}">
    <link rel="stylesheet" href="{{asset('assets/multiselect/jquery.multiselect.css')}}">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.3/css/select2.min.css" rel="stylesheet" />
    {{--<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-multiselect/0.9.13/css/bootstrap-multiselect.css" />--}}
    {{--<link rel="stylesheet" href="{{asset('assets/multiselect-dropdown/css/bootstrap-3.3.2.min.css')}}">--}}
    <link rel="stylesheet" href="{{asset('assets/multiselect-dropdown/css/bootstrap-multiselect.css')}}">
    <style>
        .select2-container--default .select2-selection--single .select2-selection__rendered {
            color: #444;
            line-height: 18px;
        }

        .select2-search--dropdown .select2-search__field {
            height: 30px;
            border-radius: 6.5px
        }
        #framework button {
            width: inherit!important;
        }
        .campaign-postcode .dropdown-menu.show,
        .profession-select .dropdown-menu.show,
        .age-group .dropdown-menu.show,
        .location_zone_div .dropdown-menu.show {
            display: block;
            height: 250px;
            overflow-y: auto;
            overflow-x: hidden;
        }
        .campaign-postcode .btn-group,
        .profession-select .btn-group,
        .age-group .btn-group,
        .location_zone_div .btn-group {
            width: 100%;
        }
        .campaign-postcode .btn-group button,
        .profession-select .btn-group button,
        .age-group .btn-group button,
        .location_zone_div .btn-group button {
            width: 100%;
            overflow: hidden;
        }

        .ms-options-wrap > .ms-options > ul label {
            padding: 0px 4px;
        }

    </style>
    <style>
        #progressbar {
            margin-bottom: 30px;
            overflow: hidden;
            /*CSS counters to number the steps*/
            counter-reset: step;
        }
        #progressbar li {
            list-style-type: none;
            color: #57647e;
            text-transform: uppercase;
            font-size: 14px;
            width: 33.33%;
            float: left;
            position: relative;
            text-align: center
        }
        #progressbar li:before {
            content: counter(step);
            counter-increment: step;
            width: 20px;
            line-height: 20px;
            display: block;
            font-size: 10px;
            color: #333;
            background: #57647e;
            border-radius: 3px;
            margin: 0 auto 5px auto;
        }
        /*progressbar connectors*/
        #progressbar li:after {
            content: '';
            width: 96%;
            height: 2px;
            background: #57647e;
            position: absolute;
            left: -50%;
            top: 9px;
            margin-left: 9px;
            z-index: 99; /*put it behind the numbers*/
        }
        #progressbar li:first-child:after {
            /*connector not needed before the first step*/
            content: none;
        }
        /*marking active/completed steps green*/
        /*The number of the step and the connector before it = green*/
        #progressbar li.active:before,  #progressbar li.active:after{
            background: #27AE60;
            color: white;
        }
    </style>
@endsection

@section('content')
    <style>
        #myProgress {
            width: 100%;
            background-color: #ddd;
        }

        #myBar {
            width: 33%;
            height: 30px;
            background-color: #04AA6D;
        }
    </style>

    <div class="content-wrapper">

    <!-- Main content -->
        <section class="content">
            <div class="container crfeateCampainContainer">
                <!-- Content Header (Page header) -->
                <div class="row mb-2">
                    <div class="col-sm-12">
                        <h1 class="default-colour">Broadcast</h1>
                    </div>
                {{-- <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="#">Home</a></li>
                            <li class="breadcrumb-item active">Question</li>
                        </ol>
                    </div>--}}
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="row">
                                {{--<div class="col-md-12">
                                    <h3 style="text-align: center; margin-top: 10px">Journey</h3>
                                </div>--}}
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    {{--<div class="card-body">--}}
                                    <div class="cardw">
                                        <form id="promotion_data" action="{{ url('/purchase-broadcast-store') }}" method="post" enctype="multipart/form-data">
                                            <div class="row">
                                                <div class="col-md-12" style="padding: 10px">
                                                    <div class="card" style="padding: 10px;margin:10px">
                                                        {!! csrf_field() !!}
                                                        <input type="hidden" name="plan_type" value="broadcast">
                                                        {{--<div class="form-group formBox">
                                                            <div class="row">
                                                                <div class="col-md-4">
                                                                    <label class="col-form-label" for="inputSuccess"> Target Detail</label>
                                                                    --}}{{--<div class="formInput">
                                                                        <img style="width: 100%;margin-top: -6px;" src="{{ url('image/line.jpg') }}">
                                                                        <input readonly checked style="margin-left: 1px" id='csat' class="form-check-input" name="is_csat" value="1" type="radio">
                                                                    </div>--}}{{--
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <label class="col-form-label" for="inputSuccess"> Target Information</label>
                                                                    --}}{{--<div class="formInput">
                                                                        <img style="width: 100%;margin-top: -6px;" src="{{ url('image/line.jpg') }}">
                                                                        <input readonly style="margin-left: 1px" id='csat' class="form-check-input" name="is_csat" value="1" type="radio">
                                                                    </div>--}}{{--
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <label class="col-form-label" for="inputSuccess"> Invoice</label>
                                                                    --}}{{--<div class="formInput">
                                                                        <img style="width: 100%;margin-top: -6px;" src="{{ url('image/line.jpg') }}">
                                                                        <input readonly style="margin-left: 1px" id='csat' class="form-check-input" name="is_csat" value="1" type="radio">
                                                                    </div>--}}{{--
                                                                </div>
                                                                <div class="col-md-12">
                                                                    <div id="myProgress">
                                                                        <div id="myBar"></div>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                        </div>--}}
                                                        <ul id="progressbar">
                                                            <li class="active" id="acc_1">Target Detail</li>
                                                            <li id="acc_2">Target Information</li>
                                                            <li id="acc_3">Invoice</li>
                                                        </ul>
                                                    </div>
                                                </div>
                                                <div class="col-md-12" id="package_detail">
                                                    <div class="col-md-12">
                                                        <h3 style="text-align: center; margin-top: 10px">Channel Detail </h3>
                                                    </div>

                                                    <div class="col-md-12" style="padding: 10px">
                                                        <div class="card" style="padding: 10px;margin:10px">
                                                            <div class="form-group formBox">
                                                                <label class="col-form-label" for="inputSuccess"> Campaign:</label>
                                                                <div class="formInput">
                                                                    <select class="custom-select" name="campaign" id="campaign" required>
                                                                        <option value="">Select</option>
                                                                        @forelse($campaigns as $key=>$campaign)
                                                                            <option value="{{$campaign->id}}">{{$campaign->campaign_name}}</option>
                                                                        @empty
                                                                            <option value="">Empty</option>
                                                                        @endforelse
                                                                    </select>
                                                                </div>
                                                                <span id="campaign_text" style="color: red"></span>
                                                            </div>
                                                            <div class="form-group formBox">
                                                                <label class="col-form-label" for="inputSuccess"> Target User</label>
                                                                <div class="formInput">
                                                                    <input type="number" min="1" name="target_user" class="form-control " id="target_user" required placeholder="Target User">
                                                                    <span id="target_user_text" style="color: red"></span>
                                                                </div>
                                                            </div>

                                                            <div class="form-group formBox">
                                                                <label class="col-form-label" for="inputSuccess"> Package: </label>
                                                                <div class="formInput col-12">
                                                                    <div class="form-group row" id="package">
                                                                        <div class="form-check col-3">
                                                                            <input name="package" onclick="packageControl(this.value)" class="form-check-input" value="sms" id="nps" type="radio">
                                                                            <label for="nps" class="form-check-label">Sms</label>
                                                                        </div>
                                                                        <div class="form-check col-3">
                                                                            <input id='ces' onclick="packageControl(this.value)" class="form-check-input" name="package" value="email" type="radio">
                                                                            <label for="ces" class="form-check-label">Email</label>
                                                                        </div>
                                                                        <div class="form-check col-3">
                                                                            <input id='csat' onclick="packageControl(this.value)" class="form-check-input" name="package" value="both" type="radio">
                                                                            <label for='csat' class="form-check-label">Both</label>
                                                                        </div>
                                                                    </div>
                                                                    <span id="package_text" style="color: red"></span>
                                                                </div>
                                                            </div>

                                                            <div class="form-group formBox" id="package_info">
                                                                <label class="col-form-label" for="inputSuccess"> Package Type: </label>
                                                                <div class="formInput col-12">
                                                                    <div class="form-group row" id="package_type">
                                                                        <div class="form-check col-3">
                                                                            <input name="package_type" onclick="packageTypeControl(this.value)" class="form-check-input" value="fixed" id="nps" type="radio">
                                                                            <label for="nps" class="form-check-label">Fixed</label>
                                                                        </div>
                                                                        <div class="form-check col-3">
                                                                            <input id='ces' class="form-check-input" onclick="packageTypeControl(this.value)" name="package_type" value="percentage" type="radio">
                                                                            <label for="ces" class="form-check-label">Percentage</label>
                                                                        </div>
                                                                    </div>
                                                                    <span id="package_type_text" style="color: red"></span>
                                                                </div>
                                                            </div>


                                                            <div class="form-group formBox" id="fixed_info">
                                                                <label class="col-form-label" for="inputSuccess"> Fixed Detail</label>
                                                                <div class="row">
                                                                    <div class="col-md-6">
                                                                        <input max="100" step="0.5" onchange="setEmailValue(this.value)" type="number" name="fixed_sms" class="form-control " id="fixed_sms" placeholder="SMS" required>
                                                                        <span id="fixed_sms_text" style="color: red"></span>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <input readonly type="number" name="fixed_email" class="form-control " id="fixed_email" placeholder="EMAIL" required>
                                                                        <span id="fixed_email_text" style="color: red"></span>
                                                                    </div>

                                                                </div>

                                                            </div>

                                                            <div class="form-group formBox" id="percentage_info">
                                                                <label class="col-form-label" for="inputSuccess"> Percentage Detail (%)</label>
                                                                <div class="row">
                                                                    <div class="col-md-6">
                                                                        <input onchange="setEmailValuePercent(this.value)" type="number" name="percentage_sms" class="form-control " id="percentage_sms" placeholder="SMS" required>
                                                                        <span id="percentage_sms" style="color: red"></span>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <input readonly type="number" name="percentage_email" class="form-control " id="percentage_email" placeholder="EMAIL" required>
                                                                        <span id="percentage_email" style="color: red"></span>
                                                                    </div>

                                                                </div>

                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-md-12" id="target_information">
                                                    <div class="col-md-12">
                                                        <h3 style="text-align: center; margin-top: 10px">Target Information</h3>
                                                    </div>

                                                    <div class="col-md-12" style="padding: 10px">
                                                        <div class="card" style="padding: 10px">

                                                            <div class="form-group formBox" id="gender_info">
                                                                <label class="col-form-label" for="inputSuccess"> Gender: </label>
                                                                <div class="formInput col-12">
                                                                    <div class="form-group row" id="gender">
                                                                        <div class="form-check col-3">
                                                                            <input name="gender" class="form-check-input" value="1" id="nps" type="radio">
                                                                            <label for="nps" class="form-check-label">Male</label>
                                                                        </div>
                                                                        <div class="form-check col-3">
                                                                            <input id='ces' class="form-check-input" name="gender" value="1" type="radio">
                                                                            <label for="ces" class="form-check-label">Female</label>
                                                                        </div>
                                                                        <div class="form-check col-3">
                                                                            <input id='csat' class="form-check-input" name="gender" value="1" type="radio">
                                                                            <label for='csat' class="form-check-label">Both</label>
                                                                        </div>

                                                                    </div>
                                                                    <span id="gender_info_text" style="color: red"></span>
                                                                </div>
                                                            </div>

                                                            <div class="row">
                                                                <div class="col-md-6 form-group formBox">
                                                                    <label class="col-form-label" for="inputSuccess"> Age Group:</label>
                                                                    <div class="formInput age-group" id="">
                                                                        <select multiple class="custom-select" name="age_group[]" id="age_group" required>
                                                                            <option value="11-20">11-20</option>
                                                                            <option value="21-30">21-30</option>
                                                                            <option value="31-40">31-40</option>
                                                                            <option value="41-50">41-50</option>
                                                                            <option value="51-60">51-60</option>
                                                                            <option value="61-70">61-70</option>
                                                                            <option value="71-80">71-80</option>
                                                                        </select>
                                                                    </div>
                                                                    <span id="age_group_text" style="color: red"></span>
                                                                </div>

                                                                <div class="col-md-6 form-group formBox">
                                                                    <label class="col-form-label" for="inputSuccess"> Location</label>
                                                                    <div class="formInput location_zone_div">
                                                                        {{--<input type="text" value="{{ old('location_zone') }}" name="location_zone" class="form-control " id="location_zone" placeholder="Campaign Zone Detail">--}}
                                                                        <select id="location_zone" name="location_zone[]" multiple class="custom-select" onchange="getSubDistrictCode()">
                                                                            {{--<option value="all">All</option>--}}
                                                                            @forelse($districts as $key=>$district)
                                                                                <option value="{{$district->district_name}}">{{$district->district_name}}</option>
                                                                            @empty
                                                                                <option value="">Empty</option>
                                                                            @endforelse
                                                                        </select>

                                                                        @error('location_zone')
                                                                        <div class="alert alert-danger">{{ $message }}</div>
                                                                        @enderror
                                                                    </div>
                                                                    <span id="location_zone_text" style="color: red"></span>
                                                                </div>
                                                            </div>

                                                            <div class="row">
                                                                <div class="col-md-6 form-group" id="campaign_postcode_div">
                                                                    <div class="form-group formBox ">
                                                                        <label class="col-form-label" for="campaign_postcode"> Police Station </label>
                                                                        <div class="formInput campaign-postcode">
                                                                            <select name="campaign_postcode[]" id="campaign_postcode"  class="form-control" multiple multiselect-search='true' multiselect-select-all='true' >

                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <span id="campaign_postcode_text" style="color: red"></span>

                                                                <div class="col-md-6 form-group formBox">
                                                                    <label class="col-form-label" for="inputSuccess"> Profession</label>
                                                                    <div class="formInput profession-select">
                                                                        {{--<select class="custom-select" name="profession" id="profession">--}}
                                                                        <select id="profession" name="profession[]" multiple class="custom-select" >
                                                                            @forelse($professions as $key=>$profession)
                                                                                <option value="{{$profession->participate_designation}}">{{$profession->participate_designation}}</option>
                                                                            @empty
                                                                                <option value="">Empty</option>
                                                                            @endforelse
                                                                        </select>
                                                                    </div>
                                                                    <span id="profession_text" style="color: red"></span>
                                                                </div>
                                                            </div>




                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-md-12" id="payment">
                                                    <div class="col-md-12">
                                                        <h3 style="text-align: center; margin-top: 10px">Invoice</h3>
                                                    </div>

                                                    <div class="col-md-12" style="padding: 10px">
                                                        <div class="card" style="padding: 10px">
                                                            <div class="form-group row">
                                                                <label class="col-form-label col-md-4" for="inputSuccess"> Target User</label>
                                                                <div class="formInput col-md-2">
                                                                    <h4 id="target_user_value">000</h4>
                                                                </div>
                                                                <label class="col-form-label col-md-4" for="inputSuccess"> Total Cost</label>
                                                                <div class="formInput col-md-2">
                                                                    <h4 id="user_total_cost">000</h4>
                                                                </div>
                                                            </div>

                                                            <table id="dtHorizontalExample" class="table table-striped table-bordered table-sm" cellspacing="0" width="100%">
                                                                <thead style="white-space: nowrap;">
                                                                <tr>
                                                                    <th style="width: 100px">Type</th>
                                                                    <th>Quantity </th>
                                                                    <th>Cost (TK)</th>
                                                                    <th>Total Cost (TK)</th>
                                                                </tr>
                                                                </thead>
                                                                <tbody>
                                                                <tr id="tbl_sms">
                                                                    <td>SMS</td>
                                                                    <td id="tb_terget_user_sms">000</td>
                                                                    <td>.5</td>
                                                                    <td id="tb_terget_cost_sms">000</td>
                                                                </tr>
                                                                <tr id="tbl_mail">
                                                                    <td>EMAIL</td>
                                                                    <td id="tb_terget_user_email">000</td>
                                                                    <td>.05</td>
                                                                    <td id="tb_terget_cost_email">000</td>
                                                                </tr>
                                                                <tr>
                                                                    <td></td>
                                                                    <td></td>
                                                                    <td></td>
                                                                    <td></td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Sub Total</td>
                                                                    <td></td>
                                                                    <td></td>
                                                                    <td id="tb_user_sub_total_cost">000</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Service Cost</td>
                                                                    <td></td>
                                                                    <td></td>
                                                                    <td id="tb_user_service_cost">000</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Grand Total</td>
                                                                    <td></td>
                                                                    <td></td>
                                                                    <td id="tb_user_total_cost">000</td>
                                                                </tr>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>


                                            </div>
                                        </form>
                                        <div class="col-md-12" style="display: flex;justify-content: space-between;">

                                            <div class="btn text-right">
                                                <button id="promotion_btn_back" name="save_promotion" class="btn custom-btn float-right" value="package">Back</button>
                                            </div>

                                            <div class="btn text-right">
                                                <button id="promotion_btn" name="save_promotion" class="btn custom-btn float-right" value="package">Save</button>
                                            </div>


                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- /.card -->
                        </div>

                    </div>
                </div>
            </div>
        </section>
    </div>



@endsection
@section('js')
    @parent
    {{--<script src="{{asset('assets/multiselect/jquery.multiselect.js')}}"></script>--}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.3/js/select2.min.js"></script>
    <script src="{{asset('assets/multiselect-dropdown/js/bootstrap-3.3.2.min.js')}}"></script>
    <script src="{{asset('assets/multiselect-dropdown/js/bootstrap-multiselect.js')}}"></script>

    <script>
        $('#campaign').select2({
            placeholder: 'Select Campaign'
        });

        $(document).ready(function(){
            $('#package_info').hide();
            $('#fixed_info').hide();
            $('#percentage_info').hide();
            $('#payment').hide();
            $('#target_information').hide();
            $('#promotion_btn_back').hide();


            //for save button

            $('#promotion_btn').click(function() {
                const buttonValue = document.getElementById("promotion_btn");
                const buttonValueBack = document.getElementById("promotion_btn_back");
                if(buttonValue.value === "package"){

                    var target_user = $("#target_user").val();
                    var campaign = $("#campaign").val();
                    // var fixed_email = $('#campaign_category :selected').val();
                    var fixed_sms = $("#fixed_sms").val();
                    var fixed_email = $("#fixed_email").val();
                    var percentage_sms = $("#percentage_sms").val();
                    var percentage_email = $("#percentage_email").val();
                    var package = $('input[name="package"]:checked').val()??'null';
                    // var package = $(":radio[name=opciones]:checked").val();
                    var package_type = $('input[name="package_type"]:checked').val()??'null';

                    if (campaign === "") {
                        $("#campaign").css({
                            "border": "2px solid red"
                        });
                        $("#campaign_text").text('This Field Is Required');
                    }else{
                        $("#campaign_text").text('');
                        $("#campaign").css({
                            "border": ""
                        });
                    }
                    if (target_user === "") {
                        $("#target_user").css({
                            "border": "2px solid red"
                        });
                        $("#target_user_text").text('This Field Is Required');
                    }else if(target_user <= 0){
                        $("#target_user").css({
                            "border": "2px solid red"
                        });
                        $("#target_user_text").text('Target user must be grater than 0');
                    }else{
                        $("#target_user_text").text('');
                        $("#target_user").css({
                            "border": ""
                        });
                    }


                    if (package === "null") {
                        $("#package").css({
                            "border": "2px solid red"
                        });
                        $("#package_text").text('This Field Is Required');
                    }else {
                        $("#package_text").text('');
                        $("#package").css({
                            "border": ""
                        });
                    }
                    if(package === "both"){
                        if (package_type === "null") {
                            $("#package_type").css({
                                "border": "2px solid red"
                            });
                            $("#package_type_text").text('This Field Is Required');
                        }else{
                            $("#package_type_text").text('');
                            $("#package_type").css({
                                "border": ""
                            });
                        }
                    }
                    if(package_type != ""){

                        if(package_type === "fixed"){
                            if (fixed_sms === "") {
                                $("#fixed_sms_").css({
                                    "border": "2px solid red"
                                });
                                $("#fixed_sms_text").text('This Field Is Required');
                            } else if (fixed_email === "") {
                                $("#fixed_email").css({
                                    "border": "2px solid red"
                                });
                                $("#fixed_email_text").text('This Field Is Required');
                            }else{
                                $("#fixed_sms_text").text('');
                                $("#fixed_email_text").text('');
                                $("#fixed_sms_").css({
                                    "border": ""
                                });
                                $("#fixed_email").css({
                                    "border": ""
                                });
                            }
                        }if(package_type === "percentage"){
                            if (percentage_sms === "") {
                                $("#percentage_sms").css({
                                    "border": "2px solid red"
                                });
                                $("#percentage_sms_text").text('This Field Is Required');
                            } else if (percentage_email === "") {
                                $("#percentage_email").css({
                                    "border": "2px solid red"
                                });
                                $("#percentage_email_text").text('This Field Is Required');
                            }else{
                                $("#percentage_sms_text").text('');
                                $("#percentage_email_text").text('');
                                $("#percentage_sms").css({
                                    "border": ""
                                });
                                $("#percentage_email").css({
                                    "border": ""
                                });
                            }
                        }
                    }

                    if (campaign != "" && target_user != "" && target_user > 0 && (package === "sms" || package === "email") ){
                        // alert(target_user);
                        buttonValue.value = "information";
                        buttonValueBack.value = "information";
                        move(67);
                        $('#package_detail').hide();
                        $('#target_information').show();
                        $('#promotion_btn_back').show();
                        $("#acc_2").addClass("active");
                    } else if(campaign != "" && target_user!="" && target_user >0 && package === "both" && $('input[name="package_type"]:checked').length != 0){
                        if (package_type==='percentage' && percentage_sms != "" && percentage_email != '') {
                            buttonValue.value = "information";
                            buttonValueBack.value = "information";
                            move(67);
                            $('#package_detail').hide();
                            $('#target_information').show();
                            $('#promotion_btn_back').show();
                            $("#acc_2").addClass("active");
                        } else if (package_type==='fixed' && fixed_sms != "" && fixed_email != '') {
                            buttonValue.value = "information";
                            buttonValueBack.value = "information";
                            move(67);
                            $('#package_detail').hide();
                            $('#target_information').show();
                            $('#promotion_btn_back').show();
                            $("#acc_2").addClass("active");
                        }else{
                            move(33);
                            $('#package_detail').show();
                            $('#target_information').hide();
                            $('#promotion_btn_back').hide();
                            $("#acc_2").removeClass("active");
                        }
                    }else{
                        move(33);
                        $('#package_detail').show();
                        $('#target_information').hide();
                        $('#promotion_btn_back').hide();
                        $("#acc_2").removeClass("active");
                    }
                }else if(buttonValue.value === "information"){

                    var gender = $('input[name="gender"]:checked').val()??'null';
                    var age_group = $('#age_group :selected').val()??'null';
                    var location_zone = $('#location_zone :selected').val()??'null';
                    var location_police_station = $('#campaign_postcode :selected').val()??'null';
                    var profession = $('#profession :selected').val()??'null';

                    if (gender === "null") {
                        $("#gender").css({
                            "border": "2px solid red"
                        });
                        $("#gender_info_text").text('This Field Is Required');
                    } else {
                        $("#gender").css({
                            "border": ""
                        });
                        $("#gender_info_text").text('');
                    }if (age_group === "null") {
                        $("#age_group").css({
                            "border": "2px solid red"
                        });
                        $("#age_group_text").text('This Field Is Required');
                    } else {
                        $("#age_group").css({
                            "border": ""
                        });
                        $("#age_group_text").text('');
                    }if (location_zone === "null") {
                        $("#location_zone").css({
                            "border": "2px solid red"
                        });
                        $("#location_zone_text").text('This Field Is Required');
                    } else {
                        $("#location_zone").css({
                            "border": ""
                        });
                        $("#location_zone_text").text('');
                    }if (location_police_station === "null") {
                        $("#campaign_postcode").css({
                            "border": "2px solid red"
                        });
                        $("#campaign_postcode_text").text('This Field Is Required');
                    } else {
                        $("#campaign_postcode").css({
                            "border": ""
                        });
                        $("#campaign_postcode_text").text('');
                    }if (profession === "null") {
                        $("#profession").css({
                            "border": "2px solid red"
                        });
                        $("#profession_text").text('This Field Is Required');
                    } else{
                        $("#profession").css({
                            "border": ""
                        });
                        $("#profession_text").text('');
                    }


                    if($('input[name="gender"]:checked').length != 0 && $('#age_group option:selected').val() && $('#location_zone option:selected').val() && $('#profession option:selected').val() ) {
                        buttonValue.value= "invoice";
                        buttonValueBack.value= "invoice";
                        var target_user_value = $("#target_user").val();
                        $("#target_user_value").html(target_user_value);
                        var package = $('input[name="package"]:checked').val()
                        var package_type = $('input[name="package_type"]:checked').val();

                        if (package=='sms'){
                            $('#tbl_sms').show();
                            $('#tbl_mail').hide();
                            $("#tb_terget_user_sms").html(0);
                            $("#tb_terget_user_email").html(0);
                            $("#tb_terget_cost_sms").html(0);
                            $("#tb_terget_cost_email").html(0);
                            $("#tb_user_total_cost").html(0);
                            $("#user_total_cost").html(0);
                            $("#tb_user_service_cost").html(0);
                            $("#tb_user_sub_total_cost").html(0);
                            let valid_sms = target_user_value;
                            let valid_email = 0;
                            let sms_cost = getSmsCost(valid_sms);
                            let email_cost = 0;
                            let total_cost =  Math.round(sms_cost+email_cost);
                            let service_cost = getServiceCost(total_cost);
                            let grand_total_cost =  Math.round(total_cost+service_cost);
                            $("#tb_terget_user_sms").html(valid_sms);
                            $("#tb_terget_user_email").html(valid_email);
                            $("#tb_terget_cost_sms").html(sms_cost);
                            $("#tb_terget_cost_email").html(email_cost);
                            $("#tb_user_service_cost").html(service_cost);
                            $("#tb_user_total_cost").html(grand_total_cost);
                            $("#tb_user_sub_total_cost").html(total_cost);
                            $("#user_total_cost").html(grand_total_cost);
                        }

                        if (package=='email'){
                            $('#tbl_sms').hide();
                            $('#tbl_mail').show();
                            $("#tb_terget_user_sms").html(0);
                            $("#tb_terget_user_email").html(0);
                            $("#tb_terget_cost_sms").html(0);
                            $("#tb_terget_cost_email").html(0);
                            $("#tb_user_total_cost").html(0);
                            $("#user_total_cost").html(0);
                            $("#tb_user_service_cost").html(0);
                            $("#tb_user_sub_total_cost").html(0);
                            let valid_sms = 0;
                            let valid_email = target_user_value;
                            let sms_cost = 0;
                            let email_cost = getEmailCost(valid_email);
                            let total_cost =  Math.round(sms_cost+email_cost);
                            let service_cost = getServiceCost(total_cost);
                            let grand_total_cost =  Math.round(total_cost+service_cost);
                            $("#tb_terget_user_sms").html(valid_sms);
                            $("#tb_terget_user_email").html(valid_email);
                            $("#tb_terget_cost_sms").html(sms_cost);
                            $("#tb_terget_cost_email").html(email_cost);
                            $("#tb_user_service_cost").html(service_cost);
                            $("#tb_user_total_cost").html(grand_total_cost);
                            $("#tb_user_sub_total_cost").html(total_cost);
                            $("#user_total_cost").html(grand_total_cost);
                        }

                        if (package=='both'){
                            if (package_type=='percentage') {
                                $("#tb_terget_user_sms").html(0);
                                $("#tb_terget_user_email").html(0);
                                $("#tb_terget_cost_sms").html(0);
                                $("#tb_terget_cost_email").html(0);
                                $("#tb_user_total_cost").html(0);
                                $("#user_total_cost").html(0);
                                $("#tb_user_service_cost").html(0);
                                $("#tb_user_sub_total_cost").html(0);
                                var percentage_sms = $("#percentage_sms").val();
                                var percentage_email = $("#percentage_email").val();

                                if(percentage_sms == 0 && percentage_email != 0){
                                    $('#tbl_sms').hide();
                                    $('#tbl_mail').show();
                                }else if(percentage_sms != 0 && percentage_email == 0){
                                    $('#tbl_sms').show();
                                    $('#tbl_mail').hide();
                                }else{
                                    $('#tbl_sms').show();
                                    $('#tbl_mail').show();
                                }

                                let valid_sms = Math.round((target_user_value*percentage_sms)/100);
                                let valid_email = Math.round(target_user_value-valid_sms);
                                let sms_cost = getSmsCost(valid_sms);
                                let email_cost = getEmailCost(valid_email);
                                let total_cost =  Math.round(sms_cost+email_cost);
                                let service_cost = getServiceCost(total_cost);
                                let grand_total_cost =  Math.round(total_cost+service_cost);
                                $("#tb_terget_user_sms").html(valid_sms);
                                $("#tb_terget_user_email").html(valid_email);
                                $("#tb_terget_cost_sms").html(sms_cost);
                                $("#tb_terget_cost_email").html(email_cost);
                                $("#tb_user_service_cost").html(service_cost);
                                $("#tb_user_total_cost").html(grand_total_cost);
                                $("#tb_user_sub_total_cost").html(total_cost);
                                $("#user_total_cost").html(grand_total_cost);

                            }else{
                                $("#tb_terget_user_sms").html(0);
                                $("#tb_terget_user_email").html(0);
                                $("#tb_terget_cost_sms").html(0);
                                $("#tb_terget_cost_email").html(0);
                                $("#tb_user_total_cost").html(0);
                                $("#user_total_cost").html(0);
                                $("#tb_user_service_cost").html(0);
                                $("#tb_user_sub_total_cost").html(0);
                                var fixed_sms = $("#fixed_sms").val();
                                var fixed_email = $("#fixed_email").val();

                                if(fixed_sms == 0 && fixed_email != 0){
                                    $('#tbl_sms').hide();
                                    $('#tbl_mail').show();
                                }else if(fixed_sms != 0 && fixed_email == 0){
                                    $('#tbl_sms').show();
                                    $('#tbl_mail').hide();
                                }else{
                                    $('#tbl_sms').show();
                                    $('#tbl_mail').show();
                                }

                                let sms_cost = getSmsCost(fixed_sms);
                                let email_cost = getEmailCost(fixed_email);
                                let total_cost =  Math.round(sms_cost+email_cost);
                                let service_cost = getServiceCost(total_cost);
                                let grand_total_cost =  Math.round(total_cost+service_cost);
                                $("#tb_terget_user_sms").html(fixed_sms);
                                $("#tb_terget_user_email").html(fixed_email);
                                $("#tb_terget_cost_sms").html(sms_cost);
                                $("#tb_terget_cost_email").html(email_cost);
                                $("#tb_user_service_cost").html(service_cost);
                                $("#tb_user_total_cost").html(grand_total_cost);
                                $("#tb_user_sub_total_cost").html(total_cost);
                                $("#user_total_cost").html(grand_total_cost);
                            }
                        }
                        move(100);
                        $('#target_information').hide();
                        $('#payment').show();
                        $("#acc_3").addClass("active");
                    }else{
                        move(67);
                        $('#target_information').show();
                        $('#payment').hide();
                    }



                }else if(buttonValue.value === "invoice"){
                    $("#promotion_data").submit();
                }else{
                    $('#package_detail').show();
                }
            });


            function getSmsCost(totalSms){
                let totalsmsCost = Math.round(totalSms*.5);
                return totalsmsCost;
            }

            function getEmailCost(totalEmail){
                let totalEmailCost = Math.round(totalEmail*.05);
                return totalEmailCost;
            }

            function getServiceCost(totalCost){
                let totalServiceCost = Math.round((totalCost*15)/100);
                return totalServiceCost;
            }

            // for back button

            $('#promotion_btn_back').click(function() {
                const buttonValue = document.getElementById("promotion_btn");
                const buttonValueBack = document.getElementById("promotion_btn_back");
                if(buttonValue.value === "package"){
                    buttonValue.value = "information";
                    $('#package_detail').hide();
                    $('#target_information').show();
                }else if(buttonValue.value === "information"){
                    buttonValue.value= "package";
                    buttonValueBack.value= "package";
                    move(33);
                    $('#package_detail').show();
                    $('#target_information').hide();
                    $('#payment').hide();
                    $('#promotion_btn_back').hide();
                    $("#acc_2").removeClass("active");
                }else if(buttonValue.value === "invoice"){
                    buttonValue.value= "information";
                    buttonValueBack.value= "information";
                    $('#target_information').show();
                    $('#payment').hide();
                    $('#promotion_btn_back').show();
                    move(67);
                    $("#acc_3").removeClass("active");
                }else{
                    $('#package_detail').show();
                }
            });

            /*$('#location_zone').multiselect({
                columns: 1,
                placeholder: 'Select Zone',
                search: true,
                selectAll: true
            });

            $('#profession').multiselect({
                columns: 1,
                placeholder: 'Select Profession',
                search: true,
                selectAll: true
            });*/

            /*$('#age_group').multiselect({
                columns: 1,
                placeholder: 'Select Age',
                search: true,
                selectAll: true
            });*/

            $('#age_group').multiselect({
                enableFiltering: true,
                includeSelectAllOption: true,
                selectAllJustVisible: false
            });

            $('#location_zone').multiselect({
                enableFiltering: true,
                includeSelectAllOption: true,
                selectAllJustVisible: false
            });

            $('#profession').multiselect({
                enableFiltering: true,
                includeSelectAllOption: true,
                selectAllJustVisible: false
            });

            $('#campaign_postcode').multiselect({
                enableFiltering: true,
                includeSelectAllOption: true,
                selectAllJustVisible: false
            });
        });

        function packageControl(val) {
            if(val==="both"){
                $('#package_info').show();
            }else {
                $('#package_info').hide();
                $('#fixed_info').hide();
                $('#percentage_info').hide();
            }
            // alert(val);
        }

        function setEmailValue(value) {
            var target_user_number = $("#target_user").val();
            $("#fixed_sms").attr({
                "max" : target_user_number,        // substitute your own
                "min" : 0          // values (or variables) here
            });
            var max = target_user_number>0?parseInt(target_user_number):0;
            var sms_number = value;

            if (parseInt(value) > max) {
                $("#fixed_sms").val(max);
                var sms_number = target_user_number;
            }

            var email_number = target_user_number - sms_number;
            $("#fixed_email").val(email_number);
        }

        function setEmailValuePercent(value) {
            $("#percentage_sms").attr({
                "max" : 100,        // substitute your own
                "min" : 0          // values (or variables) here
            });
            var max = parseInt(100);
            var sms_number = value;

            if (parseInt(value) > max) {
                $("#percentage_sms").val(max);
                var sms_number = max;
            }

            var email_number = max - sms_number;
            $("#percentage_email").val(email_number);
        }

        function packageTypeControl(val) {
            if(val==="percentage"){
                $('#fixed_info').hide();
                $('#percentage_info').show();
                $('#fixed_sms').val('');
                $('#fixed_email').val('');
            }else if(val==="fixed") {
                $('#fixed_info').show();
                $('#percentage_info').hide();
                $('#percentage_sms').val('');
                $('#percentage_email').val('');
            }
            // alert(val);
        }
    </script>
    <script>
        function getSubDistrictCode() {

            // $("#campaign_zone").multiselect("disable");
            var options = document.getElementById('location_zone').selectedOptions;
            var postCode = Array.from(options).map(({ value }) => value);
            console.log(postCode.toLocaleString());


            var site_url = '{{url('/')}}';
            console.log(site_url);



            if(postCode.toLocaleString()){
                $.ajax({
                    url: site_url+'/get-zip-code-by-district/'+postCode.toLocaleString(),
                    type: "GET",
                    success: function(response) {
                        // console.log(response);


                        if(response){
                            console.log(response);
                            document.getElementById('campaign_postcode_div').innerHTML = response;
                            $('#campaign_postcode').multiselect({
                                enableFiltering: true,
                                includeSelectAllOption: true,
                                selectAllJustVisible: false
                            });


                        }
                    },

                });
            }

        }
    </script>
    <script>
        var i = 0;
        function move(value) {
            if (i == 0) {
                i = 1;
                var elem = document.getElementById("myBar");
                var width = 1;
                var id = setInterval(frame, 10);
                function frame() {
                    if (width >= 100) {
                        clearInterval(id);
                        i = 0;
                    } else {
                        width++;
                        elem.style.width = value + "%";
                    }
                }
            }
        }
    </script>
@endsection