@extends('layouts.master')
@section('css')
    <link rel="stylesheet" href="{{asset('plugins/daterangepicker/daterangepicker.css')}}">
    {{--<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-multiselect/0.9.13/css/bootstrap-multiselect.css" />--}}
    <link rel="stylesheet" href="{{asset('assets/multiselect-dropdown/css/bootstrap-3.3.2.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/multiselect-dropdown/css/bootstrap-multiselect.css')}}">
    <style>
        #framework button {
            width: inherit!important;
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

        .custom-select{
            height: calc(3.25rem + 2px) !important;
        }
        .multiselect-search{
            width: 95% !important;
        }
        .input-group-btn,
        .input-group-addon{
            display: none;
        }

        .ms-options-wrap > .ms-options > ul label {
            padding: 0px 4px;
        }
        .campaign_zone_div .dropdown-toggle::after,
        .campaign_postcode_div .dropdown-toggle::after{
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
        .form-check input[type=radio]{
            margin-right: 5px !important;
            position: static !important;
            margin-top: 0 !important;
        }
        #campaign_description{
            height:120px;
        }




    </style>
@endsection
@section('content')

    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="default-colour">Edit Campaign</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            {{--<li class="breadcrumb-item"><a href="/home">Home</a></li>
                            <li class="breadcrumb-item active">Campaign</li>--}}
                        </ol>
                    </div>
                </div>
            </div><!-- /.container-fluid -->
        </section>

        <!-- Main content -->
        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                        {{--<div class="card-header">
                            <h3 class="card-title">Campaign Edit</h3>
                        </div>--}}

                        @include('layouts.msg')

                        <!-- /.card-header -->
                            <div class="card-body">
                                <form id="campaign_data" action="{{route('campaign-edit',$campaign->id)}}" method="post" enctype="multipart/form-data">
                                    <div class="modal-body">
                                        {!! csrf_field() !!}
                                      
                                        <input type="hidden" name="campaign_id" value="{{$campaign->id}}">


                                        <div class="form-group row">
                                            <div class="col-md-6">
                                                <label class="col-md-6 col-form-label" for="inputSuccess"> Campaign Title <span style="color: red">*</span></label>
                                                <div class="col-md-12">
                                                    <input type="text" value="{{ old('campaign_title',$campaign->campaign_title) }}" name="campaign_title" class="form-control" id="campaign_title" placeholder="Campaign Title" required>
                                                    @error('campaign_title')
                                                    <div class="alert alert-danger">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="col-md-6 col-form-label" for="inputSuccess"> Campaign Category <span style="color: red">*</span></label>
                                                <div class="col-md-12">
                                                    <select class="custom-select" name="campaign_category" id="campaign_category" required>
                                                        <option value="">Select</option>
                                                        @foreach($categorys as $category)
                                                            <option value="{{ old('campaign_category',$category->id) }}" {{ $campaign->campaign_category == $category->id ? 'selected' : '' }}>{{$category->category_name}}</option>
                                                        @endforeach
                                                    </select>
                                                    @error('campaign_category')
                                                    <div class="alert alert-danger">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <div class="col-md-6">
                                                <label class="col-md-6">Start Date <span style="color: red">*</span></label>
                                                <div class="col-md-12">
                                                    {{--<div class="input-group date" id="reservationdate" data-target-input="nearest">--}}
                                                    <input type="date" value="<?php echo date('Y-m-d',strtotime($campaign->campaign_start_date)); ?>" name="campaign_start_date" id="campaign_start_date" class="form-control" required/>
                                                    {{--<div class="input-group-append" data-target="#reservationdate" data-toggle="datetimepicker">
                                                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                                    </div>--}}
                                                    {{--</div>--}}
                                                    @error('campaign_start_date')
                                                    <div class="alert alert-danger">{{ $message }}</div>
                                                    @enderror

                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="col-md-6">End Date <span style="color: red">*</span></label>
                                                <div class="col-md-12">
                                                    {{--<div class="input-group date" id="reservationdate2" data-target-input="nearest">--}}
                                                    <input type="date" value="{{date('Y-m-d',strtotime($campaign->campaign_end_date))}}" name="campaign_end_date" id="campaign_end_date" class="form-control" required/>
                                                    {{--<div class="input-group-append datepicker" data-target="#reservationdate2" data-toggle="datetimepicker">--}}
                                                    {{--<div class="input-group-text"><i class="fa fa-calendar"></i></div>--}}
                                                    {{--</div>--}}
                                                    {{--</div>--}}
                                                    @error('campaign_end_date')
                                                    <div class="alert alert-danger">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <div class="col-md-6">
                                                <label class="col-md-6 col-form-label" for="inputSuccess"> Campaign Number Of Days <span style="color: red">*</span></label>
                                                <div class="col-md-12">
                                                    <input readonly type="number" min="0" value="{{ old('campaign_num_of_days',$campaign->campaign_num_of_days) }}" name="campaign_num_of_days" class="form-control " id="campaign_num_of_days" placeholder="Campaign Number Of Days" required>
                                                    @error('campaign_num_of_days')
                                                    <div class="alert alert-danger">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="col-form-label col-md-6" for="inputSuccess"> Campaign Total Cost <span style="color: red">*</span></label>
                                                <div class="col-md-12">
                                                    <input type="number" min="0" max="999999" value="{{ old('campaign_total_cost',$campaign->campaign_total_cost) }}" name="campaign_total_cost" class="form-control " id="campaign_total_cost" placeholder="Campaign total cost in BDT" required>
                                                    @error('campaign_total_cost')
                                                    <div class="alert alert-danger">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <div class="col-md-6">
                                                <label class="col-form-label col-md-6" for="inputSuccess"> Campaign For <span style="color: red">*</span></label>
                                                <div class="col-md-12">
                                                    <select class="custom-select" name="campaign_for" id="campaign_for" required>
                                                        <option value="{{ old('campaign_for','both') }}" {{ $campaign->campaign_for == 'both' ? 'selected' : '' }}>Both</option>
                                                        <option value="{{ old('campaign_for','surveyer') }}"{{ $campaign->campaign_for == 'surveyer' ? 'selected' : '' }}>Surveyor</option>
                                                        <option value="{{ old('campaign_for','individual') }}"{{ $campaign->campaign_for == 'individual' ? 'selected' : '' }}>Individual</option>
                                                    </select>
                                                    @error('campaign_image')
                                                    <div class="alert alert-danger">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            {{--<div class="col-md-6">
                                                <label class="col-md-6 col-form-label" for="inputSuccess"> Target User Type <span style="color: red">*</span></label>
                                                <div class="col-md-12">
                                                    <select class="custom-select" name="target_user_type" id="target_user_type" required>
                                                        <option value="{{ old('target_user_type',1) }}" {{ $campaign->target_user_type == 1 ? 'selected' : '' }}>All</option>
                                                        <option value="{{ old('target_user_type',2) }}" {{ $campaign->target_user_type == 2 ? 'selected' : '' }}>MSISDN</option>
                                                        <option value="{{ old('target_user_type',3) }}" {{ $campaign->target_user_type == 3 ? 'selected' : '' }}>Verified MSISDN</option>
                                                    </select>
                                                    @error('target_user_type')
                                                    <div class="alert alert-danger">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>--}}
                                            <div class="col-md-6">
                                                <label class="col-form-label" for="is_login_required"> Login status required <span style="color: red">*</span></label>
                                                <div class="formInput">
                                                    <select class="custom-select" name="is_login_required" id="is_login_required" required>
                                                        <option value="{{ old('is_login_required',0) }}" {{ $campaign->is_login_required == 0 ? 'selected' : '' }}>Login not required</option>
                                                        <option value="{{ old('is_login_required',1) }}" {{ $campaign->is_login_required == 1 ? 'selected' : '' }}>Login required</option>
                                                    </select>
                                                    @error('is_login_required')
                                                    <div class="alert alert-danger">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <div class="col-md-6">
                                                <label class="col-md-6 col-form-label" for="inputSuccess"> Campaign Total Target User <span style="color: red">*</span></label>
                                                <div class="col-md-12">
                                                    <input type="number" min="1" value="{{ old('campaign_target_user',$campaign->campaign_target_user) }}" name="campaign_target_user" class="form-control " id="campaign_target_user" placeholder="Campaign Total Target User" required>
                                                    @error('campaign_target_user')
                                                    <div class="alert alert-danger">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="col-form-label col-md-6" for="inputSuccess"> Campaign Physical Price </label>
                                                <div class="col-md-12">
                                                    <input type="text" value="{{ old('campaign_physical_prize',$campaign->campaign_physical_prize) }}" name="campaign_physical_prize" class="form-control " id="campaign_physical_prize" placeholder="Cap/Mug/T-Shirt etc...." >
                                                    @error('campaign_physical_prize')
                                                    <div class="alert alert-danger">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>

                                        </div>

                                        <div class="form-group row">
                                            <div class="col-md-6">
                                                <label class=" col-md-6 col-form-label" for="inputSuccess"> Campaign Zone Detail <span style="color: red">*</span></label>
                                                <div class="formInput campaign_zone_div">
                                                    {{--<input type="text" value="{{ old('campaign_zone',$campaign->campaign_zone) }}" name="campaign_zone" class="form-control " id="campaign_zone" placeholder="Campaign Zone Detail">--}}

                                                    <?php $zone_array = explode(",", $campaign->campaign_zone);
                                                    array_unshift($zone_array, "0");
                                                    ?>

                                                    <select id="campaign_zone" onchange="getSubDistrictCodeForProfile()" name="campaign_zone[]" multiple class="form-control" >
                                                        @forelse($districts as $key=>$district)
                                                            <?php $selected = (array_search($district->district_name,$zone_array) ? 'selected="selected"' : ''); ?>
                                                            <option value="{{$district->district_name}}" {{$selected}}>{{$district->district_name}}</option>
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


                                            <div class="col-md-6" id="campaign_postcode_div">
                                                <div class="form-group formBox">
                                                    <label class="col-form-label" for="inputSuccess"> Police Station </label>
                                                    <div class="formInput campaign_postcode_div">

                                                        <?php $postcode_array = explode(",", $campaign->campaign_postcode);
                                                        array_unshift($postcode_array, "0");

                                                        ?>

                                                        <select name="campaign_postcode[]" id="campaign_postcode"  class="form-control" multiple>

                                                            @forelse($postcodes as $key=>$postcode)
                                                                <?php $selected = (array_search($postcode->postCode,$postcode_array) ? 'selected="selected"' : ''); ?>
                                                                <option value="{{$postcode->postCode}}" {{$selected}}>{{ucfirst($postcode->postOffice)}}({{$postcode->postCode}})</option>
                                                            @empty
                                                                <option value="">Empty</option>
                                                            @endforelse

                                                        </select>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>

                                        <div class="form-group row">

                                            <div class="col-md-6">
                                                <label class="col-form-label" for="is_login_required"> Language <span style="color: red">*</span></label>
                                                <div class="formInput">
                                                    <select class="custom-select" name="language" id="language">
                                                        <option value="{{ old('language','en') }}" {{ $campaign->language == 'en' ? 'selected' : '' }}>English</option>
                                                        <option value="{{ old('language','bn') }}" {{ $campaign->language == 'bn' ? 'selected' : '' }}>Bangla</option>
                                                    </select>
                                                    @error('language')
                                                    <div class="alert alert-danger">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <label class="col-md-6 col-form-label" for="inputSuccess"> Description </label>
                                                <div class="col-sm-12">
                                                    <textarea class="form-control" name="campaign_description" id="campaign_description" placeholder="Campaign Description">{{$campaign->campaign_description}}</textarea>
                                                    @error('campaign_description')
                                                    <div class="alert alert-danger">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>


                                        <div class="form-group row">
                                            <div class="col-md-6">
                                                <label class="col-md-6 col-form-label" for="inputSuccess"> Campaign Image(Min:440×280) </label>
                                                <div class="col-md-6">
                                                    <input type="file" name="campaign_image" value="{{$campaign->campaign_image??''}}" class="form-control" id="campaign_image" placeholder="Campaign Image" accept="image/png, image/gif, image/jpeg">
                                                    @error('campaign_image')
                                                    <div class="alert alert-danger">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                                <span style="margin-top: 2px" id="location_image_text"></span>
                                                <div class="col-md-6">
                                                    <div class="image" >
                                                        <img src="{{asset($campaign->campaign_image)}}" height="80px" id="blah"  width="80px" class="img-circle elevation-2" alt="User Image" >

                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="col-form-label col-md-6" for="inputSuccess"> </label>
                                                <div class="col-md-12">
                                                    <div class="col-md-12">
                                                        <!-- checkbox -->
                                                        <div class="form-group">
                                                            <!-- <div class="form-check">
                                                                <input name="is_conditional_question" {{ $campaign->is_conditional_question == 1 ? 'checked' : '' }} class="form-check-input" value="1" type="checkbox">
                                                                <label class="form-check-label">Conditional?</label>
                                                            </div> -->
                                                            <div class="form-check">
                                                                <input class="form-check-input" {{ $campaign->is_paid_campaign == 1 ? 'checked' : '' }} name="is_paid_campaign" value="1" type="checkbox">
                                                                <label class="form-check-label">Paid Campaign?</label>
                                                            </div>
                                                            <div class="form-check">
                                                                <input class="form-check-input" {{ $campaign->is_hidden_campaign == 1 ? 'checked' : '' }} name="is_hidden_campaign" value="1" type="checkbox">
                                                                <label class="form-check-label">Hidden Campaign?</label>
                                                            </div>
                                                            <div class="form-check">
                                                                <input class="form-check-input" {{ $campaign->campaign_is_in_general == 1 ? 'checked' : '' }} name="campaign_is_in_general" value="1" type="checkbox">
                                                                <label class="form-check-label">in general</label>
                                                            </div>
                                                            <div class="form-check">
                                                                <input class="form-check-input" type="checkbox">
                                                                <label class="form-check-label">anonymous?</label>
                                                            </div>
                                                            <div class="form-check">
                                                                <input class="form-check-input" {{ $campaign->is_kiosk == 1 ? 'checked' : '' }} name="is_kiosk" value="1" type="checkbox">
                                                                <label class="form-check-label">For Kiosk?</label>
                                                            </div>

                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                    <div class="modal-footer justify-content-end">
                                        <button type="submit" id="survey_info" class="btn custom-btn float-right">Update</button>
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

    <script src="{{asset('plugins/select2/js/select2.full.min.js')}}"></script>
    <script src="{{asset('plugins/daterangepicker/daterangepicker.js')}}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-3-typeahead/4.0.2/bootstrap3-typeahead.min.js"></script>
    {{--<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/css/bootstrap.min.css" />--}}
    {{--<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.5/js/bootstrap.min.js"></script>--}}
    {{--<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-multiselect/0.9.13/js/bootstrap-multiselect.js"></script>--}}


    {{-- multiselect js--}}
    {{--<script src="{{asset('assets/multiselect-dropdown/js/jquery-2.1.3.min.js')}}"></script>--}}
    <script src="{{asset('assets/multiselect-dropdown/js/bootstrap-3.3.2.min.js')}}"></script>
    <script src="{{asset('assets/multiselect-dropdown/js/bootstrap-multiselect.js')}}"></script>
    {{--<script src="{{asset('plugins/bootstrap4-duallistbox/jquery.bootstrap-duallistbox.min.js')}}"></script>
    <script src="{{asset('plugins/inputmask/jquery.inputmask.min.js')}}"></script>
    <script src="{{asset('plugins/bootstrap-colorpicker/js/bootstrap-colorpicker.min.js')}}"></script>
    <script src="{{asset('plugins/bootstrap-switch/js/bootstrap-switch.min.js')}}"></script>
    <script src="{{asset('plugins/bs-stepper/js/bs-stepper.min.js')}}"></script>
    <script src="{{asset('plugins/dropzone/min/dropzone.min.js')}}"></script>
    <script src="{{asset('dist/js/adminlte.min.js')}}"></script>
    <script src="{{asset('dist/js/demo.js')}}"></script>--}}

    <script type="text/javascript">

        $('#reservationdate').datetimepicker({
            format: 'L'
        });
        $('#reservationdate2').datetimepicker({
            format: 'L'
        });

        var _URL = window.URL || window.webkitURL;
        $("#campaign_image").change(function (e) {
            var file, img;
            if ((file = this.files[0])) {
                img = new Image();
                var objectUrl = _URL.createObjectURL(file);
                img.onload = function () {
                    // alert(this.width + " " + this.height);
                    if (this.width < 400 || this.height < 280) {
                        swal("File size Must greater than 400/280");
                        $(campaign_image).val(''); //for clearing with Jquery
                        document.getElementById('blah').src="{{asset('/assets/images/no_image.png')}}";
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

        // campaign_image.onchange = evt => {
        //     const [file] = campaign_image.files
        //     if (file) {
        //         campaign_image_view.src = URL.createObjectURL(file)
        //     }
        // }
        /*campaign_image.onchange = evt => {
            const fileSize = campaign_image.files[0].size / 1024 / 1024; // in MiB
            if (fileSize > 2) {
                swal("File size exceeds 2 MiB");
                $(campaign_image).val(''); //for clearing with Jquery
                document.getElementById('blah').src="{{asset('/assets/images/no_image.png')}}";
            } else {
                const [file] = campaign_image.files
                if (file) {
                    blah.src = URL.createObjectURL(file)
                }
            }
        }*/
        var dbdate = '<?php echo $campaign->campaign_start_date; ?>';
        $(document).ready(function() {
            $(function(){
                var dtToday = new Date();

                var month = dtToday.getMonth() + 1;
                var day = dtToday.getDate() - 1;
                var year = dtToday.getFullYear();
                if(month < 10)
                    month = '0' + month.toString();
                if(day < 10)
                    day = '0' + day.toString();

                var maxDate = year + '-' + month + '-' + day;
                // var diff = new Date(maxDate - dbdate);
                var d = Date.parse(maxDate) / 1000;
                var d2 = Date.parse(dbdate) / 1000;

                if(d > d2){
                    $('#campaign_start_date').attr('readonly', true);
                }else{
                    $('#campaign_start_date').attr('min', maxDate);
                }


            });
            var campaign_start_date1 = $("#campaign_start_date").val();
            $("#campaign_end_date").attr("min", campaign_start_date1);

            $("#campaign_start_date").change(function () {
                var campaign_start_date = $("#campaign_start_date").val();
                $("#campaign_end_date").attr("min", campaign_start_date);
            });
            $("#campaign_end_date").change(function() {
                let start_date = $('#campaign_start_date').val();
                let end_date = $('#campaign_end_date').val();
                const date1 = new Date(start_date);
                const date2 = new Date(end_date);
                const diffInMs = Math.abs(date2 - date1);
                const result = diffInMs / (1000 * 60 * 60 * 24)+1;
                $("#campaign_num_of_days").val(result);
            });


        });


        $('#survey_info').click(function() {
            var location_zone = $('#campaign_zone :selected').val()??'null';
            // var location_image = $('#campaign_image').val()??'null';
            const img = document.getElementById('blah');
            const src = img.getAttribute('src');
            var locationImageLength = src.length;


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


            var site_url = '{{url('/')}}';
            console.log(site_url);



            if(postCode.toLocaleString()){
                $.ajax({
                    url: site_url+'/get-zip-code-by-district/'+postCode.toLocaleString(),
                    type: "GET",
                    success: function(response) {
                        // console.log(response);


                        if(response){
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
        $(document).ready(function() {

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
