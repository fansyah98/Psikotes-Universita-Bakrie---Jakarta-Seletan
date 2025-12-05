<?php

namespace App\Http\Controllers;
use App\Models\Flim;   // ← WAJIB ADA INI
use Illuminate\Http\Request;


class FlimController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $ResultFlim = Flim::all();
        return view('flim.index',compact('ResultFlim'));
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
    public function show(Flim $flim)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Flim $flim)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Flim $flim)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Flim $flim)
    {
        //
    }
}
