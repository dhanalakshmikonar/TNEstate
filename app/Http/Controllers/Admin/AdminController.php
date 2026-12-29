<?php
namespace App\Http\Controllers\Admin;
use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AdminController {
 public function dashboard(){
  return view('admin.dashboard',['n'=>['Residential properties'=>Property::where('category','residential')->count(),
   'Commercial properties'=>Property::where('category','commercial')->count(),
   'Pending visit requests'=>DB::table('visit_requests')->where('status','pending')->count(),
   'Enquiries'=>DB::table('enquiries')->count(),'Unread notifications'=>DB::table('admin_notifications')->where('is_read',false)->count()]]);
 }
 public function properties(string $category){return view('admin.properties',['rows'=>Property::where('category',$category)->latest()->paginate(20),'category'=>$category]);}
 public function form(?Property $property=null){return view('admin.form',['p'=>$property??new Property(['category'=>request('category','residential')])]);}
 public function show(Property $property){return view('admin.property-show',['p'=>$property]);}
 public function consents(Request $request){
  $filter=$request->validate(['choice'=>'nullable|in:all,analytics,optional,none']);
  $q=DB::table('cookie_consents as c')->leftJoin('users as u','u.id','=','c.user_id')
   ->select('c.*','u.email as user_email');
  if(($filter['choice']??null)==='analytics')$q->where('c.analytics_consent',true);
  if(($filter['choice']??null)==='optional')$q->where(fn($w)=>$w->where('c.analytics_consent',true)->orWhere('c.preference_consent',true)->orWhere('c.marketing_consent',true));
  if(($filter['choice']??null)==='none')$q->where('c.analytics_consent',false)->where('c.preference_consent',false)->where('c.marketing_consent',false);
  return view('admin.consents',['rows'=>$q->orderByDesc('c.id')->paginate(25)->withQueryString(),'choice'=>$filter['choice']??'all']);
 }
 public function save(Request $r,?Property $property=null){
  $cat=$r->validate(['category'=>'required|in:residential,commercial'])['category']; $f=config("properties.$cat.fields");
  $d=$r->validate(['property_type'=>['required',Rule::in(config("properties.$cat.types"))],'transaction_type'=>'required|in:sale,rent',
   'title'=>'required|max:150','building_name'=>'nullable|max:120','price'=>'required_if:transaction_type,sale|nullable|numeric|min:0',
   'monthly_rent'=>'required_if:transaction_type,rent|nullable|numeric|min:0','security_deposit'=>'nullable|numeric|min:0','maintenance'=>'nullable|numeric|min:0',
   'carpet_area'=>'required|numeric|min:1','built_up_area'=>'nullable|numeric|min:1','furnishing_status'=>'nullable|in:unfurnished,semi-furnished,furnished',
   'floor_number'=>'nullable|integer|min:0','availability_status'=>'required|in:available,booked,sold,rented','amenities'=>'nullable|string',
   'landmarks'=>'nullable|string','description'=>'nullable|string','images'=>'nullable|array|max:12','images.*'=>'image|mimes:jpg,jpeg,png,webp|max:4096','attributes.*'=>'nullable|string|max:100']);
  unset($d['images']); $sale=$d['transaction_type']==='sale';
  $d+=['category'=>$cat,'locality'=>Property::LOCALITY,'parking'=>$r->boolean('parking'),'is_sample'=>$r->boolean('is_sample'),
   'attributes'=>collect($f)->map(fn($m,$k)=>$m[1]==='bool'?$r->boolean("attributes.$k"):$r->input("attributes.$k"))->filter(fn($v)=>$v!==null&&$v!=='')->all()];
  if($sale)$d['monthly_rent']=$d['security_deposit']=null; else $d['price']=null;
  if($cat==='residential')$d['maintenance']=null; else $d['furnishing_status']=null;
  $imgs=$property?->images??[]; foreach($r->file('images',[]) as $i)$imgs[]=$i->store('properties','public'); $d['images']=$imgs;
  $property?$property->update($d):Property::create($d);
  return redirect()->route('admin.properties',$cat)->with('ok','Property saved successfully.');
 }
 public function destroy(Property $property){$property->delete();return back();}
 public function table(string $what){
  $q=match($what){'clients'=>DB::table('users')->where('is_admin',false)->select('id','name','email','created_at'),
   'visits'=>DB::table('visit_requests as v')->join('users as u','u.id','=','v.user_id')->join('properties as p','p.id','=','v.property_id')
     ->select('v.id','u.name as client','u.email','p.title as property','p.category','v.preferred_date','v.status','v.note'),
   'enquiries'=>DB::table('enquiries as e')->leftJoin('properties as p','p.id','=','e.property_id')
     ->select('e.id','e.name','e.email','e.phone','p.title as property','e.message','e.created_at'),
   'notifications'=>DB::table('admin_notifications')->select('id','message','visitor_id','is_read','created_at')};
  $dateColumn=match($what){'visits'=>'v.created_at','enquiries'=>'e.created_at',default=>'created_at'};
  return view('admin.table',['rows'=>$q->latest($dateColumn)->limit(200)->get(),'what'=>$what]);
 }
 public function visitStatus(Request $r,int $id){
  DB::table('visit_requests')->where('id',$id)->update(['status'=>$r->validate(['status'=>'required|in:pending,confirmed,completed,cancelled'])['status']]);
  return back();
 }
}
