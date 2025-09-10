@extends('dashboard.layout')

@section('page-title', 'Challenges')
@section('page-description', 'Tantangan public speaking untuk meningkatkan kemampuan Anda')

@section('content')
    <div class="space-y-4 md:space-y-6">
        <!-- Challenge Categories -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 md:gap-6">
            <div class="bg-white rounded-lg shadow-sm p-4 md:p-6 border-l-4" style="border-left-color: #EF2B88;">
                <div class="flex items-center justify-between mb-3 md:mb-4">
                    <h3 class="text-base md:text-lg font-semibold text-gray-900">Beginner</h3>
                    <span class="px-2 py-1 text-xs font-medium text-green-800 bg-green-100 rounded-full">5/5 Selesai</span>
                </div>
                <p class="text-gray-600 text-xs md:text-sm mb-3 md:mb-4">Tantangan dasar untuk pemula</p>
                <div class="w-full bg-gray-200 rounded-full h-2">
                    <div class="h-2 rounded-full bg-green-500" style="width: 100%"></div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-sm p-4 md:p-6 border-l-4" style="border-left-color: #A90C63;">
                <div class="flex items-center justify-between mb-3 md:mb-4">
                    <h3 class="text-base md:text-lg font-semibold text-gray-900">Intermediate</h3>
                    <span class="px-2 py-1 text-xs font-medium text-yellow-800 bg-yellow-100 rounded-full">3/8
                        Selesai</span>
                </div>
                <p class="text-gray-600 text-xs md:text-sm mb-3 md:mb-4">Tantangan tingkat menengah</p>
                <div class="w-full bg-gray-200 rounded-full h-2">
                    <div class="h-2 rounded-full"
                        style="background: linear-gradient(90deg, #EF2B88, #A90C63); width: 37.5%"></div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-sm p-4 md:p-6 border-l-4 border-gray-300">
                <div class="flex items-center justify-between mb-3 md:mb-4">
                    <h3 class="text-base md:text-lg font-semibold text-gray-900">Advanced</h3>
                    <span class="px-2 py-1 text-xs font-medium text-gray-800 bg-gray-100 rounded-full">0/10 Selesai</span>
                </div>
                <p class="text-gray-600 text-xs md:text-sm mb-3 md:mb-4">Tantangan tingkat lanjut</p>
                <div class="w-full bg-gray-200 rounded-full h-2">
                    <div class="h-2 rounded-full bg-gray-300" style="width: 0%"></div>
                </div>
            </div>
        </div>

        <!-- Current Challenge -->
        <div class="bg-white rounded-lg shadow-sm p-4 md:p-6">
            <div class="flex items-center justify-between mb-3 md:mb-4">
                <h3 class="text-base md:text-lg font-semibold text-gray-900">Tantangan Saat Ini</h3>
                <span class="px-2 py-1 text-xs font-medium text-blue-800 bg-blue-100 rounded-full">Sedang Berlangsung</span>
            </div>

            <div class="bg-gradient-to-r from-pink-50 to-purple-50 rounded-lg p-4 md:p-6 border border-pink-200">
                <div class="flex flex-col md:flex-row md:items-start space-y-4 md:space-y-0 md:space-x-4">
                    <div class="p-2 md:p-3 rounded-lg" style="background: linear-gradient(135deg, #EF2B88, #A90C63);">
                        <svg class="w-6 h-6 md:w-8 md:h-8 text-white" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z" />
                        </svg>
                    </div>
                    <div class="flex-1">
                        <h4 class="text-lg md:text-xl font-bold text-gray-900 mb-2">"Presentasi Produk"</h4>
                        <p class="text-gray-600 text-sm md:text-base mb-3 md:mb-4">Latih kemampuan presentasi Anda dengan
                            menjelaskan produk fiktif
                            selama 3-5 menit. Fokus pada intonasi, gestur, dan kejelasan suara.</p>

                        <div class="grid grid-cols-3 gap-3 md:gap-4 mb-3 md:mb-4">
                            <div class="text-center">
                                <p class="text-lg md:text-2xl font-bold text-gray-900">3-5</p>
                                <p class="text-xs md:text-sm text-gray-600">Menit</p>
                            </div>
                            <div class="text-center">
                                <p class="text-lg md:text-2xl font-bold text-gray-900">85%</p>
                                <p class="text-xs md:text-sm text-gray-600">Target Skor</p>
                            </div>
                            <div class="text-center">
                                <p class="text-lg md:text-2xl font-bold text-gray-900">2</p>
                                <p class="text-xs md:text-sm text-gray-600">Percobaan</p>
                            </div>
                        </div>

                        <button class="px-4 py-2 md:px-6 md:py-3 text-white font-semibold rounded-lg text-sm md:text-base"
                            style="background: linear-gradient(135deg, #EF2B88, #A90C63);">
                            Mulai Latihan
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Available Challenges -->
        <div class="bg-white rounded-lg shadow-sm p-4 md:p-6">
            <h3 class="text-base md:text-lg font-semibold text-gray-900 mb-4 md:mb-6">Tantangan Tersedia</h3>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 md:gap-6">
                <!-- Challenge 1 -->
                <div class="border border-gray-200 rounded-lg p-4 md:p-6 hover:shadow-md transition-shadow">
                    <div class="flex items-center justify-between mb-3 md:mb-4">
                        <span class="px-2 py-1 text-xs font-medium text-green-800 bg-green-100 rounded-full">Beginner</span>
                        <svg class="w-4 h-4 md:w-5 md:h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                clip-rule="evenodd" />
                        </svg>
                    </div>
                    <h4 class="text-base md:text-lg font-semibold text-gray-900 mb-2">Perkenalan Diri</h4>
                    <p class="text-gray-600 text-xs md:text-sm mb-3 md:mb-4">Latih cara memperkenalkan diri dengan percaya
                        diri</p>
                    <div class="flex items-center justify-between">
                        <span class="text-xs md:text-sm text-gray-500">Durasi: 2-3 menit</span>
                        <span class="text-xs md:text-sm font-medium text-green-600">Selesai</span>
                    </div>
                </div>

                <!-- Challenge 2 -->
                <div class="border border-gray-200 rounded-lg p-4 md:p-6 hover:shadow-md transition-shadow">
                    <div class="flex items-center justify-between mb-3 md:mb-4">
                        <span class="px-2 py-1 text-xs font-medium text-green-800 bg-green-100 rounded-full">Beginner</span>
                        <svg class="w-4 h-4 md:w-5 md:h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                clip-rule="evenodd" />
                        </svg>
                    </div>
                    <h4 class="text-base md:text-lg font-semibold text-gray-900 mb-2">Cerita Pendek</h4>
                    <p class="text-gray-600 text-xs md:text-sm mb-3 md:mb-4">Bercerita dengan ekspresi dan intonasi yang
                        tepat</p>
                    <div class="flex items-center justify-between">
                        <span class="text-xs md:text-sm text-gray-500">Durasi: 3-4 menit</span>
                        <span class="text-xs md:text-sm font-medium text-green-600">Selesai</span>
                    </div>
                </div>

                <!-- Challenge 3 -->
                <div class="border border-gray-200 rounded-lg p-4 md:p-6 hover:shadow-md transition-shadow">
                    <div class="flex items-center justify-between mb-3 md:mb-4">
                        <span
                            class="px-2 py-1 text-xs font-medium text-yellow-800 bg-yellow-100 rounded-full">Intermediate</span>
                        <svg class="w-4 h-4 md:w-5 md:h-5 text-yellow-500" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                clip-rule="evenodd" />
                        </svg>
                    </div>
                    <h4 class="text-base md:text-lg font-semibold text-gray-900 mb-2">Debat Mini</h4>
                    <p class="text-gray-600 text-xs md:text-sm mb-3 md:mb-4">Latih kemampuan argumentasi dan persuasi</p>
                    <div class="flex items-center justify-between">
                        <span class="text-xs md:text-sm text-gray-500">Durasi: 5-7 menit</span>
                        <span class="text-xs md:text-sm font-medium text-yellow-600">Sedang Berlangsung</span>
                    </div>
                </div>

                <!-- Challenge 4 -->
                <div class="border border-gray-200 rounded-lg p-4 md:p-6 hover:shadow-md transition-shadow">
                    <div class="flex items-center justify-between mb-3 md:mb-4">
                        <span
                            class="px-2 py-1 text-xs font-medium text-yellow-800 bg-yellow-100 rounded-full">Intermediate</span>
                        <div class="w-4 h-4 md:w-5 md:h-5 border-2 border-gray-300 rounded-full"></div>
                    </div>
                    <h4 class="text-base md:text-lg font-semibold text-gray-900 mb-2">Presentasi Produk</h4>
                    <p class="text-gray-600 text-xs md:text-sm mb-3 md:mb-4">Presentasi produk dengan teknik selling yang
                        efektif</p>
                    <div class="flex items-center justify-between">
                        <span class="text-xs md:text-sm text-gray-500">Durasi: 5-8 menit</span>
                        <button class="text-xs md:text-sm font-medium text-blue-600 hover:text-blue-800">Mulai</button>
                    </div>
                </div>

                <!-- Challenge 5 -->
                <div class="border border-gray-200 rounded-lg p-4 md:p-6 hover:shadow-md transition-shadow">
                    <div class="flex items-center justify-between mb-3 md:mb-4">
                        <span class="px-2 py-1 text-xs font-medium text-red-800 bg-red-100 rounded-full">Advanced</span>
                        <div class="w-4 h-4 md:w-5 md:h-5 border-2 border-gray-300 rounded-full"></div>
                    </div>
                    <h4 class="text-base md:text-lg font-semibold text-gray-900 mb-2">Pidato Motivasi</h4>
                    <p class="text-gray-600 text-xs md:text-sm mb-3 md:mb-4">Pidato motivasi yang menginspirasi audiens</p>
                    <div class="flex items-center justify-between">
                        <span class="text-xs md:text-sm text-gray-500">Durasi: 8-10 menit</span>
                        <button class="text-xs md:text-sm font-medium text-blue-600 hover:text-blue-800">Mulai</button>
                    </div>
                </div>

                <!-- Challenge 6 -->
                <div class="border border-gray-200 rounded-lg p-4 md:p-6 hover:shadow-md transition-shadow">
                    <div class="flex items-center justify-between mb-3 md:mb-4">
                        <span class="px-2 py-1 text-xs font-medium text-red-800 bg-red-100 rounded-full">Advanced</span>
                        <div class="w-4 h-4 md:w-5 md:h-5 border-2 border-gray-300 rounded-full"></div>
                    </div>
                    <h4 class="text-base md:text-lg font-semibold text-gray-900 mb-2">Panel Discussion</h4>
                    <p class="text-gray-600 text-xs md:text-sm mb-3 md:mb-4">Diskusi panel dengan multiple speaker</p>
                    <div class="flex items-center justify-between">
                        <span class="text-xs md:text-sm text-gray-500">Durasi: 15-20 menit</span>
                        <button class="text-xs md:text-sm font-medium text-blue-600 hover:text-blue-800">Mulai</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Challenge Statistics -->
        <div class="bg-white rounded-lg shadow-sm p-4 md:p-6">
            <h3 class="text-base md:text-lg font-semibold text-gray-900 mb-4 md:mb-6">Statistik Tantangan</h3>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-6">
                <div class="text-center">
                    <div class="text-2xl md:text-3xl font-bold text-gray-900 mb-1 md:mb-2">23</div>
                    <p class="text-xs md:text-sm text-gray-600">Total Tantangan</p>
                </div>
                <div class="text-center">
                    <div class="text-2xl md:text-3xl font-bold text-green-600 mb-1 md:mb-2">8</div>
                    <p class="text-xs md:text-sm text-gray-600">Selesai</p>
                </div>
                <div class="text-center">
                    <div class="text-2xl md:text-3xl font-bold text-yellow-600 mb-1 md:mb-2">1</div>
                    <p class="text-xs md:text-sm text-gray-600">Sedang Berlangsung</p>
                </div>
                <div class="text-center">
                    <div class="text-2xl md:text-3xl font-bold text-gray-600 mb-1 md:mb-2">14</div>
                    <p class="text-xs md:text-sm text-gray-600">Belum Dimulai</p>
                </div>
            </div>
        </div>
    </div>
@endsection
