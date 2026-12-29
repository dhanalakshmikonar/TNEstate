<?php
namespace App\Jobs;
use App\Support\Analytics;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\DB;

class RecordActivity implements ShouldQueue {
 use Dispatchable,InteractsWithQueue,Queueable;
 public function __construct(public array $d){}
 public function handle(): void { $d=$this->d; DB::transaction(function()use($d){
  DB::table('visitor_profiles')->insertOrIgnore(['visitor_uuid'=>$d['vid'],'first_seen_at'=>$d['at'],'last_seen_at'=>$d['at'],
   'consent_status'=>'analytics','created_at'=>$d['at'],'updated_at'=>$d['at']]);
  $v=DB::table('visitor_profiles')->where('visitor_uuid',$d['vid'])->lockForUpdate()->first();
  $new=DB::table('visitor_sessions')->insertOrIgnore(['visitor_id'=>$v->id,'session_uuid'=>$d['sid'],'user_id'=>$d['user'],
   'device_type'=>$d['device'],'browser'=>$d['browser'],'referrer'=>$d['ref'],'started_at'=>$d['at'],'ended_at'=>$d['at']]);
  $s=DB::table('visitor_sessions')->where('session_uuid',$d['sid'])->first();
  DB::table('visitor_sessions')->where('id',$s->id)->update(['ended_at'=>$d['at'],'user_id'=>$d['user']??$s->user_id]);
  DB::table('visitor_profiles')->where('id',$v->id)->update(['last_seen_at'=>$d['at'],'total_sessions'=>$v->total_sessions+$new]);
  DB::table('activity_logs')->insert(['visitor_id'=>$v->id,'session_id'=>$s->id,'user_id'=>$d['user'],'event_name'=>$d['event'],
   'page_url'=>$d['url'],'property_id'=>$d['property'],
   'property_category'=>$d['property']?DB::table('properties')->where('id',$d['property'])->value('category'):($d['meta']['category']??null),
   'event_metadata'=>json_encode($d['meta']),'created_at'=>$d['at']]);
  if($d['event']==='favourite_added'&&config('analytics.notify_favourites'))
   Analytics::notify('favourite_added',$d['property'],$d['user'],$v->id);
  if($d['event']==='property_viewed'&&$d['property']&&DB::table('activity_logs')->where(['visitor_id'=>$v->id,'property_id'=>$d['property'],'event_name'=>'property_viewed'])
     ->where('created_at','>=',now()->subDays(config('analytics.repeat_days')))->count()>=config('analytics.repeat_views'))
   Analytics::notify('repeated_property_views',$d['property'],$d['user'],$v->id);
 });}
}
