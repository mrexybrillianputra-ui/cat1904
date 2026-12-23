<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up(): void
{
    Schema::create('participants', function (Blueprint $table) {
        $table->id();
        $table->string('nip', 30)->unique();
        $table->string('name', 120);
        $table->string('unit_kerja')->nullable();
        $table->string('jabatan')->nullable();
        $table->boolean('is_active')->default(true);
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('participants');
}
};
