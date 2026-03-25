<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Doctor;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class AppointmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $appointments = Appointment::where('user_id', $request->user()->id)->get();
        return response()->json([
            'success' => true,
            'data' => $appointments->load('doctor'),
            'message' => 'Appointments retrieved successfully',
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request) {}

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request->validate([
            'doctor_id' => 'required|exists:doctors,id',
            'appointment_date' => 'required|date|after:now',
            'status' => 'required|in:pending,confirmed,cancelled',
            'notes' => 'nullable|string',
        ]);

        $availlable_days = Doctor::find($request->doctor_id)->value('available_days');
        $requested_day_name = Carbon::parse($request->appointment_date)->locale("fr")->isoFormat("dddd");

        if (!str_contains($availlable_days, $requested_day_name)) {
            return response()->json([
                'success' => false,
                'data' => null,
                'message' => 'requsted day is  not availlable for the doctor chosed'
            ], 401);
        }
        $appointment = Appointment::create([
            'user_id' => $request->user()->id,
            'doctor_id' => $request->doctor_id,
            'appointment_date' => $request->appointment_date,
            'status' => $request->status,
            'notes' => $request->notes,
        ]);
        return response()->json([
            'success' => true,
            'data' => $appointment,
            'message' => 'Appointment created succeffgully'
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, $id)
    {
        $appointment = Appointment::where('id', $id)->where('user_id', $request->user()->id)->first();
        if (!$appointment) {
            return response()->json([
                'success' => false,
                'message' => 'Appointment not found'
            ], 404);
        }
        return response()->json([
            'success' => true,
            'data' => $appointment,
            'message' => 'Appointment retrieved successfully'
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Appointment $appointment)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request,  $id)
    {
        $appointment = Appointment::where('id', $id)->where('user_id', $request->user()->id)->first();
        if (!$appointment) {
            return response()->json([
                'success' => false,
                'message' => 'Appointment not found'
            ], 404);
        }
        $request->validate([
            'doctor_id' => 'sometimes|exists:doctors,id',
            'appointment_date' => 'sometimes|date|after:now',
            'status' => 'sometimes|in:pending,confirmed,cancelled',
            'notes' => 'nullable|string',
        ]);
        $availlable_days = Doctor::find($request->doctor_id)->value('available_days');
        $requested_day_name = Carbon::parse($request->appointment_date)->locale("fr")->isoFormat("dddd");

        if (!str_contains($availlable_days, $requested_day_name)) {
            return response()->json([
                'success' => false,
                'data' => null,
                'message' => 'requsted day is  not availlable for the doctor chosed'
            ], 401);
        }
        $appointment->update($request->all());
        return response()->json([
            'success' => true,
            'data' => $appointment,
            'message' => 'Appointment updated successfully'
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, $id)
    {
        $appointment = Appointment::where('id', $id)->where('user_id', $request->user()->id)->first();
        if (!$appointment) {
            return response()->json([
                'success' => false,
                'message' => 'Appointment not found',
            ], 404);
        }
        $appointment->delete();
        return response()->json([
            'success' => true,
            'message' => 'Appointment deleted successfully'
        ]);
    }
}
