<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::table('users')->where('role', 'customer')->update(['role' => 'user']);
    }

    public function down()
    {
        DB::table('users')->where('role', 'user')->update(['role' => 'customer']);
    }
};
