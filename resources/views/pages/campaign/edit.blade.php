@extends('layouts.master')
@section('css')
    <link rel="stylesheet" href="{{asset('plugins/daterangepicker/daterangepicker.css')}}">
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
                                <form id="campaign_data" action="/campaign/{{$campaign->id}}" method="post" enctype="multipart/form-data">
                                    <div class="modal-body">
                                        {!! csrf_field() !!}
                                        {{ method_field('PUT') }}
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
                                                        <option>Select</option>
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
                                                    <input type="number" min="0" value="{{ old('campaign_num_of_days',$campaign->campaign_num_of_days) }}" name="campaign_num_of_days" class="form-control " id="campaign_num_of_days" placeholder="Campaign Number Of Days" required>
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
                                                        <option value="{{ old('campaign_for',1) }}" {{ $campaign->campaign_for == 1 ? 'selected' : '' }}>Both</option>
                                                        <option value="{{ old('campaign_for',2) }}"{{ $campaign->campaign_for == 2 ? 'selected' : '' }}>Surveyor</option>
                                                        <option value="{{ old('campaign_for',3) }}"{{ $campaign->campaign_for == 3 ? 'selected' : '' }}>Individual</option>
                                                    </select>
                                                    @error('campaign_image')
                                                    <div class="alert alert-danger">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="col-md-6 col-form-label" for="inputSuccess"> Targer User Type <span style="color: red">*</span></label>
                                                <div class="col-md-12">
                                                    <select class="custom-select" name="target_user_type" id="target_user_type" required>
                                                        <option value="{{ old('target_user_type',1) }}" {{ $campaign->target_user_type == 1 ? 'selected' : '' }}>All</option>
                                                        <option value="{{ old('target_user_type',2) }}" {{ $campaign->target_user_type == 2 ? 'selected' : '' }}>Msisdn</option>
                                                        <option value="{{ old('target_user_type',3) }}" {{ $campaign->target_user_type == 3 ? 'selected' : '' }}>Verified Msisdn</option>
                                                    </select>
                                                    @error('campaign_image')
                                                    <div class="alert alert-danger">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <div class="col-md-6">
                                                <label class="col-md-6 col-form-label" for="inputSuccess"> Campaign Target User <span style="color: red">*</span></label>
                                                <div class="col-md-12">
                                                    <input type="number" min="0" value="{{ old('campaign_target_user',$campaign->campaign_target_user) }}" name="campaign_target_user" class="form-control " id="campaign_target_user" placeholder="Campaign Target User" required>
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
                                                <label class=" col-md-6 col-form-label" for="inputSuccess"> Campaign Zone Detail </label>
                                                <div class="col-md-12">
                                                    <input type="text" value="{{ old('campaign_zone',$campaign->campaign_zone) }}" name="campaign_zone" class="form-control " id="campaign_zone" placeholder="Campaign Zone Detail">
                                                    @error('campaign_zone')
                                                    <div class="alert alert-danger">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <label class=" col-md-6 col-form-label" for="inputSuccess"> Campaign Number Of Zone </label>
                                                <div class="col-md-12">
                                                    <input type="number" min="0" value="{{ old('campaign_total_num_of_zone',$campaign->campaign_total_num_of_zone) }}" name="campaign_total_num_of_zone" class="form-control " id="campaign_total_num_of_zone" placeholder="Campaign Number Of Zone">
                                                    @error('campaign_image')
                                                    <div class="alert alert-danger">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-group row">

                                            <div class="col-md-12">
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
                                                <label class="col-md-6 col-form-label" for="inputSuccess"> Campaign Image </label>
                                                <div class="col-md-6">
                                                    <input type="file" name="campaign_image" class="form-control" id="campaign_image" placeholder="Campaign Image" accept="image/png, image/gif, image/jpeg">
                                                    @error('campaign_image')
                                                    <div class="alert alert-danger">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="image" >
                                                        <img src="{{asset($campaign->campaign_image)}}" height="80px" id="campaign_image_view" width="80px" class="img-circle elevation-2" alt="User Image" >

                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="col-form-label col-md-6" for="inputSuccess"> </label>
                                                <div class="col-md-12">
                                                    <div class="col-md-12">
                                                        <!-- checkbox -->
                                                        <div class="form-group">
                                                            <div class="form-check">
                                                                <input name="is_conditional_question" {{ $campaign->is_conditional_question == 1 ? 'checked' : '' }} class="form-check-input" value="1" type="checkbox">
                                                                <label class="form-check-label">Conditional?</label>
                                                            </div>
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
                                    <div class="modal-footer justify-content-between">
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

        campaign_image.onchange = evt => {
            const [file] = campaign_image.files
            if (file) {
                campaign_image_view.src = URL.createObjectURL(file)
            }
        }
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
        });

    </script>


@endsection
