@extends('layouts.master')

@section('content')
    <style>
        body {
            padding : 10px ;

        }
        #exTab1 .tab-content {
            color : white;
            /*background-color: #428bca;*/
            padding : 5px 15px;
        }
        #exTab2 h3 {
            color : white;
            /*background-color: #428bca;*/
            padding : 5px 15px;
        }

        /* remove border radius for the tab */

        #exTab1 .nav-pills > li > a {
            border-radius: 0;
        }
        /* change border radius for the tab , apply corners on top*/

        #exTab3 .nav-pills > li > a {
            border-radius: 4px 4px 0 0 ;
        }

        #exTab3 .tab-content {
            color : black;
            /*background-color: #428bca;*/
            padding : 5px 15px;
        }
        .tab-menu .card-body{
            padding: 20px 0;
        }
        .tab-menu{
            max-width: 100%;
            padding-top: 30px;
        }

        .formInput h4{
            color: #000;
        }
        .tab-menu ul{
            margin: 0 -5px;
            padding-left: 14px;
        }
        /*.tab-menu ul li{*/
        /*padding: 0 5px;*/
        /*}*/
        .tab-menu ul li a {
            font-size: 14px;
            line-height: 1;
            color: #fff;
            background: #ce367f;
            padding: 8px 10px;
            border-radius:0 !important;
            border: 1px solid;
        }
        .tab-menu ul li.active a{
            background: #4169e1;
        }
        .pagination{
            padding:0 !important;
        }
        .pagination li span,
        .pagination li {
            width: 30px;
            height: 30px;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        @media(max-width:767px){
            .question__btn ul {
                margin: 0 -5px;
                padding-left: 14px;
                display: block;
                text-align: center;
            }
            .question__btn li {
                padding-bottom: 10px;
                width: 50%;
                float: left;
            }
            .tab-menu ul li a,
            .question__btn li a{
                display: block;
                font-size:13px;
            }
        }



        /*tree view css*/
        ul, #myUL {
            list-style-type: none;
        }
        .tab-content{
            position: relative;
            overflow: hidden;
        }

        #myUL {
            /* float: left; */
            margin: 0;
            padding: 0;
            width: 100%;
            height: 500px;
            overflow-x: scroll;
            overflow-y: scroll;
            white-space: normal;
            padding-top: 10px;
        }
        .tree-step-menu-wrap button {
            float: left;
            padding: 10px 5px;
            font-size: 14px;
            line-height: 1;
            color: #fff;
            background: #ce367f;
            border: 0;
            border-radius: 5px;
            margin-left: 0;
        }
        .caret {
            cursor: pointer;
            -webkit-user-select: none; /* Safari 3.1+ */
            -moz-user-select: none; /* Firefox 2+ */
            -ms-user-select: none; /* IE 10+ */
            user-select: none;
            position: relative;
            padding-left: 25px;
        }

        /*.caret::before {*/
        /*    content: "\25B6";*/
        /*    color: black;*/
        /*    display: inline-block;*/
        /*    margin-right: 6px;*/
        /*}*/
        .caret::before{
            content: "\f0da"!important;
            font-family: 'Font Awesome 5 Free';
            font-weight: 600;
            color: #fff;
            font-size: 14px;
            position: absolute;
            top: 1px;
            left: 2px;
            line-height: 18px;
            width: 17px;
            height: 17px;
            background: #ce367f;
            /*background: #fdb827;*/
            text-align: center;
        }

        .caret-down::before {
            -ms-transform: rotate(90deg); /* IE 9 */
            -webkit-transform: rotate(90deg); /* Safari */'
        transform: rotate(90deg);
        }

        .nested {
            display: none;
        }

        .active {
            display: block;
        }
        .notActive {
            position: relative;
            padding-left: 25px;
        }
        .notActive::before {
            content:none;
        }
        .notActive::after {
            content: "\f0da"!important;
            font-family: 'Font Awesome 5 Free';
            font-weight: 600;
            color: #fff;
            font-size: 14px;
            position: absolute;
            top: 1px;
            left: 2px;
            line-height: 18px;
            width: 17px;
            height: 17px;
            background: #fcb603;
            /*background: #fdb827;*/
            text-align: center;
        }
        #myUL li ul{
            padding: 5px 0 5px 40px !important;
            width: 300px;
        }






    </style>

    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="default-colour">Question List</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            {{--<li class="breadcrumb-item"><a href="/home">Home</a></li>
                            <li class="breadcrumb-item active">Question</li>--}}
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
                            <div class="card-header">
                                <div class="row d-flex align-items-center">
                                    <div class="col-md-6">

                                        <div class="card-body" style="margin-left: -20px;">
                                            <form id="campaign_data" action="/search-conditional-question" method="get" enctype="multipart/form-data">
                                                {!! csrf_field() !!}

                                                

                                            </form>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        {{--<a href="/question-create"><button class="custom-btn btn float-right"><b>+</b> CREATE QUESTIONNAIRE</button></a>--}}
                                        {{--<a href="/question-campaign"><button class="custom-btn btn float-right"><b>+</b> CREATE QUESTIONNAIRE</button></a>--}}
                                        <a href="/question/create?campaign_category={{isset($campaign_detail->id)?$campaign_detail->id:''}}"><button class="custom-btn btn float-right"><b>+</b> CREATE QUESTIONNAIRE</button></a>
                                    </div>
                                </div>
                            </div>
                        @include('layouts.msg')
                            <!-- /.card-header -->
                            <div id="exTab3" class="container tab-menu clearfix">
                            <ul  class="nav nav-pills question__btn clearfix">
                                <li class="active">
                                    <a  href="#1b" data-toggle="tab">Question</a>
                                </li>
                                <li>
                                    <a href="#2b" data-toggle="tab">Conditional Question</a>
                                </li>
                                <li>
                                    <a href="#3b" data-toggle="tab">Conditional Question Tree View</a>
                                </li>

                            </ul>


                                <div class="card-body">
                                

                                    {{--Conditional QUESTION TREE VIEW TAB--}}

                                    <div class="row tab-pane" id="3b">

                                        <button hidden type="button" class="btn btn-success addnewOption mr-2" id="mydiv" data-myval="20000">Add</button>
                                      
                                      <div class="tree-step-menu-wrap clearfix">
                                      <button id="resetBtn">Reset</button>
                                      <!-- <button id="resetBtn"><img src="{{asset('assets/img/reset-icon.png')}}" alt="'Reset Icon"/></button> -->
                                        <ul id="myUL">
                                            @php
                                                $exits_array = [];
                                            @endphp

                                            @foreach($all_questions as $key => $question)

                                                @if(!in_array($question->conditional_question_level,$exits_array))
                                                    <li><span class="caret caret-down"></span>{{ $question->question_title }}<span></span></li>
                                                            <ul class="nested active">
                                                                @if($question->answer_type != 'text' )
                                                                    @for($op = 1; $op <= 11; $op++) 
                                                                        @php 
                                                                            $optionCol='question_for_option_' . $op; 
                                                                            $optionName='name_of_option_'. $op; 
                                                                        @endphp 
                                                                        @if(!empty($question->$optionName) && $question->$optionName)
                                                                            @if($question->$optionCol != -1)
                                                                                <!-- <li><span class="caret">{{$question->$optionName}}</span></li> -->

                                                                                <li><span class="caret" onclick="treeView('{{$question->conditional_question_id}}','{{$op}}','{{$question->$optionCol}}')"> {{$question->$optionName}} <span class="toggle">[+]</span></span>
                                                                                    <ul class="nested">
                                                                                        <li id="nest_tree_{{$question->conditional_question_id}}_{{$op}}_{{$question->$optionCol}}"></li>
                                                                    
                                                                                    </ul>
                                                                                </li>
                                                                            @else
                                                                                <li><span class="caret">{{$question->$optionName}}</span></li>
                                                                            @endif

                                                                         
                                                                        @endif
                                                                    @endfor
                                                                    
                                                                @else
                                                                    <li>{{ $question->question_for_option_text }}</li>
                                                                @endif
                                                            </ul>
                                                    @php
                                                        $exits_array []= $question->conditional_question_level;
                                                        
                                                    @endphp
                                                @endif
                                            @endforeach
                                        
                                            <li><span class="caret caret-down">আপনার প্রিয় মুভি ঘরানা কী?</span>
                                                <ul class="nested active">
                                                    <li><span class="caret" onclick="treeView(1647,78)">? রোম্যান্স</span>
                                                        <ul class="nested">
                                                            <li id="nest_tree_78"></li>
                                        
                                                        </ul>
                                                    </li>
                                                    <li><span class="caret" onclick="treeView(1647,194)">? কমেডি</span>
                                                        <ul class="nested">
                                                            <li id="nest_tree_194"></li>
                                        
                                                        </ul>
                                                    </li>
                                                    <li><span class="caret" onclick="treeView(1647,230)">?️ থ্রিলার</span>
                                                        <ul class="nested">
                                                            <li id="nest_tree_230"></li>
                                        
                                                        </ul>
                                                    </li>
                                        
                                                </ul>
                                            </li>
                                        </ul>
                                        
                                        </div>
                                        {{--</div>--}}
                                        {{--<div class="card-footer clearfix">
                                            {{ $all_content->links() }}
                                        </div>--}}

                                    </div>


                                </div>
                                </div>
                            </div>
                            <!-- /.card-body -->

                        </div>
                    </div>
                </div>
            </div><!-- /.container-fluid -->
        </section>
        <!-- /.content -->
    </div>
    <input type="hidden" class="campaign_id" value="{{$campaign_id}}"/>
