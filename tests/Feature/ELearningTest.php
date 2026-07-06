<?php

use App\Models\User;
use App\Models\Role;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\Tugas;
use App\Models\Pengumpulan;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    // Seed roles
    Role::firstOrCreate(['role_name' => 'Admin']);
    Role::firstOrCreate(['role_name' => 'Guru']);
    Role::firstOrCreate(['role_name' => 'Siswa']);

    // Seed classes
    $this->class10 = Kelas::firstOrCreate(['class_name' => '10-A']);
});

test('admin can register a new user with class', function () {
    $admin = User::factory()->create([
        'role_id' => Role::where('role_name', 'Admin')->first()->id,
    ]);

    $siswaRole = Role::where('role_name', 'Siswa')->first();

    $response = $this->actingAs($admin)
        ->post(route('web.users.store'), [
            'name' => 'New Student',
            'email' => 'newstudent@elearning.test',
            'password' => 'password123',
            'role_id' => $siswaRole->id,
            'class_id' => $this->class10->id,
            'nis' => '123456789',
        ]);

    $response->assertSessionHasNoErrors();
    $response->assertRedirect();
    
    $this->assertDatabaseHas('users', [
        'email' => 'newstudent@elearning.test',
        'class_id' => $this->class10->id,
    ]);
});

test('admin can update user details', function () {
    $admin = User::factory()->create([
        'role_id' => Role::where('role_name', 'Admin')->first()->id,
    ]);

    $student = User::factory()->create([
        'role_id' => Role::where('role_name', 'Siswa')->first()->id,
        'class_id' => $this->class10->id,
    ]);

    $guruRole = Role::where('role_name', 'Guru')->first();

    $response = $this->actingAs($admin)
        ->put(route('web.users.update', $student), [
            'name' => 'Updated Name',
            'email' => 'updated@elearning.test',
            'role_id' => $guruRole->id,
            'class_id' => null,
            'nuptk' => '987654321',
        ]);

    $response->assertSessionHasNoErrors();
    $response->assertRedirect();

    $this->assertDatabaseHas('users', [
        'id' => $student->id,
        'name' => 'Updated Name',
        'email' => 'updated@elearning.test',
        'role_id' => $guruRole->id,
        'class_id' => null,
    ]);
});

test('admin can delete user', function () {
    $admin = User::factory()->create([
        'role_id' => Role::where('role_name', 'Admin')->first()->id,
    ]);

    $student = User::factory()->create([
        'role_id' => Role::where('role_name', 'Siswa')->first()->id,
    ]);

    $response = $this->actingAs($admin)
        ->delete(route('web.users.destroy', $student));

    $response->assertSessionHasNoErrors();
    $response->assertRedirect();

    $this->assertDatabaseMissing('users', [
        'id' => $student->id,
    ]);
});

test('admin cannot delete themselves', function () {
    $admin = User::factory()->create([
        'role_id' => Role::where('role_name', 'Admin')->first()->id,
    ]);

    $response = $this->actingAs($admin)
        ->delete(route('web.users.destroy', $admin));

    $response->assertSessionHasErrors();
    
    $this->assertDatabaseHas('users', [
        'id' => $admin->id,
    ]);
});

test('siswa enrollment in mata pelajaran is pending and can be approved or rejected', function () {
    $siswa = User::factory()->create([
        'role_id' => Role::where('role_name', 'Siswa')->first()->id,
        'class_id' => $this->class10->id,
    ]);

    $guru = User::factory()->create([
        'role_id' => Role::where('role_name', 'Guru')->first()->id,
    ]);

    $subject = MataPelajaran::create([
        'subject_name' => 'Fisika Dasar',
        'deskripsi' => 'Belajar Fisika',
        'user_id' => $guru->id,
    ]);

    // Student requests to join
    $response = $this->actingAs($siswa)
        ->post(route('web.enroll'), [
            'subject_id' => $subject->id,
        ]);

    $response->assertSessionHasNoErrors();
    $this->assertTrue($siswa->mataPelajarans->contains($subject->id));
    $this->assertFalse((bool)$siswa->mataPelajarans()->where('subject_id', $subject->id)->first()->pivot->is_approved);

    // Teacher approves
    $response2 = $this->actingAs($guru)
        ->post(route('web.enroll.approve'), [
            'subject_id' => $subject->id,
            'user_id' => $siswa->id,
        ]);

    $response2->assertSessionHasNoErrors();
    $this->assertTrue((bool)$siswa->mataPelajarans()->where('subject_id', $subject->id)->first()->pivot->is_approved);

    // Teacher rejects (detaches)
    $response3 = $this->actingAs($guru)
        ->post(route('web.enroll.reject'), [
            'subject_id' => $subject->id,
            'user_id' => $siswa->id,
        ]);

    $response3->assertSessionHasNoErrors();
    $siswa->refresh();
    $this->assertFalse($siswa->mataPelajarans->contains($subject->id));
});

