<td>
    @if ($dak->priority_days !== null && $dak->priority_days <= 0)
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