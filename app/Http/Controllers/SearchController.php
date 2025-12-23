<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function search(Request $request)
    {
        $query = Complaint::query();
    
        if ($request->filled('complaint_id')) {
            $query->where('id', $request->complaint_id);
        }
    
        $complaints = $query->get();
    
        return view('guest.search', compact('complaints'));
    }
    
}