test('guru can upload materi', function () {
    Storage::fake('public');

    $guru = User::factory()->create([
        'role_id' => Role::where('role_name', 'Guru')->first()->id,
    ]);

    $subject = MataPelajaran::create([
        'subject_name' => 'Kimia Organik',
    ]);

    $file = UploadedFile::fake()->create('document.pdf', 100);

    $response = $this->actingAs($guru)
        ->post(route('web.materi.store'), [
            'subject_id' => $subject->id,
            'title' => 'Materi Alkana',
            'file' => $file,
        ]);

    $response->assertSessionHasNoErrors();
    $this->assertDatabaseHas('materi', [
        'title' => 'Materi Alkana',
        'subject_id' => $subject->id,
        'user_id' => $guru->id,
    ]);
});

test('quiz auto grading on submission', function () {
    $guru = User::factory()->create([
        'role_id' => Role::where('role_name', 'Guru')->first()->id,
    ]);

    $siswa = User::factory()->create([
        'role_id' => Role::where('role_name', 'Siswa')->first()->id,
    ]);

    $subject = MataPelajaran::create([
        'subject_name' => 'Sejarah',
    ]);

    // Create a quiz tugas
    $tugas = Tugas::create([
        'subject_id' => $subject->id,
        'title' => 'Kuis Kemerdekaan',
        'description' => 'Kerjakan kuis dengan benar',
        'type' => 'kuis',
        'due_date' => now()->addDays(2),
        'user_id' => $guru->id,
    ]);

    // Add questions
    $q1 = $tugas->pertanyaan()->create([
        'question_text' => 'Tahun berapa Indonesia merdeka?',
        'options' => ['1945', '1950', '1940', '1960'],
        'correct_answer' => '1945',
    ]);

    $q2 = $tugas->pertanyaan()->create([
        'question_text' => 'Siapa presiden pertama Indonesia?',
        'options' => ['Soekarno', 'Hatta', 'Suharto', 'Habibie'],
        'correct_answer' => 'Soekarno',
    ]);

    // Submit answers: 1 correct, 1 wrong
    $response = $this->actingAs($siswa)
        ->post(route('web.submissions.store'), [
            'assignment_id' => $tugas->id,
            'answers' => [
                $q1->id => '1945',       // Correct
                $q2->id => 'Hatta',      // Wrong (should be Soekarno)
            ]
        ]);

    $response->assertSessionHasNoErrors();
    
    $submission = Pengumpulan::where('assignment_id', $tugas->id)
        ->where('user_id', $siswa->id)
        ->first();

    expect($submission)->not->toBeNull()
        ->and($submission->score)->toBe(50) // 1 out of 2 correct = 50%
        ->and($submission->submissionAnswers->count())->toBe(2);
});

test('admin can create subject and assign teacher', function () {
    $admin = User::factory()->create([
        'role_id' => Role::where('role_name', 'Admin')->first()->id,
    ]);
    
    $guru = User::factory()->create([
        'role_id' => Role::where('role_name', 'Guru')->first()->id,
    ]);

    $response = $this->actingAs($admin)
        ->post(route('web.mata-pelajaran.store'), [
            'subject_name' => 'Fisika Kuantum',
            'deskripsi' => 'Pengenalan Fisika Kuantum',
            'user_id' => $guru->id,
        ]);

    $response->assertSessionHasNoErrors();
    $response->assertRedirect();

    $this->assertDatabaseHas('mata_pelajarans', [
        'subject_name' => 'Fisika Kuantum',
        'user_id' => $guru->id,
    ]);
});

