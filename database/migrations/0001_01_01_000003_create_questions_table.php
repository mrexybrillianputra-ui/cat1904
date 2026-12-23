<?php
use Illuminate\Database\Migrations\Migration;use Illuminate\Database\Schema\Blueprint;use Illuminate\Support\Facades\Schema;
return new class extends Migration {public function up():void{Schema::create('questions',function(Blueprint $t){$t->id();$t->foreignId('quiz_id')->constrained()->cascadeOnDelete();$t->longText('question_text');$t->text('option_a');$t->text('option_b');$t->text('option_c');$t->text('option_d');$t->char('correct_option',1);$t->longText('explanation')->nullable();$t->timestamps();});}public function down():void{Schema::dropIfExists('questions');}};
