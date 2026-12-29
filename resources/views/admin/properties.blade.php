@extends('admin.layout')
@section('admin')
<div class="results-head"><div><p class="eyebrow">Tilak Nagar · {{ ucfirst($category) }}</p><h1 class="page-heading">Properties.</h1></div><a class="button" href="{{ route('admin.create', ['category' => $category]) }}">Add property</a></div>
<div class="card table-wrap" style="margin-top:22px"><table>
    <thead><tr><th>Property</th><th>Type</th><th>Transaction</th><th>Price</th><th>Status</th><th>Actions</th></tr></thead>
    <tbody>
    @forelse($rows as $property)
        <tr><td><strong>{{ $property->title }}</strong><br><span class="results-count">Tilak Nagar · {{ number_format($property->carpet_area) }} sq ft</span></td><td>{{ $property->property_type }}</td><td>{{ ucfirst($property->transaction_type) }}</td><td>{{ $property->priceLabel() }}</td><td><span class="tag">{{ $property->availability_status }}</span></td>
            <td><a class="text-link" href="{{ route('admin.property.show', $property) }}">View</a> · <a class="text-link" href="{{ route('admin.edit', $property) }}">Edit</a><form method="post" action="{{ route('admin.destroy', $property) }}" style="display:inline" onsubmit="return confirm('Delete this property?')">@csrf @method('DELETE')<button class="secondary" type="submit">Delete</button></form></td></tr>
    @empty<tr><td colspan="6" class="empty-state">No {{ $category }} listings yet. Add the first Tilak Nagar property.</td></tr>@endforelse
    </tbody>
</table></div>
<div class="pagination">{{ $rows->links() }}</div>
@endsection
