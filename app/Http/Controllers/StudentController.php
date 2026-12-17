<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Questionnaire;
use App\Models\QuestionnaireSubmission;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudentController extends Controller
{
    public function dashboard(Request $request): View
    {
        $student = $request->user();

        return view('siswa.index', [
            'latestResult' => $student->questionnaireSubmissions()->latest()->first(),
            'submissionCount' => $student->questionnaireSubmissions()->count(),
            'appointments' => $student->appointments()->with(['session', 'counselor'])->latest()->get(),
            'questionnaire' => Questionnaire::with(['questions' => fn ($query) => $query->orderBy('order'), 'questions.answers'])->where('is_active', true)->first(),
        ]);
    }

    public function submitScreening(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'questionnaire_id' => ['required', 'exists:questionnaires,id'],
            'answers' => ['required', 'array'],
        ]);

        $questionnaire = Questionnaire::findOrFail($validated['questionnaire_id']);
        $totalScore = 0;
        $answerDetails = [];

        foreach ($questionnaire->questions as $question) {
            $answerId = (int) ($validated['answers'][$question->id] ?? 0);
            $answer = $question->answers()->find($answerId);
            abort_unless($answer, 422, 'Jawaban kuesioner tidak valid.');
            $totalScore += $answer->score;
            $answerDetails[$question->id] = [
                'answer_id' => $answer->id,
                'answer' => $answer->text,
                'score' => $answer->score,
            ];
        }

        $riskLevel = $totalScore >= 24 ? 'tinggi' : ($totalScore >= 12 ? 'sedang' : 'rendah');

        QuestionnaireSubmission::create([
            'questionnaire_id' => $questionnaire->id,
            'student_id' => $request->user()->id,
            'total_score' => $totalScore,
            'risk_level' => $riskLevel,
            'answers' => $answerDetails,
        ]);

        return redirect()->route('student.dashboard')->with('success', 'Kuesioner berhasil disimpan. Tingkat indikasi: '.$riskLevel.'.');
    }

    public function storeAppointment(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'scheduled_at' => ['required', 'date', 'after:now'],
            'type' => ['required', 'in:akademik,psikososial,pribadi,lainnya'],
            'reason' => ['required', 'string', 'min:10', 'max:2000'],
        ]);

        Appointment::create([
            ...$validated,
            'student_id' => $request->user()->id,
            'status' => 'menunggu',
        ]);

        return redirect()->route('student.dashboard')->with('success', 'Pengajuan konseling berhasil dikirim.');
    }
}
