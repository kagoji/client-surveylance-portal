@extends('layouts.master')
@section('css')
<link rel="stylesheet" href="{{asset('plugins/daterangepicker/daterangepicker.css')}}">

<link rel="stylesheet" href="{{asset('assets/multiselect-dropdown/css/bootstrap-3.3.2.min.css')}}">
<link rel="stylesheet" href="{{asset('assets/multiselect-dropdown/css/bootstrap-multiselect.css')}}">
<link rel="stylesheet" href="{{asset('assets/css/multi-step.css')}}">
<style>
    #framework button {
        width: inherit !important;
    }

    .campaign_zone_div .dropdown-menu.show {
        display: block;
        height: 250px;
        overflow-y: auto;
        overflow-x: hidden;
    }

    .campaign_zone_div .btn-group {
        width: 100%;

    }

    .campaign_zone_div .btn-group button {
        width: 100%;
        overflow: hidden;
        text-align: left;
    }

    .campaign_postcode_div .dropdown-menu.show {
        display: block;
        height: 250px;
        overflow-y: auto;
        overflow-x: hidden;
    }

    .campaign_postcode_div .btn-group {
        width: 100%;

    }

    .campaign_postcode_div .btn-group button {
        width: 100%;
        overflow: hidden;
        text-align: left;
    }

    .multiselect-search {
        width: 95% !important;
    }

    .input-group-btn,
    .input-group-addon {
        display: none;
    }

    .ms-options-wrap>.ms-options>ul label {
        padding: 0px 4px;
    }

    .campaign_zone_div .dropdown-toggle::after,
    .campaign_postcode_div .dropdown-toggle::after {
        content: none;
    }

    #campaign_postcode {
        display: block;
    }

    /*select{
            width: 30em;
            position: relative;
        }*/
    .form-check input[type=checkbox],
    .form-check input[type=radio] {
        margin-right: 5px !important;
        position: static !important;
        margin-top: 0 !important;
    }

</style>
@endsection
@section('content')

