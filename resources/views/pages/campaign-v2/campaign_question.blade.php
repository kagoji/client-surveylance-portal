@extends('layouts.master')

@section('css')
<link rel="stylesheet" href="{{asset('assets/css/multi-step.css')}}">
<style type="text/css">
    .crfeateCampainContainer {
        max-width: 1100px;
        width: 100%;
    }
</style>
@endsection
@section('content')

    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <div class="container-fluid">

                
            </div><!-- /.container-fluid -->
        </section>

        <!-- Main content -->
        <section class="content">
            <div class="container-fluid crfeateCampainContainer">
                <!-- Step form -->
                <div class="row">
                    @include('layouts.multi-step')
                </div>
                <!-- end Step form -->

                <div class="row mb-2 mt-5">
                    <div class="col-sm-6">
                        <h1 class="default-colour">Question List</h1>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <div class="row">

                                    <div class="col-md-12 ">
                                        <a href="{{route('campaign-question-create',$campaign_id)}}"><button class="btn custom-btn float-right"><b>+</b> CREATE QUESTIONNAIRE</button></a>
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
                                            <!-- <th>CAMPAIGN NAME</th> -->
                                            <th>QUESTION TITLE</th>
                                            <th>QUESTION TYPE</th>
                                            <th>ANSWER TYPE</th>
                                            <!-- <th>QUESTION POSITION</th> -->
                                            <th>QUESTION POINT</th>
                                            <th>CSAT</th>
                                            <th>NPS</th>
                                            <th>CES</th>
                                            <th>STATUS</th>
                                            <th style="width: 160px">ACTION</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @forelse($questions as $key=>$question)
                                        <tr>
                                            <td>{{ $questions->firstItem() + $key }}</td>
                                            <!-- <td><span style="color: #CE367F">{{$question->question_campaign_name }}</span></td> -->
                                            <td>{{$question->question_title}}</td>
                                            <td>{{$question->question_type}}</td>
                                            <td>{{$question->answer_type}}</td>
                                            <!-- <td>{{$question->question_position}}</td> -->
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
                                                            <button class="btn-sm btn-purple dropdown-toggle"><i class="fa fa-wrench"></i> Action <span class="caret"></span></button>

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
                                {{ $questions->links() }}
                                
                                <div class="btn float-right right-btn">
                                    <a href="{{route('campaign-flow-design',$campaign_id)}}"><button type="button" class="btn custom-btn float-right">Next</button></a>
                                </div>
                                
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
