@extends('admin.layout')
@section('admin')
<p class="eyebrow">Privacy · Consent records</p>
<h1 class="page-heading">Cookie consents.</h1>
<p class="lede">Review cookie choices saved when visitors accept, reject or update their preferences. Each change creates a record.</p>
<form class="card filter-panel" method="get" action="{{ route('admin.consents') }}">
    <label class="field">Filter records
        <select name="choice">
            @foreach(['all'=>'All choices','analytics'=>'Analytics accepted','optional'=>'Any optional accepted','none'=>'Optional rejected'] as $value => $label)
                <option value="{{ $value }}" @selected($choice === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </label>
    <button type="submit">Apply filter</button>
</form>
<p class="results-count">{{ number_format($rows->total()) }} records</p>
<div class="card table-wrap">
    <table>
        <thead><tr><th>Saved at</th><th>Visitor / account</th><th>Essential</th><th>Analytics</th><th>Preferences</th><th>Marketing</th><th>Policy</th></tr></thead>
        <tbody>
            @forelse($rows as $row)
                <tr>
                    <td>{{ \Illuminate\Support\Carbon::parse($row->consent_date)->format('d M Y, H:i') }}</td>
                    <td>{{ $row->user_email ?? 'Anonymous' }}<br><span class="results-count" title="{{ $row->consent_uuid }}">ID {{ substr($row->consent_uuid, 0, 8) }}</span></td>
                    @foreach(['essential','analytics','preference','marketing'] as $category)
                        <td><span class="tag">{{ $row->{$category.'_consent'} ? 'Allowed' : 'Rejected' }}</span></td>
                    @endforeach
                    <td>{{ $row->policy_version }}</td>
                </tr>
            @empty
                <tr><td colspan="7" class="empty-state">No matching consent records yet. Choices appear here after a visitor saves cookie preferences.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="pagination">{{ $rows->links() }}</div>
<p class="results-count">Anonymous records use a consent identifier. This log does not collect IP addresses.</p>
@endsection