test('admin or guru can update subject', function () {
    $admin = User::factory()->create([
        'role_id' => Role::where('role_name', 'Admin')->first()->id,
    ]);
    
    $guru = User::factory()->create([
        'role_id' => Role::where('role_name', 'Guru')->first()->id,
    ]);

    $subject = MataPelajaran::create([
        'subject_name' => 'Original Subject',
        'deskripsi' => 'Original Desc',
    ]);

    $response = $this->actingAs($admin)
        ->put(route('web.mata-pelajaran.update', $subject), [
            'subject_name' => 'Updated Subject Name',
            'deskripsi' => 'Updated Desc',
            'user_id' => $guru->id,
        ]);

    $response->assertSessionHasNoErrors();
    $response->assertRedirect();

    $this->assertDatabaseHas('mata_pelajarans', [
        'id' => $subject->id,
        'subject_name' => 'Updated Subject Name',
        'deskripsi' => 'Updated Desc',
        'user_id' => $guru->id,
    ]);
});

test('admin or guru can delete subject', function () {
    $admin = User::factory()->create([
        'role_id' => Role::where('role_name', 'Admin')->first()->id,
    ]);

    $subject = MataPelajaran::create([
        'subject_name' => 'To Be Deleted',
    ]);

    $response = $this->actingAs($admin)
        ->delete(route('web.mata-pelajaran.destroy', $subject));

    $response->assertSessionHasNoErrors();
    $response->assertRedirect();

    $this->assertDatabaseMissing('mata_pelajarans', [
        'id' => $subject->id,
    ]);
});

test('guru cannot edit or delete another teachers subject', function () {
    $guru1 = User::factory()->create([
        'role_id' => Role::where('role_name', 'Guru')->first()->id,
    ]);
    
    $guru2 = User::factory()->create([
        'role_id' => Role::where('role_name', 'Guru')->first()->id,
    ]);

    $subject = MataPelajaran::create([
        'subject_name' => 'Fisika Guru 1',
        'user_id' => $guru1->id,
    ]);

    // Guru 2 attempts to edit
    $responseUpdate = $this->actingAs($guru2)
        ->put(route('web.mata-pelajaran.update', $subject), [
            'subject_name' => 'Hacked Subject',
        ]);
    $responseUpdate->assertStatus(403);

    // Guru 2 attempts to delete
    $responseDelete = $this->actingAs($guru2)
        ->delete(route('web.mata-pelajaran.destroy', $subject));
    $responseDelete->assertStatus(403);
});

test('guru dashboard queries are isolated to own subjects materials tasks and submissions', function () {
    $guru1 = User::factory()->create([
        'role_id' => Role::where('role_name', 'Guru')->first()->id,
    ]);
    
    $guru2 = User::factory()->create([
        'role_id' => Role::where('role_name', 'Guru')->first()->id,
    ]);

    $subject1 = MataPelajaran::create([
        'subject_name' => 'Math Guru 1',
        'user_id' => $guru1->id,
    ]);

    $subject2 = MataPelajaran::create([
        'subject_name' => 'English Guru 2',
        'user_id' => $guru2->id,
    ]);

    $materi1 = \App\Models\Materi::create([
        'subject_id' => $subject1->id,
        'title' => 'Materi 1',
        'file_path' => 'materi1.pdf',
        'user_id' => $guru1->id,
    ]);

    $materi2 = \App\Models\Materi::create([
        'subject_id' => $subject2->id,
        'title' => 'Materi 2',
        'file_path' => 'materi2.pdf',
        'user_id' => $guru2->id,
    ]);

    $response = $this->actingAs($guru1)->get(route('dashboard'));
    $response->assertStatus(200);

    $subjectsPassed = $response->viewData('subjects');
    $materiPassed = $response->viewData('materi');

    $this->assertTrue($subjectsPassed->contains($subject1->id));
    $this->assertFalse($subjectsPassed->contains($subject2->id));
    $this->assertTrue($materiPassed->contains($materi1->id));
    $this->assertFalse($materiPassed->contains($materi2->id));
});

