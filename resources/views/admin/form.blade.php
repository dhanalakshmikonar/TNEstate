@extends('admin.layout')
@section('admin')
<p class="eyebrow">Tilak Nagar · Property management</p><h1 class="page-heading">{{ $p->exists ? 'Edit property.' : 'Add a property.' }}</h1><p class="lede">Use clear, accurate details and genuine photos of the listed space.</p>
@if($errors->any())<ul class="error-list">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>@endif
<form class="card form-stack admin-form" method="post" enctype="multipart/form-data" action="{{ $p->exists ? route('admin.update', $p) : route('admin.store') }}">
    @csrf @if($p->exists)@method('PUT')@endif
    <div class="category-grid">
        <label>Category<select name="category" id="cat" required>@foreach(['residential','commercial'] as $category)<option value="{{ $category }}" @selected(old('category', $p->category) === $category)>{{ ucfirst($category) }}</option>@endforeach</select></label>
        <label>Project area<input value="Tilak Nagar" readonly aria-readonly="true"></label>
        <label>For<select name="transaction_type" required>@foreach(['sale'=>'For sale','rent'=>'For rent'] as $key => $label)<option value="{{ $key }}" @selected(old('transaction_type', $p->transaction_type) === $key)>{{ $label }}</option>@endforeach</select></label>
        <label>Property type<select name="property_type" id="property-type" required>@foreach(config('properties') as $category => $settings)@foreach($settings['types'] as $type)<option data-category="{{ $category }}" value="{{ $type }}" @selected(old('property_type', $p->property_type) === $type)>{{ $type }}</option>@endforeach @endforeach</select></label>
    </div>
    <div class="category-grid">
        @foreach(['title'=>'Property title','building_name'=>'Building name','price'=>'Sale price (₹)','monthly_rent'=>'Monthly rent (₹)','security_deposit'=>'Security deposit (₹)','carpet_area'=>'Carpet area (sq ft)','built_up_area'=>'Built-up area (sq ft)','floor_number'=>'Floor number (ground = 0)'] as $key => $label)
            <label>{{ $label }}<input name="{{ $key }}" value="{{ old($key, $p->$key) }}" @if(in_array($key, ['title', 'carpet_area'], true)) required @endif @if(in_array($key, ['price','monthly_rent','security_deposit','carpet_area','built_up_area','floor_number'], true)) type="number" min="0" step="any" @else type="text" @endif></label>
        @endforeach
        <label data-category-field="commercial">Monthly maintenance (₹)<input type="number" name="maintenance" min="0" step="any" value="{{ old('maintenance', $p->maintenance) }}"></label>
        <label data-category-field="residential">Furnishing<select name="furnishing_status"><option value="">Select furnishing</option>@foreach(['unfurnished','semi-furnished','furnished'] as $furnishing)<option value="{{ $furnishing }}" @selected(old('furnishing_status', $p->furnishing_status) === $furnishing)>{{ ucfirst($furnishing) }}</option>@endforeach</select></label>
    </div>
    <fieldset class="property-fields"><legend>Property features</legend><div class="category-grid">
        @foreach(config('properties') as $category => $settings)@foreach($settings['fields'] as $key => [$label, $type])
            <label data-category-field="{{ $category }}">{{ $label }}
                @if($type === 'bool')<span class="check-field"><input type="checkbox" name="attributes[{{ $key }}]" value="1" @checked(old("attributes.$key", $p->attributes[$key] ?? false))> Yes</span>
                @else<input name="attributes[{{ $key }}]" value="{{ old("attributes.$key", $p->attributes[$key] ?? '') }}">@endif
            </label>
        @endforeach @endforeach
    </div></fieldset>
    <label class="check-field"><input type="checkbox" name="parking" value="1" @checked(old('parking', $p->parking))> Parking available</label>
    <label class="check-field"><input type="checkbox" name="is_sample" value="1" @checked(old('is_sample', $p->is_sample))> Sample listing for demonstration</label>
    <label>Availability<select name="availability_status" required>@foreach(['available','booked','sold','rented'] as $status)<option value="{{ $status }}" @selected(old('availability_status', $p->availability_status ?? 'available') === $status)>{{ ucfirst($status) }}</option>@endforeach</select></label>
    <label>Amenities<textarea name="amenities" placeholder="Separate amenities with commas">{{ old('amenities', $p->amenities) }}</textarea></label>
    <label>Nearby landmarks<textarea name="landmarks" placeholder="Nearby transit, parks or local conveniences">{{ old('landmarks', $p->landmarks) }}</textarea></label>
    <label>Description<textarea name="description" placeholder="Describe the space accurately">{{ old('description', $p->description) }}</textarea></label>
    @if($p->images)<div><p class="eyebrow">Current photos</p><div class="gallery">@foreach($p->images as $image)<img src="{{ asset('storage/'.$image) }}" alt="Current photo for {{ $p->title }}" loading="lazy">@endforeach</div></div>@endif
    <label>Photos<input type="file" name="images[]" multiple accept="image/jpeg,image/png,image/webp"><span class="results-count">JPG, PNG or WebP, up to 4 MB per image.</span></label>
    <div><button type="submit">{{ $p->exists ? 'Save changes' : 'Create listing' }}</button></div>
</form>
<script>
(() => {
    const category = document.getElementById('cat');
    const type = document.getElementById('property-type');
    const syncCategory = () => {
        document.querySelectorAll('[data-category-field]').forEach((field) => {
            const enabled = field.dataset.categoryField === category.value;
            field.hidden = !enabled;
            field.querySelectorAll('input, select, textarea').forEach((input) => input.disabled = !enabled);
        });
        const matchingType = [...type.options].filter((option) => option.dataset.category === category.value);
        matchingType.forEach((option) => option.hidden = false);
        [...type.options].filter((option) => option.dataset.category !== category.value).forEach((option) => option.hidden = true);
        if (type.selectedOptions[0]?.dataset.category !== category.value) type.value = matchingType[0]?.value ?? '';
    };
    category.addEventListener('change', syncCategory);
    syncCategory();
})();
</script>
@endsection
