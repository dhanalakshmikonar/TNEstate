<?php
use App\Http\Controllers\{SiteController as S,Admin\AdminController as A};
use Illuminate\Support\Facades\Route;
Route::get('/',[S::class,'home'])->name('home');
Route::view('/about', 'about')->name('about');
Route::get('/contact',[S::class,'contact'])->name('contact');
Route::post('/contact',[S::class,'sendContact'])->middleware('throttle:10,1')->name('contact.send');
Route::get('/{cat}/{tx}',[S::class,'index'])->whereIn('cat',['residential','commercial'])->whereIn('tx',['buy','rent'])->name('listing');
Route::get('/property/{property}',[S::class,'show'])->name('property');
Route::get('/compare',[S::class,'compare'])->name('compare');
Route::post('/enquiries/{property}',[S::class,'enquiry'])->middleware('throttle:10,1')->name('enquiry');
Route::middleware('auth')->group(function(){
 Route::get('/account',[S::class,'account'])->name('account');
 Route::post('/favourites/{property}',[S::class,'favourite'])->name('favourite');
 Route::post('/visits/{property}',[S::class,'visit'])->name('visit');
});
Route::middleware(['auth','can:view-analytics'])->prefix('admin')->name('admin.')->group(function(){
 Route::get('/',[A::class,'dashboard'])->name('dashboard');
 Route::get('/properties/{category}',[A::class,'properties'])->whereIn('category',['residential','commercial'])->name('properties');
 Route::get('/property/create',[A::class,'form'])->name('create'); Route::post('/property',[A::class,'save'])->name('store');
 Route::get('/property/{property}',[A::class,'show'])->name('property.show');
 Route::get('/property/{property}/edit',[A::class,'form'])->name('edit'); Route::put('/property/{property}',[A::class,'save'])->name('update');
 Route::delete('/property/{property}',[A::class,'destroy'])->name('destroy');
 Route::post('/visits/{id}/status',[A::class,'visitStatus'])->name('visit.status');
 Route::get('/cookie-consents',[A::class,'consents'])->name('consents');
 Route::get('/property-transfer', [\App\Http\Controllers\Admin\PropertyTransferController::class, 'form'])->name('transfer.form');
 Route::post('/property-transfer', [\App\Http\Controllers\Admin\PropertyTransferController::class, 'store'])->middleware('throttle:10,1')->name('transfer.store');
 Route::get('/{what}',[A::class,'table'])->whereIn('what',['clients','visits','enquiries','notifications'])->name('table');
});
