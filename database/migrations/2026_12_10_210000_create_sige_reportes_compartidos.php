<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void { Schema::create('sige_reportes_compartidos', function (Blueprint $table) { $table->string('id', 80)->primary(); $table->unsignedBigInteger('owner_id')->index(); $table->longText('payload'); $table->timestamp('created_at'); }); }
 public function down(): void { Schema::dropIfExists('sige_reportes_compartidos'); }
};
