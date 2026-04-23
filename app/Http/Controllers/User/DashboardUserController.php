<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Peminjaman;
use Carbon\Carbon;

class DashboardUserController extends Controller
{
    public function index()
    {
         return view('user.dashboard');
    }
}