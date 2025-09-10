@extends('dashboard.layout')

@section('page-title', 'Kelas')
@section('page-description', 'Kelola kelas dan tugas pembelajaran Anda')

@section('content')
    <div class="space-y-4 md:space-y-6">
        @if (session('status'))
            <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <!-- Teacher Actions -->
        @if ($user->user_type === 'teacher')
            <div class="bg-white rounded-lg shadow-sm p-4 md:p-6">
                <form method="POST" action="{{ route('classes.store') }}" class="space-y-4">
                    @csrf
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between">
                        <h3 class="text-base md:text-lg font-semibold text-gray-900 mb-2 md:mb-0">Buat Kelas Baru</h3>
                        <button type="submit"
                            class="px-3 py-2 md:px-4 md:py-2 text-white font-semibold rounded-lg text-sm md:text-base"
                            style="background: linear-gradient(135deg, #EF2B88, #A90C63);">+ Buat Kelas</button>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-3 md:gap-4">
                        <div>
                            <label class="block text-xs md:text-sm font-medium text-gray-700 mb-1 md:mb-2"
                                for="name">Nama Kelas</label>
                            <input id="name" name="name" type="text" value="{{ old('name') }}"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-500 focus:border-transparent text-sm md:text-base"
                                placeholder="Contoh: Public Speaking Dasar" required>
                        </div>
                        <div>
                            <label class="block text-xs md:text-sm font-medium text-gray-700 mb-1 md:mb-2">Kode
                                Kelas</label>
                            <input type="text"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-500 focus:border-transparent text-sm md:text-base"
                                placeholder="Kode otomatis saat disimpan" readonly>
                        </div>
                        <div>
                            <label class="block text-xs md:text-sm font-medium text-gray-700 mb-1 md:mb-2"
                                for="capacity">Kapasitas</label>
                            <select id="capacity" name="capacity"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-500 focus:border-transparent text-sm md:text-base">
                                @foreach ([30, 25, 20, 15] as $cap)
                                    <option value="{{ $cap }}" {{ old('capacity', 30) == $cap ? 'selected' : '' }}>
                                        {{ $cap }} Siswa</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </form>
            </div>
        @endif

        <!-- Student Join Class -->
        @if ($user->user_type === 'student')
            <div class="bg-white rounded-lg shadow-sm p-4 md:p-6">
                <form method="POST" action="{{ route('classes.join') }}" class="space-y-3">
                    @csrf
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-3 md:mb-4">
                        <h3 class="text-base md:text-lg font-semibold text-gray-900 mb-2 md:mb-0">Bergabung dengan Kelas
                        </h3>
                    </div>

                    <div class="flex flex-col md:flex-row space-y-2 md:space-y-0 md:space-x-4">
                        <input name="code" type="text"
                            class="flex-1 px-3 py-2 md:px-4 md:py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-500 focus:border-transparent text-sm md:text-base"
                            placeholder="Masukkan kode kelas" required>
                        <button type="submit"
                            class="px-4 py-2 md:px-6 md:py-2 text-white font-semibold rounded-lg text-sm md:text-base"
                            style="background: linear-gradient(135deg, #EF2B88, #A90C63);">Bergabung</button>
                    </div>
                </form>
            </div>
        @endif

        <!-- My Classes -->
        <div class="bg-white rounded-lg shadow-sm p-4 md:p-6">
            <h3 class="text-base md:text-lg font-semibold text-gray-900 mb-4 md:mb-6">Kelas Saya</h3>

            @php
                $classes = $user->user_type === 'teacher' ? $teacherClasses : $joinedClasses;
            @endphp

            @if (isset($classes) && count($classes))
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 md:gap-6 mb-4">
                    @foreach ($classes as $class)
                        <div class="border border-gray-200 rounded-lg p-4 md:p-6 hover:shadow-md transition-shadow">
                            <div class="flex items-center justify-between mb-3 md:mb-4">
                                <span
                                    class="px-2 py-1 text-xs font-medium text-green-800 bg-green-100 rounded-full">Aktif</span>
                                <div class="flex items-center space-x-2">
                                    <span class="text-xs md:text-sm text-gray-500">Kode: <span class="font-semibold"
                                            id="code-{{ $class->id }}">{{ $class->code }}</span></span>
                                    <button type="button" class="text-gray-400 hover:text-gray-600"
                                        data-copy-target="#code-{{ $class->id }}" title="Salin kode">
                                        <svg class="w-3 h-3 md:w-4 md:h-4" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                        </svg>
                                    </button>
                                </div>
                            </div>

                            <h4 class="text-lg md:text-xl font-bold text-gray-900 mb-2">{{ $class->name }}</h4>
                            <p class="text-gray-600 text-xs md:text-sm mb-3 md:mb-4">Kapasitas: {{ $class->capacity }}
                                siswa</p>

                            <div class="flex flex-col md:flex-row space-y-2 md:space-y-0 md:space-x-2">
                                <a href="{{ route('classes.show', $class) }}"
                                    class="flex-1 text-center px-3 py-2 md:px-4 md:py-2 text-sm font-medium text-white rounded-lg text-xs md:text-sm"
                                    style="background: linear-gradient(135deg, #EF2B88, #A90C63);">Masuk Kelas</a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center text-gray-600 py-8 border border-dashed border-gray-300 rounded-lg">Belum ada kelas.
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 md:gap-6 hidden">
                <!-- Class 1 -->
                <div class="border border-gray-200 rounded-lg p-4 md:p-6 hover:shadow-md transition-shadow">
                    <div class="flex items-center justify-between mb-3 md:mb-4">
                        <span class="px-2 py-1 text-xs font-medium text-green-800 bg-green-100 rounded-full">Aktif</span>
                        <div class="flex items-center space-x-2">
                            <span class="text-xs md:text-sm text-gray-500">Kode: PS101</span>
                            <button class="text-gray-400 hover:text-gray-600">
                                <svg class="w-3 h-3 md:w-4 md:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <h4 class="text-lg md:text-xl font-bold text-gray-900 mb-2">Public Speaking Dasar</h4>
                    <p class="text-gray-600 text-xs md:text-sm mb-3 md:mb-4">Kelas untuk mempelajari dasar-dasar public
                        speaking</p>

                    <div class="flex items-center justify-between mb-3 md:mb-4">
                        <div class="flex items-center space-x-2">
                            <svg class="w-3 h-3 md:w-4 md:h-4 text-gray-400" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                            <span class="text-xs md:text-sm text-gray-600">25 Siswa</span>
                        </div>
                        <div class="flex items-center space-x-2">
                            <svg class="w-3 h-3 md:w-4 md:h-4 text-gray-400" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span class="text-xs md:text-sm text-gray-600">2 jam yang lalu</span>
                        </div>
                    </div>

                    <div class="flex flex-col md:flex-row space-y-2 md:space-y-0 md:space-x-2">
                        <button
                            class="flex-1 px-3 py-2 md:px-4 md:py-2 text-sm font-medium text-white rounded-lg text-xs md:text-sm"
                            style="background: linear-gradient(135deg, #EF2B88, #A90C63);">
                            Masuk Kelas
                        </button>
                        @if ($user->user_type === 'teacher')
                            <button
                                class="px-2 py-2 md:px-3 md:py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200">
                                <svg class="w-3 h-3 md:w-4 md:h-4" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </button>
                        @endif
                    </div>
                </div>

                <!-- Class 2 -->
                <div class="border border-gray-200 rounded-lg p-4 md:p-6 hover:shadow-md transition-shadow">
                    <div class="flex items-center justify-between mb-3 md:mb-4">
                        <span class="px-2 py-1 text-xs font-medium text-green-800 bg-green-100 rounded-full">Aktif</span>
                        <div class="flex items-center space-x-2">
                            <span class="text-xs md:text-sm text-gray-500">Kode: AS201</span>
                            <button class="text-gray-400 hover:text-gray-600">
                                <svg class="w-3 h-3 md:w-4 md:h-4" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <h4 class="text-lg md:text-xl font-bold text-gray-900 mb-2">Analisis Suara & Intonasi</h4>
                    <p class="text-gray-600 text-xs md:text-sm mb-3 md:mb-4">Tingkatkan kualitas suara dan intonasi</p>

                    <div class="flex items-center justify-between mb-3 md:mb-4">
                        <div class="flex items-center space-x-2">
                            <svg class="w-3 h-3 md:w-4 md:h-4 text-gray-400" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                            <span class="text-xs md:text-sm text-gray-600">18 Siswa</span>
                        </div>
                        <div class="flex items-center space-x-2">
                            <svg class="w-3 h-3 md:w-4 md:h-4 text-gray-400" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span class="text-xs md:text-sm text-gray-600">1 hari yang lalu</span>
                        </div>
                    </div>

                    <div class="flex flex-col md:flex-row space-y-2 md:space-y-0 md:space-x-2">
                        <button
                            class="flex-1 px-3 py-2 md:px-4 md:py-2 text-sm font-medium text-white rounded-lg text-xs md:text-sm"
                            style="background: linear-gradient(135deg, #EF2B88, #A90C63);">
                            Masuk Kelas
                        </button>
                        @if ($user->user_type === 'teacher')
                            <button
                                class="px-2 py-2 md:px-3 md:py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200">
                                <svg class="w-3 h-3 md:w-4 md:h-4" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </button>
                        @endif
                    </div>
                </div>

                <!-- Class 3 -->
                <div class="border border-gray-200 rounded-lg p-4 md:p-6 hover:shadow-md transition-shadow">
                    <div class="flex items-center justify-between mb-3 md:mb-4">
                        <span class="px-2 py-1 text-xs font-medium text-yellow-800 bg-yellow-100 rounded-full">Sedang
                            Berlangsung</span>
                        <div class="flex items-center space-x-2">
                            <span class="text-xs md:text-sm text-gray-500">Kode: GM301</span>
                            <button class="text-gray-400 hover:text-gray-600">
                                <svg class="w-3 h-3 md:w-4 md:h-4" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <h4 class="text-lg md:text-xl font-bold text-gray-900 mb-2">Gestur & Mimik</h4>
                    <p class="text-gray-600 text-xs md:text-sm mb-3 md:mb-4">Latih ekspresi wajah dan gerakan tubuh</p>

                    <div class="flex items-center justify-between mb-3 md:mb-4">
                        <div class="flex items-center space-x-2">
                            <svg class="w-3 h-3 md:w-4 md:h-4 text-gray-400" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                            <span class="text-xs md:text-sm text-gray-600">22 Siswa</span>
                        </div>
                        <div class="flex items-center space-x-2">
                            <svg class="w-3 h-3 md:w-4 md:h-4 text-gray-400" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span class="text-xs md:text-sm text-gray-600">Sekarang</span>
                        </div>
                    </div>

                    <div class="flex flex-col md:flex-row space-y-2 md:space-y-0 md:space-x-2">
                        <button
                            class="flex-1 px-3 py-2 md:px-4 md:py-2 text-sm font-medium text-white rounded-lg text-xs md:text-sm"
                            style="background: linear-gradient(135deg, #EF2B88, #A90C63);">
                            Masuk Kelas
                        </button>
                        @if ($user->user_type === 'teacher')
                            <button
                                class="px-2 py-2 md:px-3 md:py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200">
                                <svg class="w-3 h-3 md:w-4 md:h-4" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Assignments -->
        <div class="bg-white rounded-lg shadow-sm p-4 md:p-6">
            <h3 class="text-base md:text-lg font-semibold text-gray-900 mb-4 md:mb-6">Tugas Terbaru</h3>

            <div class="space-y-3 md:space-y-4">
                <div
                    class="flex flex-col md:flex-row md:items-center md:justify-between p-3 md:p-4 border border-gray-200 rounded-lg">
                    <div class="flex items-center space-x-3 md:space-x-4 mb-3 md:mb-0">
                        <div class="p-2 rounded-lg bg-pink-100">
                            <svg class="w-4 h-4 md:w-6 md:h-6 text-pink-600" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </div>
                        <div>
                            <h4 class="font-medium text-gray-900 text-sm md:text-base">Latihan Intonasi - Kelas AS201</h4>
                            <p class="text-xs md:text-sm text-gray-600">Deadline: 2 hari lagi</p>
                        </div>
                    </div>
                    <div class="flex flex-col md:flex-row items-start md:items-center space-y-2 md:space-y-0 md:space-x-2">
                        <span class="px-2 py-1 text-xs font-medium text-yellow-800 bg-yellow-100 rounded-full">Belum
                            Dikumpulkan</span>
                        <button
                            class="px-3 py-1 md:px-4 md:py-2 text-sm font-medium text-white rounded-lg text-xs md:text-sm"
                            style="background: linear-gradient(135deg, #EF2B88, #A90C63);">
                            Kumpulkan
                        </button>
                    </div>
                </div>

                <div
                    class="flex flex-col md:flex-row md:items-center md:justify-between p-3 md:p-4 border border-gray-200 rounded-lg">
                    <div class="flex items-center space-x-3 md:space-x-4 mb-3 md:mb-0">
                        <div class="p-2 rounded-lg bg-green-100">
                            <svg class="w-4 h-4 md:w-6 md:h-6 text-green-600" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div>
                            <h4 class="font-medium text-gray-900 text-sm md:text-base">Presentasi Diri - Kelas PS101</h4>
                            <p class="text-xs md:text-sm text-gray-600">Deadline: 1 minggu yang lalu</p>
                        </div>
                    </div>
                    <div class="flex flex-col md:flex-row items-start md:items-center space-y-2 md:space-y-0 md:space-x-2">
                        <span class="px-2 py-1 text-xs font-medium text-green-800 bg-green-100 rounded-full">Selesai</span>
                        <span class="text-xs md:text-sm font-medium text-gray-900">Skor: 85%</span>
                    </div>
                </div>

                <div
                    class="flex flex-col md:flex-row md:items-center md:justify-between p-3 md:p-4 border border-gray-200 rounded-lg">
                    <div class="flex items-center space-x-3 md:space-x-4 mb-3 md:mb-0">
                        <div class="p-2 rounded-lg bg-blue-100">
                            <svg class="w-4 h-4 md:w-6 md:h-6 text-blue-600" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <div>
                            <h4 class="font-medium text-gray-900 text-sm md:text-base">Latihan Gestur - Kelas GM301</h4>
                            <p class="text-xs md:text-sm text-gray-600">Deadline: 3 hari lagi</p>
                        </div>
                    </div>
                    <div class="flex flex-col md:flex-row items-start md:items-center space-y-2 md:space-y-0 md:space-x-2">
                        <span class="px-2 py-1 text-xs font-medium text-yellow-800 bg-yellow-100 rounded-full">Belum
                            Dikumpulkan</span>
                        <button
                            class="px-3 py-1 md:px-4 md:py-2 text-sm font-medium text-white rounded-lg text-xs md:text-sm"
                            style="background: linear-gradient(135deg, #EF2B88, #A90C63);">
                            Kumpulkan
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Class Statistics -->
        <div class="bg-white rounded-lg shadow-sm p-4 md:p-6">
            <h3 class="text-base md:text-lg font-semibold text-gray-900 mb-4 md:mb-6">Statistik Kelas</h3>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-6">
                <div class="text-center">
                    <div class="text-2xl md:text-3xl font-bold text-gray-900 mb-1 md:mb-2">3</div>
                    <p class="text-xs md:text-sm text-gray-600">Total Kelas</p>
                </div>
                <div class="text-center">
                    <div class="text-2xl md:text-3xl font-bold text-green-600 mb-1 md:mb-2">65</div>
                    <p class="text-xs md:text-sm text-gray-600">Total Siswa</p>
                </div>
                <div class="text-center">
                    <div class="text-2xl md:text-3xl font-bold text-blue-600 mb-1 md:mb-2">12</div>
                    <p class="text-xs md:text-sm text-gray-600">Tugas Aktif</p>
                </div>
                <div class="text-center">
                    <div class="text-2xl md:text-3xl font-bold text-yellow-600 mb-1 md:mb-2">8</div>
                    <p class="text-xs md:text-sm text-gray-600">Tugas Selesai</p>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        // SweetAlert success popup from session
        @if (session('status'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: @json(session('status')),
                confirmButtonColor: '#A90C63'
            });
        @endif

        document.addEventListener('click', function(e) {
            const btn = e.target.closest('[data-copy-target]');
            if (!btn) return;
            const targetSelector = btn.getAttribute('data-copy-target');
            const el = document.querySelector(targetSelector);
            if (!el) return;
            const text = el.textContent.trim();
            navigator.clipboard.writeText(text).then(() => {
                btn.classList.add('text-green-600');
                setTimeout(() => btn.classList.remove('text-green-600'), 800);
            });
        });
    </script>
@endpush
