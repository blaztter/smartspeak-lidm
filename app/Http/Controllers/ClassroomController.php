<?php

namespace App\Http\Controllers;

use App\Models\Classroom;
use App\Models\Assignment;
use Illuminate\Http\Request;
use App\Models\Submission;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ClassroomController extends Controller
{
    public function store(Request $request)
    {
        $this->authorizeTeacher();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'capacity' => 'required|integer|min:1|max:1000',
        ]);

        $code = strtoupper(Str::random(6));
        while (Classroom::where('code', $code)->exists()) {
            $code = strtoupper(Str::random(6));
        }

        $classroom = Classroom::create([
            'teacher_id' => Auth::id(),
            'name' => $validated['name'],
            'capacity' => $validated['capacity'],
            'code' => $code,
        ]);

        return back()->with('status', 'Kelas berhasil dibuat: ' . $classroom->name . ' (Kode: ' . $classroom->code . ')');
    }

    public function join(Request $request)
    {
        $request->validate([
            'code' => 'required|string|exists:classrooms,code',
        ], [
            'code.exists' => 'Kode kelas tidak ditemukan.',
        ]);

        $classroom = Classroom::where('code', $request->code)->firstOrFail();
        $classroom->students()->syncWithoutDetaching([Auth::id()]);

        return back()->with('status', 'Berhasil bergabung ke kelas: ' . $classroom->name);
    }

    private function authorizeTeacher(): void
    {
        if (Auth::user()->user_type !== 'teacher') {
            abort(403);
        }
    }

    public function show(Classroom $classroom)
    {
        $user = Auth::user();
        $classroom->load(['teacher', 'students']);
        $assignments = Assignment::where('classroom_id', $classroom->id)->latest()->get();
        return view('dashboard.classroom-show', compact('user', 'classroom', 'assignments'));
    }

    public function storeAssignment(Request $request, Classroom $classroom)
    {
        $this->authorizeTeacher();

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'deadline_at' => 'nullable|date',
        ]);

        $assignment = Assignment::create([
            'classroom_id' => $classroom->id,
            'teacher_id' => Auth::id(),
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'deadline_at' => $validated['deadline_at'] ?? null,
        ]);

        return back()->with('status', 'Tugas dibuat: ' . $assignment->title);
    }

    public function submitAssignment(Request $request, Assignment $assignment)
    {
        $request->validate([
            'file' => 'required|file|mimes:pdf,doc,docx,ppt,pptx,zip,mp4,mp3,wav|max:20480',
        ], [
            'file.mimes' => 'Format file tidak didukung. Gunakan: pdf/doc/docx/ppt/pptx/zip/mp4/mp3/wav',
            'file.max' => 'Ukuran file maksimal 20MB.',
        ]);

        if ($assignment->deadline_at && now()->greaterThan($assignment->deadline_at)) {
            return back()->withErrors('Deadline sudah lewat, tidak dapat mengumpulkan.');
        }

        $path = $request->file('file')->store('submissions', 'public');

        Submission::updateOrCreate(
            ['assignment_id' => $assignment->id, 'student_id' => Auth::id()],
            ['file_path' => $path, 'submitted_at' => now()]
        );

        return back()->with('status', 'Tugas berhasil dikumpulkan.');
    }

    public function gradeSubmission(Request $request, Submission $submission)
    {
        $this->authorizeTeacher();
        $validated = $request->validate([
            'score' => 'required|integer|min:0|max:100',
            'feedback' => 'nullable|string',
        ]);
        $submission->update($validated);
        return back()->with('status', 'Nilai tersimpan.');
    }
}
