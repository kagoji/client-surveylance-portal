@extends('layouts.master')

@section('css')
    <link rel="stylesheet" href="{{asset('assets/css/custom-modal.css')}}">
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
                        <h1 class="default-colour">broadcast</h1>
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
                                <div class="col-md-12">
                                    <h3 style="text-align: center; margin-top: 10px">Journey</h3>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    {{--<div class="card-body">--}}
                                    <div class="cardw">
                                        <form id="promotion_data" action="{{ url('/purchase-opinion-store') }}" method="post" enctype="multipart/form-data">
                                            <div class="row">
                                                <div class="col-md-12" style="padding: 10px">
                                                    <div class="card" style="padding: 15px">
                                                        {!! csrf_field() !!}

                                                        <div class="form-group formBox">
                                                            <div class="row">
                                                                <div class="col-md-4">
                                                                    <label class="col-form-label" for="inputSuccess"> Package Detail</label>
                                                                    {{--<div class="formInput">
                                                                        <img style="width: 100%;margin-top: -6px;" src="{{ url('image/line.jpg') }}">
                                                                        <input readonly checked style="margin-left: 1px" id='csat' class="form-check-input" name="is_csat" value="1" type="radio">
                                                                    </div>--}}
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <label class="col-form-label" for="inputSuccess"> Target Information</label>
                                                                    {{--<div class="formInput">
                                                                        <img style="width: 100%;margin-top: -6px;" src="{{ url('image/line.jpg') }}">
                                                                        <input readonly style="margin-left: 1px" id='csat' class="form-check-input" name="is_csat" value="1" type="radio">
                                                                    </div>--}}
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <label class="col-form-label" for="inputSuccess"> Invoice</label>
                                                                    {{--<div class="formInput">
                                                                        <img style="width: 100%;margin-top: -6px;" src="{{ url('image/line.jpg') }}">
                                                                        <input readonly style="margin-left: 1px" id='csat' class="form-check-input" name="is_csat" value="1" type="radio">
                                                                    </div>--}}
                                                                </div>
                                                                <div class="col-md-12">
                                                                    <div id="myProgress">
                                                                        <div id="myBar"></div>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-12" id="package_detail">
                                                    <div class="col-md-12">
                                                        <h3 style="text-align: center; margin-top: 10px">Package Detail </h3>
                                                    </div>

                                                    <div class="col-md-12" style="padding: 10px">
                                                        <div class="card" style="padding: 10px">
                                                            <div class="form-group formBox">
                                                                <label class="col-form-label" for="inputSuccess"> Target User</label>
                                                                <div class="formInput">
                                                                    <input type="number" name="target_user" class="form-control " id="target_user" placeholder="Target User">
                                                                </div>
                                                            </div>

                                                            <div class="form-group formBox">
                                                                <label class="col-form-label" for="inputSuccess"> Package: </label>
                                                                <div class="formInput col-12">
                                                                    <div class="form-group row">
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
                                                                </div>
                                                            </div>

                                                            <div class="form-group formBox" id="package_info">
                                                                <label class="col-form-label" for="inputSuccess"> Package Type: </label>
                                                                <div class="formInput col-12">
                                                                    <div class="form-group row">
                                                                        <div class="form-check col-3">
                                                                            <input name="package_type" onclick="packageTypeControl(this.value)" class="form-check-input" value="fixed" id="nps" type="radio">
                                                                            <label for="nps" class="form-check-label">Fixed</label>
                                                                        </div>
                                                                        <div class="form-check col-3">
                                                                            <input id='ces' class="form-check-input" onclick="packageTypeControl(this.value)" name="package_type" value="percentage" type="radio">
                                                                            <label for="ces" class="form-check-label">Percentage</label>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>


                                                            <div class="form-group formBox" id="fixed_info">
                                                                <label class="col-form-label" for="inputSuccess"> Fixed Detail</label>
                                                                <div class="row">
                                                                    <div class="col-md-6">
                                                                        <input type="number" name="fixed_sma" class="form-control " id="question_points" placeholder="SMS" required>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <input type="number" name="fixed_email" class="form-control " id="question_points" placeholder="EMAIL" required>
                                                                    </div>
                                                                </div>

                                                            </div>

                                                            <div class="form-group formBox" id="percentage_info">
                                                                <label class="col-form-label" for="inputSuccess"> Percentage Detail</label>
                                                                <div class="row">
                                                                    <div class="col-md-6">
                                                                        <input type="number" name="percentage_sms" class="form-control " id="question_points" placeholder="SMS" required>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <input type="number" name="percentage_email" class="form-control " id="question_points" placeholder="EMAIL" required>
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

                                                            <div class="form-group formBox">
                                                                <label class="col-form-label" for="inputSuccess"> Gender: </label>
                                                                <div class="formInput col-12">
                                                                    <div class="form-group row">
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
                                                                            <label for='csat' class="form-check-label">Common</label>
                                                                        </div>

                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="form-group formBox">
                                                                <label class="col-form-label" for="inputSuccess"> Age Group:</label>
                                                                <div class="formInput">
                                                                    <select class="custom-select" name="age_group" id="age_group" required>
                                                                        <option value="">Select</option>
                                                                        <option value="mcq">0-10</option>
                                                                        <option value="checkbox">11-20</option>
                                                                        <option value="rating">21-30</option>
                                                                        <option value="matrix">31-40</option>
                                                                        <option value="dropdown">41-50</option>
                                                                        <option value="image">51-60</option>
                                                                        <option value="flash_image">61-70</option>
                                                                        <option value="slider">71-80</option>
                                                                        <option value="slider">81-90</option>
                                                                        <option value="slider">90-100</option>
                                                                    </select>
                                                                </div>
                                                            </div>

                                                            <div class="form-group formBox">
                                                                <label class="col-form-label" for="inputSuccess"> Location</label>
                                                                <div class="formInput">
                                                                    <input type="text" name="location" class="form-control " id="location" placeholder="Location">
                                                                </div>
                                                            </div>

                                                            <div class="form-group formBox">
                                                                <label class="col-form-label" for="inputSuccess"> Profession</label>
                                                                <div class="formInput">
                                                                    <input type="text" name="profession" class="form-control " id="profession" placeholder="Profession">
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
                                                                    <h4>27000</h4>
                                                                </div>
                                                                <label class="col-form-label col-md-4" for="inputSuccess"> Total Cost</label>
                                                                <div class="formInput col-md-2">
                                                                    <h4>6500</h4>
                                                                </div>
                                                            </div>
                                                            <table id="dtHorizontalExample" class="table table-striped table-bordered table-sm" cellspacing="0" width="100%">
                                                                <thead style="white-space: nowrap;">
                                                                <tr>
                                                                    <th style="width: 10px">TOTAL SMS</th>
                                                                    <th>TOTAL EMAIL</th>
                                                                    <th>SMS COST</th>
                                                                    <th>EMAIL COST</th>
                                                                    <th>TOTAL COST</th>
                                                                </tr>
                                                                </thead>
                                                                <tbody>
                                                                <tr>
                                                                    <td>20000</td>
                                                                    <td>7000</td>
                                                                    <td>5000</td>
                                                                    <td>1500</td>
                                                                    <td>6500</td>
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
    <script>
        $(document).ready(function(){
            $('#package_info').hide();
            $('#fixed_info').hide();
            $('#percentage_info').hide();
            $('#payment').hide();
            $('#target_information').hide();

            $('#promotion_btn').click(function() {
                const buttonValue = document.getElementById("promotion_btn");
                if(buttonValue.value === "package"){
                    buttonValue.value = "information";
                    move(67);
                    $('#package_detail').hide();
                    $('#target_information').show();
                }else if(buttonValue.value === "information"){
                    buttonValue.value= "invoice";
                    move(100);
                    $('#target_information').hide();
                    $('#payment').show();
                }else if(buttonValue.value === "invoice"){
                    $("#promotion_data").submit();
                }else{
                    $('#package_detail').show();
                }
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

        function packageTypeControl(val) {
            if(val==="percentage"){
                $('#fixed_info').hide();
                $('#percentage_info').show();
            }else if(val==="fixed") {
                $('#fixed_info').show();
                $('#percentage_info').hide();
            }
            // alert(val);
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