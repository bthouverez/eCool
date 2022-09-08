<?php

namespace App\Http\Controllers\Collecte;

use App\Http\Controllers\Controller;
use App\Models\Collect\Envelope;
use Illuminate\Http\Request;

class EnvelopeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $envelopes = Envelope::all();
        return view('collect.envelopes.index', compact('envelopes'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Envelope  $envelope
     * @return \Illuminate\Http\Response
     */
    public function show(Envelope $envelope)
    {
        return view('collect.envelopes.show', compact('envelope'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Envelope  $envelope
     * @return \Illuminate\Http\Response
     */
    public function edit(Envelope $envelope)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Envelope  $envelope
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Envelope $envelope)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Envelope  $envelope
     * @return \Illuminate\Http\Response
     */
    public function destroy(Envelope $envelope)
    {
        //
    }
}
