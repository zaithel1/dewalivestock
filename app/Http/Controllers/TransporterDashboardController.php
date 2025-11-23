<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TransporterDashboardController extends Controller
{
    public function index()
    {
        return view('dashboard.transporter', [
            'title' => 'Transporter Dashboard'
        ]);
    }
}