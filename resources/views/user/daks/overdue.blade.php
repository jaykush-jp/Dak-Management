@extends('layouts.backend.app')

@section('meta')
    <title>अति विलंबित / Overdue | User</title>
@endsection

@section('style')
    <style>
        .modal-body {
            max-height: 500px;
            overflow-y: auto;
        }
    </style>
@endsection

@section('content')
    <div class="page-content">
        <div class="container-fluid">

            @include('user.daks._tabs')

            <div class="row mb-4">
                <div class="col-12 d-flex justify-content-between align-items-center">
                    <h4 class="text-danger">
                        <i class="fas fa-exclamation-triangle"></i> अति विलंबित डाक / Overdue Daks
                        <span class="badge bg-danger">{{ $daks->total() }}</span>
                    </h4>
                    <a href="{{ route('user.daks.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus-circle me-1"></i> नई प्रविष्टि / New Entry
                    </a>
                </div>
            </div>

            <div class="card mb-3 shadow-sm border-danger">
                <div class="card-body">
                    <form method="GET" action="{{ route('user.daks.overdue') }}">
                        <div class="row g-2">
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
                            <div class="col-md-3">
                                <select name="source" id="dak_type" class="form-select">
                                    <option value="">Select Source</option>

                                    @foreach($sources as $group => $items)
                                        <optgroup label="{{ $group }}">
                                            @foreach($items as $item)
                                                <option value="{{ $item }}" {{ request('source') == $item ? 'selected' : '' }}>
                                                    {{ $item }}
                                                </option>
                                            @endforeach
                                        </optgroup>
                                    @endforeach

                                    <option value="OTHERS" {{ request('source') == 'OTHERS' ? 'selected' : '' }}>
                                        OTHERS
                                    </option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <input type="text" name="letter_number" class="form-control" placeholder="Letter No"
                                    value="{{ request('letter_number') }}">
                            </div>
                            <div class="col-md-2">
                                <input type="date" name="date" class="form-control" value="{{ request('date') }}">
                            </div>
                            <div class="col-md-3">
                                <input type="text" name="subject" class="form-control" placeholder="Search Subject"
                                    value="{{ request('subject') }}">
                            </div>
                            <div class="col-md-12 d-flex gap-2 mt-2">
                                <button type="submit" class="btn btn-danger"><i class="fas fa-search"></i> Search</button>
                                <a href="{{ route('user.daks.overdue') }}" class="btn btn-secondary"><i
                                        class="fas fa-redo"></i> Reset</a>
                                <a href="{{ route('user.daks.export.excel', array_merge(request()->query(), ['view_type' => 'overdue'])) }}"
                                    class="btn btn-success">
                                    <i class="fas fa-file-excel"></i> Export Excel
                                </a>
                                <a href="{{ route('user.daks.export.pdf', array_merge(request()->query(), ['view_type' => 'overdue'])) }}"
                                    class="btn btn-danger">
                                    <i class="fas fa-file-pdf"></i> Download PDF
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card shadow-sm border-danger">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>क्रम संख्या<br>Sr.No</th>
                                    <th>स्रोत<br>Source</th>
                                    <th>पत्रांक संख्या<br>Letter No.</th>
                                    <th>दिनांक<br>Date</th>
                                    <th>संदर्भ<br>Subject</th>
                                    <th>वर्तमान उपयोगकर्ता<br>Current User</th>
                                    <th>स्थिति<br>Status</th>
                                    <th>छवि<br>Image</th>
                                    <th class="text-danger">विलंब दिवस<br>Overdue Days</th>
                                    <th class="text-center">कार्यवाही<br>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($daks as $dak)
                                    <tr class="table-danger">
                                        <td>{{ $daks->firstItem() + $loop->index }}</td>
                                        <td>{{ ucfirst($dak->type) }}</td>
                                        <td>{{ $dak->letter_number }}</td>
                                        <td>{{ $dak->received_date }}</td>
                                        <td>{{ $dak->subject }}</td>
                                        <td>@include('user.daks._assign_cell', ['dak' => $dak, 'users' => $users])</td>
                                        <td>
                                            <form action="{{ route('user.daks.updateStatus', $dak->id) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <select name="status" onchange="this.form.submit()"
                                                    class="form-select form-select-sm border border-danger text-danger">
                                                    <option value="Pending" {{ $dak->status == 'Pending' ? 'selected' : '' }}>
                                                        Pending</option>
                                                    <option value="Completed" {{ $dak->status == 'Completed' ? 'selected' : '' }}>
                                                        Completed</option>
                                                </select>
                                            </form>
                                        </td>
                                        <td>
                                            @if (!empty($dak->attachment))
                                                <a href="{{ route('user.daks.download', $dak->id) }}"
                                                    class="btn btn-sm btn-outline-primary">
                                                    <i class="bi bi-download"></i> Download
                                                </a>
                                            @else
                                                <span class="text-muted">No Image</span>
                                            @endif
                                        </td>
                                        <td>
                                            <form action="{{ route('user.daks.updatePriority', $dak->id) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <input type="number" name="priority_days" value="{{ $dak->priority_days }}"
                                                    class="form-control form-control-sm border-danger text-danger fw-bold"
                                                    onchange="this.form.submit()" placeholder="Days">
                                            </form>
                                            <small class="text-danger fw-bold d-block mt-1">
                                                {{ abs($dak->priority_days ?? 0) }} दिन विलंब / Overdue
                                            </small>
                                        </td>
                                        <td class="text-center">
                                            <div class="d-flex justify-content-center gap-1 flex-wrap">
                                                <a href="{{ route('user.daks.view', $dak->id) }}" class="btn btn-sm btn-info"><i
                                                        class="fas fa-eye"></i></a>
                                                <button class="btn btn-sm btn-secondary" data-bs-toggle="modal"
                                                    data-bs-target="#historyModal{{ $dak->id }}">History</button>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="10" class="text-center text-muted">🎉 कोई अति विलंबित डाक नहीं / No overdue
                                            daks.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-3 d-flex justify-content-between align-items-center">
                        <div>Showing {{ $daks->firstItem() ?? 0 }} to {{ $daks->lastItem() ?? 0 }} of {{ $daks->total() }}
                            results</div>
                        <div>{{ $daks->links('pagination::bootstrap-5') }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('user.daks._history_modals', ['daks' => $daks])
@endsection
@section('script')
    <script>
        $(document).ready(function () {
            $('#dak_type').select2({
                placeholder: 'Source Search',
                width: '100%'
            });
        });
    </script>
@endsection