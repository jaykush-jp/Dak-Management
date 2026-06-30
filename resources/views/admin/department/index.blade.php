@extends('layouts.backend.app')

@section('meta')
    <title>Department | Admin</title>
@endsection

@section('content')
    <!--[ Blog Content ] start -->
    <div class="page-content">
        <div class="container-fluid">

            <!-- [ breadcrumb ] start -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0 font-size-18">All Departments</h4>
                        <div class="page-title-right">
                            <a href="{{ route('admin.department.create') }}"
                                class="btn btn-primary waves-effect waves-light"><i class="fas fa-plus"></i> Add
                                New Department</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-xl-12">
                    <div class="card border">
                        <div class="card-body">

                            <table class="table table-bordered dt-responsive nowrap w-100">
                                <thead>
                                    <tr>
                                        <th class="col-1">Sr.No.</th>
                                        <th>Department Name</th>
                                        <th class="col-2 text-center">Action</th>
                                    </tr>
                                </thead>


                                <tbody>
                                    @foreach ($departments as $key => $department)
                                        <tr>
                                            <td>{{ $key + 1 }}</td>
                                            <td class="text-wrap">{{ $department->name }}</td>
                                            <td class="d-flex justify-content-center gap-1 flex-wrap">
                                                <a href="{{ 'department/' . $department->id . '/edit' }}"
                                                    class="btn btn-soft-info btn-sm waves-effect waves-light"><i
                                                        class="bx bx-pencil font-size-16"></i></a>
                                                <a href="javascript:void(0);"
                                                    class="btn btn-soft-danger btn-sm waves-effect waves-light sa-delete"
                                                    title="Delete Brand" data-id="{{ $department->id }}"
                                                    data-link="/admin/department/delete/"><i
                                                        class="bx bx-trash font-size-16"></i></a>

                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </div>
@endsection
