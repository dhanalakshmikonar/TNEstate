@extends('admin.layout')
@section('admin')
<p class="eyebrow">Tilak Nagar · Administration</p><h1 class="page-heading">{{ ucfirst($what) }}.</h1><p class="lede">Review recent {{ $what }} activity.</p>
<div class="card table-wrap" style="margin-top:24px"><table>
    @if(count($rows))<thead><tr>@foreach((array) $rows[0] as $key => $value)<th>{{ ucfirst(str_replace('_', ' ', $key)) }}</th>@endforeach<th>Action</th></tr></thead>@endif
    <tbody>
    @forelse($rows as $row)
        <tr>@foreach((array) $row as $key => $value)<td>@if($key === 'visitor_id' && $value)<a href="{{ route('analytics.show', $value) }}">Visitor {{ 10000 + $value }}</a>@else{{ $value }}@endif</td>@endforeach
        <td>@if($what === 'visits')<form class="inline-form" method="post" action="{{ route('admin.visit.status', $row->id) }}">@csrf<label class="sr-only" for="status-{{ $row->id }}">Visit status</label><select id="status-{{ $row->id }}" name="status">@foreach(['pending','confirmed','completed','cancelled'] as $status)<option value="{{ $status }}" @selected($row->status === $status)>{{ ucfirst($status) }}</option>@endforeach</select><button type="submit">Save</button></form>@endif</td></tr>
    @empty<tr><td class="empty-state">Nothing here yet.</td></tr>@endforelse
    </tbody>
</table></div>
@endsection
