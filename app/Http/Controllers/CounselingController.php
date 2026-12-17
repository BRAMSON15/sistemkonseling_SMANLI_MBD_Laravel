<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\CounselingSession;
use App\Models\QuestionnaireSubmission;
use App\Models\SchoolClass;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CounselingController extends Controller
{
    public function students(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $classId = $request->query('class_id');
        $risk = $request->query('risk');

        $query = User::query()
            ->where('role', 'siswa')
            ->with([
                'schoolClass',
                'questionnaireSubmissions' => fn ($submissionQuery) => $submissionQuery->latest(),
            ])
            ->withCount(['appointments', 'questionnaireSubmissions']);

        if ($search !== '') {
            $query->where(function ($subQuery) use ($search): void {
                $subQuery->where('name', 'like', "%{$search}%")
                    ->orWhere('identifier', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($classId) {
            $query->where('class_id', $classId);
        }

        $students = $query->orderBy('name')->get();

        if (in_array($risk, ['rendah', 'sedang', 'tinggi'], true)) {
            $students = $students->filter(
                fn (User $student): bool => $student->questionnaireSubmissions->first()?->risk_level === $risk,
            )->values();
        }

        return view('guruBK.students', [
            'students' => $students,
            'classes' => SchoolClass::orderBy('name')->get(),
            'filters' => [
                'search' => $search,
                'class_id' => $classId,
                'risk' => $risk,
            ],
        ]);
    }

    public function screenings(Request $request): View
    {
        $risk = $request->query('risk');
        $search = trim((string) $request->query('search', ''));

        $query = QuestionnaireSubmission::with(['student.schoolClass', 'questionnaire.questions'])
            ->latest();

        if (in_array($risk, ['rendah', 'sedang', 'tinggi'], true)) {
            $query->where('risk_level', $risk);
        }

        if ($search !== '') {
            $query->whereHas('student', function ($studentQuery) use ($search): void {
                $studentQuery->where('name', 'like', "%{$search}%")
                    ->orWhere('identifier', 'like', "%{$search}%");
            });
        }

        return view('guruBK.screenings', [
            'submissions' => $query->get(),
            'counts' => [
                'all' => QuestionnaireSubmission::count(),
                'rendah' => QuestionnaireSubmission::where('risk_level', 'rendah')->count(),
                'sedang' => QuestionnaireSubmission::where('risk_level', 'sedang')->count(),
                'tinggi' => QuestionnaireSubmission::where('risk_level', 'tinggi')->count(),
            ],
            'filters' => [
                'risk' => $risk,
                'search' => $search,
            ],
        ]);
    }

    public function appointments(Request $request): View
    {
        $status = $request->query('status');
        $query = Appointment::with(['student.schoolClass', 'counselor', 'session'])->latest();

        if (in_array($status, ['menunggu', 'disetujui', 'reschedule', 'ditolak', 'selesai'], true)) {
            $query->where('status', $status);
        }

        return view('guruBK.appointments', [
            'appointments' => $query->get(),
            'activeStatus' => $status,
            'statusCounts' => [
                'all' => Appointment::count(),
                'menunggu' => Appointment::where('status', 'menunggu')->count(),
                'disetujui' => Appointment::where('status', 'disetujui')->count(),
                'reschedule' => Appointment::where('status', 'reschedule')->count(),
                'selesai' => Appointment::where('status', 'selesai')->count(),
            ],
        ]);
    }

    public function updateAppointment(Request $request, Appointment $appointment): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:disetujui,ditolak,reschedule'],
            'scheduled_at' => ['nullable', 'date', 'after:now'],
            'staff_note' => ['nullable', 'string', 'max:2000'],
        ]);

        $appointment->update([
            'status' => $validated['status'],
            'scheduled_at' => $validated['scheduled_at'] ?? $appointment->scheduled_at,
            'staff_note' => $validated['staff_note'] ?? null,
            'counselor_id' => $request->user()->id,
        ]);

        return back()->with('success', 'Status jadwal konseling diperbarui.');
    }

    public function complete(Request $request, Appointment $appointment): RedirectResponse
    {
        $validated = $request->validate([
            'summary' => ['required', 'string', 'min:10', 'max:5000'],
            'follow_up' => ['nullable', 'string', 'max:5000'],
        ]);

        CounselingSession::updateOrCreate(
            ['appointment_id' => $appointment->id],
            [
                'student_id' => $appointment->student_id,
                'counselor_id' => $request->user()->id,
                'summary' => $validated['summary'],
                'follow_up' => $validated['follow_up'] ?? null,
                'status' => 'selesai',
            ],
        );

        $appointment->update(['status' => 'selesai']);

        return back()->with('success', 'Sesi konseling dan tindak lanjut berhasil disimpan.');
    }

    public function reports(Request $request): View
    {
        $type = $request->query('type');

        $query = CounselingSession::with(['student.schoolClass', 'counselor', 'appointment'])
            ->latest();

        if (in_array($type, ['akademik', 'psikososial', 'pribadi', 'lainnya'], true)) {
            $query->whereHas('appointment', function ($appointmentQuery) use ($type): void {
                $appointmentQuery->where('type', $type);
            });
        }

        return view('guruBK.reports', [
            'sessions' => $query->get(),
            'activeType' => $type,
            'typeCounts' => [
                'akademik' => Appointment::where('type', 'akademik')->count(),
                'psikososial' => Appointment::where('type', 'psikososial')->count(),
                'pribadi' => Appointment::where('type', 'pribadi')->count(),
                'lainnya' => Appointment::where('type', 'lainnya')->count(),
            ],
            'riskCounts' => [
                'rendah' => QuestionnaireSubmission::where('risk_level', 'rendah')->count(),
                'sedang' => QuestionnaireSubmission::where('risk_level', 'sedang')->count(),
                'tinggi' => QuestionnaireSubmission::where('risk_level', 'tinggi')->count(),
            ],
        ]);
    }
}
