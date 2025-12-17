<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('exam_test_answer', function (Blueprint $table) {
            $table->uuid('id');
            $table->boolean('is_correct')->nullable();
            $table->unsignedDecimal('score', 8, 2)->nullable();
            $table->text('answer')->nullable();
            $table->timestamps();
            $table->uuid('exam_id');
            $table->uuid('exam_test_id');
            $table->uuid('question_id');
            $table->uuid('student_id');
            $table->uuid('school_id');

            $table->primary('id');
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_unicode_ci';

            $table->foreign('exam_id')->references('id')->on('exam')->onUpdate('cascade')
                ->onDelete('cascade');
            $table->foreign('exam_test_id')->references('id')->on('exam_test')->onUpdate('cascade')
                ->onDelete('cascade');
            $table->foreign('question_id')->references('id')->on('question_list')->onUpdate('cascade')
                ->onDelete('cascade');
            $table->foreign('student_id')->references('id')->on('students')->onUpdate('cascade')
                ->onDelete('cascade');
            $table->foreign('school_id')->references('id')->on('schools')->onUpdate('cascade')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('exam_test_answer');
    }
};