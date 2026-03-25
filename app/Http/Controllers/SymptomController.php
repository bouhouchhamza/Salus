<?php

namespace App\Http\Controllers;

use App\Models\Symptom;
use Illuminate\Http\Request;

class SymptomController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $user = $request->user();;
        $symptoms = $user->symptoms;

        return response()->json([
            'success' => true,
            'data' => $symptoms,
            'message' => 'Symptoms retrieved successfully'
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    // public function create()
    // {
    //     //
    // }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'severe' => 'required|in:mild,moderate,serve',
            'description' => 'required|nullable|string',
            'date_recorded' => 'required|date',
            'notes' => 'required|nullable|string',
        ]);
        $symptom = $request->user()->symptoms()->create([
            'name' => $request->name,
            'severe' => $request->severe,
            'description' => $request->description,
            'date_recorded' => $request->date_recorded,
            'notes' => $request->notes,
        ]);
        return response()->json([
            'success' => true,
            'data' => $symptom,
            'message' => 'Symptom created successfully',
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, $id)
    {
        $symptom = Symptom::where('id', $id)->where('user_id', $request->user()->id)->first();
        if (!$symptom) {
            return response()->json([
                'success' => false,
                'message' => 'Symptom not found',
            ], 404);
        }
        return response()->json([
            'success' => true,
            'data' => $symptom,
            'message' => 'Symptom retrieved successfully',
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    // public function edit(Symptom $symptom)
    // {
    //     //
    // }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $symptom = Symptom::where('id', $id)->where('user_id', $request->user()->id)->first();

        if (!$symptom) {
            return response()->json([
                'success' => false,
                'message' => 'Symptom not found',
            ], 404);
        }
        $request->validate([
            'name' => 'sometimes|string',
            'severe' => 'sometimes|in:mild,moderate,serve',
            'description' => 'nullable|string',
            'date_recorded' => 'sometimes|date',
            'notes' => 'nullable|string',
        ]);
        $symptom->update($request->all());
        return response()->json([
            'success' => true,
            'data' => $symptom,
            'message' => 'Symptom update successfully'
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, $id)
    {
        $symptom = Symptom::where('id', $id)->where('user_id', $request->user()->id)->first();

        if (!$symptom) {
            return response()->json([
                'success' => false,
                'message' => 'Symptom not found'
            ], 404);
        }
        $symptom->delete();
        return response()->json([
            'success' => true,
            'message' => 'Symptom deleted successfully'
        ]);
    }
}
