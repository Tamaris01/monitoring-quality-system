<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('qca_inspections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();

            $table->date('inspection_date');
            $table->foreignId('inspection_type_id')
                ->constrained('inspection_types')
                ->restrictOnDelete();
            $table->foreignId('shift_id')->constrained('shifts')->restrictOnDelete();
            $table->foreignId('line_id')->constrained('lines')->restrictOnDelete();
            $table->foreignId('model_id')->constrained('models')->restrictOnDelete();

            $table->unsignedInteger('prod_build')->default(0);
            $table->unsignedInteger('sampling')->default(0);
            $table->unsignedInteger('lot_rejected')->default(0);
            $table->unsignedInteger('major')->default(0);
            $table->unsignedInteger('minor')->default(0);
            $table->text('remark')->nullable();
            $table->timestamps();

            $table->index(['inspection_date', 'model_id', 'shift_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('qca_inspections');
    }
};
