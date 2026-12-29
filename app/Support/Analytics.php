<?php
namespace App\Support;
use App\Jobs\RecordActivity;
use Illuminate\Support\Facades\{Cache,DB};
use Illuminate\Support\Str;

class Analytics {
 public static function record(string $event, ?int $propertyId=null, array $meta=[], ?string $url=null): void {
  $r=request(); $c=json_decode($r->cookie('consent','{}'),true);
  $vid=$r->cookie('vid'); $ua=(string)$r->userAgent();
  if(empty($c['analytics'])||($c['v']??'')!==config('analytics.policy_version')||!$vid
     ||$r->user()?->is_admin||preg_match('/bot|crawl|spider|preview/i',$ua))return;
  $url=Str::limit(strtok($url??$r->headers->get('referer',$r->url()),'?#'),490,'');
  if(!Cache::add('ev:'.md5("$vid|$event|$propertyId|$url|".json_encode($meta)),1,30))return;
  $s=session('vs'); $new=!$s||$s['last']<now()->subMinutes(config('analytics.session_minutes'))->timestamp;
  $s=['id'=>$new?(string)Str::uuid():$s['id'],'last'=>now()->timestamp]; session(['vs'=>$s]);
  $ref=parse_url((string)($meta['referrer']??''),PHP_URL_HOST); unset($meta['referrer']);
  RecordActivity::dispatch(['vid'=>$vid,'sid'=>$s['id'],'user'=>$r->user()?->id,'event'=>$event,'property'=>$propertyId,
   'url'=>$url,'meta'=>$meta,'at'=>now()->toDateTimeString(),'ref'=>$ref===$r->getHost()?null:$ref,
   'device'=>preg_match('/iPad|Tablet/i',$ua)?'tablet':(preg_match('/Mobi/i',$ua)?'mobile':'desktop'),
   'browser'=>collect(['Edg'=>'Edge','OPR'=>'Opera','Chrome'=>'Chrome','Firefox'=>'Firefox','Safari'=>'Safari'])
     ->first(fn($n,$k)=>str_contains($ua,$k),'Other')]);
 }
 /** One notification per type, person and property per day. */
 public static function notify(string $type,?int $property=null,?int $user=null,?int $visitor=null): void {
  $visitor??=empty(json_decode(request()->cookie('consent','{}'),true)['analytics'])?null:DB::table('visitor_profiles')->where('visitor_uuid',request()->cookie('vid'))->value('id');
  $who=$user?DB::table('users')->where('id',$user)->value('name'):($visitor?'VIS-'.(10000+$visitor):'A visitor');
  $p=$property?DB::table('properties')->find($property):null;
  DB::table('admin_notifications')->insertOrIgnore(['notification_type'=>$type,'visitor_id'=>$visitor,'user_id'=>$user,
   'property_id'=>$property,'message'=>Str::limit("$who: ".str_replace('_',' ',$type).($p?" – {$p->title} ({$p->category})":''),250),
   'dedupe_key'=>implode(':',[$type,$user??$visitor??Str::uuid(),$property,today()->toDateString()]),'created_at'=>now()]);
 }
}
