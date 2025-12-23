<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Department;
use Laracasts\Flash\Flash;

class DepartmentController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('admin.department.index')
            ->with('departments', Department::all());
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create() {
        return view('admin.department.create');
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
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:departments,department_code',
            'description' => 'nullable|string',
            'status' => 'required|in:1,0',
        ]);
    
        Department::create([
            'department_title' => $request->name,
            'department_code' => $request->code,
            'description' => $request->description,
            'status' => $request->status,
        ]);
        return redirect()->route('admin.department.index');   
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $department = Department::find($id);
        return view('admin.department.show')->with('department', $department);   
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $department = Department::find($id);
        return view('admin.department.edit')->with('department', $department);   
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
            'name' => 'required|string|max:255',
            'code' => 'nullable|string|max:50|unique:departments,department_code,' . $id,
            'description' => 'nullable|string',
            'status' => 'nullable|boolean',
        ]);
    
        $department = Department::findOrFail($id);
    
        $department->department_title = $request->name;
        $department->department_code = $request->code;
        $department->description = $request->description;
        $department->status = $request->status ?? 0;
    
        $department->save();
    
        return redirect()->route('admin.department.index')->with('success', 'Department updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $department = Department::find($id);
        if(empty($department)) {
            return redirect()->route('admin.department.index')->with('success', "Department doesn't exit.");   
        }
        $department->delete();
        return redirect()->route('admin.department.index')->with('success', 'Department deleted successfully.');   
    }
}
