<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatingComplaintAssignmentTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('complaint_assignments', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('complaint_id');
            $table->unsignedBigInteger('assigned_to_id');
            $table->unsignedBigInteger('assigned_by_id')->nullable(); // If system-assigned or no specific user
            $table->timestamp('assigned_at')->useCurrent(); // Defaults to now
            $table->text('note')->nullable();

            $table->timestamps(); // created_at and updated_at

            // Foreign key constraints
            $table->foreign('complaint_id')->references('id')->on('complaints')->onDelete('cascade');
            $table->foreign('assigned_to_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('assigned_by_id')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('complaint_assignments');
    }
}
