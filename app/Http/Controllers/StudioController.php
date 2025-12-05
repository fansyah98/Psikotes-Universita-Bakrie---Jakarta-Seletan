<?php

namespace App\Http\Controllers;

use App\Models\studio;
use Illuminate\Http\Request;

class StudioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $ResultStudio = Studio::all();
        return view('studio.index', compact('ResultStudio'));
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
    public function show(studio $studio)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(studio $studio)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, studio $studio)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(studio $studio)
    {
        //
    }
}
