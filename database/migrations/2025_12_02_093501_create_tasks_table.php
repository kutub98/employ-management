<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('tasks', function (Blueprint $table) {
        $table->id();
        $table->string('task_title');
        $table->text('description')->nullable();
        $table->string('task_type');
        $table->date('start_date');
        $table->date('end_date');
        $table->unsignedBigInteger('assigned_user');
        $table->text('feedback')->nullable();
        $table->enum('status', ['Pending', 'In Progress', 'Completed'])->default('Pending');
        $table->timestamps();

        $table->foreign('assigned_user')->references('id')->on('users')->onDelete('cascade');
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
