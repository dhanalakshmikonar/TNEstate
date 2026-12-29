<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Support\Analytics;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class SiteController
{
    public function contact(): View
    {
        return view('contact');
    }

    public function sendContact(Request $request): RedirectResponse
    {
        $details = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['nullable', 'string', 'max:20'],
            'message' => ['required', 'string', 'max:1000'],
        ]);

        DB::table('enquiries')->insert($details + [
            'user_id' => auth()->id(),
            'property_id' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Analytics::record('enquiry_submitted');
        Analytics::notify('new_enquiry', user: auth()->id());

        return redirect()->route('contact')->with('ok', 'Your enquiry was sent. We will be in touch soon.');
    }

    public function home(): View
    {
        $featured = Property::query()
            ->where('availability_status', 'available')
            ->latest()
            ->limit(3)
            ->get();

        return view('home', ['featured' => $featured]);
    }

    public function index(Request $request, string $cat, string $tx): View
    {
        $transactionType = $tx === 'buy' ? 'sale' : 'rent';
        $priceColumn = $transactionType === 'sale' ? 'price' : 'monthly_rent';

        $properties = Property::query()
            ->where('category', $cat)
            ->where('transaction_type', $transactionType)
            ->when($request->filled('type'), fn ($query) => $query->where('property_type', $request->string('type')->toString()))
            ->when($request->filled('min'), fn ($query) => $query->where($priceColumn, '>=', $request->input('min')))
            ->when($request->filled('max'), fn ($query) => $query->where($priceColumn, '<=', $request->input('max')))
            ->when($request->filled('carpet'), fn ($query) => $query->where('carpet_area', '>=', $request->input('carpet')))
            ->when($request->filled('availability'), fn ($query) => $query->where('availability_status', $request->input('availability')))
            ->when($request->boolean('parking'), fn ($query) => $query->where('parking', true))
            ->when($request->filled('furnishing'), fn ($query) => $query->where('furnishing_status', $request->input('furnishing')))
            ->when($request->input('floor') === 'ground', fn ($query) => $query->where('floor_number', 0))
            ->when($request->input('floor') === 'upper', fn ($query) => $query->where('floor_number', '>', 0))
            ->when($request->boolean('road'), fn ($query) => $query->where('attributes->road_facing', true))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('listing', [
            'props' => $properties,
            'cat' => $cat,
            'tx' => $transactionType,
        ]);
    }

    public function show(Property $property): View
    {
        $isFavourite = auth()->check()
            && DB::table('favourites')
                ->where('user_id', auth()->id())
                ->where('property_id', $property->id)
                ->exists();

        return view('show', ['p' => $property, 'fav' => $isFavourite]);
    }

    public function compare(Request $request): View
    {
        $ids = array_slice((array) $request->input('ids', []), 0, 4);
        $properties = Property::query()->whereIn('id', $ids)->get();

        return view('compare', ['ps' => $properties]);
    }

    public function favourite(Property $property): RedirectResponse
    {
        $keys = ['user_id' => auth()->id(), 'property_id' => $property->id];
        $favourite = DB::table('favourites')->where($keys)->first();

        if ($favourite) {
            DB::table('favourites')->where($keys)->delete();
            Analytics::record('favourite_removed', $property->id);
        } else {
            DB::table('favourites')->insert($keys + [
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            Analytics::record('favourite_added', $property->id);
        }

        return back();
    }

    public function visit(Request $request, Property $property): RedirectResponse
    {
        $details = $request->validate([
            'preferred_date' => ['required', 'date', 'after_or_equal:today'],
            'note' => ['nullable', 'string', 'max:500'],
        ]);

        DB::table('visit_requests')->insert($details + [
            'user_id' => auth()->id(),
            'property_id' => $property->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        Analytics::record('visit_booking_submitted', $property->id);
        Analytics::notify('new_visit_request', $property->id, auth()->id());

        return redirect()->route('account')->with('ok', 'Visit request sent.');
    }

    public function enquiry(Request $request, Property $property): RedirectResponse
    {
        $details = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['nullable', 'string', 'max:20'],
            'message' => ['required', 'string', 'max:1000'],
        ]);

        DB::table('enquiries')->insert($details + [
            'user_id' => auth()->id(),
            'property_id' => $property->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        Analytics::record('enquiry_submitted', $property->id);
        Analytics::notify('new_enquiry', $property->id, auth()->id());

        return back()->with('ok', 'Enquiry sent. We will contact you soon.');
    }

    public function account(): View
    {
        $userId = auth()->id();
        $withProperty = fn (string $table) => DB::table($table.' as x')
            ->join('properties as p', 'p.id', '=', 'x.property_id')
            ->where('x.user_id', $userId);

        return view('account', [
            'visits' => $withProperty('visit_requests')
                ->select('p.id as pid', 'p.title', 'x.preferred_date', 'x.status')
                ->latest('x.created_at')
                ->get(),
            'favs' => $withProperty('favourites')
                ->select('p.id as pid', 'p.title')
                ->get(),
            'enqs' => $withProperty('enquiries')
                ->select('p.id as pid', 'p.title', 'x.created_at')
                ->get(),
        ]);
    }
}
