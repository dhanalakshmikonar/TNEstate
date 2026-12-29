<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
 public function up(): void {
  $user=fn(Blueprint $t)=>$t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
  $visitor=fn(Blueprint $t)=>$t->foreignId('visitor_id')->constrained('visitor_profiles')->cascadeOnDelete();
  $prop=fn(Blueprint $t)=>$t->foreignId('property_id')->nullable()->constrained()->nullOnDelete();
  Schema::create('visitor_profiles',function(Blueprint $t){$t->id();$t->uuid('visitor_uuid')->unique();
   $t->dateTime('first_seen_at');$t->dateTime('last_seen_at')->index();$t->unsignedInteger('total_sessions')->default(0);
   $t->string('consent_status',20);$t->timestamps();});
  Schema::create('visitor_sessions',function(Blueprint $t)use($user,$visitor){$t->id();$visitor($t);$user($t);
   $t->uuid('session_uuid')->unique();$t->string('device_type',10);$t->string('browser',30);$t->string('referrer')->nullable();
   $t->dateTime('started_at')->index();$t->dateTime('ended_at');});
  Schema::create('activity_logs',function(Blueprint $t)use($user,$visitor,$prop){$t->id();$visitor($t);
   $t->foreignId('session_id')->constrained('visitor_sessions')->cascadeOnDelete();$user($t);$prop($t);
   $t->string('event_name',50);$t->string('page_url',500);$t->string('property_category',20)->nullable();
   $t->json('event_metadata')->nullable();$t->dateTime('created_at');
   $t->index(['event_name','created_at']);$t->index(['property_id','event_name']);$t->index(['visitor_id','created_at']);});
  Schema::create('cookie_consents',function(Blueprint $t)use($user){$t->id();$t->uuid('consent_uuid')->index();
   $t->uuid('visitor_id')->nullable()->index();$user($t);
   foreach(['essential','analytics','preference','marketing'] as $c)$t->boolean($c.'_consent');
   $t->string('policy_version',10);$t->dateTime('consent_date');$t->dateTime('updated_at');});
  Schema::create('admin_notifications',function(Blueprint $t)use($user,$prop){$t->id();$t->string('notification_type',40);
   $t->foreignId('visitor_id')->nullable()->constrained('visitor_profiles')->cascadeOnDelete();$user($t);$prop($t);
   $t->string('message');$t->string('dedupe_key')->unique();$t->boolean('is_read')->default(false)->index();$t->dateTime('created_at');});
 }
 public function down(): void {
  foreach(['admin_notifications','cookie_consents','activity_logs','visitor_sessions','visitor_profiles'] as $t)Schema::dropIfExists($t);
 }
};
