<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void { Schema::create('egresado_instructor_competencias', function (Blueprint $table) { $table->unsignedBigInteger('user_id')->primary(); $table->text('competencias'); }); }
 public function down(): void { Schema::dropIfExists('egresado_instructor_competencias'); }
};
