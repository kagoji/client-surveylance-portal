

<div class="modal fade" id="survey-modal" style="overflow-y:scroll;">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <form name="newModalForm" id="newModalForm">
                <div class="modal-body">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <h1 class="default-colour">Create Survey</h1>
                    {!! csrf_field() !!}

                    <div class="row">

                        <div class="col-md-12">
                            <div class="form-group formBox">
                                <label class="col-form-label" for="inputSuccess"> Campaign Title <span style="color: red">*</span></label>
                                <div class="formInput">
                                    <input type="text" value="" name="campaign_title" class="form-control" id="campaign_title" placeholder="Campaign Title" required>
                                    <span id="campaign_title_status" style="color: red"></span>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4 col-sm-6 col-12">
                            <div class="form-group formBox">
                                <label class="col-form-label" for="inputSuccess"> Campaign Category <span style="color: red">*</span></label>
                                <div class="formInput">
                                    <select class="custom-select campaign_category form-control" name="campaign_category" id="campaign_category" required>
                                        <option value="">Select</option>
                                        @foreach($categorys as $category)
                                            <option value="{{$category->id}}">{{$category->category_name}}</option>
                                        @endforeach
                                    </select>
                                    <span id="campaign_category_status" style="color: red"></span>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4 col-sm-6 col-12">
                            <div class="form-group formBox">
                                <label class="col-form-label">Start Date <span style="color: red">*</span></label>
                                <div class="formInput">
                                    <input type="date" onkeydown="return false" value="" name="campaign_start_date" id="campaign_start_date" class="form-control datetimepicker-input" data-target="#reservationdate" />
                                    <span id="campaign_start_date_status" style="color: red"></span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 col-sm-6 col-12">
                            <div class="form-group formBox">
                                <label class="col-form-label">End Date <span style="color: red">*</span></label>
                                <div class="formInput">
                                    <input type="date" onkeydown="return false" value="" disabled name="campaign_end_date" disabled id="campaign_end_date" class="form-control datetimepicker-input" data-target="#reservationdate" />
                                    <span id="campaign_end_date_status" style="color: red"></span>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4 col-sm-6 col-12">
                            <div class="form-group formBox">
                                <label class="col-form-label" for="inputSuccess"> Campaign Number Of Days <span style="color: red">*</span></label>
                                <div class="formInput">
                                    <input readonly type="number" min="1" step="0.00" value="" name="campaign_num_of_days" class="form-control " id="campaign_num_of_days" placeholder="Campaign Number Of Days" required>
                                    <span id="campaign_num_of_days_status" style="color: red"></span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 col-sm-6 col-12">
                            <div class="form-group formBox">
                                <label class="col-form-label" for="inputSuccess"> Campaign Total Cost <span style="color: red">*</span></label>
                                <div class="formInput">
                                    <input type="number" min="1" value="" name="campaign_total_cost" class="form-control " id="campaign_total_cost" placeholder="Campaign total cost in BDT" required>
                                    <span id="campaign_total_cost_status" style="color: red"></span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 col-sm-6 col-12">
                            <div class="form-group formBox">
                                <label class="col-form-label" for="inputSuccess"> Campaign For <span style="color: red">*</span></label>
                                <div class="formInput">
                                    <select class="custom-select campaign_for form-control" name="campaign_for" id="campaign_for">
                                        <option value="">Select</option>
                                        <option value="both">Both</option>
                                        <option value="surveyer">Surveyor</option>
                                        <option value="individual">Individual</option>
                                    </select>
                                    <span id="campaign_for_status" style="color: red"></span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 col-sm-6 col-12">
                            <div class="form-group formBox">
                                <label class="col-form-label" for="inputSuccess"> Targer User Type <span style="color: red">*</span></label>
                                <div class="formInput">
                                    <select class="custom-select target_user_type form-control" name="target_user_type" id="target_user_type">
                                        <option value="">Select</option>
                                        <option value="1">All</option>
                                        <option value="2">MSISDN</option>
                                        <option value="3">Verified MSISDN</option>
                                    </select>
                                    <span id="target_user_type_status" style="color: red"></span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 col-sm-6 col-12">
                            <div class="form-group formBox">
                                <label class="col-form-label" for="inputSuccess"> Campaign Total Target User <span style="color: red">*</span></label>
                                <div class="formInput">
                                    <input type="number" min="1" step="0.00" value="" name="campaign_target_user" class="form-control " id="campaign_target_user" placeholder="Campaign Total Target User" required>
                                    <span id="campaign_target_user_status" style="color: red"></span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 col-sm-6 col-12">
                            <div class="form-group formBox">
                                <label class="col-form-label" for="inputSuccess"> Campaign Physical Price </label>
                                <div class="formInput">
                                    <input type="text" value="" name="campaign_physical_prize" class="form-control " id="campaign_physical_prize" placeholder="Cap/Mug/T-Shirt etc...." required>
                                    <span id="campaign_physical_prize_status" style="color: red"></span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 col-sm-6 col-12">
                            <div class="form-group formBox">
                                <label class=" col-form-label" for="inputSuccess"> Campaign Zone Detail </label>
                                <div class="formInput campaign_zone_div">
                                    <input type="hidden" value="" name="campaign_zone" class="form-control " id="campaign_zone12" placeholder="Campaign Zone Detail" required>
                                    <select id="campaign_zone" name="campaign_zone2[]" multiple class="form-control campaign_zone" required>
                                        @forelse($districts as $key=>$district)
                                            <option value="{{$district->district_name}}">{{$district->district_name}}</option>
                                        @empty
                                            <option value="">Empty</option>
                                        @endforelse
                                    </select>
                                    <span id="campaign_zone_status" style="color: red"></span>
                                </div>
                            </div>
                            {{--<div class="formInput campaign_zone_div">
                                --}}{{--<input type="text" value="{{ old('campaign_zone') }}" name="campaign_zone" class="form-control " id="campaign_zone" placeholder="Campaign Zone Detail">--}}{{--
                                <select id="campaign_zone" name="campaign_zone[]" multiple class="form-control" >
                                    --}}{{--<option value="all">All</option>--}}{{--
                                    @forelse($districts as $key=>$district)
                                        <option value="{{$district->id}}">{{$district->district_name}}</option>
                                    @empty
                                        <option value="">Empty</option>
                                    @endforelse
                                </select>

                                @error('campaign_zone')
                                <div class="alert alert-danger">{{ $message }}</div>
                                @enderror
                            </div>--}}
                        </div>
                        {{--<div class="col-md-8 col-sm-6 col-12">
                            <div class="form-group formBox">
                                <label class=" col-form-label" for="inputSuccess"> Campaign Number Of Zone </label>
                                <div class="formInput">
                                    <input type="number" min="0" value="" name="campaign_total_num_of_zone" class="form-control " id="campaign_total_num_of_zone" placeholder="Campaign Number Of Zone" required>
                                    <span id="campaign_total_num_of_zone_status" style="color: red"></span>
                                </div>
                            </div>
                        </div>--}}
                    </div>

                    <div class="modal-footer justify-content-end">
                        <button type="button" id="survey_info" class="btn custom-btn float-right">Next</button>
                    </div>
                </div>
            </form>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- /.content -->
{{--</div>--}}

