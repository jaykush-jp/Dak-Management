@extends('layouts.backend.app')

@section('style')
    <style>
        .star {
            font-size: 15px;
        }

        .readonly-input {
            background-color: #f8f9fa;
            pointer-events: none;
        }

        .readonly-textarea {
            background-color: #f8f9fa;
            resize: none;
            pointer-events: none;
        }
    </style>
@endsection

@section('content')
    <div class="page-content">
        <div class="container-fluid">

            <!-- Page Header -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-0 text-primary">
                            <i class="fas fa-building me-2"></i> डाक प्रविष्टि देखें / View Dak Entry
                        </h4>
                        <a href="{{ route('user.daks') }}" class="btn btn-outline-primary">
                            <i class="fas fa-list me-1"></i> Back to List
                        </a>
                    </div>
                </div>
            </div>

            <!-- View Card -->
            <div class="row">
                <div class="col-lg-12">
                    <div class="card shadow-sm">
                        <div class="card-header">
                            <h4 class="card-title mb-0">
                                डाक विवरण / Dak Details
                            </h4>
                        </div>

                        <div class="card-body">
                            <div class="row">

                                <!-- Source Type -->
                                <div class="col-lg-4 mb-3">
                                    <label class="form-label fw-bold">स्रोत / Source</label>
                                    <input type="text" class="form-control readonly-input"
                                        value="{{ ucfirst($dak->type) }}">
                                </div>

                                <!-- Letter From / Department -->
                                <div class="col-lg-4 mb-3">
                                    <label class="form-label fw-bold">पत्र कहाँ से प्राप्त हुआ / Letter From</label>
                                    <input type="text" class="form-control readonly-input"
                                        value="{{ $dak->department->name ?? '-' }}">
                                </div>

                                <!-- Date -->
                                <div class="col-lg-4 mb-3">
                                    <label class="form-label fw-bold">प्राप्त / भेजा गया दिनांक / Date</label>
                                    <input type="text" class="form-control readonly-input"
                                        value="{{ \Carbon\Carbon::parse($dak->received_date)->format('d-m-Y') }}">
                                </div>

                                <!-- Letter Number -->
                                <div class="col-lg-4 mb-3">
                                    <label class="form-label fw-bold">पत्रांक संख्या / Letter Number</label>
                                    <input type="text" class="form-control readonly-input"
                                        value="{{ $dak->letter_number }}">
                                </div>

                                <!-- Reference Number -->
                                <div class="col-lg-4 mb-3">
                                    <label class="form-label fw-bold">संदर्भ संख्या / Reference Number</label>
                                    <input type="text" class="form-control readonly-input"
                                        value="{{ $dak->reference_number ?? '-' }}">
                                </div>

                                <!-- User -->
                                <div class="col-lg-4 mb-3">
                                    <label class="form-label fw-bold">प्राप्तकर्ता / User</label>
                                    <input type="text" class="form-control readonly-input"
                                        value="{{ $dak->user->name ?? '-' }}">
                                </div>

                                <!-- Subject -->
                                <div class="col-lg-12 mb-3">
                                    <label class="form-label fw-bold">पत्र का संदर्भ / Subject</label>
                                    <textarea class="form-control readonly-textarea" rows="3">{{ $dak->subject }}</textarea>
                                </div>

                                <!-- Sender Details -->
                                <div class="col-lg-12 mb-3">
                                    <label class="form-label fw-bold">प्रेषक विवरण / Sender Details</label>
                                    <textarea class="form-control readonly-textarea"
                                        rows="3">{{ $dak->sender_details }}</textarea>
                                </div>

                                <!-- Attachment -->
                                <div class="col-lg-4 mb-3">
                                    <label class="form-label fw-bold">दस्तावेज़ / Document</label>
                                    @if ($dak->attachment)
                                        <div>
                                            <a href="{{ asset('storage/daks/' . $dak->attachment) }}"
                                                target="_blank">{{ $dak->attachment }}</a>
                                        </div>
                                    @else
                                        <input type="text" class="form-control readonly-input" value="No file attached">
                                    @endif
                                </div>

                            </div>
                        </div>

                        <div class="card-footer text-start">
                            <a href="{{ route('user.daks') }}" class="btn btn-secondary">
                                वापस जाएँ / Back
                            </a>
                        </div>

                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection