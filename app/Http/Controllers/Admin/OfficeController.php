<?php

namespace App\Http\Controllers\Admin;

use App\Models\City;
use App\Models\Department;
use App\Models\District;
use App\Models\Section;
use App\Models\State;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Office;
use App\Models\User;
use Illuminate\Support\Facades\Hash;


class OfficeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $office = Office::all();
        return view('admin.office.index')
            ->with('offices', $office);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $departments = Department::where('status', Department::STATUS_ACTIVE)->get(); // or ->all() if no filtering needed
        $cities = City::all();
        $districts = District::all();
        $states = State::all();
        $sections = Section::all();
        
        return view('admin.office.create')->with([
            'departments' => $departments,
            'cities' => $cities,
            'districts' => $districts,
            'states' => $states,
            'sections' => $sections
        ]);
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
            'section_id' => 'required',
            'state_id' => 'required',
            'district_id' => 'required',
            'city_id' => 'required',
            'name' => 'required|string|max:255',
            'username' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'mobile_number' => ['required', 'digits:10', 'unique:users,mobile'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);
       
        $office = Office::create([
            'title' => $request->name,
            'section_id' => $request->section_id,
            'department_id' => $request->department_id,
            'status' => 1,
            'city' => $request->city_id,
            'district' => $request->district_id,
            'state' => $request->state_id,
            'address' => $request->address
        ]);

        User::create([
            'username' => $request->username,
            'name'=> $request->name,
            'email' => $request->email,
            'mobile' => $request->mobile_number,
            'password' => Hash::make($request->password),
            'is_verified' => true,
            'role' => 'officer',
            'office_id' => $office->id
        ]);

        return redirect()->route('admin.office.index')->with('success', 'Office created successfully.');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $office = Office::with(['city', 'district', 'state', 'department', 'section'])->findOrFail($id);
        return view('admin.office.show', compact('office'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $office = Office::findOrFail($id);

        return view('admin.office.edit', [
            'office' => $office,
            'cities' => City::all(),
            'districts' => District::all(),
            'states' => State::all(),
            'departments' => Department::all(),
            'sections' => Section::all(),
        ]);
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
            'address' => 'required|string',
            'city_id' => 'required|exists:cities,id',
            'district_id' => 'required|exists:districts,id',
            'state_id' => 'required|exists:states,id',
            'department_id' => 'required|exists:departments,id',
            'section_id' => 'required|exists:sections,id'
        ]);
    
        $office = Office::findOrFail($id);
        $office->update([
            'name' => $request->name,
            'address' => $request->address,
            'city_id' => $request->city_id,
            'district_id' => $request->district_id,
            'state_id' => $request->state_id,
            'department_id' => $request->department_id,
            'section_id' => $request->section_id
        ]);
    
        return redirect()->route('admin.office.index')->with('success', 'Office updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $office = Office::findOrFail($id);
        $office->delete();

        return redirect()->route('admin.office.index')->with('success', 'Office deleted successfully.');
    }
}
