<?php
namespace App\Http\Controllers;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VisitorAnalyticsController {
 private const LEVEL="CASE WHEN SUM(a.event_name='visit_booking_submitted')>0 THEN 'Converted'
  WHEN SUM(a.event_name IN ('schedule_visit_clicked','enquiry_submitted'))>0 THEN 'High Intent'
  WHEN COUNT(DISTINCT CASE WHEN a.event_name='property_viewed' THEN a.property_id END)>=2 THEN 'Interested' ELSE 'Browsing' END";
 private function range(Request $r): array {
  $r->validate(['from'=>'nullable|date','to'=>'nullable|date']); $tz=config('analytics.timezone'); $n=now($tz);
  [$a,$b]=match($r->query('range','7')){'today'=>[$n,$n],'yesterday'=>[$n->copy()->subDay(),$n->copy()->subDay()],
   '30'=>[$n->copy()->subDays(29),$n],'custom'=>[Carbon::parse($r->from??'today',$tz),Carbon::parse($r->to??'today',$tz)],
   default=>[$n->copy()->subDays(6),$n]};
  return [$a->copy()->startOfDay()->utc(),$b->copy()->endOfDay()->utc()];
 }
 public function index(Request $r){
  $d=$this->range($r);
  $logs=fn()=>DB::table('activity_logs as a')->whereBetween('a.created_at',$d);
  $ses=fn()=>DB::table('visitor_sessions')->whereBetween('started_at',$d);
  $views=fn()=>$logs()->where('event_name','property_viewed');
  $unique=$ses()->distinct()->count('visitor_id');
  $registered=$ses()->whereNotNull('user_id')->distinct()->count('visitor_id');
  $stats=['Visits'=>$ses()->count(),'Unique visitors'=>$unique,
   'Returning visitors'=>$ses()->join('visitor_profiles as v','v.id','=','visitor_id')->where('total_sessions','>',1)->distinct()->count('visitor_id'),
   'Registered'=>$registered,'Anonymous'=>$unique-$registered,'Property views'=>$views()->count(),
   'Residential views'=>$views()->where('property_category','residential')->count(),
   'Commercial views'=>$views()->where('property_category','commercial')->count(),
   'Buy views'=>$views()->join('properties as p','p.id','=','a.property_id')->where('p.transaction_type','sale')->count(),
   'Rent views'=>$views()->join('properties as p','p.id','=','a.property_id')->where('p.transaction_type','rent')->count(),
   'Visit requests'=>DB::table('visit_requests')->whereBetween('created_at',$d)->count(),
   'Enquiries'=>DB::table('enquiries')->whereBetween('created_at',$d)->count(),
   'Visitor to enquiry %'=>$unique?round(100*$logs()->where('event_name','enquiry_submitted')->distinct()->count('visitor_id')/$unique,1):0];
  $offset=now(config('analytics.timezone'))->format('P');
  $daily=$ses()->selectRaw("DATE(CONVERT_TZ(started_at,'+00:00',?)) day, COUNT(DISTINCT visitor_id) n",[$offset])->groupBy('day')->orderBy('day')->pluck('n','day');
  $properties=$logs()->join('properties as p','p.id','=','a.property_id')->groupBy('p.id','p.title')
   ->selectRaw("p.id,p.title,SUM(event_name='property_viewed') views,
    COUNT(DISTINCT CASE WHEN event_name='property_viewed' THEN visitor_id END) uniques,
    SUM(event_name='favourite_added') favourites,SUM(event_name IN ('gallery_opened','image_viewed')) gallery,
    SUM(event_name='schedule_visit_clicked') clicks,SUM(event_name='visit_booking_submitted') bookings,
    SUM(event_name='enquiry_submitted') enquiries,MAX(a.created_at) last_viewed")->orderByDesc('views')->limit(50)->get();
  foreach($properties as $p)$p->returning=DB::query()->fromSub($views()->where('property_id',$p->id)->select('visitor_id')
   ->groupBy('visitor_id')->havingRaw('COUNT(DISTINCT session_id)>1'),'x')->count();
  $visitors=$logs()->groupBy('a.visitor_id')->selectRaw('a.visitor_id,'.self::LEVEL.' level,MAX(a.created_at) last')
   ->when($r->level,fn($q,$l)=>$q->having('level',$l))
   ->when($r->integer('property'),fn($q,$p)=>$q->havingRaw('SUM(a.property_id=?)>0',[$p]))
   ->orderByDesc('last')->limit(100)->get();
  $notes=DB::table('admin_notifications')->where('is_read',false)->latest('created_at')->limit(20)->get();
  return view('analytics.index',compact('stats','daily','properties','visitors','notes'));
 }
 public function show(int $id){
  $v=DB::table('visitor_profiles')->find($id)??abort(404);
  $users=DB::table('users')->whereIn('id',DB::table('visitor_sessions')->where('visitor_id',$id)->whereNotNull('user_id')->select('user_id'))->get();
  $history=collect(['enquiries','visit_requests'])->mapWithKeys(fn($t)=>[$t=>DB::table($t)->whereIn('user_id',$users->pluck('id'))->get()]);
  $timeline=DB::table('activity_logs as a')->leftJoin('properties as p','p.id','=','a.property_id')->where('visitor_id',$id)
   ->select('a.*','p.title')->orderBy('a.created_at')->paginate(100);
  return view('analytics.show',compact('v','users','history','timeline'));
 }
 public function read(int $id){DB::table('admin_notifications')->where('id',$id)->update(['is_read'=>true]);return back();}
 public function destroy(int $id){
  DB::table('visitor_profiles')->where('id',$id)->delete();
  return redirect()->route('analytics.index')->with('ok','Visitor analytics data deleted.');
 }
}
