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
                        <h4 class="mb-sm-0 font-size-18">Edit Department</h4>

                        <div class="page-title-right">
                            <a href="{{ route('admin.department') }}" class="btn btn-primary waves-effect waves-light"><i
                                    class="fas fa-reply-all"></i> Back to list</a>
                        </div>

                    </div>
                </div>
            </div>
            <!-- [ breadcrumb ] end -->
            <div class="row">
                <div class="col-xl-12">
                    <form action="{{ route('admin.department.update', $department->id) }}" method="POST"
                        enctype="multipart/form-data" class="needs-validation" novalidate>
                        @method('PATCH')
                        @csrf
                        <input type="hidden" name="id" value="{{ $department['id'] }}">
                        <div class="row">
                            <div class="col-lg-8">

                                <div class="card">
                                    <div class="card-header">
                                        <h4 class="card-title mb-0">Department Information</h4>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="form-group">
                                                    <label for="name" class="form-label fw-bold">Department Name <sup
                                                            class="text-danger fs-5">*</sup> :</label>
                                                    <input type="text" id="name" name="name"
                                                        value="{{ $department->name }}" class="form-control"
                                                        placeholder="Enter Your Department Name" required />
                                                    <div class="valid-feedback">Looks good!</div>
                                                    <div class="invalid-feedback">This field is required. </div>
                                                </div>
                                            </div>

                                            <div class="col-12">
                                                <div class="card action-btn text-start">
                                                    <div class="card-body p-2">
                                                        <button type="submit" class="btn btn-success m-0">Submit</button>
                                                        <button type="reset"
                                                            class="btn btn-warning waves-effect waves-light">Clear</button>

                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
@endsection
