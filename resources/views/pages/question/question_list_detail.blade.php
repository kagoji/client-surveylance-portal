@extends('layouts.master')

@section('content')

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
                                            <form id="campaign_data" action="/search-question" method="get" enctype="multipart/form-data">
                                                {!! csrf_field() !!}

                                                <div class="row">
                                                    <div class="col-md-4">
                                                        <?php
                                                        $status = isset($_GET['question_published_status'])?$_GET['question_published_status']:'' ;
                                                        $campaign_id = isset($_GET['campaign_id'])?$_GET['campaign_id']:'' ;
                                                        ?>

                                                        <select class="form-control search-select" name="question_published_status" id="question_published_status">
                                                            <option value="">Select All Status </option>
                                                            <option value="{{ old('question_published_status','1') }}" {{ $status == '1' ? 'selected' : '' }}>Published</option>
                                                            <option value="{{ old('question_published_status','0') }}" {{ $status == '0' ? 'selected' : '' }}>Unpublished</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <select class="custom-select search-select" name="campaign_id" id="campaign_id">
                                                            <option value="">Select All Campaign</option>
                                                            @foreach($campaigns as $campaign)
                                                                <option value="{{ old('campaign_id',$campaign->id) }}" {{ $campaign_id == $campaign->id ? 'selected' : '' }}>{{$campaign->campaign_title}}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    <div class="col-md-2 left" style="max-width: inherit !important;">
                                                        <button type="submit" id="survey_info" class="btn custom-btn-search float-right mbMargin">SEARCH</button>
                                                    </div>
                                                </div>

                                            </form>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <a href="/question/create?campaign_category={{isset($campaign_detail->id)?$campaign_detail->id:''}}"><button class="custom-btn btn float-right"><b>+</b> CREATE QUESTIONNAIRE</button></a>
                                        {{--<a href="/question-campaign"><button class="custom-btn btn float-right"><b>+</b> CREATE QUESTIONNAIRE</button></a>--}}
                                    </div>
                                </div>
                            </div>
                        @include('layouts.msg')
                            <!-- /.card-header -->
                            <div class="card-body">
                                <div class="table-responsive">
                                <table id="dtHorizontalExample" class="table table-striped table-bordered table-sm <?php echo count($questions) < 2 ? 'table_min_height':''  ?>" cellspacing="0" width="100%">
                                    <thead style="white-space: nowrap;">
                                    <tr>
                                        <th style="width: 10px">SERIAL</th>
                                        <th>CAMPAIGN NAME</th>
                                        <th>QUESTION TITLE</th>
                                        <th>QUESTION TYPE</th>
                                        <th>ANSWER TYPE</th>
                                        <th>QUESTION POSITION</th>
                                        <th>QUESTION POINT</th>
                                        <th>CSAT</th>
                                        <th>NPS</th>
                                        <th>CES</th>
                                        <th>STATUS</th>
                                        <th style="width: 160px">OPTION</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @forelse($questions as $key=>$question)
                                    <tr>
                                        <td>{{ $questions->firstItem() + $key }}</td>
                                        <td><span style="color: #CE367F">{{$question->campaign_name }}</span></td>
                                        <td>{{$question->question_title}}</td>
                                        <td>{{$question->question_type}}</td>
                                        <td>{{$question->answer_type}}</td>
                                        <td>{{$question->question_position}}</td>
                                        <td>{{$question->question_points}}</td>
                                        <td>{{$question->is_csat==0?'No':'Yes'}}</td>
                                        <td>{{$question->is_nps==0?'No':'Yes'}}</td>
                                        <td>{{$question->is_ces==0?'No':'Yes'}}</td>
                                        <td style="color:{{$question->question_published_status==1?'Green':'Red'}} ">{{$question->question_published_status==1?'Publish':'Unpublish'}}</td>

                                        <td>
                                            <form action="/question/{{$question->id}}" id="delete_form_{{$key}}" method="POST">
                                                @csrf
                                                @method('delete')

                                               {{-- <div class="btn-group">
                                                    <button data-toggle="dropdown" type="button" class="btn-sm btn-purple"><i class="fa fa-wrench"></i> Action</button><button data-toggle="dropdown" class="btn-sm btn-purple dropdown-toggle"><span class="caret"></span></button><ul class="dropdown-menu" role="menu">
                                                        <a href="/question-edit/{{$question->id}}">
                                                        <li>
                                                                <i class="fa fa-edit "></i> Edit
                                                        </li>
                                                        </a>

                                                            @if($question->question_published_status == 0)
                                                            <a class="btn-publish" onclick="return publishbox('{{$question->id}}?active=0','Do you want to publish the item!')"  title="Click for publish">
                                                            <li>
                                                                    <i class="fa fa-lock"></i> Publish
                                                            </li>
                                                            </a>
                                                            @else
                                                            <a class="btn-publish" onclick="return publishbox('{{$question->id}}?active=1','Do you want to unpublish the item!')" title="Click for unpublish">
                                                            <li>
                                                                    <i class="fa fa-unlock"></i> Unpublish
                                                            </li>
                                                            </a>
                                                            @endif

                                                        <li style="cursor: pointer">
                                                            <a class="submit" type="submit"><i class="fa fa-trash"></i> Delete</a>
                                                        </li>
                                                    </ul>
                                                    --}}{{--<button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Do you want to delete the item?')"><i class="fa fa-trash "></i></button>--}}{{--
                                                </div>--}}


                                                <div class="nav-item dropdown">
                                                    <a class="nav-link" data-toggle="dropdown" href="#">
                                                        <button class="btn-sm btn-purple dropdown-toggle">
                                                            {{--<i class="fa fa-wrench"></i>--}}
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-gear" viewBox="0 0 16 16">
                                                                <path d="M8 4.754a3.246 3.246 0 1 0 0 6.492 3.246 3.246 0 0 0 0-6.492zM5.754 8a2.246 2.246 0 1 1 4.492 0 2.246 2.246 0 0 1-4.492 0z"></path>
                                                                <path d="M9.796 1.343c-.527-1.79-3.065-1.79-3.592 0l-.094.319a.873.873 0 0 1-1.255.52l-.292-.16c-1.64-.892-3.433.902-2.54 2.541l.159.292a.873.873 0 0 1-.52 1.255l-.319.094c-1.79.527-1.79 3.065 0 3.592l.319.094a.873.873 0 0 1 .52 1.255l-.16.292c-.892 1.64.901 3.434 2.541 2.54l.292-.159a.873.873 0 0 1 1.255.52l.094.319c.527 1.79 3.065 1.79 3.592 0l.094-.319a.873.873 0 0 1 1.255-.52l.292.16c1.64.893 3.434-.902 2.54-2.541l-.159-.292a.873.873 0 0 1 .52-1.255l.319-.094c1.79-.527 1.79-3.065 0-3.592l-.319-.094a.873.873 0 0 1-.52-1.255l.16-.292c.893-1.64-.902-3.433-2.541-2.54l-.292.159a.873.873 0 0 1-1.255-.52l-.094-.319zm-2.633.283c.246-.835 1.428-.835 1.674 0l.094.319a1.873 1.873 0 0 0 2.693 1.115l.291-.16c.764-.415 1.6.42 1.184 1.185l-.159.292a1.873 1.873 0 0 0 1.116 2.692l.318.094c.835.246.835 1.428 0 1.674l-.319.094a1.873 1.873 0 0 0-1.115 2.693l.16.291c.415.764-.42 1.6-1.185 1.184l-.291-.159a1.873 1.873 0 0 0-2.693 1.116l-.094.318c-.246.835-1.428.835-1.674 0l-.094-.319a1.873 1.873 0 0 0-2.692-1.115l-.292.16c-.764.415-1.6-.42-1.184-1.185l.159-.291A1.873 1.873 0 0 0 1.945 8.93l-.319-.094c-.835-.246-.835-1.428 0-1.674l.319-.094A1.873 1.873 0 0 0 3.06 4.377l-.16-.292c-.415-.764.42-1.6 1.185-1.184l.292.159a1.873 1.873 0 0 0 2.692-1.115l.094-.319z"></path>
                                                            </svg>
                                                            Action <span class="caret"></span></button>

                                                    </a>
                                                    <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">

                                                        <a href="/question-edit/{{$question->id}}" class="dropdown-item">
                                                            <i class="fa fa-edit"></i> Edit
                                                        </a>

                                                        <div class="dropdown-divider"></div>

                                                        @if($question->question_published_status == 0)
                                                            <a class="dropdown-item" style="cursor: pointer" onclick="return publishbox('{{$question->id}}?active=0','Do you want to publish the item!')"  title="Click for Publish">
                                                                <i class="fa fa-unlock"></i> Published
                                                            </a>
                                                        @else
                                                            <a class="dropdown-item" style="cursor: pointer" onclick="return publishbox('{{$question->id}}?active=1','Do you want to unpublish the item!')" title="Click for Unpublish">
                                                                <i class="fa fa-lock"></i> Unpublished
                                                            </a>
                                                        @endif

                                                        <div class="dropdown-divider"></div>

                                                        <a class="dropdown-item submit" onclick="deleteBox({{$key}})" type="submit">
                                                            <i class="fa fa-trash"></i> Delete
                                                        </a>

                                                        <div class="dropdown-divider"></div>

                                                        @if(isset($question->is_conditional_question) && ($question->is_conditional_question == "1"))
                                                            <a class="dropdown-item submit" href="{{url('/conditional/question/create/'.$question->question_campaign_id.'/'.$question->id)}}"><i class="fa fa-edit"></i> Conditional Question</a>
                                                        @endif
                                                    </div>
                                                </div>


                                            </form>
                                        </td>
                                    </tr>
                                    @empty
                                        <tr><td colspan="12">No data found!</td></tr>
                                    @endforelse

                                    </tbody>
                                </table>
                                </div>
                            </div>
                            <!-- /.card-body -->
                            <div class="card-footer clearfix">
                                {{-- {{ $questions->links() }} --}}
                                {{ $questions->appends(['query' => request('query')])->links() }}
                            </div>
                        </div>
                    </div>
                </div>
            </div><!-- /.container-fluid -->
        </section>
        <!-- /.content -->
    </div>

@endsection

@section('js')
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
    </script>
@endsection
