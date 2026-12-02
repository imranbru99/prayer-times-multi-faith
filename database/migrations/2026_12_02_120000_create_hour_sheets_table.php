<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hour_sheets', function (Blueprint $table) {
            $table->id();
            $table->string('sheet_label');
            $table->date('for_date')->nullable();
            $table->string('tradition');
            $table->string('method_name');
            $table->string('hours_text');
            $table->boolean('verified')->default(false);
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hour_sheets');
    }
};
