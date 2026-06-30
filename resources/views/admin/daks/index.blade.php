@extends('layouts.backend.app')

@section('meta')
    <title>सक्रिय डाक / Active Daks | Admin</title>
@endsection

@section('content')
    <div class="page-content">
        <div class="container-fluid">

            @include('admin.daks._tabs')

            <!-- Header -->
            <div class="row mb-4">
                <div class="col-12 d-flex justify-content-between align-items-center">
                    <h4 class="text-primary">
                        <i class="fas fa-inbox"></i> सक्रिय डाक / Active Daks
                        <span class="badge bg-primary">{{ $daks->total() }}</span>
                    </h4>
                    <a href="{{ route('admin.daks.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus-circle me-1"></i> नई प्रविष्टि / New Entry
                    </a>
                </div>
            </div>

            <!-- Filter -->
            <div class="card mb-3 shadow-sm border-primary">
                <div class="card-body">
                    <form method="GET" action="{{ route('admin.daks') }}">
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
                                <select id="dak_type" name="source" class="form-select">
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
                                <select name="user" class="form-select">
                                    <option value="">Select User</option>
                                    @foreach ($users as $user)
                                        <option value="{{ $user->id }}" {{ request('user') == $user->id ? 'selected' : '' }}>
                                            {{ $user->name }}
                                        </option>
                                    @endforeach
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
                                <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> Search</button>
                                <a href="{{ route('admin.daks') }}" class="btn btn-secondary"><i class="fas fa-redo"></i>
                                    Reset</a>
                                <a href="{{ route('admin.daks.export.excel', array_merge(request()->query(), ['view_type' => 'active'])) }}"
                                    class="btn btn-success">
                                    <i class="fas fa-file-excel"></i> Export Excel
                                </a>
                                <a href="{{ route('admin.daks.export.pdf', array_merge(request()->query(), ['view_type' => 'active'])) }}"
                                    class="btn btn-danger">
                                    <i class="fas fa-file-pdf"></i> Download PDF
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Table -->
            <div class="card shadow-sm border-primary">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped align-middle" id="daksTable">
                            <thead class="table-light">
                                <tr>
                                    <th>क्रम संख्या<br>Sr.No</th>
                                    <th>स्रोत<br>Source</th>
                                    <th>पत्रांक संख्या<br>Letter No.</th>
                                    <th>प्राप्ति दिनांक<br>Received Date</th>
                                    <th>संदर्भ<br>Subject</th>
                                    <th>वर्तमान उपयोगकर्ता<br>Current User</th>
                                    <th>स्थिति<br>Status</th>
                                    <th>छवि<br>Image</th>
                                    <th>प्राथमिकता<br>Priority</th>
                                    <th>कार्यवाही<br>Action</th>
                                    <th>इतिहास<br>History</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($daks as $index => $dak)
                                    <tr>
                                        <td>{{ $daks->firstItem() + $loop->index }}</td>
                                        <td>{{ ucfirst($dak->type) }}</td>
                                        <td>{{ $dak->letter_number }}</td>
                                        <td>{{ $dak->received_date }}</td>
                                        <td>{{ $dak->subject }}</td>
                                        <td>
                                            @if (auth()->user()->role_id == 1 || auth()->id() == $dak->assigned_by || auth()->id() == $dak->user_id)
                                                <form
                                                    action="{{ route(auth()->user()->role_id == 1 ? 'admin.daks.updateUser' : 'user.daks.updateUser', $dak->id) }}"
                                                    method="POST">
                                                    @csrf
                                                    @method('PATCH')
                                                    <select name="user_id" class="form-select form-select-sm" required>
                                                        <option value="">Select User</option>
                                                        @foreach ($users as $user)
                                                            <option value="{{ $user->id }}" {{ $dak->user_id == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                                                        @endforeach
                                                    </select>
                                                    <input type="text" name="remark" class="form-control form-control-sm mt-1"
                                                        placeholder="Enter Remark">
                                                    <input type="date" name="pickup_date" class="form-control form-control-sm mt-1">
                                                    <button type="submit" class="btn btn-sm btn-primary mt-1">Assign</button>
                                                </form>
                                            @else
                                                <span class="text-muted">No Access</span>
                                            @endif
                                        </td>
                                        <td>
                                            <form action="{{ route('admin.daks.updateStatus', $dak->id) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <select name="status" onchange="this.form.submit()"
                                                    class="form-select form-select-sm
                                                                                                                                                                                                                                                                                                                            {{ $dak->status == 'Pending' ? 'border border-danger text-danger' : '' }} 
                                                                                                                                                                                                                                                                                                                            {{ $dak->status == 'Completed' ? 'border border-success text-success' : '' }}">
                                                    <option value="Pending" {{ $dak->status == 'Pending' ? 'selected' : '' }}>
                                                        Pending</option>
                                                    <option value="Completed" {{ $dak->status == 'Completed' ? 'selected' : '' }}>
                                                        Completed</option>
                                                </select>
                                            </form>
                                        </td>
                                        <td>
                                            @if (!empty($dak->attachment))
                                                <a href="{{ route('admin.daks.download', $dak->id) }}"
                                                    class="btn btn-sm btn-outline-primary">
                                                    <i class="bi bi-download"></i> Download
                                                </a>
                                            @else
                                                <span class="text-muted">No Image</span>
                                            @endif
                                        </td>
                                        <td>
                                            <form action="{{ route('admin.daks.updatePriority', $dak->id) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <input type="number" name="priority_days" value="{{ $dak->priority_days }}"
                                                    class="form-control form-control-sm
                                                                                                                                                                                                                                                                                                                                                                                                                            {{ $dak->priority_days !== null && $dak->priority_days <= 2 && $dak->priority_days >= 0 ? 'border-danger text-danger' : '' }}
                                                                                                                                                                                                                                                                                                                                                                                                                            {{ $dak->priority_days > 2 && $dak->priority_days <= 5 ? 'border-warning text-warning' : '' }}
                                                                                                                                                                                                                                                                                                                                                                                                                            {{ $dak->priority_days > 5 ? 'border-success text-success' : '' }}"
                                                    onchange="this.form.submit()" min="1" placeholder="Days">
                                            </form>
                                        </td>
                                        <td class="text-center">
                                            <div class="d-flex justify-content-center gap-1 flex-wrap">
                                                <a href="{{ route('admin.daks.edit', $dak->id) }}"
                                                    class="btn btn-soft-info btn-sm"><i
                                                        class="bx bx-pencil font-size-16"></i></a>
                                                <a href="javascript:void(0);" class="btn btn-soft-danger btn-sm sa-delete"
                                                    data-id="{{ $dak->id }}" data-link="/admin/daks/delete/"><i
                                                        class="bx bx-trash font-size-16"></i></a>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <button class="btn btn-sm btn-secondary" data-bs-toggle="modal"
                                                data-bs-target="#historyModal{{ $dak->id }}">History</button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="11" class="text-center text-muted">No active daks found.</td>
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

    @include('admin.daks._history_modals', ['daks' => $daks])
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