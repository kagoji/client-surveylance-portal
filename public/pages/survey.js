
triggetmultiselect();
function getCampaign() {
    // alert(id)
    $.ajax({
        url: '/demo-campaign-modal',
        type: "GET",
        success: function(data) {
            console.log(data);

            // $("#all_question").html(data);
            $('#all_question').html(data);
            $("#templateModal").modal();
        }
    });
}

function createCampaign(id) {
    $('#campaign_category').val(id);
    $('#demo_question').val(1);
    $('#campaign_category').attr("disabled", true);
    $("#survey-modal").modal();
    // $("#survey-modal-demo").modal();
    $("#templateModal").modal('hide');
}
$(document).ready(function() {


    var _URL = window.URL || window.webkitURL;
    $("#campaign_image").change(function (e) {
        var file, img;
        if ((file = this.files[0])) {
            img = new Image();
            var objectUrl = _URL.createObjectURL(file);
            img.onload = function () {
                // alert(this.width + " " + this.height);
                if (this.width < 400 || this.height < 280) {
                    swal("File size Must Be Minimum 400/280");
                    $(campaign_image).val(''); //for clearing with Jquery
                    // document.getElementById('blah').src="{{asset('/assets/images/no_image.png')}}";
                    $("#blah").attr("src","/assets/images/no_image.png");
                    $(".campaign_image_label").css({
                        "border": "1px solid #ced4da"
                    });
                    $('#survey_info_submit').removeAttr("type").attr("type", "button");
                } else {
                    const [file] = campaign_image.files
                    if (file) {
                        blah.src = URL.createObjectURL(file);
                        $('#survey_info_submit').removeAttr("type").attr("type", "submit");
                        $(".campaign_image_label").css({
                            "border": "1px solid #ced4da"
                        });
                    }
                }
            };
            img.src = objectUrl;
        }
    });



    $(function() {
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

    $("#campaign_start_date").change(function() {
        var campaign_start_date = $("#campaign_start_date").val();
        $("#campaign_end_date").prop('disabled', false);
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





    $('button#survey_info').on('click', function() {


        var campaign_title = $("#campaign_title").val();
        var campaign_category = $('#campaign_category :selected').val();
        var campaign_start_date = $("#campaign_start_date").val();
        var campaign_end_date = $("#campaign_end_date").val();
        var campaign_num_of_days = $("#campaign_num_of_days").val();
        var campaign_total_cost = $("#campaign_total_cost").val();
        // var campaign_for = $('#campaign_for :selected').val();
        var is_login_required = $('#is_login_required :selected').val();
        var target_user_type = $('#target_user_type :selected').val();
        var campaign_target_user = $("#campaign_target_user").val();
        var campaign_physical_prize = $("#campaign_physical_prize").val();
        // var campaign_zone = $("#campaign_zone").val();
        // var campaign_zone = $('#campaign_zone :selected').val()??'null';
        var campaign_zone = $('#campaign_zone option:selected').toArray().map(item => item.value).join()??'null';
        var campaign_postcode = $('#campaign_postcode option:selected').toArray().map(item => item.value).join()??'null';
        // var campaign_postcode = $('#campaign_postcode :selected').val()??'null';



        var campaign_total_num_of_zone = $("#campaign_total_num_of_zone").val();

        // removeAttr( 'style' );
        $("#campaign_title").css({
            "border": "1px solid #ced4da"
        });
        $("#campaign_title_status").text('');

        $(".campaign_category").css({
            "border": "1px solid #ced4da"
        });
        $("#campaign_category_status").text('');

        $("#campaign_start_date").css({
            "border": "1px solid #ced4da"
        });
        $("#campaign_start_date_status").text('');

        $("#campaign_end_date").css({
            "border": "1px solid #ced4da"
        });
        $("#campaign_end_date_status").text('');

        /*$(".campaign_for").css({
            "border": "1px solid #ced4da"
        });
        $("#campaign_for_status").text('');*/

        $(".is_login_required").css({
            "border": "1px solid #ced4da"
        });
        $("#is_login_required_status").text('');


        $(".campaign_total_cost").css({
            "border": "1px solid #ced4da"
        });
        $("#campaign_total_cost_status").text('');

        $(".target_user_type").css({
            "border": "1px solid #ced4da"
        });
        $("#target_user_type_status").text('');

        $("#campaign_num_of_days").css({
            "border": "1px solid #ced4da"
        });
        $("#campaign_num_of_days_status").text('');

        $("#campaign_target_user").css({
            "border": "1px solid #ced4da"
        });
        $("#campaign_target_user_status").text('');

        $("#campaign_total_cost").css({
            "border": "1px solid #ced4da"
        });
        $("#campaign_total_cost_status").text('');

        $("#campaign_physical_prize").css({
            "border": "1px solid #ced4da"
        });
        $("#campaign_physical_prize_status").text('');

        $("#campaign_zone_status").text('');
        $("#campaign_zone").css({
            "border": "1px solid #ced4da"
        });




        // add alert attribute
        if (campaign_title === "") {
            $("#campaign_title").css({
                "border": "2px solid red"
            });
            $("#campaign_title_status").text('This Field Is Required');
        } else if (campaign_category === "") {
            $(".campaign_category").css({
                "border": "2px solid red"
            });
            $("#campaign_category_status").text('This Field Is Required');
        } else if (campaign_start_date === "") {
            $("#campaign_start_date").css({
                "border": "2px solid red"
            });
            $("#campaign_start_date_status").text('This Field Is Required');
        } else if (campaign_end_date === "") {
            $("#campaign_end_date").css({
                "border": "2px solid red"
            });
            $("#campaign_end_date_status").text('This Field Is Required');
        } else if (campaign_total_cost === "") {
            $("#campaign_total_cost").css({
                "border": "2px solid red"
            });
            $("#campaign_total_cost_status").text('This Field Is Required');
        } else if (campaign_total_cost == 0) {
            $("#campaign_total_cost").css({
                "border": "2px solid red"
            });
            $("#campaign_total_cost_status").text('Total cost Must Be Greater Than 0');
        } else if (campaign_num_of_days === "") {
            $("#campaign_num_of_days").css({
                "border": "2px solid red"
            });
            $("#campaign_num_of_days_status").text('This Field Is Required');
        } else if (is_login_required === "") {
            $(".is_login_required").css({
                "border": "2px solid red"
            });
            $("#is_login_required_status").text('This Field Is Required');
        } else if (target_user_type === "") {
            $(".target_user_type").css({
                "border": "2px solid red"
            });
            $("#target_user_type_status").text('This Field Is Required');
        } else if (campaign_target_user === "") {
            $("#campaign_target_user").css({
                "border": "2px solid red"
            });
            $("#campaign_target_user_status").text('This Field Is Required');
        }  else if (campaign_target_user == 0) {
            $("#campaign_target_user").css({
                "border": "2px solid red"
            });
            $("#campaign_target_user_status").text('Target User Must Be Greater Than 0');
        }else if (campaign_physical_prize === "") {
            $("#campaign_physical_prize").css({
                "border": "2px solid red"
            });
            $("#campaign_physical_prize_status").text('This Field Is Required');
        }
        /*else if (campaign_zone === "null") {
            $("#campaign_zone").css({
                "border": "2px solid red"
            });
            $("#campaign_zone_status").text('This Field Is Required');
        }*/
        else {
            $('#survey-modal').modal('hide');
            // $('#modalDescription').modal('show');
        }


        $("#campaign_title2").val(campaign_title);
        $("#campaign_category2").val(campaign_category);
        $("#campaign_start_date2").val(campaign_start_date);
        $("#campaign_end_date2").val(campaign_end_date);
        $("#campaign_num_of_days2").val(campaign_num_of_days);
        $("#campaign_total_cost2").val(campaign_total_cost);
        $("#is_login_required2").val(is_login_required);
        $("#target_user_type2").val(target_user_type);
        $("#campaign_target_user2").val(campaign_target_user);
        $("#campaign_physical_prize2").val(campaign_physical_prize);
        $("#campaign_zone2").val(campaign_zone);
        $("#campaign_postcode2").val(campaign_postcode);
        $("#campaign_total_num_of_zone2").val(campaign_total_num_of_zone);


        if (campaign_title !== "" && campaign_start_date !== "" && campaign_end_date !== "" && campaign_category !== "" && campaign_num_of_days !== "" && is_login_required !== "" && target_user_type !== "" && campaign_target_user >0 && campaign_target_user !== "" && campaign_total_cost !== "" && campaign_physical_prize !== "" && campaign_zone !== "null") {

            $('#modalDescription').modal('show');
        }
    });

    $('button#survey_info_back').on('click', function() {
        $('#modalDescription').modal('hide');
        $('#survey-modal').modal('show');
    });


    $('button#survey_continue').on('click', function() {
        // $("a.mylink").attr("href", "http://cupcream.com");
        var d_ques = $('#demo_question').val();
        if(d_ques==1){
            var redirect_button = `<a href="/demo-question-list" name="redirect_campaign" style="padding: 0px 10px 0px 10px"><button type="submit" class="ok-button custom-btn">Continue</button></a>`;
        }else{
            var redirect_button = `<a href="/campaign" name="redirect_campaign" style="padding: 0px 10px 0px 10px"><button type="submit" class="ok-button custom-btn">Continue</button></a>`;
        }
        $('#redirect_op').html(redirect_button);
        $('#modalSuccess').modal('hide');
        $('#modalComplete').modal('show');
        $("#modalComplete").css({
            "display": "block"
        });
        // $("#modalComplete").css({"display":"block"});
    });

    $('button#survey_info_submit').on('click', function() {
        var campaign_image = $("#campaign_image").val();
        $("#campaign_image_status").text('');
        $(".campaign_image_label").css({
            "border": "1px solid #ced4da"
        });
        if (campaign_image === "") {
            $(".campaign_image_label").css({
                "border": "2px solid red"
            });
            $("#campaign_image_status").text('This Field Is Required');
        }
        // alert(campaign_image);
        console.log(campaign_image);
    });

    $('button#contact_continue').on('click', function() {
        $('#contactInfo').modal('hide');
        // $("#modalComplete").css({
        //     "display": "block"
        // });
    });

    $("#campaign_data").submit(function(e) {
            e.preventDefault(); // avoid to execute the actual submit of the form.
            var form = $(this);
            var actionUrl = form.attr('action');
            var formData = new FormData(this);

            $.ajax({
                type: "POST",
                // url: actionUrl,
                url: 'campaign-store',
                data: formData, // serializes the form's elements.
                success: function (data) {
                    console.log(data); // show response from the php script.
                    $('#modalDescription').modal('hide');
                    $('#modalSuccess').modal('show');
                },
                cache: false,
                contentType: false,
                processData: false
            });

    });

    // get template modal

    // $('#campaign_zone').multiselect({
    //     columns: 4,
    //     placeholder: 'Select Zone',
    //     search: true,
    //     selectAll: true
    // });



});

function triggetmultiselect(){
    /*$('#campaign_zone').multiselect({
        columns: 1,
        placeholder: 'Select Zone',
        search: true,
        selectAll: true
    });*/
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
}



$('.datepicker').datepicker({
    format: 'mm/dd/yyyy',
    startDate: '-3d'
});

$('#sandbox-container .input-daterange').datepicker({});

// $('#reservationdate').datepicker({
//     format: 'L'
// });
