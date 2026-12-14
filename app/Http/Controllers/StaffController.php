<?php

namespace App\Http\Controllers;

use App\Models\Staff;
use App\Models\Service;
use Illuminate\Http\Request;
use App\Enums\StaffStatus;
use Illuminate\Validation\Rules\Enum;
class StaffController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $selectedServiceIds = session('selected.service_ids',[]);
        $selectedServices = Service::whereIn('id',$selectedServiceIds)->get();
        $staff_s = Staff::where('status',StaffStatus::Active)->get();
        return view('menu.staff',['staff_s' => $staff_s, 'selectedServices' => $selectedServices]);
    }

    public function introduce(){
        $staff_s = Staff::where('status',StaffStatus::Active)->get();
        
        return view('home.staff_intro', ['staff_s' => $staff_s]);
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Staff $staff)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Staff $staff)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Staff $staff)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Staff $staff)
    {
        //
    }
}
