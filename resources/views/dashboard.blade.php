<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h2 class="font-display font-bold text-3xl text-slate-900 dark:text-slate-50 tracking-tight">
                    Portal Pembelajaran
                </h2>
                <p class="text-sm text-slate-550 dark:text-slate-400 mt-1">
                    Selamat datang kembali, <span class="font-semibold text-indigo-600 dark:text-indigo-400">{{ auth()->user()->name }}</span>
                    @if(auth()->user()->kelas)
                        <span class="mx-2 text-slate-350 dark:text-slate-800">|</span>
                        <span class="text-xs px-2.5 py-0.5 rounded-lg bg-slate-100 dark:bg-slate-800/80 text-slate-600 dark:text-slate-400 border border-slate-200/50 dark:border-slate-700/60 font-medium">Kelas {{ auth()->user()->kelas->class_name }}</span>
                    @endif
                </p>
            </div>
            
            <div class="flex items-center gap-2">
                <span class="text-xs font-semibold px-3.5 py-1.5 rounded-xl border flex items-center gap-1.5 shadow-sm
                    @if($role === 'Guru') 
                        bg-indigo-50/70 border-indigo-100 text-indigo-700 dark:bg-indigo-950/30 dark:border-indigo-900/40 dark:text-indigo-455
                    @elseif($role === 'Admin')
                        bg-rose-50/70 border-rose-100 text-rose-700 dark:bg-rose-950/30 dark:border-rose-900/40 dark:text-rose-455
                    @else
                        bg-emerald-50/70 border-emerald-100 text-emerald-700 dark:bg-emerald-950/30 dark:border-emerald-900/40 dark:text-emerald-455
                    @endif">
                    <span class="w-1.5 h-1.5 rounded-full 
                        @if($role === 'Guru') bg-indigo-500
                        @elseif($role === 'Admin') bg-rose-500
                        @else bg-emerald-500
                        @endif"></span>
                    {{ $role }}
                </span>
            </div>
        </div>
    </x-slot>

    <div class="py-8" x-data="{ activeTab: (new URLSearchParams(window.location.search)).get('active_tab') || 'mapel', openModal: null, editUser: { id: '', name: '', email: '', role_id: '', class_id: '', nis: '', nuptk: '' }, editSubject: { id: '', subject_name: '', deskripsi: '', user_id: '', class_id: '' }, editKelas: { id: '', class_name: '', wali_kelas_id: '' }, createRoleId: '', siswaRoleId: '{{ $roles->firstWhere('role_name', 'Siswa')?->id ?? '' }}', roles: @js($roles), classes: @js($classes), selectedClassFilter: 'all' }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Session Status Alert -->
            @if (session('status'))
                <div class="p-4 rounded-xl border bg-slate-50 border-slate-200 dark:bg-slate-900/80 dark:border-slate-800 text-sm flex items-center gap-3 text-slate-700 dark:text-slate-300 shadow-sm animate-fade-in">
                    <span class="w-2 h-2 rounded-full bg-indigo-500 animate-pulse"></span>
                    <div>
                        @if (session('status') === 'class-created') Mata pelajaran baru berhasil didaftarkan.
                        @elseif (session('status') === 'class-updated') Mata pelajaran berhasil diperbarui.
                        @elseif (session('status') === 'class-deleted') Mata pelajaran berhasil dihapus.
                        @elseif (session('status') === 'class-created-admin') Kelas baru berhasil ditambahkan oleh Admin.
                        @elseif (session('status') === 'class-updated-admin') Data kelas berhasil diperbarui.
                        @elseif (session('status') === 'class-deleted-admin') Kelas berhasil dihapus.
                        @elseif (session('status') === 'class-ordered-admin') Urutan kelas berhasil diperbarui.
                        @elseif (session('status') === 'enrolled') Anda berhasil bergabung ke kelas mata pelajaran.
                        @elseif (session('status') === 'enroll-requested') Permintaan bergabung kelas telah dikirim, menunggu persetujuan guru/admin.
                        @elseif (session('status') === 'enroll-approved') Permintaan bergabung kelas berhasil disetujui.
                        @elseif (session('status') === 'enroll-rejected') Permintaan bergabung kelas berhasil ditolak.
                        @elseif (session('status') === 'material-uploaded') Materi ajar berhasil diunggah ke server.
                        @elseif (session('status') === 'task-created') Tugas baru berhasil diposting.
                        @elseif (session('status') === 'assignment-submitted') Jawaban tugas Anda telah sukses diunggah.
                        @elseif (session('status') === 'submission-graded') Nilai evaluasi siswa berhasil disimpan.
                        @elseif (session('status') === 'user-created') Pengguna baru berhasil ditambahkan oleh Admin.
                        @elseif (session('status') === 'user-updated') Data pengguna berhasil diperbarui.
                        @elseif (session('status') === 'user-deleted') Pengguna berhasil dihapus.
                        @else Aksi berhasil diselesaikan.
                        @endif
                    </div>
                </div>
            @endif

            @if ($errors->any())
                <div class="p-4 rounded-xl border bg-rose-50 border-rose-200 dark:bg-rose-950/40 dark:border-rose-900/60 text-sm text-rose-700 dark:text-rose-400 shadow-sm">
                    <ul class="list-disc pl-5 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Tabs Navigation -->
            <div class="flex p-1 bg-slate-100/50 dark:bg-slate-900/60 backdrop-blur rounded-2xl border border-slate-200/50 dark:border-slate-800/60 gap-1 overflow-x-auto">
                <button @click="activeTab = 'mapel'; const url = new URL(window.location); url.searchParams.set('active_tab', 'mapel'); window.history.replaceState({}, '', url.href);" 
                    :class="activeTab === 'mapel' ? 'bg-white dark:bg-slate-800 text-indigo-600 dark:text-indigo-400 shadow-sm font-semibold' : 'text-slate-500 hover:text-slate-700 dark:hover:text-slate-350 font-medium'"
                    class="py-2 px-4 rounded-xl text-xs whitespace-nowrap transition-all duration-200">
                    Mata Pelajaran
                </button>
                <button @click="activeTab = 'materi'; const url = new URL(window.location); url.searchParams.set('active_tab', 'materi'); window.history.replaceState({}, '', url.href);" 
                    :class="activeTab === 'materi' ? 'bg-white dark:bg-slate-800 text-indigo-600 dark:text-indigo-400 shadow-sm font-semibold' : 'text-slate-500 hover:text-slate-700 dark:hover:text-slate-350 font-medium'"
                    class="py-2 px-4 rounded-xl text-xs whitespace-nowrap transition-all duration-200">
                    Materi Ajar
                </button>
                <button @click="activeTab = 'tugas'; const url = new URL(window.location); url.searchParams.set('active_tab', 'tugas'); window.history.replaceState({}, '', url.href);" 
                    :class="activeTab === 'tugas' ? 'bg-white dark:bg-slate-800 text-indigo-600 dark:text-indigo-400 shadow-sm font-semibold' : 'text-slate-500 hover:text-slate-700 dark:hover:text-slate-350 font-medium'"
                    class="py-2 px-4 rounded-xl text-xs whitespace-nowrap transition-all duration-200">
                    Tugas & Latihan
                </button>
                @if($role === 'Guru' || $role === 'Admin')
                    <button @click="activeTab = 'penilaian'; const url = new URL(window.location); url.searchParams.set('active_tab', 'penilaian'); window.history.replaceState({}, '', url.href);" 
                        :class="activeTab === 'penilaian' ? 'bg-white dark:bg-slate-800 text-indigo-600 dark:text-indigo-400 shadow-sm font-semibold' : 'text-slate-500 hover:text-slate-700 dark:hover:text-slate-350 font-medium'"
                        class="py-2 px-4 rounded-xl text-xs whitespace-nowrap transition-all duration-200">
                        Penilaian Tugas ({{ count($submissions) }})
                    </button>
                @endif
                @if($role === 'Admin')
                    <button @click="activeTab = 'users'; const url = new URL(window.location); url.searchParams.set('active_tab', 'users'); window.history.replaceState({}, '', url.href);" 
                        :class="activeTab === 'users' ? 'bg-white dark:bg-slate-800 text-indigo-600 dark:text-indigo-400 shadow-sm font-semibold' : 'text-slate-500 hover:text-slate-700 dark:hover:text-slate-350 font-medium'"
                        class="py-2 px-4 rounded-xl text-xs whitespace-nowrap transition-all duration-200">
                        Manajemen User
                    </button>
                    <button @click="activeTab = 'kelas'; const url = new URL(window.location); url.searchParams.set('active_tab', 'kelas'); window.history.replaceState({}, '', url.href);" 
                        :class="activeTab === 'kelas' ? 'bg-white dark:bg-slate-800 text-indigo-600 dark:text-indigo-400 shadow-sm font-semibold' : 'text-slate-500 hover:text-slate-700 dark:hover:text-slate-350 font-medium'"
                        class="py-2 px-4 rounded-xl text-xs whitespace-nowrap transition-all duration-200">
                        Manajemen Kelas
                    </button>
                @endif
            </div>

            <!-- Tab Contents -->
            <div class="mt-6">

                <!-- Tab 1: Mata Pelajaran -->
                <div x-show="activeTab === 'mapel'" class="space-y-6">
                    <div class="flex justify-between items-center">
                        <h3 class="font-display font-bold text-xl text-slate-900 dark:text-slate-100">Daftar Mata Pelajaran</h3>
                        @if($role === 'Guru' || $role === 'Admin')
                            <button @click="openModal = 'create-mapel'" class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-xs font-semibold tracking-wider uppercase transition shadow-sm hover:shadow duration-150">
                                + Tambah Mata Pelajaran
                            </button>
                        @endif
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @forelse($subjects as $sub)
                            @php 
                                $enrolledRecord = $enrolledSubjects->get($sub->id);
                                $isEnrolled = !is_null($enrolledRecord);
                                $isApproved = $isEnrolled && $enrolledRecord->pivot->is_approved;
                            @endphp
                            <div class="bg-white/70 dark:bg-slate-900/50 rounded-2xl border border-slate-200/65 dark:border-slate-800/60 p-6 shadow-sm hover:shadow-md hover:border-indigo-500/35 dark:hover:border-indigo-500/30 transition duration-300 flex flex-col justify-between backdrop-blur-sm">
                                <div>
                                    <div class="flex justify-between items-start gap-4">
                                        <h4 class="font-semibold text-lg text-slate-800 dark:text-slate-200">{{ $sub->subject_name }}</h4>
                                        @if($isEnrolled)
                                            <span class="text-[10px] uppercase font-bold tracking-wider px-2 py-1 bg-indigo-50 dark:bg-indigo-950/30 text-indigo-600 dark:text-indigo-400 border border-indigo-100 dark:border-indigo-900/40 rounded-md">
                                                {{ $isApproved ? 'Enrolled' : 'Pending' }}
                                            </span>
                                        @endif
                                    </div>
                                    <p class="text-sm text-slate-500 dark:text-slate-400 mt-2 line-clamp-3">
                                        {{ $sub->deskripsi ?: 'Tidak ada deskripsi.' }}
                                    </p>
                                    <div class="mt-3 flex items-center gap-1.5 text-xs text-slate-500 dark:text-slate-450">
                                        <svg class="w-3.5 h-3.5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                        <span>Guru: <strong class="text-slate-700 dark:text-slate-300 font-semibold">{{ $sub->teacher?->name ?: 'Belum ditentukan' }}</strong></span>
                                    </div>
                                    <div class="mt-1.5 flex items-center gap-1.5 text-xs text-slate-500 dark:text-slate-450">
                                        <svg class="w-3.5 h-3.5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                                        <span>Siswa Terdaftar: <strong class="text-slate-700 dark:text-slate-300 font-semibold">{{ $sub->approved_students_count }}</strong></span>
                                    </div>
                                    <div class="mt-1.5 flex items-center gap-1.5 text-xs text-slate-500 dark:text-slate-450">
                                        <svg class="w-3.5 h-3.5 text-indigo-450 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                        <span>Kelas Sasaran: <strong class="text-slate-700 dark:text-slate-300 font-semibold">{{ $sub->kelas?->class_name ?: 'Semua Kelas / Umum' }}</strong></span>
                                    </div>

                                    <!-- Pending Enrollments Approval Panel for Admin & Assigned Teacher -->
                                    @if($role === 'Admin' || ($role === 'Guru' && auth()->id() === $sub->user_id))
                                        @php 
                                            $pendingStudents = $sub->users()
                                                ->whereHas('role', fn($q) => $q->where('role_name', 'Siswa'))
                                                ->wherePivot('is_approved', false)
                                                ->get();
                                        @endphp
                                        @if($pendingStudents->isNotEmpty())
                                            <div class="mt-4 pt-3 border-t border-slate-100 dark:border-slate-800 space-y-2">
                                                <span class="text-xs font-bold text-amber-600 dark:text-amber-400 flex items-center gap-1">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-ping"></span>
                                                    Permintaan Gabung ({{ $pendingStudents->count() }})
                                                </span>
                                                <div class="space-y-1">
                                                    @foreach($pendingStudents as $student)
                                                        <div class="flex items-center justify-between text-[11px] p-1.5 bg-slate-50 dark:bg-slate-900 rounded border border-slate-100 dark:border-slate-800">
                                                            <span class="font-medium truncate max-w-[100px]">{{ $student->name }}</span>
                                                            <div class="flex gap-1.5">
                                                                <form action="{{ route('web.enroll.approve') }}" method="POST" class="inline">
                                                                    @csrf
                                                                    <input type="hidden" name="subject_id" value="{{ $sub->id }}">
                                                                    <input type="hidden" name="user_id" value="{{ $student->id }}">
                                                                    <button type="submit" class="text-indigo-650 dark:text-indigo-400 hover:underline font-bold">Setuju</button>
                                                                </form>
                                                                <form action="{{ route('web.enroll.reject') }}" method="POST" class="inline">
                                                                    @csrf
                                                                    <input type="hidden" name="subject_id" value="{{ $sub->id }}">
                                                                    <input type="hidden" name="user_id" value="{{ $student->id }}">
                                                                    <button type="submit" class="text-rose-650 dark:text-rose-455 hover:underline font-bold">Tolak</button>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        @endif
                                    @endif
                                </div>

                                <div class="mt-6 pt-4 border-t border-slate-100 dark:border-slate-800/80 flex items-center justify-between">
                                    @if($role !== 'Siswa')
                                        <span class="text-xs text-slate-400 dark:text-slate-500">Subject ID: #{{ $sub->id }}</span>
                                    @else
                                        <span></span>
                                    @endif
                                    
                                    @if($role === 'Siswa')
                                        @if(!$isEnrolled)
                                            <form action="{{ route('web.enroll') }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="subject_id" value="{{ $sub->id }}">
                                                <button type="submit" class="text-sm font-semibold text-indigo-600 dark:text-indigo-400 hover:text-indigo-800 dark:hover:text-indigo-300 transition">
                                                    Gabung Kelas &rarr;
                                                </button>
                                            </form>
                                        @elseif(!$isApproved)
                                            <span class="text-xs text-amber-500 dark:text-amber-400 font-medium inline-flex items-center gap-1">
                                                <svg class="w-3.5 h-3.5 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                                Persetujuan Pending
                                            </span>
                                        @else
                                            <span class="text-xs text-emerald-600 dark:text-emerald-400 font-semibold inline-flex items-center gap-1">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                                Sudah Terdaftar
                                            </span>
                                        @endif
                                    @elseif($role === 'Admin' || $role === 'Guru')
                                        <div class="flex items-center gap-2">
                                            <button @click="editSubject = { id: '{{ $sub->id }}', subject_name: '{{ addslashes($sub->subject_name) }}', deskripsi: '{{ addslashes($sub->deskripsi) }}', user_id: '{{ $sub->user_id ?? '' }}', class_id: '{{ $sub->class_id ?? '' }}' }; openModal = 'edit-mapel'" class="text-xs font-medium px-2.5 py-1 rounded-lg border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800 transition">
                                                Edit
                                            </button>
                                            <form action="/web/mata-pelajaran/{{ $sub->id }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus mata pelajaran ini?')" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-xs font-medium px-2.5 py-1 rounded-lg border border-rose-200 dark:border-rose-900/50 text-rose-600 dark:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-950/30 transition">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <div class="col-span-full py-12 text-center border border-dashed border-slate-200 dark:border-slate-800 rounded-2xl text-slate-400 dark:text-slate-500">
                                Belum ada mata pelajaran terdaftar.
                            </div>
                        @endforelse
                    </div>
                </div>

                <!-- Tab 2: Materi Ajar -->
                <div x-show="activeTab === 'materi'" class="space-y-6" x-cloak>
                    <div class="flex justify-between items-center">
                        <h3 class="font-display font-bold text-xl text-slate-900 dark:text-slate-100">Materi Pembelajaran</h3>
                        @if($role === 'Guru' || $role === 'Admin')
                            <button @click="openModal = 'upload-materi'" class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-xs font-semibold tracking-wider uppercase transition shadow-sm hover:shadow duration-150">
                                + Unggah Materi
                            </button>
                        @endif
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @forelse($materi as $mat)
                            @php 
                                $isClassMember = $enrolledSubjects->has($mat->subject_id) && $enrolledSubjects->get($mat->subject_id)->pivot->is_approved;
                            @endphp
                            <div class="bg-white/70 dark:bg-slate-900/50 rounded-2xl border border-slate-200/65 dark:border-slate-800/60 p-6 shadow-sm hover:shadow-md hover:border-indigo-500/35 dark:hover:border-indigo-500/30 transition duration-300 flex flex-col justify-between backdrop-blur-sm">
                                <div>
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="text-[10px] font-bold tracking-wider px-2 py-1 rounded bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-400 border border-slate-200 dark:border-slate-700">
                                            {{ $mat->mataPelajaran->subject_name }}
                                        </span>
                                        <span class="text-xs text-slate-400 dark:text-slate-500">
                                            Oleh: {{ $mat->guru->name }}
                                        </span>
                                    </div>
                                    <h4 class="font-semibold text-lg text-slate-800 dark:text-slate-200 mt-3">{{ $mat->title }}</h4>
                                </div>

                                <div class="mt-6 pt-4 border-t border-slate-100 dark:border-slate-800/80 flex items-center justify-between gap-2">
                                    <a href="{{ asset('storage/' . $mat->file_path) }}" target="_blank" class="text-sm font-medium text-indigo-600 dark:text-indigo-400 hover:text-indigo-800 dark:hover:text-indigo-300 flex items-center gap-1 transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                        Lihat
                                    </a>
                                    @if($role === 'Guru' || $role === 'Admin')
                                        <div class="flex items-center gap-2">
                                            <button @click="openModal = 'edit-materi-{{ $mat->id }}'" class="text-xs font-medium px-2.5 py-1 rounded-lg border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800 transition">
                                                Edit
                                            </button>
                                            <form action="{{ route('web.materi.destroy', $mat->id) }}" method="POST" onsubmit="return confirm('Hapus materi ini? File akan ikut dihapus.')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-xs font-medium px-2.5 py-1 rounded-lg border border-rose-200 dark:border-rose-900/50 text-rose-600 dark:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-950/30 transition">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            {{-- Edit Materi Modal (per-card, inline) --}}
                            @if($role === 'Guru' || $role === 'Admin')
                                <div x-show="openModal === 'edit-materi-{{ $mat->id }}'" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/40 dark:bg-slate-950/60 backdrop-blur-sm" x-cloak>
                                    <div @click.away="openModal = null" class="w-full max-w-md bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl shadow-xl p-6 space-y-4 max-h-[90vh] overflow-y-auto">
                                        <div class="flex justify-between items-center border-b border-slate-100 dark:border-slate-800 pb-3">
                                            <h4 class="text-lg font-semibold text-slate-900 dark:text-slate-100">Edit Materi</h4>
                                            <button @click="openModal = null" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200">&times;</button>
                                        </div>
                                        <form action="{{ route('web.materi.update', $mat->id) }}" method="POST" class="space-y-4">
                                            @csrf
                                            @method('PUT')
                                            <div>
                                                <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-2">Pilih Mata Pelajaran</label>
                                                <select name="subject_id" required class="w-full px-3 py-2 border border-slate-200 dark:border-slate-800 rounded-xl bg-white dark:bg-slate-950 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                                                    <option value="">-- Pilih Mata Pelajaran --</option>
                                                    @foreach($subjects as $sub)
                                                        <option value="{{ $sub->id }}" {{ $mat->subject_id == $sub->id ? 'selected' : '' }}>{{ $sub->subject_name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div>
                                                <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-2">Judul Materi</label>
                                                <input type="text" name="title" required value="{{ $mat->title }}" class="w-full px-3 py-2 border border-slate-200 dark:border-slate-800 rounded-xl bg-white dark:bg-slate-950 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                                            </div>
                                            <div class="flex justify-end gap-2 pt-2">
                                                <button type="button" @click="openModal = null" class="px-4 py-2 border border-slate-200 dark:border-slate-800 text-slate-600 dark:text-slate-400 rounded-xl text-sm font-medium hover:bg-slate-50 dark:hover:bg-slate-800 transition">
                                                    Batal
                                                </button>
                                                <button type="submit" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-sm font-medium transition shadow-sm">
                                                    Simpan
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            @endif
                        @empty
                            <div class="col-span-full py-12 text-center border border-dashed border-slate-200 dark:border-slate-800 rounded-2xl text-slate-400 dark:text-slate-500">
                                Belum ada materi ajar diunggah.
                            </div>
                        @endforelse
                    </div>
                </div>

                <!-- Tab 3: Tugas & Latihan -->
                <div x-show="activeTab === 'tugas'" class="space-y-6" x-cloak>
                    <div class="flex justify-between items-center">
                        <h3 class="font-display font-bold text-xl text-slate-900 dark:text-slate-100">Tugas & Evaluasi</h3>
                        @if($role === 'Guru' || $role === 'Admin')
                            <button @click="openModal = 'create-tugas'" class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-xs font-semibold tracking-wider uppercase transition shadow-sm hover:shadow duration-150">
                                + Buat Tugas
                            </button>
                        @endif
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @forelse($tugas as $t)
                            @php 
                                $isClassMember = $enrolledSubjects->has($t->subject_id) && $enrolledSubjects->get($t->subject_id)->pivot->is_approved;
                                $grade = $mySubmissions[$t->id] ?? null;
                                $submittedFile = $mySubmissionFiles[$t->id] ?? null;
                            @endphp
                            <div class="bg-white/70 dark:bg-slate-900/50 rounded-2xl border border-slate-200/65 dark:border-slate-800/60 p-6 shadow-sm hover:shadow-md hover:border-indigo-500/35 dark:hover:border-indigo-500/30 transition duration-300 flex flex-col justify-between backdrop-blur-sm">
                                <div class="space-y-3">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="text-[10px] font-bold tracking-wider px-2 py-1 rounded bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-400 border border-slate-200 dark:border-slate-700">
                                            {{ $t->mataPelajaran->subject_name }}
                                        </span>
                                        <span class="text-xs text-slate-400 dark:text-slate-500">
                                            Deadline: {{ date('d M Y', strtotime($t->due_date)) }}
                                        </span>
                                    </div>
                                    <h4 class="font-semibold text-lg text-slate-800 dark:text-slate-200">{{ $t->title }}</h4>
                                    <p class="text-sm text-slate-500 dark:text-slate-400 line-clamp-3">
                                        {{ $t->description }}
                                    </p>
                                    <div class="flex items-center gap-2 text-xs">
                                        <span class="font-medium text-slate-400 dark:text-slate-500">Tipe:</span>
                                        <span class="px-2 py-0.5 rounded text-slate-600 dark:text-slate-400 bg-slate-100 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 font-mono capitalize">
                                            {{ str_replace('_', ' ', $t->type) }}
                                        </span>
                                    </div>

                                    @if($role === 'Siswa' && $isClassMember)
                                        <div class="mt-4 p-3 bg-slate-50 dark:bg-slate-900 rounded-lg border border-slate-100 dark:border-slate-800 text-xs">
                                            <div class="flex justify-between items-center">
                                                <span class="text-slate-500">Status Kumpul:</span>
                                                @if($submittedFile || $grade !== null)
                                                    <span class="text-emerald-600 dark:text-emerald-400 font-semibold flex items-center gap-1">
                                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                                        Selesai / Dikumpul
                                                    </span>
                                                @else
                                                    <span class="text-rose-600 dark:text-rose-400 font-semibold">Belum Dikumpul</span>
                                                @endif
                                            </div>
                                            <div class="flex justify-between items-center mt-2">
                                                <span class="text-slate-500">Nilai Anda:</span>
                                                @if($grade !== null)
                                                    <span class="px-2 py-0.5 rounded bg-indigo-50 dark:bg-indigo-950/40 text-indigo-700 dark:text-indigo-400 font-bold text-sm border border-indigo-100 dark:border-indigo-900/30">
                                                        {{ $grade }} / 100
                                                    </span>
                                                @else
                                                    <span class="text-slate-400 dark:text-slate-500 font-medium">Belum dinilai</span>
                                                @endif
                                            </div>
                                        </div>
                                    @endif
                                </div>

                                <div class="mt-6 pt-4 border-t border-slate-100 dark:border-slate-800/80">
                                    @if($role === 'Siswa')
                                        @if($t->type === 'tugas_file')
                                            @if($submittedFile || $grade !== null)
                                                {{-- Already submitted: show success state --}}
                                                <div class="flex items-center justify-center gap-2 py-2 rounded-xl bg-emerald-50 dark:bg-emerald-950/30 border border-emerald-200 dark:border-emerald-800/40">
                                                    <svg class="w-4 h-4 text-emerald-600 dark:text-emerald-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                                    <span class="text-xs font-semibold text-emerald-700 dark:text-emerald-400">File Telah Dikumpulkan</span>
                                                </div>
                                            @else
                                                {{-- Not yet submitted: show form with confirmation modal --}}
                                                <div x-data="{ confirmFile: false, selectedFileName: '' }">
                                                    {{-- Trigger area --}}
                                                    <div x-show="!confirmFile" class="space-y-2">
                                                        <label class="block text-xs font-medium text-slate-400 dark:text-slate-500">Kirim Jawaban (PDF/ZIP):</label>
                                                        <div class="flex gap-2">
                                                            <input type="file" id="file-{{ $t->id }}"
                                                                @change="selectedFileName = $event.target.files[0]?.name || ''"
                                                                class="block w-full text-xs text-slate-500 dark:text-slate-400 file:mr-4 file:py-1 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-slate-100 dark:file:bg-slate-800 file:text-slate-700 dark:file:text-slate-300 hover:file:bg-slate-200 dark:hover:file:bg-slate-700 border border-slate-200 dark:border-slate-800 rounded-lg p-1 bg-white dark:bg-slate-900">
                                                            <button type="button"
                                                                @click="if (!selectedFileName) { alert('Pilih file terlebih dahulu.'); return; } confirmFile = true"
                                                                class="px-3 py-1 bg-indigo-600 hover:bg-indigo-700 text-white rounded-md text-xs font-semibold transition flex-shrink-0">
                                                                Kirim
                                                            </button>
                                                        </div>
                                                    </div>

                                                    {{-- Confirmation modal --}}
                                                    <div x-show="confirmFile" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/40 dark:bg-slate-950/60 backdrop-blur-sm" x-cloak>
                                                        <div class="w-full max-w-sm bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl shadow-xl p-6 space-y-4">
                                                            <div class="flex flex-col items-center text-center gap-3">
                                                                <div class="p-3 rounded-full bg-indigo-50 dark:bg-indigo-950/30">
                                                                    <svg class="w-6 h-6 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                                                </div>
                                                                <h4 class="font-semibold text-slate-900 dark:text-slate-100 text-base">Konfirmasi Pengumpulan</h4>
                                                                <p class="text-sm text-slate-500 dark:text-slate-400">
                                                                    Yakin ingin mengumpulkan file<br>
                                                                    <strong class="text-slate-700 dark:text-slate-300 break-all" x-text="'«' + selectedFileName + '»'"></strong>?
                                                                </p>
                                                                <p class="text-xs text-rose-500 dark:text-rose-400 font-medium">Tindakan ini tidak bisa dibatalkan.</p>
                                                            </div>
                                                            <form action="{{ route('web.submissions.store') }}" method="POST" enctype="multipart/form-data" id="submit-form-{{ $t->id }}">
                                                                @csrf
                                                                <input type="hidden" name="assignment_id" value="{{ $t->id }}">
                                                                {{-- We clone the file into the form on submit --}}
                                                                <div class="flex gap-3">
                                                                    <button type="button" @click="confirmFile = false"
                                                                        class="flex-1 px-4 py-2 border border-slate-200 dark:border-slate-800 text-slate-600 dark:text-slate-400 rounded-xl text-sm font-medium hover:bg-slate-50 dark:hover:bg-slate-800 transition">
                                                                        Batal
                                                                    </button>
                                                                    <button type="button"
                                                                        @click="
                                                                            const srcInput = document.getElementById('file-{{ $t->id }}');
                                                                            const form = document.getElementById('submit-form-{{ $t->id }}');
                                                                            const clone = srcInput.cloneNode(true);
                                                                            clone.name = 'file';
                                                                            form.appendChild(clone);
                                                                            form.submit();
                                                                        "
                                                                        class="flex-1 px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-sm font-semibold transition shadow-sm">
                                                                        Ya, Kumpulkan
                                                                    </button>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif
                                        @else
                                            @if($submittedFile || $grade !== null)
                                                <span class="text-xs text-emerald-600 dark:text-emerald-400 italic block text-center font-medium">Kuis Telah Dikerjakan</span>
                                            @else
                                                <button @click="openModal = 'do-quiz-{{ $t->id }}'" class="w-full py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-xs font-semibold transition text-center block">
                                                    Kerjakan Kuis
                                                </button>
                                            @endif
                                        @endif
                                    @else
                                        <div class="pt-3 border-t border-slate-100 dark:border-slate-800/80 flex items-center justify-end gap-2">
                                            <button @click="openModal = 'edit-tugas-{{ $t->id }}'" class="text-xs font-medium px-2.5 py-1 rounded-lg border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800 transition">
                                                Edit
                                            </button>
                                            <form action="{{ route('web.tugas.destroy', $t->id) }}" method="POST" onsubmit="return confirm('Hapus tugas ini? Semua jawaban siswa juga akan dihapus.')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-xs font-medium px-2.5 py-1 rounded-lg border border-rose-200 dark:border-rose-900/50 text-rose-600 dark:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-950/30 transition">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    @endif
                                </div>

                                {{-- Edit Tugas Modal (per-card, inline) --}}
                                @if($role === 'Guru' || $role === 'Admin')
                                    <div x-show="openModal === 'edit-tugas-{{ $t->id }}'" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/40 dark:bg-slate-950/60 backdrop-blur-sm" x-cloak>
                                        <div @click.away="openModal = null" class="w-full max-w-md bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl shadow-xl p-6 space-y-4 max-h-[90vh] overflow-y-auto">
                                            <div class="flex justify-between items-center border-b border-slate-100 dark:border-slate-800 pb-3">
                                                <h4 class="text-lg font-semibold text-slate-900 dark:text-slate-100">Edit Tugas</h4>
                                                <button @click="openModal = null" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200">&times;</button>
                                            </div>
                                            <form action="{{ route('web.tugas.update', $t->id) }}" method="POST" class="space-y-4">
                                                @csrf
                                                @method('PUT')
                                                <div>
                                                    <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-2">Judul Tugas</label>
                                                    <input type="text" name="title" required value="{{ $t->title }}" class="w-full px-3 py-2 border border-slate-200 dark:border-slate-800 rounded-xl bg-white dark:bg-slate-950 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                                                </div>
                                                <div>
                                                    <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-2">Deskripsi / Petunjuk</label>
                                                    <textarea name="description" required rows="3" class="w-full px-3 py-2 border border-slate-200 dark:border-slate-800 rounded-xl bg-white dark:bg-slate-950 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">{{ $t->description }}</textarea>
                                                </div>
                                                <div>
                                                    <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-2">Tenggat Waktu</label>
                                                    <input type="date" name="due_date" required value="{{ date('Y-m-d', strtotime($t->due_date)) }}" class="w-full px-3 py-2 border border-slate-200 dark:border-slate-800 rounded-xl bg-white dark:bg-slate-950 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                                                </div>
                                                <div class="flex justify-end gap-2 pt-2">
                                                    <button type="button" @click="openModal = null" class="px-4 py-2 border border-slate-200 dark:border-slate-800 text-slate-600 dark:text-slate-400 rounded-xl text-sm font-medium hover:bg-slate-50 dark:hover:bg-slate-800 transition">
                                                        Batal
                                                    </button>
                                                    <button type="submit" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-sm font-medium transition shadow-sm">
                                                        Simpan
                                                    </button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                @endif

                                @if($role === 'Siswa' && $isClassMember && $t->type === 'kuis' && !$submittedFile && $grade === null)
                                    <!-- Do Quiz Modal -->
                                    <div x-show="openModal === 'do-quiz-{{ $t->id }}'" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/40 dark:bg-slate-955/60 backdrop-blur-sm" x-cloak>
                                        <div @click.away="openModal = null" class="w-full max-w-lg bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl shadow-xl p-6 space-y-4 max-h-[90vh] overflow-y-auto text-left">
                                            <div class="flex justify-between items-center border-b border-slate-100 dark:border-slate-850 pb-3">
                                                <h4 class="text-lg font-semibold text-slate-900 dark:text-slate-100">Pengerjaan Kuis: {{ $t->title }}</h4>
                                                <button @click="openModal = null" class="text-slate-400 hover:text-slate-650 dark:hover:text-slate-200">&times;</button>
                                            </div>
                                            
                                            <form action="{{ route('web.submissions.store') }}" method="POST" class="space-y-6">
                                                @csrf
                                                <input type="hidden" name="assignment_id" value="{{ $t->id }}">
                                                
                                                @foreach($t->pertanyaan as $qidx => $q)
                                                    <div class="space-y-3 p-4 rounded-xl border border-slate-150 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-900/20">
                                                        <p class="font-medium text-sm text-slate-800 dark:text-slate-200">
                                                            {{ $qidx + 1 }}. {{ $q->question_text }}
                                                        </p>
                                                        <div class="space-y-2">
                                                            @foreach($q->options as $oidx => $option)
                                                                <label class="flex items-center gap-3 p-2.5 rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-950/45 hover:bg-slate-50 dark:hover:bg-slate-900 cursor-pointer transition text-xs">
                                                                    <input type="radio" name="answers[{{ $q->id }}]" value="{{ $option }}" required class="text-indigo-600 focus:ring-indigo-500 border-slate-300 bg-white dark:bg-slate-900">
                                                                    <span class="font-semibold text-slate-400 font-mono">{{ chr(65 + $oidx) }}.</span>
                                                                    <span class="text-slate-700 dark:text-slate-300">{{ $option }}</span>
                                                                </label>
                                                            @endforeach
                                                        </div>
                                                    </div>
                                                @endforeach
                                                
                                                <div x-data="{ quizConfirm: false }" class="pt-2 border-t border-slate-100 dark:border-slate-800">
                                                    <div x-show="!quizConfirm" class="flex justify-end gap-2">
                                                        <button type="button" @click="openModal = null" class="px-4 py-2 border border-slate-200 dark:border-slate-800 text-slate-600 dark:text-slate-400 rounded-xl text-sm font-medium hover:bg-slate-50 dark:hover:bg-slate-800 transition">
                                                            Batal
                                                        </button>
                                                        <button type="button" @click="quizConfirm = true" class="px-5 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-sm font-semibold transition shadow-sm">
                                                            Submit Kuis
                                                        </button>
                                                    </div>
                                                    <div x-show="quizConfirm" x-cloak class="p-4 bg-amber-50 dark:bg-amber-950/30 border border-amber-200 dark:border-amber-800/40 rounded-xl space-y-3">
                                                        <p class="text-sm font-semibold text-amber-800 dark:text-amber-300 text-center">Yakin ingin mengumpulkan jawaban kuis ini?</p>
                                                        <p class="text-xs text-amber-600 dark:text-amber-400 text-center">Jawaban tidak dapat diubah setelah dikumpulkan.</p>
                                                        <div class="flex gap-3">
                                                            <button type="button" @click="quizConfirm = false" class="flex-1 px-4 py-2 border border-amber-200 dark:border-amber-800/40 text-amber-700 dark:text-amber-400 rounded-xl text-sm font-medium hover:bg-amber-100 dark:hover:bg-amber-950/50 transition">
                                                                Kembali
                                                            </button>
                                                            <button type="submit" class="flex-1 px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-sm font-semibold transition shadow-sm">
                                                                Ya, Kumpulkan
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        @empty
                            <div class="col-span-full py-12 text-center border border-dashed border-slate-200 dark:border-slate-800 rounded-2xl text-slate-400 dark:text-slate-500">
                                Belum ada tugas terposting.
                            </div>
                        @endforelse
                    </div>
                </div>

                <!-- Tab 4: Penilaian (Guru/Admin only) -->
                @if($role === 'Guru' || $role === 'Admin')
                    <div x-show="activeTab === 'penilaian'"
                         x-data="{ filterSubject: 'all' }"
                         class="space-y-5" x-cloak>
                        <div class="flex flex-wrap items-center justify-between gap-4">
                            <h3 class="font-display font-bold text-xl text-slate-900 dark:text-slate-100">Penilaian Tugas Siswa</h3>
                            <div class="flex items-center gap-2">
                                <label class="text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Filter Mata Pelajaran:</label>
                                <select x-model="filterSubject" class="text-sm pl-3 pr-8 py-2 border border-slate-200 dark:border-slate-800 rounded-xl bg-white dark:bg-slate-950 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-slate-700 dark:text-slate-300">
                                    <option value="all">Semua (10 Terbaru)</option>
                                    @foreach($subjects as $sub)
                                        <option value="{{ $sub->id }}">{{ $sub->subject_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="bg-white/70 dark:bg-slate-900/50 rounded-2xl border border-slate-200/65 dark:border-slate-800/60 overflow-hidden shadow-sm backdrop-blur-sm">
                            <div class="overflow-x-auto">
                                <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="bg-slate-50 dark:bg-slate-800/40 text-slate-400 dark:text-slate-500 uppercase text-[10px] tracking-wider font-semibold border-b border-slate-200 dark:border-slate-800">
                                        <th class="py-3 px-4">Nama Siswa</th>
                                        <th class="py-3 px-4">Mata Pelajaran</th>
                                        <th class="py-3 px-4">Judul Tugas</th>
                                        <th class="py-3 px-4">Jawaban</th>
                                        <th class="py-3 px-4">Nilai</th>
                                        <th class="py-3 px-4 text-right">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100 dark:divide-slate-800/80 text-sm text-slate-700 dark:text-slate-300">
                                    @php $shown = 0; @endphp
                                    @forelse($submissions as $sub)
                                        @php
                                            $subjectId = $sub->assignment?->subject_id ?? null;
                                            $subjectName = $sub->assignment?->mataPelajaran?->subject_name ?? '-';
                                        @endphp
                                        <tr
                                            x-show="filterSubject === 'all' ? {{ $shown }} < 10 : filterSubject == '{{ $subjectId }}'"
                                            x-cloak
                                        >
                                            <td class="py-3 px-4">
                                                <div class="font-medium text-slate-900 dark:text-slate-200">{{ $sub->user?->name }}</div>
                                                <div class="text-xs text-slate-400">{{ $sub->user?->kelas?->class_name ?? 'Tanpa Kelas' }}</div>
                                            </td>
                                            <td class="py-3 px-4">
                                                <span class="text-xs font-semibold px-2 py-0.5 rounded bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-400 border border-slate-200 dark:border-slate-700">{{ $subjectName }}</span>
                                            </td>
                                            <td class="py-3 px-4">
                                                <div class="font-medium text-slate-800 dark:text-slate-300">{{ $sub->assignment?->title }}</div>
                                                <div class="text-xs text-slate-400 font-mono capitalize">{{ str_replace('_', ' ', $sub->assignment?->type) }}</div>
                                            </td>
                                            <td class="py-3 px-4">
                                                @if($sub->file_path)
                                                    <a href="{{ asset('storage/' . $sub->file_path) }}" target="_blank" class="text-indigo-600 dark:text-indigo-400 hover:underline inline-flex items-center gap-1 text-xs">
                                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                                        Unduh
                                                    </a>
                                                @else
                                                    <span class="text-slate-400 dark:text-slate-500 text-xs italic">Kuis (Otomatis)</span>
                                                @endif
                                            </td>
                                            <td class="py-3 px-4">
                                                @if($sub->score !== null)
                                                    <span class="px-2 py-0.5 rounded bg-indigo-50 dark:bg-indigo-950/30 text-indigo-700 dark:text-indigo-400 font-bold border border-indigo-100 dark:border-indigo-900/30 text-sm">{{ $sub->score }}/100</span>
                                                    @if($sub->feedback)
                                                        <div class="text-[11px] text-slate-400 mt-0.5 line-clamp-1" title="{{ $sub->feedback }}">{{ $sub->feedback }}</div>
                                                    @endif
                                                @else
                                                    <span class="text-rose-500 font-semibold italic text-xs">Belum Dinilai</span>
                                                @endif
                                            </td>
                                            <td class="py-3 px-4 text-right">
                                                @if($sub->assignment?->type !== 'kuis')
                                                    <form action="{{ route('web.grade') }}" method="POST" class="inline-flex items-center gap-1.5">
                                                        @csrf
                                                        <input type="hidden" name="submission_id" value="{{ $sub->id }}">
                                                        <input type="number" name="nilai" value="{{ $sub->score }}" placeholder="0-100" min="0" max="100" required class="w-14 px-2 py-1 text-xs border border-slate-200 dark:border-slate-800 rounded-lg bg-white dark:bg-slate-900 focus:ring-1 focus:ring-indigo-500">
                                                        <input type="text" name="feedback" value="{{ $sub->feedback }}" placeholder="Catatan..." class="w-20 px-2 py-1 text-xs border border-slate-200 dark:border-slate-800 rounded-lg bg-white dark:bg-slate-900 focus:ring-1 focus:ring-indigo-500">
                                                        <button type="submit" class="px-2.5 py-1 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-xs font-semibold transition">Nilai</button>
                                                    </form>
                                                @else
                                                    <span class="text-xs text-emerald-600 dark:text-emerald-400 font-medium italic">Otomatis</span>
                                                @endif
                                            </td>
                                        </tr>
                                        @php if($shown < 10) $shown++; @endphp
                                    @empty
                                        <tr>
                                            <td colspan="6" class="py-8 text-center text-slate-400 dark:text-slate-500 italic">
                                                Belum ada jawaban tugas yang dikirim oleh siswa.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                            </div>
                        </div>

                        {{-- hint when showing all filtered --}}
                        <p x-show="filterSubject === 'all'" class="text-xs text-slate-400 dark:text-slate-500 text-center">
                            Menampilkan 10 pengumpulan terbaru. Pilih mata pelajaran untuk melihat semua.
                        </p>
                    </div>
                @endif


                @if($role === 'Admin')
                    <!-- Tab 5: Manajemen User -->
                    <div x-show="activeTab === 'users'" class="space-y-8" x-cloak>
                        
                         <!-- 1. Administrator Section -->
                        <div class="space-y-4">
                            <div class="flex justify-between items-center">
                                <h3 class="font-display font-bold text-lg text-slate-900 dark:text-slate-100">Daftar Administrator</h3>
                                <button type="button" @click="createRoleId = '{{ $roles->firstWhere('role_name', 'Admin')?->id ?? '' }}'; openModal = 'create-user'" class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-xs font-semibold tracking-wider uppercase transition shadow-sm hover:shadow duration-150">
                                    + Tambah Admin
                                </button>
                            </div>

                            <div class="bg-white/70 dark:bg-slate-900/50 rounded-2xl border border-slate-200/65 dark:border-slate-800/60 overflow-hidden shadow-sm backdrop-blur-sm">
                                <div class="overflow-x-auto">
                                    <table class="w-full text-left border-collapse">
                                    <thead>
                                        <tr class="bg-slate-50/50 dark:bg-slate-800/25 text-slate-450 dark:text-slate-500 uppercase text-[10px] tracking-wider font-semibold border-b border-slate-200/50 dark:border-slate-800/60">
                                            <th class="py-3 px-6">Nama</th>
                                            <th class="py-3 px-6">Email</th>
                                            <th class="py-3 px-6">Dibuat Pada</th>
                                            <th class="py-3 px-6 text-right">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-150/60 dark:divide-slate-800/50 text-sm text-slate-700 dark:text-slate-300">
                                        @forelse($users->filter(fn($u) => $u->role?->role_name === 'Admin') as $u)
                                            <tr class="hover:bg-slate-50/30 dark:hover:bg-slate-900/20 transition-colors">
                                                <td class="py-4 px-6 font-medium text-slate-900 dark:text-slate-200">{{ $u->name }}</td>
                                                <td class="py-4 px-6">{{ $u->email }}</td>
                                                <td class="py-4 px-6 text-slate-450 dark:text-slate-500">{{ $u->created_at->format('d M Y') }}</td>
                                                <td class="py-4 px-6 text-right">
                                                    <div class="flex items-center gap-2 justify-end">
                                                        <button @click="editUser = { id: '{{ $u->id }}', name: '{{ addslashes($u->name) }}', email: '{{ $u->email }}', role_id: '{{ $u->role_id }}', class_id: '{{ $u->class_id ?? '' }}', nis: '{{ $u->nis ?? '' }}', nuptk: '{{ $u->nuptk ?? '' }}' }; openModal = 'edit-user'" class="text-xs font-medium px-2.5 py-1 rounded-lg border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800 transition">
                                                            Edit
                                                        </button>
                                                        @if(auth()->id() !== $u->id)
                                                            <form action="/web/users/{{ $u->id }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus user ini?')" class="inline">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="text-xs font-medium px-2.5 py-1 rounded-lg border border-rose-200 dark:border-rose-900/50 text-rose-600 dark:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-950/30 transition">
                                                                    Hapus
                                                                 </button>
                                                            </form>
                                                        @endif
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="4" class="py-8 text-center text-slate-400 dark:text-slate-500 italic">
                                                    Belum ada Administrator terdaftar.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                                </div>
                            </div>
                        </div>

                        <!-- 2. Guru Section -->
                        <div class="space-y-4">
                            <div class="flex justify-between items-center">
                                <h3 class="font-display font-bold text-lg text-slate-900 dark:text-slate-100">Daftar Guru / Pengajar</h3>
                                <button type="button" @click="createRoleId = '{{ $roles->firstWhere('role_name', 'Guru')?->id ?? '' }}'; openModal = 'create-user'" class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-xs font-semibold tracking-wider uppercase transition shadow-sm hover:shadow duration-150">
                                    + Tambah Guru
                                </button>
                            </div>

                            <div class="bg-white/70 dark:bg-slate-900/50 rounded-2xl border border-slate-200/65 dark:border-slate-800/60 overflow-hidden shadow-sm backdrop-blur-sm">
                                <div class="overflow-x-auto">
                                    <table class="w-full text-left border-collapse">
                                    <thead>
                                        <tr class="bg-slate-50/50 dark:bg-slate-800/25 text-slate-450 dark:text-slate-500 uppercase text-[10px] tracking-wider font-semibold border-b border-slate-200/50 dark:border-slate-800/60">
                                            <th class="py-3 px-6">Nama</th>
                                            <th class="py-3 px-6">NUPTK</th>
                                            <th class="py-3 px-6">Email</th>
                                            <th class="py-3 px-6">Mata Pelajaran</th>
                                            <th class="py-3 px-6">Dibuat Pada</th>
                                            <th class="py-3 px-6 text-right">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-150/60 dark:divide-slate-800/50 text-sm text-slate-700 dark:text-slate-300">
                                        @forelse($users->filter(fn($u) => $u->role?->role_name === 'Guru') as $u)
                                            <tr class="hover:bg-slate-50/30 dark:hover:bg-slate-900/20 transition-colors">
                                                <td class="py-4 px-6 font-medium text-slate-900 dark:text-slate-200">{{ $u->name }}</td>
                                                <td class="py-4 px-6 font-mono text-xs text-slate-500 dark:text-slate-400 font-semibold">{{ $u->nuptk ?? '-' }}</td>
                                                <td class="py-4 px-6">{{ $u->email }}</td>
                                                <td class="py-4 px-6">
                                                    @if($u->taughtMataPelajarans->isNotEmpty())
                                                        <div class="flex flex-wrap gap-1">
                                                            @foreach($u->taughtMataPelajarans as $subj)
                                                                <span class="px-2.5 py-0.5 text-xs font-semibold rounded-lg bg-indigo-50/70 text-indigo-700 dark:bg-indigo-950/30 dark:text-indigo-400 border border-indigo-100/50 dark:border-indigo-900/30">
                                                                    {{ $subj->subject_name }}
                                                                </span>
                                                            @endforeach
                                                        </div>
                                                    @else
                                                        <span class="text-slate-400 italic text-xs">-</span>
                                                    @endif
                                                </td>
                                                <td class="py-4 px-6 text-slate-455 dark:text-slate-500">{{ $u->created_at->format('d M Y') }}</td>
                                                <td class="py-4 px-6 text-right">
                                                    <div class="flex items-center gap-2 justify-end">
                                                        <button @click="editUser = { id: '{{ $u->id }}', name: '{{ addslashes($u->name) }}', email: '{{ $u->email }}', role_id: '{{ $u->role_id }}', class_id: '{{ $u->class_id ?? '' }}', nis: '{{ $u->nis ?? '' }}', nuptk: '{{ $u->nuptk ?? '' }}' }; openModal = 'edit-user'" class="text-xs font-medium px-2.5 py-1 rounded-lg border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800 transition">
                                                            Edit
                                                        </button>
                                                        <form action="/web/users/{{ $u->id }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus user ini?')" class="inline">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="text-xs font-medium px-2.5 py-1 rounded-lg border border-rose-200 dark:border-rose-900/50 text-rose-600 dark:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-950/30 transition">
                                                                Hapus
                                                             </button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="5" class="py-8 text-center text-slate-400 dark:text-slate-500 italic">
                                                    Belum ada Guru terdaftar.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                                </div>
                            </div>
                        </div>

                        <!-- 3. Siswa Section -->
                        <div class="space-y-4">
                            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                                <div class="space-y-2">
                                    <h3 class="font-display font-bold text-lg text-slate-900 dark:text-slate-100">Daftar Siswa / Murid</h3>
                                    <div class="flex flex-wrap gap-1 bg-slate-100/50 dark:bg-slate-800/40 p-1 rounded-xl border border-slate-200/50 dark:border-slate-700/40">
                                        <button @click="selectedClassFilter = 'all'" :class="selectedClassFilter === 'all' ? 'bg-white dark:bg-slate-700 text-indigo-600 dark:text-indigo-400 shadow-sm font-semibold' : 'text-slate-500 hover:text-slate-700 dark:hover:text-slate-350 font-medium'" class="px-3 py-1 rounded-lg text-[10px] uppercase tracking-wider transition">
                                            Semua Kelas
                                        </button>
                                        @foreach($classes as $c)
                                            <button @click="selectedClassFilter = '{{ $c->id }}'" :class="selectedClassFilter == '{{ $c->id }}' ? 'bg-white dark:bg-slate-700 text-indigo-600 dark:text-indigo-400 shadow-sm font-semibold' : 'text-slate-500 hover:text-slate-700 dark:hover:text-slate-350 font-medium'" class="px-3 py-1 rounded-lg text-[10px] uppercase tracking-wider transition">
                                                Kelas {{ $c->class_name }}
                                            </button>
                                        @endforeach
                                    </div>
                                </div>
                                <button type="button" @click="createRoleId = '{{ $roles->firstWhere('role_name', 'Siswa')?->id ?? '' }}'; openModal = 'create-user'" class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-xs font-semibold tracking-wider uppercase transition shadow-sm hover:shadow duration-150 self-end">
                                    + Tambah Siswa
                                </button>
                            </div>

                            <div class="bg-white/70 dark:bg-slate-900/50 rounded-2xl border border-slate-200/65 dark:border-slate-800/60 overflow-hidden shadow-sm backdrop-blur-sm">
                                <div class="overflow-x-auto">
                                    <table class="w-full text-left border-collapse">
                                    <thead>
                                        <tr class="bg-slate-50/50 dark:bg-slate-800/25 text-slate-450 dark:text-slate-500 uppercase text-[10px] tracking-wider font-semibold border-b border-slate-200/50 dark:border-slate-800/60">
                                            <th class="py-3 px-6">Nama</th>
                                            <th class="py-3 px-6">NIS</th>
                                            <th class="py-3 px-6">Email</th>
                                            <th class="py-3 px-6">Kelas</th>
                                            <th class="py-3 px-6 text-right">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-150/60 dark:divide-slate-800/50 text-sm text-slate-700 dark:text-slate-300">
                                        @forelse($users->filter(fn($u) => $u->role?->role_name === 'Siswa') as $u)
                                            <tr x-show="selectedClassFilter === 'all' || selectedClassFilter == '{{ $u->class_id }}'" x-transition x-cloak>
                                                <td class="py-4 px-6 font-medium text-slate-900 dark:text-slate-200">{{ $u->name }}</td>
                                                <td class="py-4 px-6 font-mono text-xs text-slate-600 dark:text-slate-400 font-semibold">{{ $u->nis ?? '-' }}</td>
                                                <td class="py-4 px-6">{{ $u->email }}</td>
                                                <td class="py-4 px-6">
                                                    <span class="px-2 py-0.5 rounded bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-400 border border-slate-200 dark:border-slate-700 font-medium">
                                                        {{ $u->kelas?->class_name ?? '-' }}
                                                    </span>
                                                </td>
                                                <td class="py-4 px-6 text-right">
                                                    <div class="flex items-center gap-2 justify-end">
                                                        <button @click="editUser = { id: '{{ $u->id }}', name: '{{ addslashes($u->name) }}', email: '{{ $u->email }}', role_id: '{{ $u->role_id }}', class_id: '{{ $u->class_id ?? '' }}', nis: '{{ $u->nis ?? '' }}', nuptk: '{{ $u->nuptk ?? '' }}' }; openModal = 'edit-user'" class="text-xs font-medium px-2.5 py-1 rounded-lg border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800 transition">
                                                            Edit
                                                        </button>
                                                        <form action="/web/users/{{ $u->id }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus user ini?')" class="inline">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="text-xs font-medium px-2.5 py-1 rounded-lg border border-rose-200 dark:border-rose-900/50 text-rose-600 dark:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-950/30 transition">
                                                                Hapus
                                                             </button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="4" class="py-8 text-center text-slate-400 dark:text-slate-500 italic">
                                                    Belum ada Siswa terdaftar.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                                </div>
                            </div>
                        </div>

                    </div>

                    <!-- Tab 6: Manajemen Kelas (Admin only) -->
                    <div x-show="activeTab === 'kelas'" class="space-y-6" x-cloak>
                        <div class="flex justify-between items-center">
                            <h3 class="font-display font-bold text-xl text-slate-900 dark:text-slate-100">Manajemen Kelas / Ruang Kelas</h3>
                            <button type="button" @click="openModal = 'create-kelas'" class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-xs font-semibold tracking-wider uppercase transition shadow-sm hover:shadow duration-150">
                                + Tambah Kelas Baru
                            </button>
                        </div>

                        <div class="bg-white/70 dark:bg-slate-900/50 rounded-2xl border border-slate-200/65 dark:border-slate-800/60 overflow-hidden shadow-sm backdrop-blur-sm">
                            <div class="overflow-x-auto">
                                <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="bg-slate-50/50 dark:bg-slate-800/25 text-slate-450 dark:text-slate-500 uppercase text-[10px] tracking-wider font-semibold border-b border-slate-200/50 dark:border-slate-800/60">
                                        <th class="py-3 px-6">Nama Kelas</th>
                                        <th class="py-3 px-6">Wali Kelas</th>
                                        <th class="py-3 px-6 text-center">Jumlah Siswa</th>
                                        <th class="py-3 px-6 text-center">Jumlah Mata Pelajaran</th>
                                        <th class="py-3 px-6 text-right">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-150/60 dark:divide-slate-800/50 text-sm text-slate-700 dark:text-slate-300 font-medium">
                                    @forelse($classes as $c)
                                        <tr class="hover:bg-slate-50/30 dark:hover:bg-slate-900/20 transition-colors">
                                            <td class="py-4 px-6 text-slate-900 dark:text-slate-200">Kelas {{ $c->class_name }}</td>
                                            <td class="py-4 px-6 font-medium text-slate-800 dark:text-slate-300">{{ $c->waliKelas?->name ?: 'Belum ditentukan' }}</td>
                                            <td class="py-4 px-6 text-center text-slate-500 dark:text-slate-400 font-semibold">{{ $c->users_count ?? 0 }}</td>
                                            <td class="py-4 px-6 text-center text-slate-500 dark:text-slate-400 font-semibold">{{ $c->mata_pelajarans_count ?? 0 }}</td>
                                            <td class="py-4 px-6 text-right">
                                                <div class="flex items-center gap-2 justify-end">
                                                    <div class="inline-flex gap-1 mr-1">
                                                        <form action="/web/kelas/{{ $c->id }}/move" method="POST" class="inline">
                                                            @csrf
                                                            <input type="hidden" name="direction" value="up">
                                                            <button type="submit" title="Pindahkan Ke Atas" class="p-1 border border-slate-200 dark:border-slate-800 rounded bg-white hover:bg-slate-50 dark:bg-slate-900 dark:hover:bg-slate-800 text-slate-500 hover:text-indigo-600 transition shadow-sm flex items-center justify-center">
                                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 15l7-7 7 7"/></svg>
                                                            </button>
                                                        </form>
                                                        <form action="/web/kelas/{{ $c->id }}/move" method="POST" class="inline">
                                                            @csrf
                                                            <input type="hidden" name="direction" value="down">
                                                            <button type="submit" title="Pindahkan Ke Bawah" class="p-1 border border-slate-200 dark:border-slate-800 rounded bg-white hover:bg-slate-50 dark:bg-slate-900 dark:hover:bg-slate-800 text-slate-500 hover:text-indigo-600 transition shadow-sm flex items-center justify-center">
                                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/></svg>
                                                            </button>
                                                        </form>
                                                    </div>
                                                    <button type="button" @click="editKelas.id = '{{ $c->id }}'; editKelas.class_name = '{{ addslashes($c->class_name) }}'; editKelas.wali_kelas_id = '{{ $c->wali_kelas_id ?? '' }}'; openModal = 'edit-kelas-modal'" class="text-xs font-medium px-2.5 py-1 rounded-lg border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800 transition">
                                                        Edit
                                                    </button>
                                                    <form action="/web/kelas/{{ $c->id }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kelas ini? Semua siswa dan mata pelajaran di kelas ini akan dipindahkan ke kelas umum.')" class="inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="text-xs font-medium px-2.5 py-1 rounded-lg border border-rose-200 dark:border-rose-900/50 text-rose-600 dark:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-950/30 transition">
                                                            Hapus
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="py-8 text-center text-slate-400 dark:text-slate-500 italic">
                                                Belum ada kelas terdaftar.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                            </div>
                        </div>
                    </div>

                    <!-- Modal: Create User -->
                    <div x-show="openModal === 'create-user'" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/40 dark:bg-slate-955/60 backdrop-blur-sm" x-cloak>
                        <div @click.away="openModal = null" 
                             class="w-full max-w-md bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl shadow-xl p-6 space-y-4 max-h-[90vh] overflow-y-auto">
                            <div class="flex justify-between items-center border-b border-slate-100 dark:border-slate-850 pb-3">
                                <h4 class="text-lg font-semibold text-slate-900 dark:text-slate-100">Tambah User Baru</h4>
                                <button @click="openModal = null" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200">&times;</button>
                            </div>
                            
                            <form action="{{ route('web.users.store') }}" method="POST" class="space-y-4">
                                @csrf
                                <input type="hidden" name="role_id" :value="createRoleId">
                                
                                <div class="p-3.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-150 dark:border-slate-800 flex items-center justify-between text-xs">
                                    <span class="font-medium text-slate-500">Mendaftarkan Sebagai:</span>
                                    <span class="font-bold text-indigo-600 dark:text-indigo-400 capitalize" x-text="roles.find(r => r.id == createRoleId)?.role_name || ''"></span>
                                </div>

                                <div x-show="createRoleId == siswaRoleId" x-transition class="space-y-2" x-cloak>
                                    <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-2">NIS (Nomor Induk Siswa)</label>
                                    <input type="text" name="nis" :required="createRoleId == siswaRoleId" placeholder="Contoh: 20260102" class="w-full px-3 py-2 border border-slate-200 dark:border-slate-800 rounded-xl bg-white dark:bg-slate-955 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                                </div>
                                <div x-show="createRoleId != siswaRoleId && createRoleId !== ''" x-transition class="space-y-2" x-cloak>
                                    <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-2">NUPTK (Nomor Unik Pendidik & Tenaga Kependidikan)</label>
                                    <input type="text" name="nuptk" :required="createRoleId != siswaRoleId && createRoleId !== ''" placeholder="Contoh: 987654321" class="w-full px-3 py-2 border border-slate-200 dark:border-slate-800 rounded-xl bg-white dark:bg-slate-955 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                                </div>

                                <div>
                                    <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-2">Nama Lengkap</label>
                                    <input type="text" name="name" required placeholder="Contoh: John Doe" class="w-full px-3 py-2 border border-slate-200 dark:border-slate-800 rounded-xl bg-white dark:bg-slate-955 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-2">Email</label>
                                    <input type="email" name="email" required placeholder="example@elearning.test" class="w-full px-3 py-2 border border-slate-200 dark:border-slate-800 rounded-xl bg-white dark:bg-slate-955 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-2">Password</label>
                                    <input type="password" name="password" required placeholder="••••••••" class="w-full px-3 py-2 border border-slate-200 dark:border-slate-800 rounded-xl bg-white dark:bg-slate-955 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                                </div>
                                <div x-show="createRoleId == siswaRoleId" x-transition class="space-y-2" x-cloak>
                                    <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-2">Kelas</label>
                                    <select name="class_id" :required="createRoleId == siswaRoleId" class="w-full px-3 py-2 border border-slate-200 dark:border-slate-800 rounded-xl bg-white dark:bg-slate-955 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                                        <option value="">-- Pilih Kelas --</option>
                                        <template x-for="c in classes" :key="c.id">
                                            <option :value="c.id" x-text="'Kelas ' + c.class_name"></option>
                                        </template>
                                    </select>
                                </div>
                                <div class="flex justify-end gap-2 pt-2">
                                    <button type="button" @click="openModal = null" class="px-4 py-2 border border-slate-200 dark:border-slate-800 text-slate-600 dark:text-slate-400 rounded-xl text-sm font-medium hover:bg-slate-50 dark:hover:bg-slate-800 transition">
                                        Batal
                                    </button>
                                    <button type="submit" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-sm font-medium transition shadow-sm">
                                        Simpan Pengguna
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                @endif

            </div>

            <!-- Modals Section using Alpine.js -->
            
            <!-- Modal 1: Create Mata Pelajaran -->
            <div x-show="openModal === 'create-mapel'" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/40 dark:bg-slate-950/60 backdrop-blur-sm" x-cloak>
                <div @click.away="openModal = null" class="w-full max-w-md bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl shadow-xl p-6 space-y-4 max-h-[90vh] overflow-y-auto">
                    <div class="flex justify-between items-center border-b border-slate-100 dark:border-slate-850 pb-3">
                        <h4 class="text-lg font-semibold text-slate-900 dark:text-slate-100">Tambah Mata Pelajaran</h4>
                        <button @click="openModal = null" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200">&times;</button>
                    </div>
                    
                    <form action="{{ route('web.mata-pelajaran.store') }}" method="POST" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-2">Nama Mata Pelajaran</label>
                            <input type="text" name="subject_name" required placeholder="Contoh: Matematika Peminatan" class="w-full px-3 py-2 border border-slate-200 dark:border-slate-800 rounded-xl bg-white dark:bg-slate-955 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-2">Deskripsi</label>
                            <textarea name="deskripsi" placeholder="Penjelasan singkat mengenai materi pelajaran..." rows="3" class="w-full px-3 py-2 border border-slate-200 dark:border-slate-800 rounded-xl bg-white dark:bg-slate-955 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"></textarea>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-2">Guru Pengampu</label>
                            <select name="user_id" class="w-full px-3 py-2 border border-slate-200 dark:border-slate-800 rounded-xl bg-white dark:bg-slate-955 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                                <option value="">-- Pilih Guru Pengampu --</option>
                                @foreach($teachers as $t)
                                    <option value="{{ $t->id }}">{{ $t->name }} ({{ $t->email }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-2">Kelas Sasaran</label>
                            <select name="class_id" class="w-full px-3 py-2 border border-slate-200 dark:border-slate-800 rounded-xl bg-white dark:bg-slate-955 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                                <option value="">-- Semua Kelas / Umum --</option>
                                @foreach($classes as $c)
                                    <option value="{{ $c->id }}">Kelas {{ $c->class_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="flex justify-end gap-2 pt-2">
                            <button type="button" @click="openModal = null" class="px-4 py-2 border border-slate-200 dark:border-slate-800 text-slate-600 dark:text-slate-400 rounded-xl text-sm font-medium hover:bg-slate-50 dark:hover:bg-slate-800 transition">
                                Batal
                            </button>
                            <button type="submit" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-sm font-medium transition shadow-sm">
                                Simpan Kelas
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Modal 2: Upload Materi -->
            <div x-show="openModal === 'upload-materi'" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/40 dark:bg-slate-955/60 backdrop-blur-sm" x-cloak>
                <div @click.away="openModal = null" class="w-full max-w-md bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl shadow-xl p-6 space-y-4 max-h-[90vh] overflow-y-auto">
                    <div class="flex justify-between items-center border-b border-slate-100 dark:border-slate-850 pb-3">
                        <h4 class="text-lg font-semibold text-slate-900 dark:text-slate-100">Unggah Materi Ajar</h4>
                        <button @click="openModal = null" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200">&times;</button>
                    </div>
                    
                    <form action="{{ route('web.materi.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-2">Pilih Mata Pelajaran</label>
                            <select name="subject_id" required class="w-full px-3 py-2 border border-slate-200 dark:border-slate-800 rounded-xl bg-white dark:bg-slate-955 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                                <option value="">-- Pilih Mata Pelajaran --</option>
                                @foreach($subjects as $sub)
                                    <option value="{{ $sub->id }}">{{ $sub->subject_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-2">Judul Materi</label>
                            <input type="text" name="title" required placeholder="Contoh: Bab 1 - Hukum Newton" class="w-full px-3 py-2 border border-slate-200 dark:border-slate-800 rounded-xl bg-white dark:bg-slate-955 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-2">File Materi (PDF/ZIP)</label>
                            <input type="file" name="file" required class="w-full text-sm text-slate-500 dark:text-slate-400 border border-slate-200 dark:border-slate-800 rounded-xl p-2 bg-white dark:bg-slate-955">
                        </div>
                        <div class="flex justify-end gap-2 pt-2">
                            <button type="button" @click="openModal = null" class="px-4 py-2 border border-slate-200 dark:border-slate-800 text-slate-600 dark:text-slate-400 rounded-xl text-sm font-medium hover:bg-slate-50 dark:hover:bg-slate-800 transition">
                                Batal
                            </button>
                            <button type="submit" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-sm font-medium transition shadow-sm">
                                Unggah Materi
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Modal 3: Create Tugas -->
            <div x-show="openModal === 'create-tugas'" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/40 dark:bg-slate-955/60 backdrop-blur-sm" x-cloak>
                <div @click.away="openModal = null" 
                     x-data="{ type: 'tugas_file', questions: [] }"
                     class="w-full max-w-lg bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl shadow-xl p-6 space-y-4 max-h-[90vh] overflow-y-auto">
                    <div class="flex justify-between items-center border-b border-slate-100 dark:border-slate-850 pb-3">
                        <h4 class="text-lg font-semibold text-slate-900 dark:text-slate-100">Buat Tugas Baru</h4>
                        <button @click="openModal = null" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200">&times;</button>
                    </div>
                    
                    <form action="{{ route('web.tugas.store') }}" method="POST" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-2">Pilih Mata Pelajaran</label>
                            <select name="subject_id" required class="w-full px-3 py-2 border border-slate-200 dark:border-slate-800 rounded-xl bg-white dark:bg-slate-955 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                                <option value="">-- Pilih Mata Pelajaran --</option>
                                @foreach($subjects as $sub)
                                    <option value="{{ $sub->id }}">{{ $sub->subject_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-2">Judul Tugas</label>
                            <input type="text" name="title" required placeholder="Contoh: Latihan Soal Termodinamika" class="w-full px-3 py-2 border border-slate-200 dark:border-slate-800 rounded-xl bg-white dark:bg-slate-955 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-2">Deskripsi / Petunjuk</label>
                            <textarea name="description" required placeholder="Tuliskan petunjuk tugas..." rows="3" class="w-full px-3 py-2 border border-slate-200 dark:border-slate-800 rounded-xl bg-white dark:bg-slate-955 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"></textarea>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-2">Tipe Tugas</label>
                                <select name="type" x-model="type" required class="w-full px-3 py-2 border border-slate-200 dark:border-slate-800 rounded-xl bg-white dark:bg-slate-955 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                                    <option value="tugas_file">Upload File</option>
                                    <option value="kuis">Kuis (Teori)</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-2">Tenggat Waktu</label>
                                <input type="date" name="due_date" required class="w-full px-3 py-2 border border-slate-200 dark:border-slate-800 rounded-xl bg-white dark:bg-slate-955 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                            </div>
                        </div>

                        <!-- Quiz Questions Builder (shows only when type is 'kuis') -->
                        <div x-show="type === 'kuis'" class="space-y-4 border-t border-slate-100 dark:border-slate-800 pt-4" x-transition x-cloak>
                            <div class="flex justify-between items-center">
                                <h5 class="text-sm font-semibold text-slate-700 dark:text-slate-300">Daftar Pertanyaan Kuis</h5>
                                <button type="button" @click="questions.push({ question_text: '', options: ['', '', '', ''], correct_answer: '' })" class="px-3 py-1 bg-indigo-50 dark:bg-indigo-950/40 text-indigo-600 dark:text-indigo-400 border border-indigo-200 dark:border-indigo-800 rounded-lg text-xs font-semibold transition">
                                    + Tambah Soal
                                </button>
                            </div>

                            <template x-for="(q, idx) in questions" :key="idx">
                                <div class="p-4 rounded-xl border border-slate-200 dark:border-slate-800 space-y-3 bg-slate-50/50 dark:bg-slate-900/20">
                                    <div class="flex justify-between items-center">
                                        <span class="text-xs font-bold text-slate-500">Soal #<span x-text="idx + 1"></span></span>
                                        <button type="button" @click="questions.splice(idx, 1)" class="text-rose-500 hover:text-rose-700 text-xs font-semibold">Hapus</button>
                                    </div>
                                    <div>
                                        <input type="text" x-model="q.question_text" :name="'questions['+idx+'][question_text]'" required placeholder="Pertanyaan..." class="w-full px-3 py-1.5 border border-slate-200 dark:border-slate-800 rounded-lg bg-white dark:bg-slate-955 text-xs focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                                    </div>
                                    <div class="grid grid-cols-2 gap-2">
                                        <template x-for="(opt, oidx) in q.options" :key="oidx">
                                            <div class="flex items-center gap-1.5">
                                                <span class="text-xs font-mono font-bold text-slate-400" x-text="String.fromCharCode(65 + oidx)"></span>
                                                <input type="text" :name="'questions['+idx+'][options]['+oidx+']'" required x-model="q.options[oidx]" placeholder="Pilihan..." class="w-full px-2 py-1 border border-slate-200 dark:border-slate-800 rounded-md bg-white dark:bg-slate-955 text-xs focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                                            </div>
                                        </template>
                                    </div>
                                    <div>
                                        <label class="block text-[10px] font-semibold text-slate-400 uppercase tracking-wider mb-1">Kunci Jawaban</label>
                                        <select :name="'questions['+idx+'][correct_answer]'" x-model="q.correct_answer" required class="w-full px-2 py-1 border border-slate-200 dark:border-slate-800 rounded-md bg-white dark:bg-slate-955 text-xs focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                                            <option value="">-- Pilih Jawaban Benar --</option>
                                            <template x-for="(opt, oidx) in q.options" :key="oidx">
                                                <option :value="q.options[oidx]" x-text="String.fromCharCode(65 + oidx) + ': ' + q.options[oidx]"></option>
                                            </template>
                                        </select>
                                    </div>
                                </div>
                            </template>
                        </div>

                        <div class="flex justify-end gap-2 pt-2">
                            <button type="button" @click="openModal = null" class="px-4 py-2 border border-slate-200 dark:border-slate-800 text-slate-600 dark:text-slate-400 rounded-xl text-sm font-medium hover:bg-slate-50 dark:hover:bg-slate-800 transition">
                                Batal
                            </button>
                            <button type="submit" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-sm font-medium transition shadow-sm">
                                Posting Tugas
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Modal: Edit User -->
            <div x-show="openModal === 'edit-user'" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/40 dark:bg-slate-955/60 backdrop-blur-sm" x-cloak>
                <div @click.away="openModal = null" 
                     x-data="{ roles: @js($roles), classes: @js($classes) }"
                     class="w-full max-w-md bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl shadow-xl p-6 space-y-4 max-h-[90vh] overflow-y-auto">
                    <div class="flex justify-between items-center border-b border-slate-100 dark:border-slate-850 pb-3">
                        <h4 class="text-lg font-semibold text-slate-900 dark:text-slate-100">Edit Pengguna</h4>
                        <button @click="openModal = null" class="text-slate-400 hover:text-slate-655 dark:hover:text-slate-200">&times;</button>
                    </div>
                    
                    <form :action="'/web/users/' + editUser.id" method="POST" class="space-y-4">
                        @csrf
                        @method('PUT')
                        <div x-show="roles.find(r => r.id == editUser.role_id)?.role_name === 'Siswa'" x-transition class="space-y-2" x-cloak>
                            <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-2">NIS (Nomor Induk Siswa)</label>
                            <input type="text" name="nis" :required="roles.find(r => r.id == editUser.role_id)?.role_name === 'Siswa'" x-model="editUser.nis" class="w-full px-3 py-2 border border-slate-200 dark:border-slate-800 rounded-xl bg-white dark:bg-slate-955 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        </div>
                        <div x-show="roles.find(r => r.id == editUser.role_id)?.role_name !== 'Siswa' && editUser.role_id !== ''" x-transition class="space-y-2" x-cloak>
                            <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-2">NUPTK (Nomor Unik Pendidik & Tenaga Kependidikan)</label>
                            <input type="text" name="nuptk" :required="roles.find(r => r.id == editUser.role_id)?.role_name !== 'Siswa' && editUser.role_id !== ''" x-model="editUser.nuptk" class="w-full px-3 py-2 border border-slate-200 dark:border-slate-800 rounded-xl bg-white dark:bg-slate-955 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-2">Nama Lengkap</label>
                            <input type="text" name="name" x-model="editUser.name" required class="w-full px-3 py-2 border border-slate-200 dark:border-slate-800 rounded-xl bg-white dark:bg-slate-955 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-2">Email</label>
                            <input type="email" name="email" x-model="editUser.email" required class="w-full px-3 py-2 border border-slate-200 dark:border-slate-800 rounded-xl bg-white dark:bg-slate-955 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-2">Password (Kosongkan jika tidak diubah)</label>
                            <input type="password" name="password" placeholder="••••••••" class="w-full px-3 py-2 border border-slate-200 dark:border-slate-800 rounded-xl bg-white dark:bg-slate-955 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-2">Role</label>
                            <select name="role_id" x-model="editUser.role_id" required class="w-full px-3 py-2 border border-slate-200 dark:border-slate-800 rounded-xl bg-white dark:bg-slate-955 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                                <option value="">-- Pilih Role --</option>
                                <template x-for="r in roles" :key="r.id">
                                    <option :value="r.id" x-text="r.role_name" :selected="r.id == editUser.role_id"></option>
                                </template>
                            </select>
                        </div>
                        <!-- Show Class selection dropdown only if selected role is 'Siswa' -->
                        <div x-show="roles.find(r => r.id == editUser.role_id)?.role_name === 'Siswa'" x-transition class="space-y-2" x-cloak>
                            <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-2">Kelas</label>
                            <select name="class_id" :required="roles.find(r => r.id == editUser.role_id)?.role_name === 'Siswa'" x-model="editUser.class_id" class="w-full px-3 py-2 border border-slate-200 dark:border-slate-800 rounded-xl bg-white dark:bg-slate-955 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                                <option value="">-- Pilih Kelas --</option>
                                <template x-for="c in classes" :key="c.id">
                                    <option :value="c.id" x-text="c.class_name" :selected="c.id == editUser.class_id"></option>
                                </template>
                            </select>
                        </div>
                        <div class="flex justify-end gap-2 pt-2">
                            <button type="button" @click="openModal = null" class="px-4 py-2 border border-slate-200 dark:border-slate-800 text-slate-600 dark:text-slate-400 rounded-xl text-sm font-medium hover:bg-slate-50 dark:hover:bg-slate-800 transition">
                                Batal
                            </button>
                            <button type="submit" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-sm font-medium transition shadow-sm">
                                Update Pengguna
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Modal: Edit Mata Pelajaran -->
            <div x-show="openModal === 'edit-mapel'" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/40 dark:bg-slate-955/60 backdrop-blur-sm" x-cloak>
                <div @click.away="openModal = null" class="w-full max-w-md bg-white dark:bg-slate-900 border border-slate-200/60 dark:border-slate-800/60 rounded-2xl shadow-2xl p-6 space-y-4 max-h-[90vh] overflow-y-auto">
                    <div class="flex justify-between items-center border-b border-slate-100 dark:border-slate-850 pb-3">
                        <h4 class="font-display font-bold text-lg text-slate-900 dark:text-slate-100">Edit Mata Pelajaran</h4>
                        <button @click="openModal = null" class="text-slate-400 hover:text-slate-655 dark:hover:text-slate-200">&times;</button>
                    </div>
                    
                    <form :action="'/web/mata-pelajaran/' + editSubject.id" method="POST" class="space-y-4">
                        @csrf
                        @method('PUT')
                        <div>
                            <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-2">Nama Mata Pelajaran</label>
                            <input type="text" name="subject_name" x-model="editSubject.subject_name" required class="w-full px-3 py-2 border border-slate-200 dark:border-slate-800 rounded-xl bg-white dark:bg-slate-955 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-2">Deskripsi</label>
                            <textarea name="deskripsi" x-model="editSubject.deskripsi" placeholder="Penjelasan singkat..." rows="3" class="w-full px-3 py-2 border border-slate-200 dark:border-slate-800 rounded-xl bg-white dark:bg-slate-955 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"></textarea>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-2">Guru Pengampu</label>
                            <select name="user_id" x-model="editSubject.user_id" class="w-full px-3 py-2 border border-slate-200 dark:border-slate-800 rounded-xl bg-white dark:bg-slate-955 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                                <option value="">-- Pilih Guru Pengampu --</option>
                                @foreach($teachers as $t)
                                    <option value="{{ $t->id }}" :selected="editSubject.user_id == '{{ $t->id }}'">{{ $t->name }} ({{ $t->email }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-2">Kelas Sasaran</label>
                            <select name="class_id" x-model="editSubject.class_id" class="w-full px-3 py-2 border border-slate-200 dark:border-slate-800 rounded-xl bg-white dark:bg-slate-955 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                                <option value="">-- Semua Kelas / Umum --</option>
                                @foreach($classes as $c)
                                    <option value="{{ $c->id }}" :selected="editSubject.class_id == '{{ $c->id }}'">Kelas {{ $c->class_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="flex justify-end gap-2 pt-2">
                            <button type="button" @click="openModal = null" class="px-4 py-2 border border-slate-200 dark:border-slate-800 text-slate-600 dark:text-slate-400 rounded-xl text-sm font-medium hover:bg-slate-50 dark:hover:bg-slate-800 transition">
                                Batal
                            </button>
                            <button type="submit" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-sm font-medium transition shadow-sm">
                                Update Mata Pelajaran
                            </button>
                        </div>
                    </form>
                </div>
            </div>
 
            <!-- Modal: Create Kelas -->
            <div x-show="openModal === 'create-kelas'" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/40 dark:bg-slate-955/60 backdrop-blur-sm" x-cloak>
                <div @click.away="openModal = null" class="w-full max-w-md bg-white dark:bg-slate-900 border border-slate-200/60 dark:border-slate-800/60 rounded-2xl shadow-2xl p-6 space-y-4 max-h-[90vh] overflow-y-auto">
                    <div class="flex justify-between items-center border-b border-slate-100 dark:border-slate-855 pb-3">
                        <h4 class="font-display font-bold text-lg text-slate-900 dark:text-slate-100">Tambah Kelas Baru</h4>
                        <button @click="openModal = null" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200">&times;</button>
                    </div>
                    
                    <form action="{{ route('web.kelas.store') }}" method="POST" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-2">Nama Kelas</label>
                            <input type="text" name="class_name" required placeholder="Contoh: 10-A" class="w-full px-3 py-2 border border-slate-200 dark:border-slate-800 rounded-xl bg-white dark:bg-slate-955 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-2">Wali Kelas</label>
                            <select name="wali_kelas_id" class="w-full px-3 py-2 border border-slate-200 dark:border-slate-800 rounded-xl bg-white dark:bg-slate-955 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                                <option value="">-- Pilih Wali Kelas --</option>
                                @foreach($teachers as $t)
                                    <option value="{{ $t->id }}">{{ $t->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="flex justify-end gap-2 pt-2">
                            <button type="button" @click="openModal = null" class="px-4 py-2 border border-slate-200 dark:border-slate-800 text-slate-600 dark:text-slate-400 rounded-xl text-sm font-medium hover:bg-slate-50 dark:hover:bg-slate-800 transition">
                                Batal
                            </button>
                            <button type="submit" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-sm font-medium transition shadow-sm">
                                Simpan Kelas
                            </button>
                        </div>
                    </form>
                </div>
            </div>
 
            <!-- Modal: Edit Kelas -->
            <div x-show="openModal === 'edit-kelas-modal'" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/40 dark:bg-slate-950/60 backdrop-blur-sm" x-cloak>
                <div @click.away="openModal = null" class="w-full max-w-md bg-white dark:bg-slate-900 border border-slate-200/60 dark:border-slate-800/60 rounded-2xl shadow-2xl p-6 space-y-4 max-h-[90vh] overflow-y-auto">
                    <div class="flex justify-between items-center border-b border-slate-100 dark:border-slate-800 pb-3">
                        <h4 class="font-display font-bold text-lg text-slate-900 dark:text-slate-100">Edit Nama Kelas</h4>
                        <button @click="openModal = null" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200">&times;</button>
                    </div>
                    
                    <form :action="'/web/kelas/' + editKelas.id" method="POST" class="space-y-4">
                        @csrf
                        @method('PUT')
                        <div>
                            <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-2">Nama Kelas</label>
                            <input type="text" name="class_name" x-model="editKelas.class_name" required class="w-full px-3 py-2 border border-slate-200 dark:border-slate-800 rounded-xl bg-white dark:bg-slate-900 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-2">Wali Kelas</label>
                            <select name="wali_kelas_id" x-model="editKelas.wali_kelas_id" class="w-full px-3 py-2 border border-slate-200 dark:border-slate-800 rounded-xl bg-white dark:bg-slate-900 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                                <option value="">-- Pilih Wali Kelas --</option>
                                @foreach($teachers as $t)
                                    <option value="{{ $t->id }}" :selected="editKelas.wali_kelas_id == '{{ $t->id }}'">{{ $t->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="flex justify-end gap-2 pt-2">
                            <button type="button" @click="openModal = null" class="px-4 py-2 border border-slate-200 dark:border-slate-800 text-slate-600 dark:text-slate-400 rounded-xl text-sm font-medium hover:bg-slate-50 dark:hover:bg-slate-800 transition">
                                Batal
                            </button>
                            <button type="submit" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-sm font-medium transition shadow-sm">
                                Update Kelas
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
