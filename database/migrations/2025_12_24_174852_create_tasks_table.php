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
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->boolean('is_completed')->default(false);
            $table->date('due_date')->nullable();
            $table->time('due_time')->nullable();
            $table->integer('priority')->default(1); 
        
            // ------ Recurring ---------
            $table->boolean('is_recurring')->default(false);
            $table->enum('repeat_type', ['daily', 'weekly', 'monthly'])->nullable();
            $table->date('next_due_date')->nullable();
            $table->date('repeat_end_date')->nullable();
            $table->integer('user_id');

            $table->timestamps();
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