<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid ">

        </div><!-- /.container-fluid -->
    </section>



    <!-- Main content -->
    <section class="content">
        <div class="container crfeateCampainContainer">

            <!-- Step form -->
            <div class="row">
                @include('layouts.multi-step')
            </div>
            <!-- end Step form -->
            
            <div class="row mb-2">
                <div class="col-md-6">
                    <h1 class="default-colour">Create Campaign</h1>
                </div>
                <!-- <div class="col-md-6">
                        <ol class="breadcrumb float-sm-right">
                            {{--<li class="breadcrumb-item"><a href="/home">Home</a></li>
                            <li class="breadcrumb-item active">Campaign</li>--}}
                        </ol>
                    </div> -->
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="card">

                        @include('layouts.msg')

                        <!-- /.card-header -->
                        <div class="card-body">
                            <form id="campaign_data" action="{{route('campaign-build')}}" method="post" enctype="multipart/form-data">
                                <div class="modal-body col-md-12">
                                    {!! csrf_field() !!}
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-group formBox">
                                                <label class="col-form-label" for="campaign_title"> Campaign Title <span
                                                        style="color: red">*</span></label>
                                                <div class="formInput">
                                                    <input type="text" value="{{ old('campaign_title') }}"
                                                        name="campaign_title" class="form-control" id="campaign_title"
                                                        placeholder="Campaign Title" required>
                                                    @error('campaign_title')
                                                    <div class="alert alert-danger">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4 col-sm-6 col-12">
                                            <div class="form-group formBox">
                                                <label class="col-form-label" for="campaign_category"> Campaign Category
                                                    <span style="color: red">*</span></label>
                                                <div class="formInput">
                                                    <select class="custom-select" name="campaign_category"
                                                        id="campaign_category" required>
                                                        <option value="">Select</option>
                                                        @foreach($categorys as $category)
                                                        <option value="{{ $category->id }}" {{
                                                            old('campaign_category')==$category->id ? 'selected' : ''
                                                            }}>{{$category->category_name}}</option>
                                                        @endforeach
                                                    </select>
                                                    @error('campaign_category')
                                                    <div class="alert alert-danger">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4 col-sm-6 col-12">
                                            <!-- text input -->
                                            <div class="form-group formBox">
                                                <label class="col-form-label">Start Date <span
                                                        style="color: red">*</span></label>
                                                <div class="formInput">
                                                    <input type="date" onkeydown="return false" min="{{date('Y/m/d')}}"
                                                        value="{{ old('campaign_start_date') }}"
                                                        name="campaign_start_date" id="campaign_start_date"
                                                        class="form-control" required />
                                                    @error('campaign_start_date')
                                                    <div class="alert alert-danger">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4 col-sm-6 col-12">
                                            <div class="form-group formBox">
                                                <label class="col-form-label">End Date <span
                                                        style="color: red">*</span></label>
                                                <div class="formInput">
                                                    <input type="date" onkeydown="return false"
                                                        value="{{ old('campaign_end_date') }}" disabled
                                                        name="campaign_end_date" id="campaign_end_date"
                                                        class="form-control" required />
                                                    @error('campaign_end_date')
                                                    <div class="alert alert-danger">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-4 col-sm-6 col-12">
                                            <div class="form-group formBox">
                                                <label class="col-form-label" for="campaign_num_of_days"> Campaign
                                                    Number Of Days <span style="color: red">*</span></label>
                                                <div class="formInput">
                                                    <input readonly type="text"
                                                        value="{{ old('campaign_num_of_days') }}"
                                                        name="campaign_num_of_days" class="form-control "
                                                        id="campaign_num_of_days" placeholder="Campaign Number Of Days"
                                                        required>
                                                    @error('campaign_num_of_days')
                                                    <div class="alert alert-danger">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4 col-sm-6 col-12">
                                            <div class="form-group formBox">
                                                <label class="col-form-label" for="campaign_total_cost"> Campaign Total
                                                    Cost <span style="color: red">*</span></label>
                                                <div class="formInput">
                                                    <input type="number" min="1" max="999999"
                                                        value="{{ old('campaign_total_cost') }}"
                                                        name="campaign_total_cost" class="form-control "
                                                        id="campaign_total_cost"
                                                        placeholder="Campaign total cost in BDT" required>
                                                    @error('campaign_total_cost')
                                                    <div class="alert alert-danger">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4 col-sm-6 col-12">
                                            <div class="form-group formBox">
                                                <label class="col-form-label" for="campaign_for"> Campaign For <span
                                                        style="color: red">*</span></label>
                                                <div class="formInput">
                                                    <select class="custom-select" name="campaign_for" id="campaign_for"
                                                        required>
                                                        <option value="both">Both</option>
                                                        <option value="surveyer">Surveyor</option>
                                                        <option value="individual">Individual</option>
                                                    </select>
                                                    @error('campaign_for')
                                                    <div class="alert alert-danger">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                        {{--<div class="col-md-4 col-sm-6 col-12">
                                            <div class="form-group formBox">
                                                <label class="col-form-label" for="target_user_type"> Target User Type
                                                    <span style="color: red">*</span></label>
                                                <div class="formInput">
                                                    <select class="custom-select" name="target_user_type"
                                                        id="target_user_type" required>
                                                        <option value="1">All</option>
                                                        <option value="2">MSISDN</option>
                                                        <option value="3">Verified MSISDN</option>
                                                    </select>
                                                    @error('target_user_type')
                                                    <div class="alert alert-danger">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>--}}
                                        <div class="col-md-4 col-sm-6 col-12">
                                            <div class="form-group formBox">
                                                <label class="col-form-label" for="campaign_target_user"> Campaign Total
                                                    Target User <span style="color: red">*</span></label>
                                                <div class="formInput">
                                                    <input type="number" step="0.00" min="1"
                                                        value="{{ old('campaign_target_user') }}"
                                                        name="campaign_target_user" class="form-control "
                                                        id="campaign_target_user"
                                                        placeholder="Campaign Total Target User" required>
                                                    @error('campaign_target_user')
                                                    <div class="alert alert-danger">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4 col-sm-6 col-12">
                                            <div class="form-group formBox">
                                                <label class=" col-form-label" for="campaign_zone"> Campaign Zone Detail
                                                    <span style="color: red">*</span></label>
                                                <div class="formInput campaign_zone_div">
                                                    {{--<select id="campaign_zone" name="campaign_zone[]"
                                                        onchange="getSubDistrictCodeForProfile()" required="true"
                                                        class="form-control">
                                                        --}}{{--<select name="campaign_zone" class="form-control "
                                                            id="campaign_zone" onchange="getSubDistrictCodeForProfile()"
                                                            multiple multiselect-search='true'
                                                            multiselect-select-all='true'
                                                            multiselect-max-items='10000'>--}}{{--
                                                            --}}{{--<option value="all">All</option>--}}{{--
                                                            @forelse($districts as $key=>$district)
                                                            --}}{{--<option value="{{$district->id}}">
                                                                {{$district->district_name}}</option>--}}{{--
                                                            <option value="{{$district->district_name}}">
                                                                {{$district->district_name}}</option>
                                                            @empty
                                                            <option value="">Empty</option>
                                                            @endforelse
                                                        </select>--}}

                                                        <select name="campaign_zone[]" class="form-control"
                                                            id="campaign_zone" onchange="getSubDistrictCodeForProfile()"
                                                            multiple multiselect-search='true'
                                                            multiselect-select-all='true'>
                                                            @forelse($districts as $key=>$district)
                                                            <option value="{{$district->district_name}}">
                                                                {{$district->district_name}}</option>
                                                            @empty
                                                            <option value="">Empty</option>
                                                            @endforelse
                                                        </select>




                                                        <span style="margin-top: 2px" id="location_zone_text"></span>

                                                        @error('campaign_zone')
                                                        <div class="alert alert-danger">{{ $message }}</div>
                                                        @enderror
                                                </div>
                                            </div>
                                        </div>

                                        {{-- <div class="col-md-4 col-sm-6 col-12" id="campaign_postcode_div">
                                            <div class="form-group formBox campaign_postcode_div">
                                                <label class="col-form-label" for="campaign_postcode"> Police Station
                                                </label>
                                                <div class="formInput ">
                                                    <select name="campaign_postcode[]" id="campaign_postcode"
                                                        class="form-control" multiple multiselect-search='true'
                                                        multiselect-select-all='true'>

                                                    </select>
                                                </div>
                                            </div>
                                        </div> --}}



                                        <div class="col-md-4 col-sm-6 col-12">
                                            <div class="form-group formBox">
                                                <label class="col-form-label" for="campaign_physical_prize"> Campaign
                                                    Physical Price </label>
                                                <div class="formInput">
                                                    <input type="text" value="{{ old('campaign_physical_prize') }}"
                                                        name="campaign_physical_prize" class="form-control "
                                                        id="campaign_physical_prize"
                                                        placeholder="Cap/Mug/T-Shirt etc....">
                                                    @error('campaign_physical_prize')
                                                    <div class="alert alert-danger">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-4 col-sm-6 col-12">
                                            <div class="form-group formBox">
                                                <label class="col-form-label" for="is_login_required"> Login status
                                                    required <span style="color: red">*</span></label>
                                                <div class="formInput">
                                                    <select class="custom-select" onclick="set" name="is_login_required"
                                                        id="is_login_required" required>
                                                        <option value="0">Login not required</option>
                                                        <option value="1">Login required</option>
                                                    </select>
                                                    @error('is_login_required')
                                                    <div class="alert alert-danger">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-4 col-sm-6 col-12">
                                            <div class="form-group formBox">
                                                <label class="col-form-label" for="language"> Language <span
                                                        style="color: red">*</span></label>
                                                <div class="formInput">
                                                    <select class="custom-select" name="language" id="language">
                                                        <option value="en">English</option>
                                                        <option value="bn">Bangla</option>
                                                    </select>
                                                    @error('language')
                                                    <div class="alert alert-danger">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                        {{--<div class="col-md-8 col-sm-6 col-12">
                                            <div class="form-group formBox">
                                                <label class=" col-form-label"> Campaign Number Of Zone </label>
                                                <div class="formInput">
                                                    <input type="number" min="0"
                                                        value="{{ old('campaign_total_num_of_zone') }}"
                                                        name="campaign_total_num_of_zone" class="form-control "
                                                        id="campaign_total_num_of_zone"
                                                        placeholder="Campaign Number Of Zone">
                                                    @error('campaign_total_num_of_zone')
                                                    <div class="alert alert-danger">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>--}}

                                        <div class="col-md-12">
                                            <div class="form-group formBox">
                                                <label class="col-form-label" for="campaign_description"> Description
                                                </label>
                                                <div class="formInput">
                                                    <textarea class="form-control" name="campaign_description"
                                                        id="campaign_description" placeholder="Description"></textarea>
                                                    @error('campaign_description')
                                                    <div class="alert alert-danger">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-12">
                                            <div class="form-group formBox">
                                                <label class="col-form-label" for="campaign_image"> Campaign
                                                    Image(Min:440×280)<span style="color: red">*</span> </label>
                                                <div class="row">
                                                    <div class="formInput col-md-8">
                                                        <div class=" campaign_image_Wrap">
                                                            <input type="file" name="campaign_image"
                                                                class="form-control" onclick="resetImage()"
                                                                id="campaign_image" placeholder="Campaign Title"
                                                                accept="image/png, image/gif, image/jpeg" required>
                                                            <label for="campaign_image" class="campaign_image_label">
                                                                <span>Upload Image</span>
                                                            </label>
                                                            @error('campaign_image')
                                                            <div id="campaign_image_err" class="alert alert-danger">{{
                                                                $message }}</div>
                                                            @enderror
                                                        </div>
                                                        <span style="margin-top: 2px" id="location_image_text"></span>
                                                    </div>
                                                    <div class="col-sm-4 formInput">
                                                        <div class="form-group formBox">
                                                            <div class="image elevation-2">
                                                                <img src="{{asset('/assets/images/no_image.png')}}"
                                                                    id="blah" class=" img-fluid" alt="Campaign Image">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-group formBox">
                                                <label class="col-form-label" for="Conditional"> Select your options
                                                </label>
                                                <div class="formInput form-input-check">
                                                    <!-- checkbox -->
                                                    <div class="row">
                                                        <!-- <div class="col-6">
                                                            <div class="form-check">
                                                                <input name="is_conditional_question" id="Conditional"
                                                                    class="form-check-input" value="1" type="checkbox">
                                                                <label class="form-check-label"
                                                                    for="Conditional">Conditional?</label>
                                                            </div>
                                                        </div> -->
                                                        <div class="col-6">
                                                            <div class="form-check">
                                                                <input class="form-check-input" name="is_paid_campaign"
                                                                    id="PaidCampaign" value="1" type="checkbox">
                                                                <label class="form-check-label" for="PaidCampaign">Paid
                                                                    Campaign?</label>
                                                            </div>
                                                        </div>
                                                        <div class="col-6">
                                                            <div class="form-check">
                                                                <input class="form-check-input"
                                                                    name="is_hidden_campaign" id="HiddenCampaign"
                                                                    value="1" type="checkbox">
                                                                <label class="form-check-label"
                                                                    for="HiddenCampaign">Hidden Campaign?</label>
                                                            </div>
                                                        </div>
                                                        <div class="col-6">
                                                            <div class="form-check">
                                                                <input class="form-check-input" id="in_general"
                                                                    name="campaign_is_in_general" value="1"
                                                                    type="checkbox">
                                                                <label class="form-check-label" for="in_general">in
                                                                    general</label>
                                                            </div>
                                                        </div>
                                                        <div class="col-6">
                                                            <div class="form-check">
                                                                <input class="form-check-input" type="checkbox"
                                                                    id="anonymous">
                                                                <label class="form-check-label"
                                                                    for="anonymous">anonymous?</label>
                                                            </div>
                                                        </div>
                                                        <div class="col-6">
                                                            <div class="form-check">
                                                                <input class="form-check-input" id="ForKiosk"
                                                                    name="is_kiosk" value="1" type="checkbox">
                                                                <label class="form-check-label" for="ForKiosk">For
                                                                    Kiosk?</label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="modal-footer justify-content-end">
                                    <button type="submit" id="survey_info"
                                        class="btn custom-btn float-right">Create</button>
                                </div>
                            </form>
                        </div>
                        <!-- /.card-body -->

                    </div>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
