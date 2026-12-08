<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->string('code', 30)->unique();
            $table->string('name', 150)->index();
            $table->foreignId('category_id')->constrained('categories')->restrictOnDelete();
            $table->foreignId('location_id')->constrained('locations')->restrictOnDelete();
            $table->unsignedInteger('quantity')->default(1);
            $table->string('unit', 30)->default('Unit');
            $table->enum('condition', ['baik', 'perlu_servis', 'rusak_berat'])->default('baik')->index();
            $table->string('photo_path', 255);
            $table->text('description')->nullable();
            $table->boolean('ai_detected')->default(false);
            $table->json('ai_raw_response')->nullable();
            $table->date('recorded_at');
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};
