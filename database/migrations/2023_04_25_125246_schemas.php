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
        Schema::create('schools', function (Blueprint $table) {
            $table->uuid('id');
            $table->string('name', 100);
            $table->text('address');
            $table->string('phone_number', 100);
            $table->string('email', 100)->unique();
            $table->string('password');
            $table->string('admin_name', 100);
            $table->rememberToken();
            $table->timestamps();

            $table->primary('id');
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_unicode_ci';
        });

        Schema::create('teachers', function (Blueprint $table) {
            $table->uuid('id');
            $table->string('nip', 50);
            $table->string('name', 100);
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
            $table->uuid('school_id');

            $table->primary('id');
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_unicode_ci';

            $table->foreign('school_id')->references('id')->on('schools')->onUpdate('cascade')
                ->onDelete('cascade');
        });

        Schema::create('students', function (Blueprint $table) {
            $table->uuid('id');
            $table->string('nis', 50);
            $table->string('name', 100);
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
            $table->uuid('school_id');

            $table->primary('id');
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_unicode_ci';

            $table->foreign('school_id')->references('id')->on('schools')->onUpdate('cascade')
                ->onDelete('cascade');
        });

        Schema::create('studies', function (Blueprint $table) {
            $table->uuid('id');
            $table->string('name', 100);
            $table->timestamps();
            $table->uuid('school_id');

            $table->primary('id');
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_unicode_ci';

            $table->foreign('school_id')->references('id')->on('schools')->onUpdate('cascade')
                ->onDelete('cascade');
        });

        Schema::create('classroom', function (Blueprint $table) {
            $table->uuid('id');
            $table->string('name', 100);
            $table->timestamps();
            $table->uuid('school_id');

            $table->primary('id');
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_unicode_ci';

            $table->foreign('school_id')->references('id')->on('schools')->onUpdate('cascade')
                ->onDelete('cascade');
        });

        Schema::create('examroom', function (Blueprint $table) {
            $table->uuid('id');
            $table->string('name', 100);
            $table->string('code', 50);
            $table->timestamp('start_book');
            $table->timestamp('end_book');
            $table->uuid('school_id');
            $table->uuid('teacher_id');

            $table->primary('id');
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_unicode_ci';

            $table->foreign('school_id')->references('id')->on('schools')->onUpdate('cascade')
                ->onDelete('cascade');
            $table->foreign('teacher_id')->references('id')->on('teachers')->onUpdate('cascade')
                ->onDelete('cascade');
        });

        Schema::create('question_group', function (Blueprint $table) {
            $table->uuid('id');
            $table->string('title', 100);
            $table->string('code', 50);
            $table->text('description')->nullable();
            $table->timestamps();
            $table->uuid('school_id');

            $table->primary('id');
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_unicode_ci';

            $table->foreign('school_id')->references('id')->on('schools')->onUpdate('cascade')
                ->onDelete('cascade');
        });

        Schema::create('question_type', function (Blueprint $table) {
            $table->uuid('id');
            $table->string('name', 100);
            $table->timestamps();

            $table->primary('id');
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_unicode_ci';
        });

        Schema::create('question_list', function (Blueprint $table) {
            $table->uuid('id');
            $table->binary('question');
            $table->binary('answer_a')->nullable();
            $table->binary('answer_b')->nullable();
            $table->binary('answer_c')->nullable();
            $table->binary('answer_d')->nullable();
            $table->binary('answer_e')->nullable();
            $table->binary('answer_essay')->nullable();
            $table->char('answer_right', 1)->nullable();
            $table->unsignedDecimal('default_score', 8, 2);
            $table->timestamps();
            $table->uuid('question_group_id');

            $table->primary('id');
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_unicode_ci';

            $table->foreign('question_group_id')->references('id')->on('question_group')->onUpdate('cascade')
                ->onDelete('cascade');
        });

        Schema::create('exam', function (Blueprint $table) {
            $table->uuid('id');
            $table->unsignedDecimal('score_obtain', 8, 2)->nullable();
            $table->unsignedDecimal('score_target', 8, 2);
            $table->timestamp('started_at');
            $table->timestamps();
            $table->uuid('school_id');
            $table->uuid('question_group_id');
            $table->uuid('teacher_id');
            $table->uuid('classroom_id');
            $table->uuid('examroom_id');

            $table->primary('id');
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_unicode_ci';

            $table->foreign('school_id')->references('id')->on('schools')->onUpdate('cascade')
                ->onDelete('cascade');
            $table->foreign('question_group_id')->references('id')->on('question_group')->onUpdate('cascade')
                ->onDelete('cascade');
            $table->foreign('teacher_id')->references('id')->on('teachers')->onUpdate('cascade')
                ->onDelete('cascade');
            $table->foreign('classroom_id')->references('id')->on('classroom')->onUpdate('cascade')
                ->onDelete('cascade');
            $table->foreign('examroom_id')->references('id')->on('examroom')->onUpdate('cascade')
                ->onDelete('cascade');
        });

        Schema::create('exam_detail', function (Blueprint $table) {
            $table->uuid('id');
            $table->unsignedDecimal('score', 8, 2);
            $table->char('answer_selected', 1)->nullable();
            $table->binary('answer_essay')->nullable();
            $table->timestamps();
            $table->uuid('student_id');
            $table->uuid('exam_id');

            $table->primary('id');
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_unicode_ci';

            $table->foreign('student_id')->references('id')->on('students')->onUpdate('cascade')
                ->onDelete('cascade');
            $table->foreign('exam_id')->references('id')->on('exam')->onUpdate('cascade')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('teachers');
    }
};