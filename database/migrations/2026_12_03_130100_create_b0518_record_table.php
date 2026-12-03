<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0518_record', function (Blueprint $table) {
            $table->id();
            $table->string('po_number');
            $table->string('vendor_name');
            $table->unsignedInteger('line_count')->default(0);
            $table->date('logged_on')->nullable();
            $table->string('location_name');
            $table->dateTime('window_end')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0518_record');
    }
};
