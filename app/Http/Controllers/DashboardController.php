<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\WorkOrder;
use App\Models\Inventory;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistik utama
        $totalWorkOrders = WorkOrder::count();
        $openWorkOrders = WorkOrder::where('status', 'Open')->count();

        // Jika ADMIN → tidak perlu assignedWorkOrders
        if (Auth::user()->isAdmin()) {
            return view('dashboard', [
                'totalWorkOrders'   => $totalWorkOrders,
                'openWorkOrders'    => $openWorkOrders,
                'assignedWorkOrders' => collect(), // tetap kirim untuk mencegah error
            ]);
        }

        // Jika TEKNISI → ambil Work Order yang ditugaskan
        $assignedWorkOrders = WorkOrder::where('technician_id', Auth::id())->get();

        return view('dashboard', [
            'totalWorkOrders'   => $totalWorkOrders,
            'openWorkOrders'    => $openWorkOrders,
            'assignedWorkOrders' => $assignedWorkOrders,
        ]);
    }
}
