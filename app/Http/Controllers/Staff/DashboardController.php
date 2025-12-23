<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Complaint;

class DashboardController extends Controller
{
    public function index()
    { 
        // $pending = Complaint::where(['status' => 'Pending'])->count();
        // $closed = Complaint::where(['status' => 'Closed'])->count();
        // $low = Complaint::where(['priority' => 'Low'])->count();
        // $high = Complaint::where(['priority' => 'High'])->count();

        $pending = Complaint::whereIn('status', ['Pending','Reopened'])
            ->whereHas('assignments', function ($query) {
                $query->where('assigned_by_id', auth()->id());
            })
            ->count();
        
        $closed = Complaint::where('status', 'Closed')
        ->whereHas('assignments', function ($query) {
            $query->where('assigned_by_id', auth()->id());
        })
        ->count();

        $low = Complaint::where('priority', 'Low')
        ->whereHas('assignments', function ($query) {
            $query->where('assigned_by_id', auth()->id());
        })
        ->count();

        $high = Complaint::where('priority', 'High')
        ->whereHas('assignments', function ($query) {
            $query->where('assigned_by_id', auth()->id());
        })
        ->count();

        return view('staff.dashboard')
            ->with('pending', $pending)
            ->with('closed', $closed)
            ->with('low', $low)
            ->with('high', $high);
    }
}
