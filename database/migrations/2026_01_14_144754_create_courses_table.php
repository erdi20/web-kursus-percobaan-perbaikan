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
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();

            $table->text('short_description');
            $table->text('description');
            $table->string('thumbnail');
            $table->decimal('price', 10, 2);
            $table->enum('status', ['draft', 'open', 'closed', 'archived']);
            $table->foreignId('created_by')->constrained('users', 'id')->onDelete('cascade');
            $table->unsignedTinyInteger('essay_weight')->default(40);
            $table->unsignedTinyInteger('quiz_weight')->default(40);
            $table->unsignedTinyInteger('attendance_weight')->default(20);
            $table->unsignedTinyInteger('min_attendance_percentage')->default(80);
            $table->unsignedTinyInteger('min_final_score')->default(70);
            $table->decimal('discount_price', 10, 2)->nullable();
            $table->dateTime('discount_end_date')->nullable();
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
