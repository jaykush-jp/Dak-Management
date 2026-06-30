@extends('layouts.backend.app')

@section('style')
    <style>
        .star {
            font-size: 15px;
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
                            <i class="fas fa-building me-2"></i> डाक प्रविष्टि जोड़ें / Add Dak Entry
                        </h4>
                        <a href="{{ route('user.daks') }}" class="btn btn-outline-primary">
                            <i class="fas fa-list me-1"></i> Back to List
                        </a>
                    </div>
                </div>
            </div>

            <!-- Form Card -->
            <form action="{{ route('user.daks.store') }}" method="POST" enctype="multipart/form-data"
                class="needs-validation">
                @csrf

                <div class="row">
                    <div class="col-lg-12">

                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title mb-0">
                                    डाक प्रविष्टि जोड़ें / Add Dak Entry
                                </h4>
                            </div>

                            <div class="card-body">
                                <div class="row">

                                    {{-- Source Type --}}
                                    @php
                                        $sources = [
                                            'UP Police / Government Sources' => [
                                                'GOVT. OF UP',
                                                'HOME DEPARTMENT',
                                                'DGP OFFICE',
                                                'ADG L/O',
                                                'ADG CRIME',
                                                'CYBER CRIME',
                                                'PUBLIC GRIEVANCE',
                                                'KARMIK',
                                                'POLICE WELFARE',
                                                'HUMAN RIGHTS',
                                                'ADG STF',
                                                'ANTF',
                                                'GRP',
                                                'INTELLIGENCE HQ',
                                                'SECURITY',
                                                'TRAINING',
                                                'TECHNICAL SERVICES',
                                                'FIRE SERVICE',
                                                'PAC',
                                                'CID',
                                                'PHQ',
                                                'ESTABLISHMENT',
                                                'VIGILANCE',
                                                'EOW',
                                                'LOGISTIC',
                                                'TRAFFIC',
                                                'UP 112',
                                                'PMT WORKSHOP',
                                                'AG',
                                                'DISTRICT POLICE',
                                                'DISTRICT ADMINISTRATION',
                                                'UP HIGH COURT',
                                                'SUPREME COURT OF INDIA'
                                            ],

                                            'Central / Other Agencies' => [
                                                'GOVT. OF INDIA',
                                                'MHA',
                                                'SIB LUCKNOW',
                                                'IB',
                                                'NIA',
                                                'CBI',
                                                'IM',
                                                'AIRFORCE',
                                                'INDIAN ARMY',
                                                'ATS-OTHER STATES',
                                                'CI CELL TELANGANA',
                                                'Spl. CELL DELHI',
                                                'SSB',
                                                'CISF',
                                                'CRPF',
                                                'AR',
                                                'BSF',
                                                'ITBP',
                                                'RPF',
                                                'NCB',
                                                'FIU'
                                            ]
                                        ];
                                    @endphp
                                    {{-- Source Type --}}
                                    <div class="col-lg-4">
                                        <div class="form-group mb-3">
                                            <label for="dak_type" class="form-label fw-bold">
                                                स्रोत / Source<sup class="text-danger star">*</sup>

                                            </label>
                                            <select id="dak_type" name="type" class="form-control dropdown_icon" required>
                                                <option value="">Select Source / स्रोत चुनें</option>

                                                @foreach($sources as $group => $items)
                                                    <optgroup label="{{ $group }}">
                                                        @foreach($items as $item)
                                                            <option value="{{ $item }}" {{ old('type') == $item ? 'selected' : '' }}>
                                                                {{ $item }}
                                                            </option>
                                                        @endforeach
                                                    </optgroup>
                                                @endforeach

                                                <option value="OTHERS">अन्य / Others</option>
                                            </select>
                                            <div class="invalid-feedback">This field is required.</div>
                                        </div>
                                    </div>

                                    {{-- Letter From --}}
                                    <div class="col-lg-4">
                                        <div class="form-group mb-3">
                                            <label class="form-label fw-bold">
                                                पत्र कहाँ से प्राप्त हुआ / Letter Received From<sup
                                                    class="text-danger star">*</sup>
                                            </label>
                                            <select name="department_id" id="" class="form-select select2" required>
                                                <option value="">Select Department</option>
                                                @foreach ($departments as $department)
                                                    <option value="{{ $department->id }}">{{ $department->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <div class="valid-feedback">Looks good!</div>
                                            <div class="invalid-feedback">This field is required. </div>
                                        </div>
                                    </div>

                                    {{-- Date --}}
                                    <div class="col-lg-4">
                                        <div class="form-group mb-3">
                                            <label class="form-label fw-bold">
                                                प्राप्त / भेजा गया दिनांक / Date<sup class="text-danger star">*</sup>
                                            </label>
                                            <input type="date" name="received_date" class="form-control"
                                                onclick="this.showPicker()" required>
                                        </div>
                                    </div>

                                    {{-- Letter Number --}}
                                    <div class="col-lg-4">
                                        <div class="form-group mb-3">
                                            <label class="form-label fw-bold">
                                                पत्रांक संख्या / Letter Number<sup class="text-danger star">*</sup>
                                            </label>
                                            <input type="text" name="letter_number" class="form-control"
                                                placeholder="Enter Letter Number" required>
                                        </div>
                                    </div>

                                    {{-- Reference Number --}}
                                    <div class="col-lg-4">
                                        <div class="form-group mb-3">
                                            <label class="form-label fw-bold">
                                                संदर्भ संख्या / Reference Number
                                            </label>
                                            <input type="text" name="reference_number" class="form-control"
                                                placeholder="Enter Reference Number">
                                        </div>
                                    </div>

                                    {{-- Sent To --}}
                                    {{-- <div class="col-lg-4">
                                        <div class="form-group mb-3">
                                            <label class="form-label fw-bold">
                                                कहाँ भेजा गया / Sent To<sup class="text-danger star">*</sup>
                                            </label>
                                            <select name="user_id" class="form-control dropdown_icon" required>
                                                <option value="">Select User</option>
                                                @foreach ($users as $user)
                                                <option value="{{ $user->id }}" {{ $user->id == Auth::id() ? 'selected' : ''
                                                    }}>
                                                    {{ $user->name }}
                                                </option>
                                                @endforeach
                                            </select>
                                            <div class="invalid-feedback">This field is required.</div>
                                        </div>
                                    </div> --}}
                                    @if (Auth::check())
                                        <!-- Hidden input with the logged-in user's ID -->
                                        <input type="hidden" name="user_id" value="{{ Auth::id() }}">
                                    @endif

                                    {{-- Subject --}}
                                    <div class="col-lg-12">
                                        <div class="form-group mb-3">
                                            <label class="form-label fw-bold">
                                                पत्र का संदर्भ / Subject<sup class="text-danger star">*</sup>
                                            </label>
                                            <textarea name="subject" class="form-control" rows="3"
                                                placeholder="Enter Subject" required></textarea>
                                        </div>
                                    </div>

                                    {{-- Sender Details --}}
                                    <div class="col-lg-12">
                                        <div class="form-group mb-3">
                                            <label class="form-label fw-bold">
                                                प्रेषक विवरण / Sender Details<sup class="text-danger star">*</sup>
                                            </label>
                                            <textarea name="sender_details" class="form-control" rows="3"
                                                placeholder="Enter Sender Details" required></textarea>
                                        </div>
                                    </div>
                                    {{-- File Upload --}}
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label class="form-label fw-bold">
                                                दस्तावेज़ / Attach Document
                                            </label>
                                            <input type="file" name="attachment" class="form-control"
                                                accept=".pdf,.doc,.docx,.jpg,.png">
                                            <small class="text-muted">Allowed formats: PDF, DOC, DOCX, JPG, PNG</small>
                                        </div>
                                    </div>

                                </div>
                            </div>

                            <div class="card-footer text-start">
                                <button type="submit" class="btn btn-success">
                                    सहेजें / Save
                                </button>
                                <a href="{{ route('user.daks') }}" class="btn btn-secondary">
                                    वापस जाएँ / Back
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </form>

        </div>
    </div>
@endsection

@section('script')
    <script>
        document.querySelector('input[name="attachment"]').addEventListener('change', function () {
            let file = this.files[0];
            if (file && file.size > 5 * 1024 * 1024) { // 5MB
                alert('File size must be less than 5MB');
                this.value = '';
            }
        });
    </script>
    <script>
        $(document).ready(function () {
            $('#dak_type').select2({
                placeholder: 'Source Search',
                width: '100%'
            });
        });
    </script>
@endsection