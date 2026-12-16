<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\User;

class AddWithdrawalPinToUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasColumn('users', 'withdrawal_pin')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('withdrawal_pin')->nullable()->after('withdrawal_fee');
            });
        }

        // Generate random 6-digit withdrawal PIN for existing users
        $users = User::whereNull('withdrawal_pin')->orWhere('withdrawal_pin', '')->get();
        foreach ($users as $user) {
            $user->withdrawal_pin = sprintf('%06d', mt_rand(100000, 999999));
            $user->save();
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (Schema::hasColumn('users', 'withdrawal_pin')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('withdrawal_pin');
            });
        }
    }
}
