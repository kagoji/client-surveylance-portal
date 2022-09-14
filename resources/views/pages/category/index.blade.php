@extends('layouts.master')

@section('content')

    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="default-colour">Category List</h1>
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


                                    </div>
                                    {{--<div class="col-md-6">
                                        <a href="/question-create"><button class="custom-btn float-right"><b>+</b> CREATE QUESTIONNAIRE</button></a>
                                    </div>--}}
                                </div>
                            </div>
                        @include('layouts.msg')
                            <!-- /.card-header -->
                            <div class="card-body">
                                <div class="table-responsive">
                                <table id="dtHorizontalExample" class="table table-striped table-bordered table-sm <?php echo count($categories) < 2 ? 'table_min_height':''  ?>" cellspacing="0" width="100%">
                                    <thead style="white-space: nowrap;">
                                    <tr>
                                        <th style="width: 10px">SERIAL</th>
                                        <th>CATEGORY NAME</th>
                                        <th>STATUS</th>
                                        <th style="width: 160px">ACTION</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @forelse($categories as $key=>$category)
                                    <tr>
                                        <td>{{ $categories->firstItem() + $key }}</td>
                                        <td><span style="color: #CE367F">{{$category->category_name??'' }}</span></td>
                                        <td style="color:{{$category->category_status==1?'Green':'Red'}} ">{{$category->category_status==1?'Publish':'Unpublish'}}</td>

                                        <td>
                                            <a href="/demo-question/{{$category->id}}" class="btn">
                                                <i class="fa fa-eye"></i> Questions
                                            </a>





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
                                {{ $categories->links() }}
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