test('siswa can only see subjects matching their class', function () {
    $class11 = Kelas::firstOrCreate(['class_name' => '11-B']);

    $siswa = User::factory()->create([
        'role_id' => Role::where('role_name', 'Siswa')->first()->id,
        'class_id' => $this->class10->id,
    ]);

    $subject10 = MataPelajaran::create([
        'subject_name' => 'Subject Class 10',
        'class_id' => $this->class10->id,
    ]);

    $subject11 = MataPelajaran::create([
        'subject_name' => 'Subject Class 11',
        'class_id' => $class11->id,
    ]);

    $response = $this->actingAs($siswa)->get(route('dashboard'));
    $response->assertStatus(200);

    $subjectsPassed = $response->viewData('subjects');

    $this->assertTrue($subjectsPassed->contains($subject10->id));
    $this->assertFalse($subjectsPassed->contains($subject11->id));
});

test('siswa cannot see materials or tasks of subjects they are not approved for', function () {
    $siswa = User::factory()->create([
        'role_id' => Role::where('role_name', 'Siswa')->first()->id,
        'class_id' => $this->class10->id,
    ]);

    $guru = User::factory()->create([
        'role_id' => Role::where('role_name', 'Guru')->first()->id,
    ]);

    $subject = MataPelajaran::create([
        'subject_name' => 'Kelas Kita',
        'class_id' => $this->class10->id,
    ]);

    $materi = \App\Models\Materi::create([
        'subject_id' => $subject->id,
        'title' => 'Materi Rahasia',
        'file_path' => 'materi.pdf',
        'user_id' => $guru->id,
    ]);

    // Student not enrolled yet
    $response1 = $this->actingAs($siswa)->get(route('dashboard'));
    $this->assertFalse($response1->viewData('materi')->contains($materi->id));

    // Student requests enrollment (pending approval)
    $siswa->mataPelajarans()->attach($subject->id, ['is_approved' => false]);
    $response2 = $this->actingAs($siswa)->get(route('dashboard'));
    $this->assertFalse($response2->viewData('materi')->contains($materi->id));

    // Student approved
    $siswa->mataPelajarans()->updateExistingPivot($subject->id, ['is_approved' => true]);
    $response3 = $this->actingAs($siswa)->get(route('dashboard'));
    $this->assertTrue($response3->viewData('materi')->contains($materi->id));
});

test('admin can create class', function () {
    $admin = User::factory()->create([
        'role_id' => Role::where('role_name', 'Admin')->first()->id,
    ]);

    $response = $this->actingAs($admin)
        ->post(route('web.kelas.store'), [
            'class_name' => '12-IPA-3',
        ]);

    $response->assertSessionHasNoErrors();
    $response->assertRedirect();

    $this->assertDatabaseHas('kelas', [
        'class_name' => '12-IPA-3',
    ]);
});

test('admin can update class', function () {
    $admin = User::factory()->create([
        'role_id' => Role::where('role_name', 'Admin')->first()->id,
    ]);

    $kelas = Kelas::create(['class_name' => '10-C']);

    $response = $this->actingAs($admin)
        ->put(route('web.kelas.update', $kelas), [
            'class_name' => '10-C-Updated',
        ]);

    $response->assertSessionHasNoErrors();
    $response->assertRedirect();

    $this->assertDatabaseHas('kelas', [
        'id' => $kelas->id,
        'class_name' => '10-C-Updated',
    ]);
});

test('admin can delete class', function () {
    $admin = User::factory()->create([
        'role_id' => Role::where('role_name', 'Admin')->first()->id,
    ]);

    $kelas = Kelas::create(['class_name' => '11-D']);

    $response = $this->actingAs($admin)
        ->delete(route('web.kelas.destroy', $kelas));

    $response->assertSessionHasNoErrors();
    $response->assertRedirect();

    $this->assertDatabaseMissing('kelas', [
        'id' => $kelas->id,
    ]);
});

