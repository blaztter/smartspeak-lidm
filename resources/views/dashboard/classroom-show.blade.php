@extends('dashboard.layout')

@section('page-title', $classroom->name)
@section('page-description', 'Kelas oleh ' . $classroom->teacher->name)

@section('content')
    <div class="space-y-4 md:space-y-6">
        @if (session('status'))
            <script>
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil',
                    text: @json(session('status')),
                    confirmButtonColor: '#A90C63'
                });
            </script>
        @endif

        <div class="bg-white rounded-lg shadow-sm p-4 md:p-6">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between">
                <div>
                    <h2 class="text-lg md:text-xl font-semibold text-gray-900">{{ $classroom->name }}</h2>
                    <p class="text-sm text-gray-600">Guru: {{ $classroom->teacher->name }} • Kode: {{ $classroom->code }}</p>
                </div>
                <div class="text-sm text-gray-600 mt-2 md:mt-0">Kapasitas: {{ $classroom->capacity }} siswa</div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 md:gap-6">
            <div class="lg:col-span-2 space-y-4">
                <div class="bg-white rounded-lg shadow-sm p-4 md:p-6">
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="text-base md:text-lg font-semibold text-gray-900">Daftar Tugas</h3>
                    </div>

                    <div class="space-y-3">
                        @forelse ($assignments as $a)
                            <div class="p-3 border border-gray-200 rounded-lg flex items-start justify-between">
                                <div>
                                    <div class="font-medium text-gray-900">{{ $a->title }}</div>
                                    @if ($a->description)
                                        <div class="text-sm text-gray-600">{{ $a->description }}</div>
                                    @endif
                                    <div class="text-xs text-gray-500 mt-1">Deadline:
                                        {{ $a->deadline_at?->format('d M Y H:i') ?? '-' }}</div>
                                </div>
                                @if (now()->lessThan($a->deadline_at) || !$a->deadline_at)
                                    @if ($user->user_type === 'student')
                                        <form method="POST" action="{{ route('assignments.submit', $a) }}"
                                            enctype="multipart/form-data" class="flex items-center space-x-2">
                                            @csrf
                                            <input type="file" name="file" class="text-xs" required>
                                            <button type="submit" class="px-3 py-1 text-white text-sm rounded-lg"
                                                style="background: linear-gradient(135deg, #EF2B88, #A90C63);">Kumpulkan</button>
                                        </form>
                                    @else
                                        <a href="#submissions-{{ $a->id }}"
                                            class="px-3 py-1 text-sm rounded-lg border border-gray-300 text-gray-700">Lihat
                                            pengumpulan</a>
                                    @endif
                                @else
                                    <span class="px-2 py-1 text-xs font-medium text-gray-600 bg-gray-100 rounded-lg">Lewat
                                        deadline</span>
                                @endif
                            </div>
                        @empty
                            <div class="text-gray-600 text-sm">Belum ada tugas.</div>
                        @endforelse
                    </div>
                </div>

                @if ($user->user_type === 'teacher')
                    <div class="bg-white rounded-lg shadow-sm p-4 md:p-6">
                        <h3 class="text-base md:text-lg font-semibold text-gray-900 mb-3">Buat Tugas</h3>
                        <form method="POST" action="{{ route('classes.assignments.store', $classroom) }}"
                            class="space-y-3">
                            @csrf
                            <input type="text" name="title" required placeholder="Judul tugas"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-500 focus:border-transparent text-sm">
                            <textarea name="description" rows="3" placeholder="Deskripsi (opsional)"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-500 focus:border-transparent text-sm"></textarea>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-xs text-gray-600 mb-1">Deadline</label>
                                    <input type="datetime-local" name="deadline_at"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-500 focus:border-transparent text-sm">
                                </div>
                            </div>
                            <button type="submit" class="px-4 py-2 text-white font-semibold rounded-lg text-sm"
                                style="background: linear-gradient(135deg, #EF2B88, #A90C63);">Simpan Tugas</button>
                        </form>
                    </div>
                @endif
            </div>

            <div class="space-y-4">
                <div class="bg-white rounded-lg shadow-sm p-4 md:p-6">
                    <h3 class="text-base md:text-lg font-semibold text-gray-900 mb-3">Siswa</h3>
                    <ul class="space-y-2">
                        @forelse ($classroom->students as $s)
                            <li class="flex items-center justify-between">
                                <span class="text-sm text-gray-800">{{ $s->name }}</span>
                                <span class="text-xs text-gray-500">{{ $s->email }}</span>
                            </li>
                        @empty
                            <li class="text-sm text-gray-600">Belum ada siswa yang bergabung.</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection
