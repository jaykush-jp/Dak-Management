@foreach ($daks as $dak)
    <div class="modal fade" id="historyModal{{ $dak->id }}" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Dak History - {{ $dak->letter_number }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>From</th>
                                <th>To</th>
                                <th>Remark</th>
                                <th>Received Date</th>
                                <th>Assign Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($dak->histories as $history)
                                <tr>
                                    <td>{{ $history->sender->name ?? 'Admin' }}</td>
                                    <td>{{ $history->assignedUser->name ?? '-' }}</td>
                                    <td>{{ $history->remark }}</td>
                                    <td>{{ $history->pickup_date }}</td>
                                    <td>{{ $history->created_at->format('d-m-Y h:i A') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center">No History Found</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endforeach