test('non admin cannot access class management endpoints', function () {
    $guru = User::factory()->create([
        'role_id' => Role::where('role_name', 'Guru')->first()->id,
    ]);

    $kelas = Kelas::create(['class_name' => '12-IPS-1']);

    // Create
    $this->actingAs($guru)
        ->post(route('web.kelas.store'), ['class_name' => 'New Class'])
        ->assertStatus(403);

    // Update
    $this->actingAs($guru)
        ->put(route('web.kelas.update', $kelas), ['class_name' => 'Updated'])
        ->assertStatus(403);

    // Delete
    $this->actingAs($guru)
        ->delete(route('web.kelas.destroy', $kelas))
        ->assertStatus(403);
});

test('admin can create user with nis or nuptk', function () {
    $admin = User::factory()->create([
        'role_id' => Role::where('role_name', 'Admin')->first()->id,
    ]);

    $siswaRole = Role::where('role_name', 'Siswa')->first();

    $response = $this->actingAs($admin)
        ->post(route('web.users.store'), [
            'name' => 'Siswa Baru',
            'email' => 'siswabaru@elearning.test',
            'password' => 'password123',
            'role_id' => $siswaRole->id,
            'class_id' => $this->class10->id,
            'nis' => 'NIS12345',
        ]);

    $response->assertSessionHasNoErrors();
    $this->assertDatabaseHas('users', [
        'email' => 'siswabaru@elearning.test',
        'nis' => 'NIS12345',
    ]);
});

test('admin can update user with nis or nuptk', function () {
    $admin = User::factory()->create([
        'role_id' => Role::where('role_name', 'Admin')->first()->id,
    ]);

    $guruRole = Role::where('role_name', 'Guru')->first();
    $guru = User::factory()->create([
        'role_id' => $guruRole->id,
    ]);

    $response = $this->actingAs($admin)
        ->put(route('web.users.update', $guru), [
            'name' => 'Guru Updated',
            'email' => $guru->email,
            'role_id' => $guruRole->id,
            'nuptk' => 'NUPTK999',
        ]);

    $response->assertSessionHasNoErrors();
    $this->assertDatabaseHas('users', [
        'id' => $guru->id,
        'nuptk' => 'NUPTK999',
    ]);
});

test('admin can move class order up and down', function () {
    $admin = User::factory()->create([
        'role_id' => Role::where('role_name', 'Admin')->first()->id,
    ]);

    $kelasA = Kelas::create(['class_name' => 'Kelas A', 'sort_order' => 10]);
    $kelasB = Kelas::create(['class_name' => 'Kelas B', 'sort_order' => 20]);

    // Move class B up (swaps B and A)
    $response = $this->actingAs($admin)
        ->post(route('web.kelas.move', $kelasB), [
            'direction' => 'up',
        ]);

    $response->assertSessionHasNoErrors();
    
    $kelasA->refresh();
    $kelasB->refresh();

    $this->assertTrue($kelasB->sort_order < $kelasA->sort_order);
});

test('admin can sort users by name', function () {
    $admin = User::factory()->create([
        'role_id' => Role::where('role_name', 'Admin')->first()->id,
    ]);

    // Create user A and Z
    User::factory()->create(['name' => 'Abdi', 'email' => 'abdi@test.com']);
    User::factory()->create(['name' => 'Zul', 'email' => 'zul@test.com']);

    // Sort A-Z
    $responseAsc = $this->actingAs($admin)->get(route('dashboard') . '?sort_name=asc&active_tab=users');
    $usersAsc = $responseAsc->viewData('users')->pluck('name');
    
    // Find positions of Abdi and Zul
    $posAbdiAsc = $usersAsc->search('Abdi');
    $posZulAsc = $usersAsc->search('Zul');
    $this->assertTrue($posAbdiAsc < $posZulAsc);

    // Sort Z-A
    $responseDesc = $this->actingAs($admin)->get(route('dashboard') . '?sort_name=desc&active_tab=users');
    $usersDesc = $responseDesc->viewData('users')->pluck('name');
    
    $posAbdiDesc = $usersDesc->search('Abdi');
    $posZulDesc = $usersDesc->search('Zul');
    $this->assertTrue($posZulDesc < $posAbdiDesc);
});
