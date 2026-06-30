@extends('layouts.backend.app')

@section('meta')
    <title>Dashboard | Admin</title>
@endsection

@section('style')
    <style>
        html {
            scroll-behavior: smooth;
        }

        /* ✅ Clickable rows with zoom effect */
        .clickable-row {
            cursor: pointer;
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }

        .clickable-row:hover {
            transform: scale(1.01);
            box-shadow: 0 4px 12px rgba(13, 110, 253, 0.15);
            background-color: #f0f7ff !important;
            z-index: 2;
            position: relative;
        }

        .clickable-row td {
            transition: padding 0.15s ease;
        }

        .clickable-row:hover td {
            padding-top: 12px;
            padding-bottom: 12px;
        }

        /* History button - row click se prevent karne ke liye */
        .row-action-cell {
            position: relative;
            z-index: 3;
        }
    </style>
@endsection

@section('content')
    <div class="page-content">
        <div class="container-fluid">

            <!-- Breadcrumb -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0 font-size-22 text-primary fw-bold">📊 Dashboard Overview</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item active text-info">Dashboard</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="row g-4">

                <div class="col-md-6 col-lg-4">
                    <a href="{{ route('admin.user.index') }}" class="card-link">
                        <div class="card card-users shadow-lg text-white border-0">
                            <div class="card-body">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div>
                                        <p class="fw-semibold fs-6 mb-1">Total Users</p>
                                        <h3 class="mb-0 fw-bold">{{ $users }}</h3>
                                    </div>
                                    <div class="card-icon display-6">
                                        <i class="bx bx-user" style="color: navy"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-md-6 col-lg-4">
                    <a href="{{ route('admin.daks.all') }}" class="card-link">
                        <div class="card card-daks shadow-lg text-white border-0">
                            <div class="card-body">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div>
                                        <p class="fw-semibold fs-6 mb-1">Total Daks</p>
                                        <h3 class="mb-0 fw-bold">{{ $adminDaks }}</h3>
                                    </div>
                                    <div class="card-icon display-6">
                                        <i class="bx bx-folder-open" style="color: navy"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-md-6 col-lg-4">
                    <a href="{{ route('admin.daks', ['priority' => 'all']) }}" class="card-link">
                        <div class="card card-urgent shadow-lg border-0 bg-danger text-white">

                            <div class="card-body">

                                <div class="d-flex align-items-center justify-content-between">

                                    <div>
                                        <p class="fw-semibold fs-6 mb-1">Urgent Priority</p>
                                        <h3 class="mb-0 fw-bold">{{ $urgentPriority }}</h3>
                                    </div>
                                    <div class="card-icon display-6">
                                        <i class="bx bx-error-circle" style="color: navy"></i>
                                    </div>

                                </div>

                            </div>

                        </div>
                    </a>
                </div>

                {{-- Total Pending --}}
                <div class="col-md-6 col-lg-4">
                    <a href="{{ route('admin.daks', ['status' => 'Pending']) }}" class="card-link">
                        <div class="card card-pendings shadow-lg text-white border-0">
                            <div class="card-body">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div>
                                        <p class="fw-semibold fs-6 mb-1">Pending Daks</p>
                                        <h3 class="mb-0 fw-bold">{{ $pendingDaks }}</h3>
                                    </div>
                                    <div class="card-icon display-6">
                                        <i class="bx bx-time-five" style="color: navy"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

                {{-- Total Complete --}}
                <div class="col-md-6 col-lg-4">
                    <a href="{{ route('admin.daks.completed') }}" class="card-link">
                        <div class="card card-complete shadow-lg text-white border-0">
                            <div class="card-body">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div>
                                        <p class="fw-semibold fs-6 mb-1">Complete Daks</p>
                                        <h3 class="mb-0 fw-bold">{{ $completeDaks }}</h3>
                                    </div>
                                    <div class="card-icon display-6">
                                        <i class="bx bx-check-circle" style="color: navy"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

                {{-- Progress --}}
                <div class="col-md-6 col-lg-4">
                    <a href="{{ route('admin.daks', ['status' => 'In Progress']) }}" class="card-link">
                        <div class="card card-progress shadow-lg text-white border-0">
                            <div class="card-body">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div>
                                        <p class="fw-semibold fs-6 mb-1">In Progress</p>
                                        <h3 class="mb-0 fw-bold">{{ $processingDaks }}</h3>
                                    </div>
                                    <div class="card-icon display-6">
                                        <i class="bx bx-loader-circle" style="color: navy"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

                {{-- ✅ Overdue Daks --}}
                <div class="col-md-6 col-lg-4">
                    <a href="{{ route('admin.daks.overdue') }}" class="card-link">
                        <div class="card card-overdue shadow-lg border-0 text-white"
                            style="background: linear-gradient(135deg, #8B0000, #DC143C);">
                            <div class="card-body">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div>
                                        <p class="fw-semibold fs-6 mb-1">
                                            <i class="bx bx-time me-1"></i> Overdue Daks
                                        </p>
                                        <h3 class="mb-0 fw-bold">{{ $overdueDaks }}</h3>
                                        {{-- <small class="d-block mt-1" style="opacity: 0.9;">अति विलंबित</small> --}}
                                    </div>
                                    <div class="card-icon display-6">
                                        <i class="bx bx-error-alt" style="color: navy"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            </div> <!-- end row -->

            <div class="row mt-4">
                <div class="col-12 col-lg-6">
                    <div class="card shadow-lg border-0">
                        <div class="card-header bg-white">
                            <h5 class="mb-0 fw-bold text-primary">Dak Status Overview</h5>
                        </div>
                        <div class="card-body">
                            <canvas id="dakChart" width="200" height="200"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ✅ Quick Filter Widget --}}
            <div class="card mt-4 shadow-sm border-primary" id="quick-filter">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold text-primary">
                        <i class="bx bx-filter-alt"></i> Quick Filter / त्वरित खोज
                    </h5>
                    <a href="{{ route('admin.daks') }}" class="btn btn-sm btn-outline-primary">
                        View Full List <i class="bx bx-link-external"></i>
                    </a>
                </div>
                <div class="card-body">
                    <form method="GET" action="{{ route('admin.dashboard') }}#quick-filter">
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
                                    @foreach ($allUsers as $u)
                                        <option value="{{ $u->id }}" {{ request('user') == $u->id ? 'selected' : '' }}>
                                            {{ $u->name }}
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
                            {{-- ✅ Status dropdown updated - In Progress removed, Overdue added --}}
                            <div class="col-md-2">
                                <select name="status" class="form-select">
                                    <option value="">All Status</option>
                                    <option value="Pending" {{ request('status') == 'Pending' ? 'selected' : '' }}>Pending
                                    </option>
                                    <option value="Completed" {{ request('status') == 'Completed' ? 'selected' : '' }}>
                                        Completed
                                    </option>
                                    <option value="Overdue" {{ request('status') == 'Overdue' ? 'selected' : '' }}>Overdue
                                    </option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <input type="text" name="subject" class="form-control" placeholder="Search Subject"
                                    value="{{ request('subject') }}">
                            </div>
                            <div class="col-md-12 d-flex gap-2 mt-2 flex-wrap">
                                <button type="submit" class="btn btn-primary"><i class="bx bx-search"></i> Search</button>
                                <a href="{{ route('admin.dashboard') }}#quick-filter" class="btn btn-secondary"><i
                                        class="bx bx-reset"></i>
                                    Reset</a>

                                <a href="{{ route('admin.daks.export.excel', array_merge(request()->query(), ['view_type' => 'all'])) }}"
                                    class="btn btn-success">
                                    <i class="bx bxs-file-export"></i> Export Excel
                                </a>
                                <a href="{{ route('admin.daks.export.pdf', array_merge(request()->query(), ['view_type' => 'all'])) }}"
                                    class="btn btn-danger">
                                    <i class="bx bxs-file-pdf"></i> Download PDF
                                </a>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="card-body border-top">
                    <h6 class="text-muted mb-3 d-flex justify-content-between align-items-center">
                        <span>
                            <i class="bx bx-list-ul"></i>
                            {{ $hasFilters ? 'Filter Results' : 'All Daks / सभी डाक' }}
                            <span
                                class="badge {{ $hasFilters ? 'bg-primary' : 'bg-dark' }}">{{ $filteredDaks->count() }}</span>
                        </span>
                        <small class="text-muted"><i class="bx bx-info-circle"></i> Click any row to edit</small>
                    </h6>
                    <div class="table-responsive" style="max-height: 500px; overflow-y: auto;">
                        <table class="table table-bordered table-striped table-hover align-middle">
                            <thead class="table-light" style="position: sticky; top: 0; z-index: 1;">
                                <tr>
                                    <th>क्रम<br>Sr.No</th>
                                    <th>पत्रांक<br>Letter No.</th>
                                    <th>संदर्भ<br>Subject</th>
                                    <th>उपयोगकर्ता<br>Current User</th>
                                    <th>स्थिति<br>Status</th>
                                    <th>प्राथमिकता<br>Priority</th>
                                    <th>एडमिन टिप्पणी<br>Admin Remark</th>
                                    <th class="text-center">इतिहास<br>History</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($filteredDaks as $index => $dak)
                                    {{-- ✅ Clickable row with zoom hover, redirects to edit --}}
                                    <tr class="clickable-row"
                                        onclick="window.location='{{ route('admin.daks.edit', $dak->id) }}'">
                                        <td>{{ $index + 1 }}</td>
                                        <td><strong>{{ $dak->letter_number }}</strong></td>
                                        <td>{{ Str::limit($dak->subject, 50) }}</td>
                                        <td>{{ $dak->user->name ?? '-' }}</td>
                                        <td>
                                            @php
    $badge = match ($dak->status) {
        'Pending' => 'bg-danger',
        'In Progress' => 'bg-warning text-dark',
        'Completed' => 'bg-success',
        default => 'bg-secondary',
    };
                                            @endphp
                                            <span class="badge {{ $badge }}">{{ $dak->status }}</span>
                                            {{-- @if ($dak->priority_days !== null && $dak->priority_days <= 0 && $dak->status
                                                != 'Completed')
                                                <br><span class="badge bg-dark mt-1">Overdue</span>
                                                @endif --}}
                                        </td>
                                        <td>
                                            @if ($dak->status === 'Completed')
                                                <span class="text-muted">-</span>
                                            @elseif ($dak->priority_days !== null && $dak->priority_days <= 0)
                                                <span class="badge bg-danger">Overdue ({{ abs($dak->priority_days) }}d)</span>
                                            @elseif ($dak->priority_days !== null && $dak->priority_days <= 2)
                                                <span class="badge bg-danger">{{ $dak->priority_days }} days</span>
                                            @elseif ($dak->priority_days !== null && $dak->priority_days <= 5)
                                                <span class="badge bg-warning text-dark">{{ $dak->priority_days }} days</span>
                                            @elseif ($dak->priority_days !== null)
                                                <span class="badge bg-success">{{ $dak->priority_days }} days</span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            @php
    // Histories me se sirf admin (role_id = 1) ke daale hue remarks
    $adminRemarks = $dak->histories
        ->filter(fn($h) => optional($h->sender)->role_id == 1 && !empty($h->remark))
        ->sortByDesc('created_at');
    $latestAdminRemark = $adminRemarks->first();
                                            @endphp

                                            @if ($latestAdminRemark)
                                                <span class="text-dark" title="{{ $latestAdminRemark->remark }}">
                                                    {{ Str::limit($latestAdminRemark->remark, 40) }}
                                                </span>
                                                <br>
                                                <small class="text-muted">
                                                    <i class="bx bx-user-circle"></i> {{ $latestAdminRemark->sender->name }}
                                                    • {{ $latestAdminRemark->created_at->format('d-m-Y') }}
                                                </small>
                                            @else
                                                <span class="text-muted fst-italic">No admin remark</span>
                                            @endif
                                        </td>
                                        {{-- ✅ History button - onclick.stop se row click prevent --}}
                                        <td class="text-center" onclick="event.stopPropagation();">
                                            <button class="btn btn-sm btn-secondary" data-bs-toggle="modal"
                                                data-bs-target="#historyModal{{ $dak->id }}">
                                                <i class="bx bx-history"></i> History
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center text-muted py-4">
                                            <i class="bx bx-folder-open display-6 d-block mb-2"></i>
                                            No daks found.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    @if ($filteredDaks->count() > 0)
                        <div class="mt-2 text-end">
                            <small class="text-muted">Showing all {{ $filteredDaks->count() }} results</small>
                        </div>
                    @endif
                </div>
            </div>

            {{-- ✅ History Modals --}}
            @include('admin.daks._history_modals', ['daks' => $filteredDaks])

        </div>
    </div>
@endsection
@section('script')
        <script>
            const ctx = document.getElementById('dakChart').getContext('2d');

            new Chart(ctx, {
                type: 'pie',
                data: {
                    labels: {!! json_encode(array_keys($chartData)) !!},
                    datasets: [{
                        label: 'Total Daks',
                        data: {!! json_encode(array_values($chartData)) !!},
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: true
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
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