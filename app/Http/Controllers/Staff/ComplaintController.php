<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Department;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use Illuminate\Http\Request;
use App\Models\Complaint;
use App\Models\Guest;
use App\Models\State;
use App\Models\City;
use App\Models\District;
use App\Models\Panel;
use App\Models\Category;
use App\Models\Attachment;
use App\Models\ComplaintAssignments;
use App\Models\Office;
use App\Models\Section;
use App\Models\User;

class ComplaintController extends Controller
{

    public function index()
    {
        $complaints = Complaint::whereIn('status', ['Pending','Reopened'])
        ->whereHas('assignments', function ($query) {
            $query->where('assigned_by_id', auth()->id());
        })
        ->get();

        return view('staff.complaints.index', compact('complaints'));
    }
    public function pick()
    {
        $complaints = Complaint::where('status', 'Closed')
        ->whereHas('assignments', function ($query) {
            $query->where('assigned_by_id', auth()->id());
        })
        ->get();

        return view('staff.complaints.pluck', compact('complaints'));
    }

    public function show(Complaint $complaint)
    {
        $attachment = Attachment::where('complaint_id', $complaint->id)->first();
        return view('staff.complaints.show')->with('complaint', $complaint)->with('attachments', $attachment);
    }

    public function create()
    {
        return view('staff.complaints.create')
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
        return redirect()->route('staff.complaints.index');
    }

    public function edit(Complaint $complaint)
    {
        $attachment = Attachment::where('complaint_id', $complaint->id)->first();
        return view('staff.complaints.edit')
            ->with('complaint', $complaint)
            ->with('complaints', Complaint::all())
            ->with('attachments', $attachment);
    }

    public function search(Request $request)
    {
        $search = Complaint::where("uuid", "like", "%".$request->uuid."%")->get();

        dd($search);
        return view('guest.index')->with('uuid', Complaint::where("uuid", $uuid)->get());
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

    public function update(Request $request, $id) // assuming $id is passed from the route
    {
        $this->validate($request, [
            'title' => 'required',
            'detail' => 'required',
            'attachment' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:2048'
        ]);

        // Find the existing complaint
        $complaint = Complaint::findOrFail($id);

        // Update the complaint
        $complaint->update([
            'title' => $request->title,
            'detail' => $request->detail,
            'reporting_user' => auth()->id(),
            'office_id' => $request->office_id
        ]);

        // If there's a new file uploaded, handle the attachment update
        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $filename = $request->title . '-' . date("d-m-Y") . '.' . $file->getClientOriginalExtension();
            Storage::disk('public')->put($filename, File::get($file));

            // Update or create the attachment record
            $complaint->attachments()->updateOrCreate(
                ['complaint_id' => $complaint->id],
                ['attachment' => $filename]
            );
        }

        return redirect()->route('staff.complaints.index')->with('success', 'Complaint updated successfully.');
    }

    public function reopen($id) {
        $complaint = Complaint::findOrFail($id);

        $complaint->update([
            'status' => 'Reopened'
        ]);
        return redirect()->route('staff.complaints.index')->with('success', 'Complaint Status updated successfully.');
    }
}
