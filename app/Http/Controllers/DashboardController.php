<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;

class DashboardController extends Controller
{
    public function index(Request $request): Response
    {
        if($request->user()->hasRole('staff_warehouse')){
            return response()->view('staff.dashboard');
        }

        return response()->view('welcome');
    }
}
