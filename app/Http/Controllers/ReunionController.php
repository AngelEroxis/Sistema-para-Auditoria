<?php

namespace App\Http\Controllers;

use App\Models\Reunion;
use Illuminate\Http\Request;

class ReunionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $reunion_url = Reunion::all();
        return view('reunion.index',compact('reunion_url'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $array = [
            "<iframe allow='camera; microphone; fullscreen; display-capture; autoplay' src='https://meet.jit.si/LateFarmersDoubtNicely' style='height: 100%; width: 100%; border: 0px;'></iframe>",
            "<iframe allow='camera; microphone; fullscreen; display-capture; autoplay' src='https://meet.jit.si/ApparentCirculationsGuessSpecifically' style='height: 100%; width: 100%; border: 0px;'></iframe>",
            "<iframe allow='camera; microphone; fullscreen; display-capture; autoplay' src='https://meet.jit.si/UnwrittenCirculationsGuessSpecifically' style='height: 100%; width: 100%; border: 0px;'></iframe>",
        ];
        //random del 0 al 2
        $random = rand(0,2);
        Reunion::create([
            'reunion' => $array[$random],
        ]);
        return redirect()->route('reunion.index');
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
     * @param  \App\Models\Reunion  $reunion
     * @return \Illuminate\Http\Response
     */
    public function show($reunion)
    {
        $reunion_url = Reunion::find($reunion)->get();
        return view('reunion.index',compact('reunion_url'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Reunion  $reunion
     * @return \Illuminate\Http\Response
     */
    public function edit(Reunion $reunion)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Reunion  $reunion
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Reunion $reunion)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Reunion  $reunion
     * @return \Illuminate\Http\Response
     */
    public function destroy($reunion)
    {
        Reunion::find($reunion)->delete();
        return redirect()->route('reunion.index');
    }
}
