<?php
use Illuminate\Database\Migrations\Migration;use Illuminate\Database\Schema\Blueprint;use Illuminate\Support\Facades\Schema;
return new class extends Migration { public function up():void {Schema::create('activities',function(Blueprint $t){$t->id();$t->string('name');$t->string('access_code')->unique();$t->text('description')->nullable();$t->boolean('is_active')->default(true);$t->dateTime('starts_at')->nullable();$t->dateTime('ends_at')->nullable();$t->timestamps();});}public function down():void{Schema::dropIfExists('activities');}};
