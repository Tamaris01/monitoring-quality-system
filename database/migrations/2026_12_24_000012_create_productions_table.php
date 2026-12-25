<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('productions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->foreignId('line_id')->constrained('lines')->restrictOnDelete();
            $table->foreignId('model_id')->constrained('models')->restrictOnDelete();
            $table->foreignId('shift_id')->constrained('shifts')->restrictOnDelete();

            $table->date('production_date');
            $table->unsignedInteger('target');
            $table->unsignedInteger('actual')->default(0);
            $table->text('remark')->nullable();
            $table->timestamps();

            $table->unique(
                ['production_date', 'line_id', 'model_id', 'shift_id'],
                'productions_daily_unique'
            );
            $table->index(['production_date', 'line_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('productions');
    }
};
