<?php
namespace App\Http\Controllers;
use App\Support\Analytics;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Cookie,DB};
use Illuminate\Support\Str;

class TrackingController {
 public function consent(Request $r){
  // Native form submissions work even if JavaScript is unavailable.
  if ($r->input('choice') === 'all' || $r->input('choice') === 'none') {
   $allow = $r->input('choice') === 'all';
   $r->merge(['analytics'=>$allow,'preference'=>$allow,'marketing'=>$allow]);
  }
  $x=$r->validate(['analytics'=>'required|boolean','preference'=>'required|boolean','marketing'=>'required|boolean']);
  $old=json_decode($r->cookie('consent','{}'),true); $id=$old['id']??(string)Str::uuid();
  $vid=$x['analytics']?($r->cookie('vid')??(string)Str::uuid()):null;
  DB::table('cookie_consents')->insert(['consent_uuid'=>$id,'visitor_id'=>$vid??$r->cookie('vid'),'user_id'=>$r->user()?->id,
   'essential_consent'=>true,'analytics_consent'=>$x['analytics'],'preference_consent'=>$x['preference'],
   'marketing_consent'=>$x['marketing'],'policy_version'=>config('analytics.policy_version'),'consent_date'=>now(),'updated_at'=>now()]);
  Cookie::queue('consent',json_encode($x+['id'=>$id,'v'=>config('analytics.policy_version')]),60*24*180);
  if($vid)Cookie::queue('vid',$vid,60*24*180);
  else{Cookie::queue(Cookie::forget('vid'));session()->forget('vs');
   DB::table('visitor_profiles')->where('visitor_uuid',$r->cookie('vid'))->update(['consent_status'=>'withdrawn']);}
  return $r->expectsJson() ? response()->noContent() : redirect()->back();
 }
 public function event(Request $r){
  // Registrations, enquiries and bookings are recorded server-side only.
  $x=$r->validate(['event'=>'required|in:page_view,property_list_viewed,property_viewed,gallery_opened,image_viewed,category_selected,purpose_selected,favourite_added,favourite_removed,property_shared,schedule_visit_clicked,registration_page_opened,login_page_opened,contact_page_opened,contact_clicked,enquiry_form_opened',
   'property_id'=>'nullable|integer|exists:properties,id','category'=>'nullable|in:residential,commercial',
   'purpose'=>'nullable|in:buy,rent','url'=>'required|url|max:2000','referrer'=>'nullable|max:2000']);
  Analytics::record($x['event'],$x['property_id']??null,array_filter($r->only('category','purpose','referrer')),$x['url']);
  return response()->noContent();
 }
}
