<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\CounselingSession;
use App\Models\Questionnaire;
use App\Models\QuestionnaireSubmission;
use App\Models\SchoolClass;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_application_shows_the_landing_page(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Deteksi dini');
        $response->assertSee('5 Tahap Layanan Konseling');
        $response->assertSee('Simulasi Klasifikasi Skor Sistem');
        $response->assertSee('Portal Siswa');
        $response->assertSee('Portal Guru BK');
        $response->assertSee('Portal Administrator');
        $response->assertSee(route('login'));
    }

    public function test_login_page_renders_properly(): void
    {
        $response = $this->get('/login');

        $response->assertOk();
        $response->assertSee('Masuk ke Sistem Konseling');
        $response->assertSee('Akun Demo');
    }

    public function test_guest_cannot_open_the_admin_dashboard(): void
    {
        $response = $this->get('/admin/dashboard');

        $response->assertRedirect(route('login'));
    }

    public function test_demo_admin_can_login_and_open_all_admin_pages(): void
    {
        $admin = User::create([
            'name' => 'Administrator',
            'email' => 'admin@sman5mbd.sch.id',
            'identifier' => 'ADMIN001',
            'role' => 'admin',
            'password' => Hash::make('password'),
        ]);

        $response = $this->post('/login', [
            'username' => 'admin@sman5mbd.sch.id',
            'password' => 'password',
        ]);

        $response->assertRedirect(route('admin.dashboard'));

        $dashboardResponse = $this->actingAs($admin)->get('/admin/dashboard');

        $dashboardResponse
            ->assertOk()
            ->assertSee('Dashboard Admin')
            ->assertSee('Rekapitulasi Indikasi Deteksi Dini');

        $dashboardResponse->assertSee('href="'.route('admin.dashboard').'"', false);
        $dashboardResponse->assertSee('href="'.route('admin.users').'"', false);
        $dashboardResponse->assertSee('href="'.route('admin.classes').'"', false);
        $dashboardResponse->assertSee('href="'.route('admin.questionnaires').'"', false);

        $this->actingAs($admin)->get('/dashboard/admin')
            ->assertRedirect('/admin/dashboard');

        $this->actingAs($admin)->get(route('admin.users'))
            ->assertOk()
            ->assertSee('Kelola Pengguna');

        $this->actingAs($admin)->get(route('admin.classes'))
            ->assertOk()
            ->assertSee('Kelola Data Kelas');

        $this->actingAs($admin)->get(route('admin.questionnaires'))
            ->assertOk()
            ->assertSee('Kelola Instrumen Deteksi Dini');
    }

    public function test_guru_bk_pages_render_real_data(): void
    {
        $class = SchoolClass::create(['name' => 'XII IPA 1', 'level' => 'SMA']);

        $guru = User::create([
            'name' => 'Ibu Maya S.Pd',
            'email' => 'bk@sman5mbd.sch.id',
            'identifier' => 'BK001',
            'role' => 'guru_bk',
            'password' => Hash::make('password'),
        ]);

        $student = User::create([
            'name' => 'Siswa Uji',
            'email' => 'siswa@sman5mbd.sch.id',
            'identifier' => '1234567890',
            'role' => 'siswa',
            'class_id' => $class->id,
            'password' => Hash::make('password'),
        ]);

        $questionnaire = Questionnaire::create([
            'title' => 'Skrining Akademik dan Psikososial',
            'description' => 'Instrumen awal',
            'is_active' => true,
        ]);

        QuestionnaireSubmission::create([
            'questionnaire_id' => $questionnaire->id,
            'student_id' => $student->id,
            'total_score' => 18,
            'risk_level' => 'sedang',
            'answers' => [],
        ]);

        $appointment = Appointment::create([
            'student_id' => $student->id,
            'counselor_id' => $guru->id,
            'scheduled_at' => now()->addDay(),
            'type' => 'akademik',
            'reason' => 'Sulit fokus saat pelajaran berlangsung.',
            'status' => 'selesai',
        ]);

        CounselingSession::create([
            'appointment_id' => $appointment->id,
            'student_id' => $student->id,
            'counselor_id' => $guru->id,
            'summary' => 'Siswa dibimbing membuat jadwal belajar terstruktur.',
            'follow_up' => 'Evaluasi ulang dua minggu mendatang.',
            'status' => 'selesai',
        ]);

        $this->actingAs($guru)->get(route('guru.dashboard'))
            ->assertOk()
            ->assertSee('Ibu Maya S.Pd')
            ->assertSee('Siswa Uji')
            ->assertSee('Distribusi Indikasi Skrining');

        $this->actingAs($guru)->get(route('guru.students', ['risk' => 'sedang']))
            ->assertOk()
            ->assertSee('Data Konseli')
            ->assertSee('Siswa Uji');

        $this->actingAs($guru)->get(route('guru.screenings', ['risk' => 'sedang']))
            ->assertOk()
            ->assertSee('Pemantauan Deteksi Dini Siswa')
            ->assertSee('Siswa Uji');

        $this->actingAs($guru)->get(route('guru.appointments'))
            ->assertOk()
            ->assertSee('Pengajuan, Jadwal')
            ->assertSee('Sulit fokus saat pelajaran berlangsung.');

        $this->actingAs($guru)->get(route('guru.reports'))
            ->assertOk()
            ->assertSee('Laporan Sesi')
            ->assertSee('Siswa dibimbing membuat jadwal belajar terstruktur.');
    }

    public function test_student_dashboard_renders_properly(): void
    {
        $class = SchoolClass::create(['name' => 'XI IPS 2', 'level' => 'SMA']);

        $student = User::create([
            'name' => 'Andi Pratama',
            'email' => 'andi@sman5mbd.sch.id',
            'identifier' => '9876543210',
            'role' => 'siswa',
            'class_id' => $class->id,
            'password' => Hash::make('password'),
        ]);

        $this->actingAs($student)->get(route('student.dashboard'))
            ->assertOk()
            ->assertSee('Andi Pratama')
            ->assertSee('Kuesioner Deteksi Dini')
            ->assertSee('Ajukan Jadwal Konseling')
            ->assertSee('Riwayat Pengajuan');
    }
}
