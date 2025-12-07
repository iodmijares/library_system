<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'firstname')) {
                $table->string('firstname')->nullable()->after('id');
            }
            if (!Schema::hasColumn('users', 'lastname')) {
                $table->string('lastname')->nullable()->after('firstname');
            }
        });

        // If there is an existing `name` column, try to populate firstname/lastname
        if (Schema::hasColumn('users', 'name')) {
            $users = DB::table('users')->select('id', 'name')->whereNotNull('name')->get();
            foreach ($users as $u) {
                $parts = preg_split('/\s+/', trim($u->name));
                $first = $parts[0] ?? null;
                $last = count($parts) > 1 ? implode(' ', array_slice($parts, 1)) : null;
                DB::table('users')->where('id', $u->id)->update(['firstname' => $first, 'lastname' => $last]);
            }
        }
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'firstname')) {
                $table->dropColumn('firstname');
            }
            if (Schema::hasColumn('users', 'lastname')) {
                $table->dropColumn('lastname');
            }
        });
    }
};
