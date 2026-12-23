<?php
use Illuminate\Database\Migrations\Migration;use Illuminate\Database\Schema\Blueprint;use Illuminate\Support\Facades\Schema;
return new class extends Migration {public function up():void{Schema::create('quiz_attempts',function(Blueprint $t){$t->id();$t->foreignId('quiz_id')->constrained()->cascadeOnDelete();$t->string('participant_name');$t->string('participant_code')->nullable();$t->json('answers')->nullable();$t->decimal('score',5,2)->default(0);$t->dateTime('submitted_at')->nullable();$t->timestamps();});}public function down():void{Schema::dropIfExists('quiz_attempts');}};
