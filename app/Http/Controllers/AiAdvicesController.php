<?php

namespace App\Http\Controllers;

use App\Models\ai_advices;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;

class AiAdvicesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        //

        $advices=$request->user()->aiAdvices;
        return response()->json([
            'success' => true,
            'data' => $advices,
            'message' => 'doctor data'
        ]);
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

        $user_symptoms = join(PHP_EOL, $request->user()->symptoms()->pluck("name")->toArray());
        // return response()->json($user_symptoms);

        $prompt = "
            User symptoms:
            $user_symptoms
            Provide general wellness advice, not medical diagnosis.
        ";
        $response = Http::withHeaders([
            'x-goog-api-key' => env("Gemini_API_KEY"),
            "Content-Type" => "application/json",
            "Accept" => "application/json"
        ])
            ->post('https://generativelanguage.googleapis.com/v1beta/models/gemini-3-flash-preview:generateContent', [
                'contents' => [
                    [
                        'parts' => [
                            [
                                'text' => $prompt,
                            ],
                        ],
                    ],
                ],
            ]);

        if ($response->successful()) {
            $data = $response->json();

            $answer = $data['candidates'][0]['content']['parts'][0]['text'] ?? 'No answer found';
            $request->user()->aiAdvices()->create([
                "advice" => $answer,
                "generated_at" => now()
            ]);

            return response()->json([
                'answer' => $answer,
            ]);
        }

        return response()->json([
            'message' => 'Request failed',
            'status' => $response->status(),
            'error' => $response->body(),
        ], $response->status());
    }

    /**
     * Display the specified resource.
     */
    public function show(ai_advices $ai_advices)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ai_advices $ai_advices)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ai_advices $ai_advices)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ai_advices $ai_advices)
    {
        //
    }
}
