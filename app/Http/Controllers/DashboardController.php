<?php

namespace App\Http\Controllers;

use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard', [
            'userCount' => User::count(),
            'recordCount' => 0,
            'transactionCount' => 0,
            'monthlyData' => array_fill(1, 12, 0),
        ]);
    }
}