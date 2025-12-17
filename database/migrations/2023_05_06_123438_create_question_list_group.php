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
        Schema::create('question_list_group', function (Blueprint $table) {
            $table->uuid('id');
            $table->timestamps();
            $table->uuid('question_group_id');
            $table->uuid('question_list_id');
            $table->uuid('school_id');

            $table->primary('id');
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_unicode_ci';

            $table->foreign('question_group_id')->references('id')->on('question_group')->onUpdate('cascade')
                ->onDelete('cascade');
            $table->foreign('question_list_id')->references('id')->on('question_list')->onUpdate('cascade')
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
        Schema::dropIfExists('question_list_group');
    }
};