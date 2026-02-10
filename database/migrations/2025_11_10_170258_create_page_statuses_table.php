<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('page_statuses', function (Blueprint $table) {
            $table->id();
            $table->boolean('pretest_active')->default(true);
            $table->boolean('postest_active')->default(true);
            $table->boolean('3d_active')->default(true);
            $table->boolean('main_active')->default(true);
            $table->timestamps();
        });

        // Optional: Insert default row
        DB::table('page_statuses')->insert([
            'pretest_active' => true,
            'postest_active' => true,
            '3d_active' => true,
            'main_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('page_statuses');
    }
};
