@props([
    'action' => '',
    'statusOptions' => [],
    'defaultStatus' => request('status'),
    'emailPlaceholder' => 'Search by email'
])

<form method="GET" action="{{ $action }}" class="row mb-3">
    <div class="form-group col-md-3">
        <label for="status">Status</label>
        <select class="form-control" id="status" name="status">
            <option value="">All</option>
            @foreach($statusOptions as $status)
                <option value="{{ $status->value }}" {{ $defaultStatus == $status->value ? 'selected' : '' }}>
                    {{ ucfirst($status->value) }}
                </option>
            @endforeach
        </select>
    </div>

    <x-form-input name="email" label="Email" placeholder="{{ $emailPlaceholder }}" />

    <div class="form-group col-md-3 d-flex align-items-end">
        <button type="submit" class="btn btn-primary mr-2">Filter</button>
        <a href="{{ $action }}" class="btn btn-secondary">Reset</a>
    </div>
</form>
