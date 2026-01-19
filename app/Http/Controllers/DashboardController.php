<?php

namespace App\Http\Controllers;

use App\Models\Checkup;
use App\Models\Owner;
use App\Models\Pets;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalOwners   = Owner::count();
        $totalPets     = Pets::count();
        $totalCheckups = Checkup::count();

        $todayCheckups = Checkup::whereDate('checkup_date', today())->count();

        $checkupsByMonth = Checkup::selectRaw('MONTH(checkup_date) as month, COUNT(*) as total')
        ->groupBy('month')
        ->pluck('total', 'month');

        return view('dashboard.index', compact(
            'totalOwners',
            'totalPets',
            'totalCheckups',
            'todayCheckups',
            'checkupsByMonth'
        ));
    }
}