{{-- modal for data submit--}}

<div class="modal fade" id="modalDescription">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="campaign_data" action="campaign-store" method="post" enctype="multipart/form-data">
                <div class="modal-body">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <h1 class="default-colour">Create Survey</h1>
                    {!! csrf_field() !!}

                    <input type="hidden" value="0" name="demo_question" id="demo_question">
                    <input type="hidden" value="" name="campaign_title" id="campaign_title2">
                    <input type="hidden" value="" name="campaign_category" id="campaign_category2">
                    <input type="hidden" value="" name="campaign_start_date" id="campaign_start_date2">
                    <input type="hidden" value="" name="campaign_end_date" id="campaign_end_date2">
                    <input type="hidden" value="" name="campaign_num_of_days" id="campaign_num_of_days2">
                    <input type="hidden" value="" name="campaign_total_cost" id="campaign_total_cost2">
                    <input type="hidden" value="" name="campaign_for" id="campaign_for2">
                    <input type="hidden" value="" name="target_user_type" id="target_user_type2">
                    <input type="hidden" value="" name="campaign_target_user" id="campaign_target_user2">
                    <input type="hidden" value="" name="campaign_physical_prize" id="campaign_physical_prize2">
                    <input type="hidden" value="" name="campaign_zone[]" id="campaign_zone2">
                    <input type="hidden" value="" name="campaign_total_num_of_zone" id="campaign_total_num_of_zone2">

                    <div class="row">

                        <div class="col-md-12">
                            <div class="form-group formBox">
                                <label class="col-form-label" for="inputSuccess"> Description </label>
                                <div class="formInput">
                                    <textarea class="form-control" name="campaign_description" id="campaign_description" placeholder="Campaign Description"></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group formBox">
                                <label class="col-form-label" for="inputSuccess"> Campaign Image (Min:440×280)<span style="color: red">*</span> </label>
                                <div class="row">
                                    <div class="formInput col-md-8">
                                        <div class="campaign_image_Wrap">
                                            <input type="file" name="campaign_image" class="form-control" id="campaign_image" accept="image/png, image/gif, image/jpeg" placeholder="Campaign Title">
                                            <span id="campaign_image_status" style="color: red"></span>
                                            <label for="campaign_image" class="campaign_image_label">
                                                <span>Upload Image</span>
                                            </label>
                                            @error('campaign_image')
                                            <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-sm-4 formInput">
                                        <div class="form-group formBox">
                                            <div class="image elevation-2">
                                                <img src="{{asset('/assets/images/no_image.png')}}" id="blah" class=" img-fluid" alt="Campaign Image">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <div class="col-md-12">
                            <div class="form-group formBox popUp">
                                <label class="col-form-label" for="inputSuccess"> Select your options </label>
                                <div class="formInput">
                                    <!-- checkbox -->
                                    <div class="row">
                                        <div class="col-xs-6">
                                            <div class="form-check">
                                                <input name="is_conditional_question" class="form-check-input" value="1" type="checkbox" id="Conditional">
                                                <label class="form-check-label" for="Conditional">Conditional?</label>
                                            </div>
                                        </div>
                                        <div class="col-xs-6">
                                            <div class="form-check">
                                                <input class="form-check-input" name="is_paid_campaign" id="paid_campaign" value="1" type="checkbox">
                                                <label class="form-check-label" for="paid_campaign">Paid Campaign?</label>
                                            </div>
                                        </div>
                                        <div class="col-xs-6">
                                            <div class="form-check">
                                                <input class="form-check-input" name="is_hidden_campaign" id="hidden_campaign" value="1" type="checkbox">
                                                <label class="form-check-label" for="hidden_campaign">Hidden Campaign?</label>
                                            </div>
                                        </div>
                                        <div class="col-xs-6">
                                            <div class="form-check">
                                                <input class="form-check-input" name="campaign_is_in_general" id="campaign_is_in_general" value="1" type="checkbox">
                                                <label class="form-check-label" for="campaign_is_in_general">in general</label>
                                            </div>
                                        </div>
                                        <div class="col-xs-6">
                                            <div class="form-check">
                                                <input class="form-check-input" id="anonymous" type="checkbox">
                                                <label class="form-check-label" for="anonymous">anonymous?</label>
                                            </div>
                                        </div>
                                        <div class="col-xs-6">
                                            <div class="form-check">
                                                <input class="form-check-input" name="is_kiosk" id="is_kiosk" value="1" type="checkbox">
                                                <label class="form-check-label" for="is_kiosk">For Kiosk?</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                </div>
                <div class="modal-footer justify-content-between">
                    <button type="button" id="survey_info_back" class="btn custom-btn" data-dismiss="modal">Back</button>
                    <button type="button" id="survey_info_submit" class="btn custom-btn">Create</button>
                </div>
            </form>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>

