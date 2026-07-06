<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('nis')->nullable()->unique()->after('email');
            $table->string('nuptk')->nullable()->unique()->after('nis');
        });

        Schema::table('kelas', function (Blueprint $table) {
            $table->integer('sort_order')->default(0)->after('class_name');
        });

        // Initialize sort_order for existing classes
        $classes = DB::table('kelas')->orderBy('id')->get();
        $order = 1;
        foreach ($classes as $c) {
            DB::table('kelas')->where('id', $c->id)->update(['sort_order' => $order++]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['nis', 'nuptk']);
        });

        Schema::table('kelas', function (Blueprint $table) {
            $table->dropColumn('sort_order');
        });
    }
};
