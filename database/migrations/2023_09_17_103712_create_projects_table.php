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
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('client');
            $table->text('description');
            $table->unsignedBigInteger('price');
            $table->foreignId('group_id')->constrained('groups')->onDelete('cascade')->onUpdate('cascade');
            $table->tinyInteger('priority')->default(0)->comment('صفر ==>عادی  یک ==>فوری  دو ==>زمان دار');
            $table->tinyInteger('status')->default(0)->comment('0=> not Started, 1=>on Track, 2=> on Hold, 3=> Completed, 4=> Canceled, 6=> expired');
            $table->text('logo')->nullable();
            $table->timestamp('end_date')->nullable()->default(null);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
