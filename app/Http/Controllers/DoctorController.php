<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use Illuminate\Http\Request;

class DoctorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $doctors = Doctor::all();
        return response()->json([
            'success' => true,
            'data' => $doctors,
            'message' => 'Doctors retrieved successfully'
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    // public function create()
    // {
    //     //
    // }

    // /**
    //  * Store a newly created resource in storage.
    //  */
    // public function store(Request $request)
    // {
    //     //
    // }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $doctor = Doctor::find($id);

        if (!$doctor) {
            return response()->json([
                'success' => false,
                'data' => [],
                'message' => 'no doctor found'
            ], 404);
        }
        return response()->json([
            'success' => true,
            'data' => $doctor,
            'message' => 'doctor data'
        ]);
    }
    public function search(Request $request)
    {
        $query = Doctor::query();
        if ($request->speciality) {
            $query->where('specialty', $request->specialty);
        }
        if ($request->city) {
            $query->where('city', $request->city);
        }
        $doctors = $query->get();

        return response()->json([
            'success' => true,
            'data' => $doctors,
            'message' => 'Search results'
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    // public function edit(Doctor $doctor)
    // {
    //     //
    // }

    // /**
    //  * Update the specified resource in storage.
    //  */
    // public function update(Request $request, Doctor $doctor)
    // {
    //     //
    // }

    // /**
    //  * Remove the specified resource from storage.
    //  */
    // public function destroy(Doctor $doctor)
    // {
    //     //
    // }
}