{{--Success Modal--}}



<div class="modal fade modal-bk-hide" id="modalSuccess" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
    <div class="modal-dialog modal-log" role="document">
        <div class="modal-content" style="padding: 4px 17px 6px 16px;">
            <div class="modal-header modal-head">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body modal-mainbody">
                <div class="awesome-button-section">
                    <div class="awesome-button">
                        <span class="fa fa-check checked-icon"></span>
                        <h2 class="awesome-heaading">Awesome</h2>
                        <p class="booking-text default-colour">Campaign Created Successfully</p>

                        <button type="submit" id="survey_continue" class="ok-button custom-btn">OK</button>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade modal-bk-hide" id="modalComplete" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
    <div class="modal-dialog modal-log" role="document">
        <div class="modal-content">
            <div class="modal-header modal-head">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body modal-mainbody">
                <div class="awesome-button-section">
                    <div class="awesome-button">
                        <span class="fa fa-check checked-icon"></span>
                        {{--<h2 class="awesome-heaading">Awesome</h2>--}}
                        <p class="booking-text default-colour">Please Go To My Campaign List<br> And Publish The Campaign</p>
                        <span id="redirect_op">

                        {{--<a href="/campaign" name="redirect_campaign" style="padding: 0px 10px 0px 10px"><button type="submit" class="ok-button custom-btn">Continue</button></a>--}}
                        </span>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<div class="modal fade modal-bk-hide" id="contactInfo" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
    <div class="modal-dialog modal-log" role="document">
        <div class="modal-content" style="padding: 4px 17px 6px 16px;width: 460px;">
            <div class="modal-header modal-head">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body modal-mainbody">
                <div class="awesome-button-section">
                    <div class="awesome-button">
                        <span class="fa fa-check checked-icon"></span>
                        <h2 class="awesome-heaading">Contact Information</h2>
                        <p class="booking-text default-colour">
                            Please Contact To: +88018-47184424<br>
                            Or Email Us To: info@live-techonologies.net
                        </p>
                        <button type="submit" id="contact_continue" class="ok-button custom-btn">OK</button>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="templateModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
    <div class="modal-dialog modal-log" role="document" style="display: flex; justify-content: center;">
        <div class="modal-content" style="width: 181%">
            <div class="modal-header modal-head">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body modal-mainbody">
                <div class="awesome-button-section">
                    <div class="awesome-button" style="text-align: left" id="all_question">
                        <span class="fa fa-check checked-icon"></span>
                        <h2 class="awesome-heaading" id="all_question">Awesome</h2>
                        <p class="booking-text">Your Question <br> Has been Publish Successfully</p>
                        <button type="button" class="ok-button" id="myBtn">Next</button>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>



