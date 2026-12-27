<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('startups', function (Blueprint $table) {
            $table->id();
            $table->foreignId('program_studi_id')->nullable()->constrained('program_studis')->nullOnDelete();
            $table->string('nama', 150);
            $table->string('slug', 255)->unique();
            $table->string('founder', 150);
            $table->string('kategori', 30)->index();
            $table->string('status', 20)->default('inkubasi')->index();
            $table->unsignedSmallInteger('tahun_berdiri');
            $table->text('deskripsi');
            $table->string('logo', 255)->nullable();
            $table->string('website', 255)->nullable();
            $table->string('instagram', 255)->nullable();
            $table->string('kontak_email', 255)->nullable();
            $table->boolean('is_featured')->default(false);
            $table->timestamps();

            $table->index(['status', 'kategori']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('startups');
    }
};
