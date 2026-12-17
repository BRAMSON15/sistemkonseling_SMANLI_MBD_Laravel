<?php

namespace App\Http\Controllers;

use App\Models\Questionnaire;
use App\Models\SchoolClass;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function users(): View
    {
        return view('admin.users', [
            'users' => User::with('schoolClass')->latest()->paginate(20),
            'classes' => SchoolClass::orderBy('name')->get(),
        ]);
    }

    public function storeUser(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'identifier' => ['required', 'string', 'max:30', 'unique:users,identifier'],
            'role' => ['required', 'in:admin,guru_bk,siswa'],
            'class_id' => ['nullable', 'exists:school_classes,id'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        $validated['password'] = Hash::make($validated['password']);
        User::create($validated);

        return back()->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function classes(): View
    {
        return view('admin.classes', [
            'classes' => SchoolClass::withCount('students')->orderBy('name')->get(),
        ]);
    }

    public function storeClass(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:school_classes,name'],
            'level' => ['nullable', 'string', 'max:50'],
        ]);

        SchoolClass::create($validated);

        return back()->with('success', 'Data kelas berhasil ditambahkan.');
    }

    public function questionnaires(): View
    {
        return view('admin.questionnaires', [
            'questionnaires' => Questionnaire::withCount('questions')->latest()->get(),
        ]);
    }

    public function storeQuestionnaire(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);

        Questionnaire::create([...$validated, 'is_active' => true]);

        return back()->with('success', 'Instrumen deteksi berhasil ditambahkan.');
    }
}
