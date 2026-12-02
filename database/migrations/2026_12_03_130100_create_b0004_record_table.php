<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0004_record', function (Blueprint $table) {
            $table->id();
            $table->string('barcode_value');
            $table->string('symbology');
            $table->unsignedInteger('label_count')->default(0);
            $table->string('scan_location');
            $table->string('matched_sku');
            $table->dateTime('window_start')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0004_record');
    }
};
