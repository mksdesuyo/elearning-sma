<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $user = auth()->user();
    $role = $user->role?->role_name ?? 'Siswa';

    // 1. Check enrollment: get user's enrolled subjects with approval status
    $enrolledSubjects = $user->mataPelajarans()->withPivot('is_approved')->get()->keyBy('id');

    // 2. Retrieve subjects with teacher, class, and approved student count, filtered by role
    $subjectsQuery = \App\Models\MataPelajaran::with(['teacher', 'kelas'])
        ->withCount(['users as approved_students_count' => function ($q) {
            $q->whereHas('role', fn($r) => $r->where('role_name', 'Siswa'))
              ->where('is_approved', true);
        }]);

    if ($role === 'Guru') {
        $subjectsQuery->where('user_id', $user->id);
    } elseif ($role === 'Siswa') {
        $subjectsQuery->where('class_id', $user->class_id);
    }
    $subjects = $subjectsQuery->get();

    // 3. Materials and Tasks, filtered by role
    $materiQuery = \App\Models\Materi::with(['mataPelajaran', 'guru']);
    $tugasQuery = \App\Models\Tugas::with(['mataPelajaran', 'guru', 'pertanyaan']);

    if ($role === 'Guru') {
        // Guru sees materi/tugas for any subject they are the assigned teacher of
        $teacherSubjectIds = $subjects->pluck('id');
        $materiQuery->whereIn('subject_id', $teacherSubjectIds);
        $tugasQuery->whereIn('subject_id', $teacherSubjectIds);
    } elseif ($role === 'Siswa') {
        $approvedSubjectIds = $enrolledSubjects->where('pivot.is_approved', true)->pluck('id');
        $materiQuery->whereIn('subject_id', $approvedSubjectIds);
        $tugasQuery->whereIn('subject_id', $approvedSubjectIds);
    }
    $materi = $materiQuery->get();
    $tugas = $tugasQuery->latest()->get();

    // 4. Student submissions (for Guru/Admin)
    $submissions = collect();
    if ($role === 'Guru') {
        // Guru sees all submissions for assignments in subjects they teach
        $teacherSubjectIds = $subjects->pluck('id');
        $submissions = \App\Models\Pengumpulan::whereHas('assignment', function ($q) use ($teacherSubjectIds) {
            $q->whereIn('subject_id', $teacherSubjectIds);
        })->with(['assignment.mataPelajaran', 'user'])->latest()->get();
    } elseif ($role === 'Admin') {
        $submissions = \App\Models\Pengumpulan::with(['assignment.mataPelajaran', 'user'])->latest()->get();
    }

    // Student's own submissions (to display scores/submission status)
    $mySubmissions = [];
    $mySubmissionFiles = [];
    if ($role === 'Siswa') {
        $mySubmissions = \App\Models\Pengumpulan::where('user_id', $user->id)
            ->pluck('score', 'assignment_id')
            ->toArray();
            
        $mySubmissionFiles = \App\Models\Pengumpulan::where('user_id', $user->id)
            ->pluck('file_path', 'assignment_id')
            ->toArray();
    }

    // Retrieve all classes (needed for dropdown and users display)
    if ($role === 'Admin') {
        $classes = \App\Models\Kelas::withCount(['users', 'mataPelajarans'])->orderBy('sort_order', 'asc')->get();
    } else {
        $classes = \App\Models\Kelas::orderBy('sort_order', 'asc')->get();
    }

    // Retrieve all teachers (needed for Mata Pelajaran assignment)
    $teachers = \App\Models\User::whereHas('role', fn($q) => $q->where('role_name', 'Guru'))->get();
    
    // Retrieve all users (needed for Admin management panel)
    $users = collect();
    $roles = collect();
    if ($role === 'Admin') {
        $users = \App\Models\User::with(['role', 'kelas', 'taughtMataPelajarans'])
            ->orderBy('name', 'asc')
            ->get();
        $roles = \App\Models\Role::all();
    }

    return view('dashboard', compact(
        'subjects', 
        'enrolledSubjects', 
        'teachers',
        'materi', 
        'tugas', 
        'submissions', 
        'mySubmissions',
        'mySubmissionFiles',
        'role',
        'classes',
        'users',
        'roles'
    ));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // 1. Create/Update/Delete Mata Pelajaran (Admin/Guru)
    Route::post('/web/mata-pelajaran', function (Request $request) {
        if (!in_array(auth()->user()->role?->role_name, ['Admin', 'Guru'])) {
            abort(403);
        }
        $request->validate([
            'subject_name' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'user_id' => 'nullable|exists:users,id',
            'class_id' => 'nullable|exists:kelas,id',
        ]);

        \App\Models\MataPelajaran::create([
            'subject_name' => $request->subject_name,
            'deskripsi' => $request->deskripsi,
            'user_id' => $request->user_id,
            'class_id' => $request->class_id,
        ]);

        return redirect()->back()->with('status', 'class-created');
    })->name('web.mata-pelajaran.store');

    Route::put('/web/mata-pelajaran/{subject}', function (Request $request, \App\Models\MataPelajaran $subject) {
        $userRole = auth()->user()->role?->role_name;
        if ($userRole !== 'Admin' && ($userRole !== 'Guru' || $subject->user_id !== auth()->id())) {
            abort(403);
        }
        $request->validate([
            'subject_name' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'user_id' => 'nullable|exists:users,id',
            'class_id' => 'nullable|exists:kelas,id',
        ]);

        $subject->update([
            'subject_name' => $request->subject_name,
            'deskripsi' => $request->deskripsi,
            'user_id' => $request->user_id,
            'class_id' => $request->class_id,
        ]);

        return redirect()->back()->with('status', 'class-updated');
    })->name('web.mata-pelajaran.update');

    Route::delete('/web/mata-pelajaran/{subject}', function (\App\Models\MataPelajaran $subject) {
        $userRole = auth()->user()->role?->role_name;
        if ($userRole !== 'Admin' && ($userRole !== 'Guru' || $subject->user_id !== auth()->id())) {
            abort(403);
        }
        $subject->delete();
        return redirect()->back()->with('status', 'class-deleted');
    })->name('web.mata-pelajaran.destroy');

    // 2. Enroll in Mata Pelajaran (Siswa - requests are pending approval by default)
    Route::post('/web/enroll', function (Request $request) {
        $request->validate([
            'subject_id' => 'required|exists:mata_pelajarans,id',
        ]);

        auth()->user()->mataPelajarans()->syncWithoutDetaching([
            $request->subject_id => ['is_approved' => false]
        ]);

        return redirect()->back()->with('status', 'enroll-requested');
    })->name('web.enroll');

    // 2b. Approve/Reject Enrollment (Admin & Assigned Teacher)
    Route::post('/web/enroll/approve', function (Request $request) {
        $request->validate([
            'subject_id' => 'required|exists:mata_pelajarans,id',
            'user_id' => 'required|exists:users,id',
        ]);

        $subject = \App\Models\MataPelajaran::findOrFail($request->subject_id);

        $userRole = auth()->user()->role?->role_name;
        if ($userRole !== 'Admin' && auth()->id() !== $subject->user_id) {
            abort(403);
        }

        $subject->users()->updateExistingPivot($request->user_id, [
            'is_approved' => true
        ]);

        return redirect()->back()->with('status', 'enroll-approved');
    })->name('web.enroll.approve');

    Route::post('/web/enroll/reject', function (Request $request) {
        $request->validate([
            'subject_id' => 'required|exists:mata_pelajarans,id',
            'user_id' => 'required|exists:users,id',
        ]);

        $subject = \App\Models\MataPelajaran::findOrFail($request->subject_id);

        $userRole = auth()->user()->role?->role_name;
        if ($userRole !== 'Admin' && auth()->id() !== $subject->user_id) {
            abort(403);
        }

        $subject->users()->detach($request->user_id);

        return redirect()->back()->with('status', 'enroll-rejected');
    })->name('web.enroll.reject');

    // 3. Create/Upload Materi (Admin/Guru)
    Route::post('/web/materi', function (Request $request) {
        if (!in_array(auth()->user()->role?->role_name, ['Admin', 'Guru'])) {
            abort(403);
        }
        $request->validate([
            'subject_id' => 'required|exists:mata_pelajarans,id',
            'title' => 'required|string|max:255',
            'file' => 'required|file|max:20480',
        ]);

        $path = $request->file('file')->store('materi', 'public');

        \App\Models\Materi::create([
            'subject_id' => $request->subject_id,
            'title' => $request->title,
            'file_path' => $path,
            'user_id' => auth()->id(),
        ]);

        return redirect()->back()->with('status', 'material-uploaded');
    })->name('web.materi.store');

    // 3b. Update Materi (Admin/Guru who owns it)
    Route::put('/web/materi/{materi}', function (Request $request, \App\Models\Materi $materi) {
        $userRole = auth()->user()->role?->role_name;
        if ($userRole !== 'Admin' && ($userRole !== 'Guru' || $materi->user_id !== auth()->id())) {
            abort(403);
        }
        $request->validate([
            'title' => 'required|string|max:255',
            'subject_id' => 'required|exists:mata_pelajarans,id',
        ]);

        $materi->update([
            'title' => $request->title,
            'subject_id' => $request->subject_id,
        ]);

        return redirect()->back()->with('status', 'material-updated');
    })->name('web.materi.update');

    // 3c. Delete Materi (Admin/Guru who owns it)
    Route::delete('/web/materi/{materi}', function (\App\Models\Materi $materi) {
        $userRole = auth()->user()->role?->role_name;
        if ($userRole !== 'Admin' && ($userRole !== 'Guru' || $materi->user_id !== auth()->id())) {
            abort(403);
        }
        // Delete the file from storage too
        \Illuminate\Support\Facades\Storage::disk('public')->delete($materi->file_path);
        $materi->delete();
        return redirect()->back()->with('status', 'material-deleted');
    })->name('web.materi.destroy');

    // 4. Create Tugas (Admin/Guru)
    Route::post('/web/tugas', function (Request $request) {
        if (!in_array(auth()->user()->role?->role_name, ['Admin', 'Guru'])) {
            abort(403);
        }
        $request->validate([
            'subject_id' => 'required|exists:mata_pelajarans,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'type' => 'required|in:kuis,tugas_file',
            'due_date' => 'required|date',
            'questions' => 'nullable|array',
            'questions.*.question_text' => 'required_if:type,kuis|string',
            'questions.*.options' => 'required_if:type,kuis|array|min:2',
            'questions.*.options.*' => 'required|string',
            'questions.*.correct_answer' => 'required_if:type,kuis|string',
        ]);

        $tugas = \App\Models\Tugas::create([
            'subject_id' => $request->subject_id,
            'title' => $request->title,
            'description' => $request->description,
            'type' => $request->type,
            'due_date' => $request->due_date,
            'user_id' => auth()->id(),
        ]);

        if ($request->type === 'kuis' && $request->has('questions')) {
            foreach ($request->questions as $q) {
                $tugas->pertanyaan()->create([
                    'question_text' => $q['question_text'],
                    'options' => $q['options'],
                    'correct_answer' => $q['correct_answer'],
                ]);
            }
        }

        return redirect()->back()->with('status', 'task-created');
    })->name('web.tugas.store');

    // 4b. Update Tugas (Admin/Guru who owns it)
    Route::put('/web/tugas/{tugas}', function (Request $request, \App\Models\Tugas $tugas) {
        $userRole = auth()->user()->role?->role_name;
        if ($userRole !== 'Admin' && ($userRole !== 'Guru' || $tugas->user_id !== auth()->id())) {
            abort(403);
        }
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'due_date' => 'required|date',
        ]);

        $tugas->update([
            'title' => $request->title,
            'description' => $request->description,
            'due_date' => $request->due_date,
        ]);

        return redirect()->back()->with('status', 'task-updated');
    })->name('web.tugas.update');

    // 4c. Delete Tugas (Admin/Guru who owns it)
    Route::delete('/web/tugas/{tugas}', function (\App\Models\Tugas $tugas) {
        $userRole = auth()->user()->role?->role_name;
        if ($userRole !== 'Admin' && ($userRole !== 'Guru' || $tugas->user_id !== auth()->id())) {
            abort(403);
        }
        $tugas->delete();
        return redirect()->back()->with('status', 'task-deleted');
    })->name('web.tugas.destroy');

    // 5. Submit Tugas / Quiz (Student)
    Route::post('/web/submissions', function (Request $request) {
        $user = auth()->user();
        if ($user->role?->role_name !== 'Siswa') {
            abort(403);
        }
        $request->validate([
            'assignment_id' => 'required|exists:tugas,id',
            'file' => 'nullable|file|max:10240|required_if:type,tugas_file',
            'answers' => 'nullable|array',
        ]);

        $tugas = \App\Models\Tugas::findOrFail($request->assignment_id);

        if ($tugas->type === 'tugas_file') {
            $path = $request->file('file')->store('submissions', 'public');

            \App\Models\Pengumpulan::updateOrCreate(
                ['assignment_id' => $tugas->id, 'user_id' => $user->id],
                [
                    'file_path' => $path,
                    'submitted_at' => now(),
                    'score' => null,
                    'feedback' => null,
                ]
            );
        } else {
            // Quiz submission
            $questions = $tugas->pertanyaan;
            $correctCount = 0;
            $totalCount = $questions->count();
            
            $submission = \App\Models\Pengumpulan::updateOrCreate(
                ['assignment_id' => $tugas->id, 'user_id' => $user->id],
                [
                    'file_path' => null,
                    'submitted_at' => now(),
                    'score' => 0,
                    'feedback' => 'Quiz graded automatically',
                ]
            );

            $submission->submissionAnswers()->delete();

            $submittedAnswers = $request->input('answers', []);
            foreach ($questions as $question) {
                $selected = $submittedAnswers[$question->id] ?? '';
                if ($selected === $question->correct_answer) {
                    $correctCount++;
                }

                $submission->submissionAnswers()->create([
                    'question_id' => $question->id,
                    'selected_answer' => $selected,
                ]);
            }

            $score = $totalCount > 0 ? round(($correctCount / $totalCount) * 100) : 0;
            $submission->update(['score' => $score]);
        }

        return redirect()->back()->with('status', 'assignment-submitted');
    })->name('web.submissions.store');

    // 6. Grade Submission (Teacher)
    Route::post('/web/grade', function (Request $request) {
        if (!in_array(auth()->user()->role?->role_name, ['Admin', 'Guru'])) {
            abort(403);
        }
        $request->validate([
            'submission_id' => 'required|exists:pengumpulan,id',
            'nilai' => 'required|integer|min:0|max:100',
            'feedback' => 'nullable|string',
        ]);

        $submission = \App\Models\Pengumpulan::findOrFail($request->submission_id);
        $submission->update([
            'score' => $request->nilai,
            'feedback' => $request->feedback,
        ]);

        return redirect()->back()->with('status', 'submission-graded');
    })->name('web.grade');

    // 7. Admin Endpoint: Manage/Create Users
    Route::post('/web/users', function (Request $request) {
        if (auth()->user()->role?->role_name !== 'Admin') {
            abort(403);
        }
        $role = \App\Models\Role::findOrFail($request->role_id);

        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email',
            'password' => 'required|string|min:8',
            'role_id' => 'required|exists:roles,id',
            'class_id' => 'nullable|exists:kelas,id',
        ];

        if ($role->role_name === 'Siswa') {
            $rules['nis'] = 'required|string|max:50|unique:users,nis';
            $rules['class_id'] = 'required|exists:kelas,id';
        } else {
            $rules['nuptk'] = 'required|string|max:50|unique:users,nuptk';
        }

        $request->validate($rules);

        \App\Models\User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role_id' => $request->role_id,
            'class_id' => $role->role_name === 'Siswa' ? $request->class_id : null,
            'nis' => $role->role_name === 'Siswa' ? $request->nis : null,
            'nuptk' => $role->role_name !== 'Siswa' ? $request->nuptk : null,
        ]);

        return redirect()->back()->with('status', 'user-created');
    })->name('web.users.store');

    Route::put('/web/users/{user}', function (Request $request, \App\Models\User $user) {
        if (auth()->user()->role?->role_name !== 'Admin') {
            abort(403);
        }
        $role = \App\Models\Role::findOrFail($request->role_id);

        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:8',
            'role_id' => 'required|exists:roles,id',
            'class_id' => 'nullable|exists:kelas,id',
        ];

        if ($role->role_name === 'Siswa') {
            $rules['nis'] = 'required|string|max:50|unique:users,nis,' . $user->id;
            $rules['class_id'] = 'required|exists:kelas,id';
        } else {
            $rules['nuptk'] = 'required|string|max:50|unique:users,nuptk,' . $user->id;
        }

        $request->validate($rules);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'role_id' => $request->role_id,
            'class_id' => $role->role_name === 'Siswa' ? $request->class_id : null,
            'nis' => $role->role_name === 'Siswa' ? $request->nis : null,
            'nuptk' => $role->role_name !== 'Siswa' ? $request->nuptk : null,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->back()->with('status', 'user-updated');
    })->name('web.users.update');

    Route::delete('/web/users/{user}', function (\App\Models\User $user) {
        if (auth()->user()->role?->role_name !== 'Admin') {
            abort(403);
        }
        if (auth()->id() === $user->id) {
            return redirect()->back()->withErrors(['error' => 'Anda tidak bisa menghapus akun Anda sendiri.']);
        }

        $user->delete();

        return redirect()->back()->with('status', 'user-deleted');
    })->name('web.users.destroy');

    // 6. Classroom Management (Admin only)
    Route::post('/web/kelas', function (Request $request) {
        if (auth()->user()->role?->role_name !== 'Admin') {
            abort(403);
        }
        $request->validate([
            'class_name' => 'required|string|max:255|unique:kelas,class_name',
            'wali_kelas_id' => 'nullable|exists:users,id',
        ]);

        $maxOrder = \App\Models\Kelas::max('sort_order') ?? 0;

        \App\Models\Kelas::create([
            'class_name' => $request->class_name,
            'wali_kelas_id' => $request->wali_kelas_id,
            'sort_order' => $maxOrder + 1,
        ]);

        return redirect()->back()->with('status', 'class-created-admin');
    })->name('web.kelas.store');

    Route::put('/web/kelas/{kelas}', function (Request $request, \App\Models\Kelas $kelas) {
        if (auth()->user()->role?->role_name !== 'Admin') {
            abort(403);
        }
        $request->validate([
            'class_name' => 'required|string|max:255|unique:kelas,class_name,' . $kelas->id,
            'wali_kelas_id' => 'nullable|exists:users,id',
        ]);

        $kelas->update([
            'class_name' => $request->class_name,
            'wali_kelas_id' => $request->wali_kelas_id,
        ]);

        return redirect()->back()->with('status', 'class-updated-admin');
    })->name('web.kelas.update');

    Route::delete('/web/kelas/{kelas}', function (\App\Models\Kelas $kelas) {
        if (auth()->user()->role?->role_name !== 'Admin') {
            abort(403);
        }
        
        $kelas->delete();

        return redirect()->back()->with('status', 'class-deleted-admin');
    })->name('web.kelas.destroy');

    Route::post('/web/kelas/{kelas}/move', function (Request $request, \App\Models\Kelas $kelas) {
        if (auth()->user()->role?->role_name !== 'Admin') {
            abort(403);
        }
        $request->validate([
            'direction' => 'required|in:up,down',
        ]);

        // Re-sequence all classes sequentially before swapping to guarantee unique incremental integers.
        $classes = \App\Models\Kelas::orderBy('sort_order', 'asc')->orderBy('id', 'asc')->get();
        $order = 1;
        foreach ($classes as $c) {
            $c->update(['sort_order' => $order++]);
        }

        // Refresh model instances to load the re-sequenced sort_order
        $kelas->refresh();
        $currentOrder = $kelas->sort_order;
        $direction = $request->direction;

        if ($direction === 'up') {
            $swapWith = \App\Models\Kelas::where('sort_order', '<', $currentOrder)
                ->orderBy('sort_order', 'desc')
                ->first();
        } else {
            $swapWith = \App\Models\Kelas::where('sort_order', '>', $currentOrder)
                ->orderBy('sort_order', 'asc')
                ->first();
        }

        if ($swapWith) {
            $kelas->update(['sort_order' => $swapWith->sort_order]);
            $swapWith->update(['sort_order' => $currentOrder]);
            return redirect()->back()->with('status', 'class-ordered-admin');
        }

        return redirect()->back();
    })->name('web.kelas.move');
});

require __DIR__.'/auth.php';
