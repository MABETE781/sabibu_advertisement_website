<?php

namespace App\Http\Controllers;

use App\Chatbot;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ChatbotController extends Controller
{
    public function message(Request $request, Chatbot $chatbot): JsonResponse
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:500'],
            'locale' => ['required', Rule::in(array_keys(config('sabibu.chatbot')))],
        ]);

        return response()->json([
            'answer' => $chatbot->answer($validated['message'], $validated['locale']),
        ]);
    }
}
