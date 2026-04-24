<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function stats()
    {

        $aizarUsers = DB::table('users')->count();

        $aizarTodayRegister = DB::table('users')
            ->whereDate('createdAt', now()->toDateString())
            ->count();

        $aizarTodayLogin = DB::table('users')
            ->whereDate('lastlogin', now()->toDateString())
            ->count();

        $nadyaUsers = DB::connection('second_mysql')
            ->table('users')
            ->count();

        $nadyaTodayRegister = DB::connection('second_mysql')
            ->table('users')
            ->whereDate('createdAt', now()->toDateString())
            ->count();

        $nadyaTodayLogin = DB::connection('second_mysql')
            ->table('users')
            ->whereDate('lastlogin', now()->toDateString())
            ->count();

        $totalUsers = $aizarUsers + $nadyaUsers;

        return response()->json([
            'aizar_users' => $aizarUsers,
            'nadya_users' => $nadyaUsers,
            'total_users' => $totalUsers,

            'aizar_today_register' => $aizarTodayRegister,
            'nadya_today_register' => $nadyaTodayRegister,

            'aizar_today_login' => $aizarTodayLogin,
            'nadya_today_login' => $nadyaTodayLogin
        ]);
    }
}