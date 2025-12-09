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
    Schema::table('rooms', function (Blueprint $table) {
        if (!Schema::hasColumn('rooms', 'room_number')) {
            $table->string('room_number')->nullable()->after('id');
        }
        if (!Schema::hasColumn('rooms', 'room_type_id')) {
            $table->unsignedBigInteger('room_type_id')->nullable()->after('room_number');
        }
        if (!Schema::hasColumn('rooms', 'base_price')) {
            $table->decimal('base_price', 10, 2)->nullable()->after('description');
        }
    });
}

public function down()
{
    Schema::table('rooms', function (Blueprint $table) {
        $table->dropColumn(['room_number', 'room_type_id', 'base_price']);
    });
}

};
