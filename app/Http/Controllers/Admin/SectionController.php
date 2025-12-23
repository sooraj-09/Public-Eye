<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Section;
use Random\Engine\Secure;

class SectionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $section = Section::all();
        return view('admin.section.index')
            ->with('sections', $section);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $departments = Department::where('status', Department::STATUS_ACTIVE)->get();
        return view('admin.section.create', compact('departments'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'department_id' => 'required',
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:sections,section_code',
            'description' => 'nullable|string',
            'status' => 'required|in:1,0',
        ]);
    
        Section::create([
            'title' => $request->name,
            'section_code' => $request->code,
            'description' => $request->description,
            'status' => $request->status,
            'department_id' => $request->department_id
        ]);
    
        return redirect()->route('admin.section.index')->with('success', 'Section created successfully.');   
    }
    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $section = Section::with('department')->findOrFail($id);
        return view('admin.section.show', compact('section'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $section = Section::findOrFail($id);
        $departments = Department::all();
        return view('admin.section.edit', compact('section', 'departments'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'department_id' => 'required',
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50',
            'description' => 'nullable|string',
            'status' => 'required|in:1,0',
        ]);
    
        $section = Section::findOrFail($id);
    
        $section->title = $request->name;
        $section->section_code = $request->code;
        $section->description = $request->description;
        $section->status = $request->status ?? 0;
    
        $section->save();
    
        return redirect()->route('admin.section.index')->with('success', 'Section updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $section = Section::find($id);
        if(empty($section)) {
            return redirect()->route('admin.section.index')->with('success', "Section doesn't exit.");   
        }
        $section->delete();
        return redirect()->route('admin.section.index')->with('success', 'Section deleted successfully.');   
    }
}
