<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAdmissionProcessesTable extends Migration
{
    public function up()
    {
        Schema::create('admission_processes', function (Blueprint $table) {

            $table->id();

            $table->integer('step_order');

            $table->string('title');

            $table->text('description');

            $table->string('icon')->nullable();

            $table->enum('status', [
                'active',
                'inactive'
            ])->default('active');

            $table->softDeletes();

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('admission_processes');
    }
}