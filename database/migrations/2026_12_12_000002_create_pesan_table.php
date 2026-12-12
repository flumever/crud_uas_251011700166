<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('pesan', function (Blueprint $t) {
            $t->id();
            $t->foreignId('alat_id')->nullable()->constrained('alat_musik', 'id_alat')->nullOnDelete();
            $t->string('nama', 80); $t->string('email', 120); $t->string('telepon', 20)->nullable();
            $t->text('isi'); $t->string('status', 10)->default('Baru'); $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('pesan'); }
};
