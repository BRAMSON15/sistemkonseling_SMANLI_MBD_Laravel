<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\CounselingSession;
use App\Models\Questionnaire;
use App\Models\QuestionnaireSubmission;
use App\Models\SchoolClass;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function admin(Request $request): View
    {
        return view('admin.dashboardadmin', [
            'studentCount' => User::where('role', 'siswa')->count(),
            'counselorCount' => User::where('role', 'guru_bk')->count(),
            'riskCount' => QuestionnaireSubmission::whereIn('risk_level', ['sedang', 'tinggi'])->count(),
            'appointmentCount' => Appointment::count(),
            'classCount' => SchoolClass::count(),
            'questionnaireCount' => Questionnaire::where('is_active', true)->count(),
            'pendingCount' => Appointment::where('status', 'menunggu')->count(),
            'riskBreakdown' => [
                'rendah' => QuestionnaireSubmission::where('risk_level', 'rendah')->count(),
                'sedang' => QuestionnaireSubmission::where('risk_level', 'sedang')->count(),
                'tinggi' => QuestionnaireSubmission::where('risk_level', 'tinggi')->count(),
            ],
            'recentSubmissions' => QuestionnaireSubmission::with(['student.schoolClass', 'questionnaire'])->latest()->take(5)->get(),
            'recentAppointments' => Appointment::with(['student.schoolClass'])->latest()->take(5)->get(),
        ]);
    }

    public function guru(Request $request): View
    {
        return view('guruBK.dashboardguruBK', [
            'studentCount' => User::where('role', 'siswa')->count(),
            'riskCount' => QuestionnaireSubmission::whereIn('risk_level', ['sedang', 'tinggi'])->count(),
            'activeAppointmentCount' => Appointment::whereIn('status', ['menunggu', 'disetujui', 'reschedule'])->count(),
            'completedSessionCount' => CounselingSession::where('status', 'selesai')->count(),
            'riskBreakdown' => [
                'rendah' => QuestionnaireSubmission::where('risk_level', 'rendah')->count(),
                'sedang' => QuestionnaireSubmission::where('risk_level', 'sedang')->count(),
                'tinggi' => QuestionnaireSubmission::where('risk_level', 'tinggi')->count(),
            ],
            'pendingAppointments' => Appointment::with(['student.schoolClass'])->where('status', 'menunggu')->latest()->take(5)->get(),
            'submissions' => QuestionnaireSubmission::with(['student.schoolClass', 'questionnaire'])->latest()->take(8)->get(),
        ]);
    }
}
