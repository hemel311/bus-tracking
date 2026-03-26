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
        Schema::create('buses', function (Blueprint $table) {
            $table->id();
            $table->string('bus_no')->unique();
            $table->string('bus_name');
            $table->foreignId('route_id')   // bigint unsigned
            ->constrained('routes')   // references routes.id
            ->onDelete('cascade');
            $table->tinyInteger('trip_status')->default(0); // 0 = stopped, 1 = started
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('buses');
    }
};
