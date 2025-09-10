<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\PracticeSession;

class PracticeController extends Controller
{
    public function showGesture()
    {
        $user = Auth::user();
        $script = 'Sampaikan perkenalan singkat selama 30 detik dengan ekspresi wajah yang jelas.';
        return view('practice.gesture-mimik', compact('user', 'script'));
    }

    public function store(Request $request)
    {
        // For now, accept request without requiring files (dummy analysis)
        $validated = $request->validate([
            'type' => 'required|in:gesture_mimik,voice',
            'script_text' => 'nullable|string',
            'save' => 'nullable|boolean',
        ]);

        $shouldSave = (bool) ($validated['save'] ?? false);

        $videoPath = null;
        $audioPath = null;
        if ($shouldSave) {
            // Optional saving when enabled; ignore if files not provided
            if ($request->file('video')) {
                $videoPath = $request->file('video')->store('practice/videos', 'public');
            }
            if ($request->file('audio')) {
                $audioPath = $request->file('audio')->store('practice/audios', 'public');
            }
        }

        // Placeholder scoring logic; later replace with AI service call
        // Dummy scoring & feedback for now
        $score = 82;
        $feedback = [
            'gesture' => 'Kontak mata bagus. Jaga postur dan tambahkan senyuman saat menyapa.',
            'voice' => 'Artikulasi jelas. Variasikan intonasi pada kalimat penting.',
        ];

        $session = PracticeSession::create([
            'user_id' => Auth::id(),
            'type' => $validated['type'],
            'script_text' => $validated['script_text'] ?? null,
            'video_path' => $videoPath,
            'audio_path' => $audioPath,
            'score' => $score,
            'feedback' => $feedback,
        ]);

        return response()->json([
            'message' => 'Latihan disimpan',
            'score' => $session->score,
            'feedback' => $session->feedback,
        ]);
    }
}
