<?php

namespace Database\Seeders;

use App\Models\Answer;
use App\Models\Question;
use App\Models\Questionnaire;
use App\Models\SchoolClass;
use App\Models\User as AppUser;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $class = SchoolClass::create(['name' => 'XII IPA 1', 'level' => 'SMA']);

        AppUser::updateOrCreate(
            ['email' => 'admin@sman5mbd.sch.id'],
            [
                'name' => 'Administrator',
                'identifier' => 'ADMIN001',
                'role' => 'admin',
                'password' => Hash::make('password'),
            ],
        );

        AppUser::updateOrCreate(
            ['email' => 'bk@sman5mbd.sch.id'],
            [
                'name' => 'Ibu Maya S.Pd',
                'identifier' => 'BK001',
                'role' => 'guru_bk',
                'password' => Hash::make('password'),
            ],
        );

        AppUser::updateOrCreate(
            ['email' => 'siswa@sman5mbd.sch.id'],
            [
                'name' => 'Siswa Contoh',
                'identifier' => '1234567890',
                'role' => 'siswa',
                'class_id' => $class->id,
                'password' => Hash::make('password'),
            ],
        );

        $questionnaire = Questionnaire::updateOrCreate(
            ['title' => 'Skrining Akademik dan Psikososial'],
            [
                'description' => 'Instrumen awal untuk mengidentifikasi kebutuhan akademik dan psikososial siswa.',
                'is_active' => true,
            ],
        );

        $items = [
            'Saya kesulitan memahami materi pelajaran yang dijelaskan.',
            'Saya mengalami kesulitan berkonsentrasi saat belajar.',
            'Saya merasa cemas atau khawatir berlebihan.',
            'Saya merasa tidak bersemangat menjalani kegiatan sekolah.',
            'Saya mengalami perundungan atau perlakuan tidak menyenangkan.',
            'Saya sulit bergaul atau berkomunikasi dengan teman.',
            'Saya mengalami gangguan tidur atau istirahat.',
            'Saya merasa terbebani dengan tugas dan ujian.',
            'Saya tidak nyaman bertanya kepada guru atau konselor.',
            'Saya membutuhkan dukungan untuk mengatasi masalah pribadi atau sekolah.',
        ];

        foreach ($items as $index => $text) {
            $question = Question::updateOrCreate(
                ['questionnaire_id' => $questionnaire->id, 'order' => $index + 1],
                ['text' => $text],
            );

            foreach ([['Tidak pernah', 0], ['Kadang-kadang', 1], ['Sering', 2], ['Selalu', 3]] as $answer) {
                Answer::updateOrCreate(
                    ['question_id' => $question->id, 'text' => $answer[0]],
                    ['score' => $answer[1]],
                );
            }
        }
    }
}