@endsection

@section('js')
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.1/jquery.min.js"></script>
    <script src="//maxcdn.bootstrapcdn.com/bootstrap/3.2.0/js/bootstrap.min.js"></script>


     <script>
        $(document).ready(function () {
            treeLoad();

            // Reset button functionality
            $("#resetBtn").click(function () {
                $("ul.nested.active").removeClass("active");
                $(".caret.caret-down").removeClass("caret-down");
            });
        });

        function treeLoad() {
            var toggler = document.getElementsByClassName("caret");
            for (var i = 0; i < toggler.length; i++) {
                toggler[i].addEventListener("click", function () {
                    this.parentElement.querySelector(".nested").classList.toggle("active");
                    this.classList.toggle("caret-down");
                });
            }
        }
    </script>


    <script>

        function treeView(id,ad_div_id) {
            // var div_id = $('#mydiv').data('myval');
            var div_id = ad_div_id;
            var new_div_id = div_id + 1;
            // $('#mydiv').data('myval', a);
            // alert(ad_div_id);

            let campaign_id = $('.campaign_id').val();

            $.ajax({
                url: '/campaign-design/'+campaign_id+'/tree-view/ajax',
                type: "GET",
                data: {
                    id: id,
                    div_id: new_div_id
                    // Add more key-value pairs as needed
                },
                success: function(data) {
                    console.log(data);

                    $('#mydiv').data('myval', new_div_id);

                    let main_div_id = '#nest_tree_' + ad_div_id;
                    $(main_div_id).html(data);

                    // treeLoad();


                    // let toggler = document.getElementsByClassName("caret");
                    // let i;
                    // console.log(toggler);
                    // console.log(toggler.length);

                    // for (i = 0; i < toggler.length; i++) {
                    //     toggler[i].addEventListener("click", function() {
                    //         this.parentElement.querySelector(".nested").classList.toggle("active");
                    //         this.classList.toggle("caret-down");
                    //     });
                    // }

                    // treeLoad();

                }
            });
        }
    
    </script>

    
    <script>
        $(document).ready(function () {
            $('#dtHorizontalExample').DataTable({
                "scrollX": true
            });

        });


        function deleteBox(id) {
            var myForm_id = id;
            var file_id = '#delete_form_'+myForm_id;
            const myForm = $(file_id);

            swal({
                title: "Are you sure?",
                text: "You Want To Delete!",
                icon: "success",
                buttons: [
                    'No',
                    'Yes, I am sure!'
                ],
                dangerMode: true,
                confirmButtonColor: "#ce367f",
            }).then(function (isConfirm) {
                if (isConfirm) {
                    myForm.submit();
                } else {
                    // swal("Cancelled", "", "error");
                }
            })
        };


        function publishbox(url,msg) {
            swal({
                title: "Are you sure?",
                text: msg,
                icon: "success",
                buttons: [
                    'No',
                    'Yes, I am sure!'
                ],
                dangerMode: true,
            }).then(function (isConfirm) {
                if (isConfirm) {
                    // swal({
                    //     title: 'Shortlisted!',
                    //     text: 'Candidates are successfully shortlisted!',
                    //     icon: 'success'
                    // }).then(function () {
                    window.location = "/question/"+url;
                    // });
                } else {

                }
            })
        }

        function conditionPublishbox(id,status,msg) {
            swal({
                title: "Are you sure?",
                text: msg,
                icon: "success",
                buttons: [
                    'No',
                    'Yes, I am sure!'
                ],
                dangerMode: true,
            }).then(function (isConfirm) {
                if (isConfirm) {
                    // swal({
                    //     title: 'Shortlisted!',
                    //     text: 'Candidates are successfully shortlisted!',
                    //     icon: 'success'
                    // }).then(function () {
                    window.location = '/conditional/question/change/status/'+id+'/'+status
                    // });
                } else {

                }
            })
        }

        function conditionDeleteBox(id,msg) {
            swal({
                title: "Are you sure?",
                text: msg,
                icon: "success",
                buttons: [
                    'No',
                    'Yes, I am sure!'
                ],
                dangerMode: true,
            }).then(function (isConfirm) {
                if (isConfirm) {
                    // swal({
                    //     title: 'Shortlisted!',
                    //     text: 'Candidates are successfully shortlisted!',
                    //     icon: 'success'
                    // }).then(function () {
                    window.location = '/conditional/question/delete/id-'+id
                    // });
                } else {

                }
            })
        };
    </script>

    {{--tree view js--}}

@endsection
