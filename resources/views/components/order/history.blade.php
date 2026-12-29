@props(['histories'])

<div class="card">
    <div class="card-header bg-warning text-dark">
        <i class="fas fa-history mr-2"></i> Order Status History
    </div>
    <div class="card-body">
        <table class="table table-striped">
            <thead>
            <tr>
                <th class="w-75">Status</th>
                <th class="text-center">Updated At</th>
            </tr>
            </thead>
            <tbody>
            @foreach($histories as $history)
                <tr>
                    <td class="d-flex align-items-center">
                        <i class="{{ $history->status?->icon() ?? 'fas fa-question-circle' }} mr-2"></i>
                        <span class="flex-grow-1">{{ $history->status?->label() ?? 'Unknown' }}</span>
                    </td>
                    <td class="text-center"><x-date :date="$history->created_at" :break="false"/></td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
