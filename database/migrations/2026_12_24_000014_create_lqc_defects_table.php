<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('lqc_defects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lqc_inspection_id')
                ->constrained('lqc_inspections')
                ->cascadeOnDelete();

            $table->foreignId('category_id')->constrained('categories')->restrictOnDelete();
            $table->foreignId('criteria_id')->constrained('criterias')->restrictOnDelete();
            $table->foreignId('ng_description_id')
                ->constrained('ng_descriptions')
                ->restrictOnDelete();

            $table->unsignedInteger('total_defect')->default(1);
            $table->text('root_cause')->nullable();
            $table->text('action_taken')->nullable();
            $table->timestamps();

            $table->index(['category_id', 'criteria_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lqc_defects');
    }
};