</div>

@endsection

@section('js')




<script src="{{asset('plugins/daterangepicker/daterangepicker.js')}}"></script>
<script src="http://ajax.aspnetcdn.com/ajax/jquery.validate/1.11.1/jquery.validate.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-3-typeahead/4.0.2/bootstrap3-typeahead.min.js"></script>

{{-- multiselect js--}}
{{--
<script src="{{asset('assets/multiselect-dropdown/js/jquery-2.1.3.min.js')}}"></script>--}}
<script src="{{asset('assets/multiselect-dropdown/js/bootstrap-3.3.2.min.js')}}"></script>
<script src="{{asset('assets/multiselect-dropdown/js/bootstrap-multiselect.js')}}"></script>


<script type="text/javascript">
    $('#reservationdate').datetimepicker({
        format: 'L'
    });
    $('#reservationdate2').datetimepicker({
        format: 'L'
    });


    function resetImage() {
        document.getElementById('blah').src = "{{asset('/assets/images/no_image.png')}}";
    }



    var _URL = window.URL || window.webkitURL;
    $("#campaign_image").change(function (e) {
        var file, img;


        if ((file = this.files[0])) {
            img = new Image();
            var objectUrl = _URL.createObjectURL(file);
            img.onload = function () {
                // alert(this.width + " " + this.height);
                if (this.width < 400 || this.height < 280) {
                    swal("File size Must Be Greater Than 400/280");
                    $(campaign_image).val(''); //for clearing with Jquery
                    document.getElementById('blah').src = "{{asset('/assets/images/no_image.png')}}";
                } else {
                    const [file] = campaign_image.files
                    if (file) {
                        blah.src = URL.createObjectURL(file)
                    }
                }
            };
            img.src = objectUrl;
        }
    });

    /* campaign_image.onchange = evt => {
         const fileSize = campaign_image.files[0].size / 1024 / 1024; // in MiB
         if (fileSize > 2) {
             swal("File size exceeds 2 MiB");
             $(campaign_image).val(''); //for clearing with Jquery
             document.getElementById('blah').src="'/assets/images/no_image.png'";
         } else {
             const [file] = campaign_image.files
             if (file) {
                 blah.src = URL.createObjectURL(file)
             }
         }
     }*/

    $(document).ready(function () {
        $(function () {
            var dtToday = new Date();

            var month = dtToday.getMonth() + 1;
            var day = dtToday.getDate();
            var year = dtToday.getFullYear();
            if (month < 10)
                month = '0' + month.toString();
            if (day < 10)
                day = '0' + day.toString();

            var maxDate = year + '-' + month + '-' + day;
            $('#campaign_start_date').attr('min', maxDate);
        });



        $("#campaign_start_date").change(function () {
            var campaign_start_date = $("#campaign_start_date").val();
            $("#campaign_end_date").prop('disabled', false);
            $("#campaign_end_date").attr("min", campaign_start_date);
        });

        $("#campaign_end_date").change(function () {
            let start_date = $('#campaign_start_date').val();
            let end_date = $('#campaign_end_date').val();
            const date1 = new Date(start_date);
            const date2 = new Date(end_date);
            const diffInMs = Math.abs(date2 - date1);
            const result = diffInMs / (1000 * 60 * 60 * 24) + 1;
            $("#campaign_num_of_days").val(result);
        });


    });







    // $(function() {
    /*$('#campaign_data').validate({
        rules: {
            "location_zone[]": "required"
        }
    });*/
    // });


    $('#survey_info').click(function () {
        var location_zone = $('#campaign_zone :selected').val() ?? 'null';
        var location_image = $('#campaign_image').val() ?? 'null';

        var locationImageLength = location_image.length;

        /*if (location_zone === "null") {
            $("#campaign_zone").focus();
            $("#location_zone_text").css({
                // "border": "2px solid red";
                "color": "red"
            });
            $("#location_zone_text").text('This Field Is Required');
        } else {
            $("#location_zone_text").css({
                "border": "2px solid white"
            });
            $("#location_zone_text").text('');
        }*/

        if (locationImageLength == 0) {
            $("#campaign_image").focus();
            $("#location_image_text").css({
                // "border": "2px solid red";
                "color": "red"
            });
            $("#location_image_text").text('This Field Is Required');
        } else {
            $("#location_image_text").css({
                "border": "2px solid white"
            });
            $("#location_image_text").text('');
        }
    });






    function getSubDistrictCodeForProfile() {

        // $("#campaign_zone").multiselect("disable");
        var options = document.getElementById('campaign_zone').selectedOptions;
        var postCode = Array.from(options).map(({ value }) => value);
        console.log(postCode.toLocaleString());


        var site_url = '{{url(' / ')}}';
        console.log(site_url);



        if (postCode.toLocaleString()) {
            $.ajax({
                url: site_url + '/get-zip-code-by-district/' + postCode.toLocaleString(),
                type: "GET",
                success: function (response) {
                    // console.log(response);


                    if (response) {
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

<script type="text/javascript">
    $(document).ready(function () {

        $('#campaign_zone').multiselect({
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
</script>


@endsection