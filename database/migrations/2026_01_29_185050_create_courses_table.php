<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('instructor_id')->nullable()->constrained('users');
            $table->foreignId('admin_id')->nullable()->constrained('admins');
            $table->foreignId('category_id')->nullable();
            $table->enum('course_type', ['course'])->default('course');
            $table->string('title');
            $table->string('slug');
            $table->string('seo_description')->nullable();
            $table->string('duration')->nullable();
            $table->string('time_zone')->nullable();
            $table->string('thumbnail')->nullable();
            $table->enum('demo_video_storage',['upload','youtube','vimeo','external_link'])->nullable();
            $table->text('demo_video_source')->nullable();
            $table->text('description')->nullable();
            $table->integer('capacity')->nullable();
            $table->double('price')->nullable();
            $table->double('discount')->nullable();
            $table->boolean('certificate')->default(1)->nullable();
            $table->boolean('qna')->default(1)->nullable();
            $table->text('message_for_reviewer')->nullable();
            $table->enum('status', ['draft', 'active', 'inactive'])->default('draft');
            $table->enum('is_approved',['pending','approved','rejected'])->default('pending');
            $table->foreignId('level_id')->constrained('course_levels');
            $table->foreignId('language_id')->constrained('course_languages');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};
