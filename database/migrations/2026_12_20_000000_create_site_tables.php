<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  Schema::table('users',fn(Blueprint $t)=>[$t->boolean('is_admin')->default(false),$t->string('phone',20)->nullable()]);
  Schema::create('properties',function(Blueprint $t){$t->id();$t->string('title',150);
   $t->enum('category',['residential','commercial']);$t->string('property_type',50);$t->enum('transaction_type',['sale','rent']);
   $t->decimal('price',14,2)->nullable();$t->decimal('monthly_rent',12,2)->nullable();$t->decimal('security_deposit',12,2)->nullable();
   $t->decimal('maintenance',10,2)->nullable();$t->decimal('carpet_area',9,2);$t->decimal('built_up_area',9,2)->nullable();
   $t->string('furnishing_status',20)->nullable();$t->unsignedSmallInteger('floor_number')->nullable();$t->boolean('parking')->default(false);
   $t->string('availability_status',20)->default('available');$t->string('building_name',120)->nullable();
   $t->text('description')->nullable();$t->text('amenities')->nullable();$t->text('landmarks')->nullable();
   $t->json('attributes')->nullable();$t->json('images')->nullable();$t->timestamps();
   $t->index(['category','transaction_type','availability_status']);});
  Schema::create('enquiries',function(Blueprint $t){$t->id();$t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
   $t->foreignId('property_id')->nullable()->constrained()->nullOnDelete();$t->string('name',100);$t->string('email',150);
   $t->string('phone',20)->nullable();$t->text('message');$t->timestamps();});
  Schema::create('visit_requests',function(Blueprint $t){$t->id();$t->foreignId('user_id')->constrained()->cascadeOnDelete();
   $t->foreignId('property_id')->constrained()->cascadeOnDelete();$t->date('preferred_date');$t->text('note')->nullable();
   $t->string('status',20)->default('pending');$t->timestamps();});
  Schema::create('favourites',function(Blueprint $t){$t->id();$t->foreignId('user_id')->constrained()->cascadeOnDelete();
   $t->foreignId('property_id')->constrained()->cascadeOnDelete();$t->timestamps();$t->unique(['user_id','property_id']);});
 }
 public function down(): void {foreach(['favourites','visit_requests','enquiries','properties'] as $t)Schema::dropIfExists($t);}
};
