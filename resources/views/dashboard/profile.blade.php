@extends('dashboard.layout')

@section('page-title', 'Profil')
@section('page-description', 'Kelola profil dan pengaturan akun Anda')

@section('content')
    <div class="space-y-4 md:space-y-6">
        <!-- Profile Header -->
        <div class="bg-white rounded-lg shadow-sm p-4 md:p-6">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-4 md:mb-6">
                <div class="flex items-center space-x-3 md:space-x-4 mb-4 md:mb-0">
                    <div
                        class="w-16 h-16 md:w-20 md:h-20 bg-gradient-to-r from-pink-400 to-purple-500 rounded-full flex items-center justify-center">
                        <span
                            class="text-white text-xl md:text-2xl font-bold">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                    </div>
                    <div>
                        <h2 class="text-xl md:text-2xl font-bold text-gray-900">{{ $user->name }}</h2>
                        <p class="text-sm md:text-base text-gray-600">{{ ucfirst($user->user_type) }}</p>
                    </div>
                </div>
                <button class="px-4 py-2 md:px-6 md:py-3 text-white font-semibold rounded-lg text-sm md:text-base"
                    style="background: linear-gradient(135deg, #EF2B88, #A90C63);">
                    Edit Profil
                </button>
            </div>
        </div>

        <!-- Profile Information -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 md:gap-6">
            <!-- Personal Information -->
            <div class="bg-white rounded-lg shadow-sm p-4 md:p-6">
                <h3 class="text-base md:text-lg font-semibold text-gray-900 mb-4 md:mb-6">Informasi Pribadi</h3>

                <div class="space-y-4 md:space-y-6">
                    <div>
                        <label class="block text-xs md:text-sm font-medium text-gray-700 mb-1 md:mb-2">Nama Lengkap</label>
                        <input type="text" value="{{ $user->name }}"
                            class="w-full px-3 py-2 md:px-4 md:py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-500 focus:border-transparent text-sm md:text-base"
                            placeholder="Masukkan nama lengkap">
                    </div>

                    <div>
                        <label class="block text-xs md:text-sm font-medium text-gray-700 mb-1 md:mb-2">Email</label>
                        <input type="email" value="{{ $user->email }}"
                            class="w-full px-3 py-2 md:px-4 md:py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-500 focus:border-transparent text-sm md:text-base"
                            placeholder="Masukkan email">
                    </div>

                    <div>
                        <label class="block text-xs md:text-sm font-medium text-gray-700 mb-1 md:mb-2">Jenis Akun</label>
                        <select
                            class="w-full px-3 py-2 md:px-4 md:py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-500 focus:border-transparent text-sm md:text-base">
                            <option value="student" {{ $user->user_type === 'student' ? 'selected' : '' }}>Siswa</option>
                            <option value="teacher" {{ $user->user_type === 'teacher' ? 'selected' : '' }}>Guru</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs md:text-sm font-medium text-gray-700 mb-1 md:mb-2">Tanggal
                            Bergabung</label>
                        <input type="text" value="{{ $user->created_at->format('d M Y') }}" readonly
                            class="w-full px-3 py-2 md:px-4 md:py-3 border border-gray-300 rounded-lg bg-gray-50 text-sm md:text-base">
                    </div>
                </div>
            </div>

            <!-- Security Settings -->
            <div class="bg-white rounded-lg shadow-sm p-4 md:p-6">
                <h3 class="text-base md:text-lg font-semibold text-gray-900 mb-4 md:mb-6">Pengaturan Keamanan</h3>

                <div class="space-y-4 md:space-y-6">
                    <div>
                        <label class="block text-xs md:text-sm font-medium text-gray-700 mb-1 md:mb-2">Password Lama</label>
                        <input type="password"
                            class="w-full px-3 py-2 md:px-4 md:py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-500 focus:border-transparent text-sm md:text-base"
                            placeholder="Masukkan password lama">
                    </div>

                    <div>
                        <label class="block text-xs md:text-sm font-medium text-gray-700 mb-1 md:mb-2">Password Baru</label>
                        <input type="password"
                            class="w-full px-3 py-2 md:px-4 md:py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-500 focus:border-transparent text-sm md:text-base"
                            placeholder="Masukkan password baru">
                    </div>

                    <div>
                        <label class="block text-xs md:text-sm font-medium text-gray-700 mb-1 md:mb-2">Konfirmasi
                            Password</label>
                        <input type="password"
                            class="w-full px-3 py-2 md:px-4 md:py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-500 focus:border-transparent text-sm md:text-base"
                            placeholder="Konfirmasi password baru">
                    </div>

                    <button
                        class="w-full px-4 py-2 md:px-6 md:py-3 text-white font-semibold rounded-lg text-sm md:text-base"
                        style="background: linear-gradient(135deg, #EF2B88, #A90C63);">
                        Update Password
                    </button>
                </div>
            </div>
        </div>

        <!-- Learning Statistics -->
        <div class="bg-white rounded-lg shadow-sm p-4 md:p-6">
            <h3 class="text-base md:text-lg font-semibold text-gray-900 mb-4 md:mb-6">Statistik Pembelajaran</h3>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-6">
                <div class="text-center p-4 md:p-6 bg-gradient-to-br from-pink-50 to-purple-50 rounded-lg">
                    <div class="text-2xl md:text-3xl font-bold text-gray-900 mb-1 md:mb-2">24</div>
                    <p class="text-xs md:text-sm text-gray-600">Jam Belajar</p>
                </div>

                <div class="text-center p-4 md:p-6 bg-gradient-to-br from-green-50 to-blue-50 rounded-lg">
                    <div class="text-2xl md:text-3xl font-bold text-gray-900 mb-1 md:mb-2">12</div>
                    <p class="text-xs md:text-sm text-gray-600">Challenges Selesai</p>
                </div>

                <div class="text-center p-4 md:p-6 bg-gradient-to-br from-yellow-50 to-orange-50 rounded-lg">
                    <div class="text-2xl md:text-3xl font-bold text-gray-900 mb-1 md:mb-2">85%</div>
                    <p class="text-xs md:text-sm text-gray-600">Skor Rata-rata</p>
                </div>

                <div class="text-center p-4 md:p-6 bg-gradient-to-br from-blue-50 to-indigo-50 rounded-lg">
                    <div class="text-2xl md:text-3xl font-bold text-gray-900 mb-1 md:mb-2">3</div>
                    <p class="text-xs md:text-sm text-gray-600">Kelas Aktif</p>
                </div>
            </div>
        </div>

        <!-- Recent Achievements -->
        <div class="bg-white rounded-lg shadow-sm p-4 md:p-6">
            <h3 class="text-base md:text-lg font-semibold text-gray-900 mb-4 md:mb-6">Pencapaian Terbaru</h3>

            <div class="space-y-3 md:space-y-4">
                <div class="flex items-center space-x-3 md:space-x-4 p-3 md:p-4 border border-gray-200 rounded-lg">
                    <div class="p-2 rounded-lg bg-yellow-100">
                        <svg class="w-4 h-4 md:w-6 md:h-6 text-yellow-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div class="flex-1">
                        <h4 class="font-medium text-gray-900 text-sm md:text-base">Menyelesaikan 10 Challenges</h4>
                        <p class="text-xs md:text-sm text-gray-600">2 hari yang lalu</p>
                    </div>
                </div>

                <div class="flex items-center space-x-3 md:space-x-4 p-3 md:p-4 border border-gray-200 rounded-lg">
                    <div class="p-2 rounded-lg bg-green-100">
                        <svg class="w-4 h-4 md:w-6 md:h-6 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div class="flex-1">
                        <h4 class="font-medium text-gray-900 text-sm md:text-base">Mencapai Level Intermediate</h4>
                        <p class="text-xs md:text-sm text-gray-600">1 minggu yang lalu</p>
                    </div>
                </div>

                <div class="flex items-center space-x-3 md:space-x-4 p-3 md:p-4 border border-gray-200 rounded-lg">
                    <div class="p-2 rounded-lg bg-blue-100">
                        <svg class="w-4 h-4 md:w-6 md:h-6 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div class="flex-1">
                        <h4 class="font-medium text-gray-900 text-sm md:text-base">Bergabung dengan 3 Kelas</h4>
                        <p class="text-xs md:text-sm text-gray-600">2 minggu yang lalu</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Account Actions -->
        <div class="bg-white rounded-lg shadow-sm p-4 md:p-6">
            <h3 class="text-base md:text-lg font-semibold text-gray-900 mb-4 md:mb-6">Aksi Akun</h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 md:gap-6">
                <button
                    class="flex items-center justify-center space-x-2 md:space-x-3 p-3 md:p-4 border border-red-300 text-red-600 rounded-lg hover:bg-red-50 transition-colors">
                    <svg class="w-4 h-4 md:w-5 md:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z" />
                    </svg>
                    <span class="text-sm md:text-base font-medium">Hapus Akun</span>
                </button>

                <button
                    class="flex items-center justify-center space-x-2 md:space-x-3 p-3 md:p-4 border border-gray-300 text-gray-600 rounded-lg hover:bg-gray-50 transition-colors">
                    <svg class="w-4 h-4 md:w-5 md:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                    <span class="text-sm md:text-base font-medium">Ekspor Data</span>
                </button>
            </div>
        </div>
    </div>
@endsection





