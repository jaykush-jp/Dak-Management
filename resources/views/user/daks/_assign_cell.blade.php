@php
    $isAssigner = auth()->id() == $dak->assigned_by;
    $isAdmin = auth()->user()->role_id == 1;
    $assignedUserId = $dak->user_id;
    $hasAssignedSomeone = $assignedUserId && $assignedUserId != $dak->assigned_by;
@endphp

@if ($assignedUserId && auth()->id() == $assignedUserId)
    <form action="{{ route('user.daks.updateUser', $dak->id) }}" method="POST">
        @csrf
        @method('PATCH')
        <select name="user_id" class="form-select form-select-sm">
            <option value="">Select User</option>
            @foreach ($users as $user)
                <option value="{{ $user->id }}" {{ $assignedUserId == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
            @endforeach
        </select>
        <input type="text" name="remark" class="form-control form-control-sm mt-1" placeholder="Remark">
        <input type="date" name="pickup_date" class="form-control form-control-sm mt-1">
        <button type="submit" class="btn btn-sm btn-primary mt-1">Assign</button>
    </form>
@endif

@if ($hasAssignedSomeone && ($isAssigner || $isAdmin))
    <form action="{{ route('user.daks.pullback', $dak->id) }}" method="POST" class="mt-1">
        @csrf
        @method('PATCH')
        <button type="submit" class="btn btn-warning btn-sm w-100">Pull Back</button>
    </form>
@endif