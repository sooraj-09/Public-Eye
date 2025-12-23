<?php

namespace App\Http\Controllers\Officer;

use App\Http\Controllers\Controller;
use App\Models\Attachment;
use App\Models\Category;
use App\Models\City;
use Illuminate\Http\Request;
use App\Models\Complaint;
use App\Models\ComplaintAssignments;
use App\Models\Department;
use App\Models\District;
use App\Models\Office;
use App\Models\Panel;
use App\Models\Section;
use App\Models\State;
use App\Models\User;
use App\Notifications\NewComplaintUpdate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;

class ComplaintController extends Controller
{
    public function index()
    {
        return view('officer.complaints.index')->with('complaints', 
        Complaint::whereIn('status', ['Pending','Reopened'])
        ->whereHas('assignments', function ($query) {
            $query->where('assigned_by_id', auth()->id());
        })
        ->get());
    }

    public function pick()
    {
        return view('officer.complaints.pick')->with('complaints', 
        Complaint::where('status', 'Closed')
                ->whereHas('assignments', function ($query) {
                    $query->where('assigned_by_id', auth()->id());
                })
                ->get());
    }

    public function create()
    {
        return view('officer.complaints.create')
            ->with('states', State::all())
            ->with('cities', City::all())
            ->with('districts', District::all())
            ->with('panels', Panel::all())
            ->with('categories', Category::all())
            ->with('departments', Department::all());
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'state' => 'required',
            'city' => 'required',
            'district' => 'required',
            'department' => 'required',
            'section' => 'required',
            'office' => 'required',
            'officer' => 'required',
            'title' => 'required',
            'detail' => 'required',
            'attachment' => 'required|file'
        ]);
    
        $filename = $request->title . '-' . date("d-m-Y") . '.' . $request->attachment->getClientOriginalExtension();
        Storage::disk('public')->put($filename, File::get($request->file('attachment')));
    
        // Create complaint
        $complaint = Complaint::create([
            'department_id' => $request->department,
            'section_id' => $request->section,
            'office_id' => $request->office,
            'user_id' => $request->officer,
            'title' => $request->title,
            'detail' => $request->detail,
            'reporting_user' => auth()->id()
        ]);
    
        // Attach file
        $complaint->attachments()->create([
            'attachment' => $filename
        ]);
    
        // Create complaint assignment
        $complaint->assignments()->create([
            'assigned_to_id' => $request->officer,
            'assigned_by_id' => auth()->id(),
            'assigned_at' => now()
        ]);
        
        //flash message
        // session()->flash('success', 'Complaint created successfully!');

        //redirect
        return redirect()->route('officer.complaints.index');
    }

    public function select(Request $request, Complaint $complaint)
    {
        
        $complaint->update(['user_id' => auth()->user()->id]);
        return redirect(route('officer.complaints.pick'));
    }

    public function show(Complaint $complaint)
    {
        $attachment = Attachment::where('complaint_id', $complaint->id)->first();
        return view('officer.complaints.show')
        ->with('complaint', $complaint)
        ->with('attachments', $attachment);
    }

    public function edit(Complaint $complaint)
    {
        $sections = Section::where('department_id', $complaint->department_id)->get();
        $offices = Office::where('section_id', $complaint->section_id)->get();

        $office_id = Office::where('section_id', $complaint->section_id)->pluck('id');
        $officers = User::whereIn('office_id', $office_id)->get();

        return view('officer.complaints.edit', compact('complaint', 'sections', 'offices', 'officers'));
    }

    public function update(Request $request, Complaint $complaint)
    {
        $data = $request->all();

        $data['reporting_user'] = auth()->id();
        $complaint->priority = $data['priority'];
        $complaint->status = $data['status'];
        $complaint->section_id = $data['section_id'];
        $complaint->office_id = $data['office_id'];
        $complaint->user_id = $data['user_id'];
        $complaint->reporting_user = auth()->id();

   
        $complaint->update($data);

        // Create complaint assignment
        $complaint->assignments()->create([
            'assigned_to_id' => $data['user_id'],
            'assigned_by_id' => auth()->id(),
            'assigned_at' => now()
        ]);

        //$complaint->guest->notify(new NewComplaintUpdate($complaint));

        return redirect(route('officer.complaints.index'));
    }

    public function getSection(Request $request) {
        $departmentId = $request->get('department_id');
        $sections = Section::where('department_id', $departmentId)->get();

        return response()->json([
            'sections' => $sections
        ]);
    }
    public function getOffice(Request $request) {
        $sectionId = $request->get('section_id');
        $offices = Office::where('section_id', $sectionId)->get();

        return response()->json([
            'offices' => $offices
        ]);
    }

    public function getOfficer(Request $request) {
        $officeId = $request->get('office_id');
        $officers = User::where('office_id', $officeId)->get();

        return response()->json([
            'officers' => $officers
        ]);
    }
}
