<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('lqc_inspections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();

            $table->date('inspection_date');
            $table->foreignId('model_id')->constrained('models')->restrictOnDelete();
            $table->foreignId('series_id')->constrained('series')->restrictOnDelete();
            $table->foreignId('shift_id')->constrained('shifts')->restrictOnDelete();
            $table->foreignId('area_id')->constrained('areas')->restrictOnDelete();
            $table->foreignId('station_id')->constrained('stations')->restrictOnDelete();

            $table->string('check_by', 100)->nullable();
            $table->unsignedInteger('qty_check');
            $table->text('remark')->nullable();
            $table->timestamps();

            $table->index(['inspection_date', 'model_id', 'shift_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lqc_inspections');
    }
};
