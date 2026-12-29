@props([
    'columns' => [],
    'items' => [],
    'rowComponent' => '',
    'emptyMessage' => 'No records found.',
    'pagination' => true,
])

<div class="table-responsive">
    <table class="table table-striped table-bordered">
        <thead>
        <tr class="text-center">
            @foreach($columns as $column)
                <th>{{ $column }}</th>
            @endforeach
        </tr>
        </thead>

        <tbody>
        @forelse($items as $item)
            <x-dynamic-component :component="$rowComponent" :item="$item" />
        @empty
            <tr>
                <td colspan="{{ count($columns) }}" class="text-center">
                    {{ $emptyMessage }}
                    {{ $emptySlot ?? '' }}
                </td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>

@if($pagination && method_exists($items, 'links'))
    <div class="mt-5 d-flex justify-content-center">
        {{ $items->links() }}
    </div>
@endif
