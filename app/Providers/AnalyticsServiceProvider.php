<?php
namespace App\Providers;
use App\Http\Controllers\{TrackingController as T,VisitorAnalyticsController as A};
use App\Support\Analytics;
use Illuminate\Auth\Events\{Login,Registered};
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Support\Facades\{DB,Event,Gate,Route};
use Illuminate\Support\ServiceProvider;

class AnalyticsServiceProvider extends ServiceProvider {
 public function boot(): void {
  Gate::define('view-analytics',fn($u)=>(bool)$u->is_admin);
  Route::middleware(['web','throttle:120,1'])->group(function(){
   Route::post('/consent',[T::class,'consent'])->name('consent.store'); Route::post('/track',[T::class,'event'])->name('tracking.store');});
  Route::middleware(['web','auth','can:view-analytics'])->prefix('admin/analytics')->name('analytics.')->group(function(){
   Route::get('/',[A::class,'index'])->name('index'); Route::get('/visitors/{id}',[A::class,'show'])->name('show');
   Route::delete('/visitors/{id}',[A::class,'destroy'])->name('destroy'); Route::post('/notifications/{id}',[A::class,'read'])->name('read');});
  Event::listen(Registered::class,function($e){Analytics::notify('new_registration',user:$e->user->id);Analytics::record('registration_completed');});
  Event::listen(Login::class,function($e){
   if($e->user->is_admin)return; Analytics::record('login_completed');
   $c=json_decode(request()->cookie('consent','{}'),true);
   $v=empty($c['analytics'])?null:DB::table('visitor_profiles')->where('visitor_uuid',request()->cookie('vid'))->value('id');
   // Shared devices: never merge a browser that another account has used.
   if(!$v||DB::table('visitor_sessions')->where('visitor_id',$v)->whereNotNull('user_id')->where('user_id','!=',$e->user->id)->exists())return;
   foreach(['visitor_sessions','activity_logs'] as $t)DB::table($t)->where('visitor_id',$v)->whereNull('user_id')->update(['user_id'=>$e->user->id]);
  });
  $this->callAfterResolving(Schedule::class,fn(Schedule $s)=>$s->call(function(){
   $old=now()->subDays(config('analytics.retention_days'));
   DB::table('activity_logs')->where('created_at','<',$old)->delete();
   DB::table('visitor_sessions')->where('ended_at','<',$old)->delete();
   DB::table('visitor_profiles')->where('last_seen_at','<',$old)->delete();
   DB::table('admin_notifications')->where('created_at','<',$old)->delete();
  })->daily());
 }
}
