@extends('dashboard.layout')

@section('page-title', 'Dashboard')
@section('page-description', 'Selamat datang di SmartSpeak')

@section('content')
    <div class="space-y-4 md:space-y-6">
        <!-- Welcome Section -->
        <div class="bg-white rounded-lg shadow-sm p-4 md:p-6">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between">
                <div class="mb-4 md:mb-0">
                    <h2 class="text-xl md:text-2xl font-bold text-gray-900 mb-2">Selamat datang, {{ $user->name }}!</h2>
                    <p class="text-sm md:text-base text-gray-600">Mari lanjutkan perjalanan belajar public speaking Anda</p>
                </div>
                <div class="text-left md:text-right">
                    <p class="text-xs md:text-sm text-gray-500">Hari ini</p>
                    <p class="text-lg md:text-2xl font-bold" style="color: #EF2B88;">{{ date('d M Y') }}</p>
                </div>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-2 md:grid-cols-2 lg:grid-cols-4 gap-3 md:gap-6">
            <div class="bg-white rounded-lg shadow-sm p-3 md:p-6">
                <div class="flex items-center">
                    <div class="p-2 md:p-3 rounded-full" style="background: linear-gradient(135deg, #EF2B88, #A90C63);">
                        <svg class="w-4 h-4 md:w-6 md:h-6 text-white" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div class="ml-2 md:ml-4">
                        <p class="text-xs md:text-sm font-medium text-gray-600">Challenges Selesai</p>
                        <p class="text-lg md:text-2xl font-bold text-gray-900">12</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-sm p-3 md:p-6">
                <div class="flex items-center">
                    <div class="p-2 md:p-3 rounded-full" style="background: linear-gradient(135deg, #EF2B88, #A90C63);">
                        <svg class="w-4 h-4 md:w-6 md:h-6 text-white" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                    </div>
                    <div class="ml-2 md:ml-4">
                        <p class="text-xs md:text-sm font-medium text-gray-600">Kelas Aktif</p>
                        <p class="text-lg md:text-2xl font-bold text-gray-900">3</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-sm p-3 md:p-6">
                <div class="flex items-center">
                    <div class="p-2 md:p-3 rounded-full" style="background: linear-gradient(135deg, #EF2B88, #A90C63);">
                        <svg class="w-4 h-4 md:w-6 md:h-6 text-white" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                    </div>
                    <div class="ml-2 md:ml-4">
                        <p class="text-xs md:text-sm font-medium text-gray-600">Skor Rata-rata</p>
                        <p class="text-lg md:text-2xl font-bold text-gray-900">85%</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-sm p-3 md:p-6">
                <div class="flex items-center">
                    <div class="p-2 md:p-3 rounded-full" style="background: linear-gradient(135deg, #EF2B88, #A90C63);">
                        <svg class="w-4 h-4 md:w-6 md:h-6 text-white" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div class="ml-2 md:ml-4">
                        <p class="text-xs md:text-sm font-medium text-gray-600">Waktu Belajar</p>
                        <p class="text-lg md:text-2xl font-bold text-gray-900">24h</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 md:gap-6">
            <!-- Start Practice -->
            <div class="bg-white rounded-lg shadow-sm p-4 md:p-6">
                <h3 class="text-base md:text-lg font-semibold text-gray-900 mb-3 md:mb-4">Mulai Latihan</h3>
                <div class="space-y-3 md:space-y-4">
                    <a href="{{ route('practice.gesture') }}"
                        class="flex items-center p-3 md:p-4 border border-gray-200 rounded-lg hover:border-pink-300 transition-colors">
                        <div class="p-2 rounded-lg bg-pink-100">
                            <svg class="w-4 h-4 md:w-6 md:h-6 text-pink-600" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <div class="ml-3 md:ml-4 flex-1">
                            <h4 class="font-medium text-gray-900 text-sm md:text-base">Latihan Gestur & Mimik</h4>
                            <p class="text-xs md:text-sm text-gray-600">Latih ekspresi wajah dan gerakan tubuh</p>
                        </div>
                        <svg class="w-4 h-4 md:w-5 md:h-5 text-gray-400" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>

                    <div
                        class="flex items-center p-3 md:p-4 border border-gray-200 rounded-lg hover:border-pink-300 transition-colors cursor-pointer">
                        <div class="p-2 rounded-lg bg-pink-100">
                            <svg class="w-4 h-4 md:w-6 md:h-6 text-pink-600" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z" />
                            </svg>
                        </div>
                        <div class="ml-3 md:ml-4 flex-1">
                            <h4 class="font-medium text-gray-900 text-sm md:text-base">Analisis Suara</h4>
                            <p class="text-xs md:text-sm text-gray-600">Tingkatkan intonasi dan kejelasan suara</p>
                        </div>
                        <svg class="w-4 h-4 md:w-5 md:h-5 text-gray-400" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </div>

                    <div
                        class="flex items-center p-3 md:p-4 border border-gray-200 rounded-lg hover:border-pink-300 transition-colors cursor-pointer">
                        <div class="p-2 rounded-lg bg-pink-100">
                            <svg class="w-4 h-4 md:w-6 md:h-6 text-pink-600" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                            </svg>
                        </div>
                        <div class="ml-3 md:ml-4 flex-1">
                            <h4 class="font-medium text-gray-900 text-sm md:text-base">Latihan Percakapan</h4>
                            <p class="text-xs md:text-sm text-gray-600">Praktik berbicara dengan AI</p>
                        </div>
                        <svg class="w-4 h-4 md:w-5 md:h-5 text-gray-400" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="bg-white rounded-lg shadow-sm p-4 md:p-6">
                <h3 class="text-base md:text-lg font-semibold text-gray-900 mb-3 md:mb-4">Aktivitas Terbaru</h3>
                <div class="space-y-3 md:space-y-4">
                    <div class="flex items-start space-x-2 md:space-x-3">
                        <div class="w-2 h-2 bg-green-500 rounded-full mt-2"></div>
                        <div class="flex-1">
                            <p class="text-xs md:text-sm font-medium text-gray-900">Menyelesaikan Challenge "Presentasi
                                Diri"</p>
                            <p class="text-xs text-gray-500">2 jam yang lalu</p>
                        </div>
                    </div>

                    <div class="flex items-start space-x-2 md:space-x-3">
                        <div class="w-2 h-2 bg-blue-500 rounded-full mt-2"></div>
                        <div class="flex-1">
                            <p class="text-xs md:text-sm font-medium text-gray-900">Bergabung dengan kelas "Public Speaking
                                Dasar"</p>
                            <p class="text-xs text-gray-500">1 hari yang lalu</p>
                        </div>
                    </div>

                    <div class="flex items-start space-x-2 md:space-x-3">
                        <div class="w-2 h-2 bg-yellow-500 rounded-full mt-2"></div>
                        <div class="flex-1">
                            <p class="text-xs md:text-sm font-medium text-gray-900">Mengumpulkan tugas "Latihan Intonasi"
                            </p>
                            <p class="text-xs text-gray-500">2 hari yang lalu</p>
                        </div>
                    </div>

                    <div class="flex items-start space-x-2 md:space-x-3">
                        <div class="w-2 h-2 bg-purple-500 rounded-full mt-2"></div>
                        <div class="flex-1">
                            <p class="text-xs md:text-sm font-medium text-gray-900">Mencapai level "Intermediate Speaker"
                            </p>
                            <p class="text-xs text-gray-500">3 hari yang lalu</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Progress Overview -->
        <div class="bg-white rounded-lg shadow-sm p-4 md:p-6">
            <h3 class="text-base md:text-lg font-semibold text-gray-900 mb-3 md:mb-4">Progress Pembelajaran</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 md:gap-6">
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-xs md:text-sm font-medium text-gray-700">Gestur & Mimik</span>
                        <span class="text-xs md:text-sm font-medium text-gray-900">75%</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="h-2 rounded-full"
                            style="background: linear-gradient(90deg, #EF2B88, #A90C63); width: 75%"></div>
                    </div>
                </div>

                <div>
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-xs md:text-sm font-medium text-gray-700">Intonasi Suara</span>
                        <span class="text-xs md:text-sm font-medium text-gray-900">60%</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="h-2 rounded-full"
                            style="background: linear-gradient(90deg, #EF2B88, #A90C63); width: 60%"></div>
                    </div>
                </div>

                <div>
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-xs md:text-sm font-medium text-gray-700">Kepercayaan Diri</span>
                        <span class="text-xs md:text-sm font-medium text-gray-900">85%</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="h-2 rounded-full"
                            style="background: linear-gradient(90deg, #EF2B88, #A90C63); width: 85%"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
