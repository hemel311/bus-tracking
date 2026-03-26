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
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('wnumber');
            $table->foreignId('department_id')   // bigint unsigned
            ->constrained('departments')   // references Bus id
            ->onDelete('cascade');
            $table->foreignId('batch_id')   // bigint unsigned
            ->constrained('batches')   // references Bus id
            ->onDelete('cascade');
            $table->string('studentid')->unique();
            $table->string('password');
            $table->foreignId('route_id')   // bigint unsigned
            ->constrained('routes')   // references Bus id
            ->onDelete('cascade');
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
