<tr class="text-center">
    <td>
        <a href="{{ route('admin.products.show', $item->id) }}">
            {{ $item->id }}
        </a>
    </td>
    <td>{{ $item->name }}</td>
    <td>${{ number_format($item->price, 2) }}</td>
    <td>{{ $item->stock }}</td>
    <td>
        <span class="badge badge-{{ config('products.statusColors')[$item->is_active] ?? 'secondary' }}">
            {{ $item->is_active ? 'Active' : 'Inactive' }}
        </span>
    </td>
    <td>
        <a href="{{ route('admin.products.show', $item->id) }}" class="btn btn-sm btn-info">View</a>
    </td>
</tr>
