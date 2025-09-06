<?php

namespace App\Http\Controllers;

use App\Models\OnDutyOfficers;
use Illuminate\Http\Request;

class OnDutyOfficersController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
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
    public function show(OnDutyOfficers $onDutyOfficers)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(OnDutyOfficers $onDutyOfficers)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, OnDutyOfficers $onDutyOfficers)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(OnDutyOfficers $onDutyOfficers)
    {
        //
    }

    public function assign(Request $request, OnDutyOfficers $onDutyOfficers)
    {
        // Assign the officer to the specified duty
    }
}
