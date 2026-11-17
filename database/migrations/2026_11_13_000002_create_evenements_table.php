<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('evenements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->string('type');
            $table->string('neighborhood');
            $table->string('address')->nullable();
            $table->text('description');
            $table->unsignedInteger('expected_participants');
            $table->date('start_date');
            $table->date('end_date');
            $table->string('status')->default('brouillon');
            $table->string('priority')->default('moyenne');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('evenements');
    }
};