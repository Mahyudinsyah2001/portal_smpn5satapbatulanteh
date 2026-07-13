<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-slate-800 leading-tight">
            {{ __('Dashboard Guru') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Welcome Banner -->
            <div class="bg-gradient-to-r from-blue-600 to-teal-500 rounded-2xl p-8 mb-8 text-white shadow-lg">
                <h3 class="text-2xl font-bold font-heading mb-2">Selamat Datang, {{ Auth::user()->name }}!</h3>
                <p class="text-blue-100">Semoga hari Anda menyenangkan. Berikut adalah ringkasan jadwal dan tugas Anda hari ini.</p>
            </div>

            <!-- Stats Overview -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-2xl p-6 border border-slate-100">
                    <div class="flex items-center gap-4">
                        <div class="p-3 bg-blue-50 text-blue-600 rounded-lg text-xl">📅</div>
                        <div>
                            <p class="text-sm text-slate-500 font-medium">Jadwal Mengajar Hari Ini</p>
                            <p class="text-2xl font-bold text-slate-800 font-heading">3 Kelas</p>
                        </div>
                    </div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-2xl p-6 border border-slate-100">
                    <div class="flex items-center gap-4">
                        <div class="p-3 bg-teal-50 text-teal-600 rounded-lg text-xl">✅</div>
                        <div>
                            <p class="text-sm text-slate-500 font-medium">Absensi Terisi (Minggu ini)</p>
                            <p class="text-2xl font-bold text-slate-800 font-heading">85%</p>
                        </div>
                    </div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-2xl p-6 border border-slate-100">
                    <div class="flex items-center gap-4">
                        <div class="p-3 bg-orange-50 text-orange-600 rounded-lg text-xl">📝</div>
                        <div>
                            <p class="text-sm text-slate-500 font-medium">Nilai Ujian Menunggu Input</p>
                            <p class="text-2xl font-bold text-slate-800 font-heading">1 Kelas</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-2xl border border-slate-100">
                    <div class="p-6 text-slate-900 border-b border-slate-100 bg-slate-50/50">
                        <h3 class="font-bold text-lg font-heading">Aksi Akademik</h3>
                    </div>
                    <div class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <a href="#" class="flex flex-col items-center justify-center p-6 rounded-xl bg-slate-50 border border-slate-100 text-slate-700 hover:bg-blue-600 hover:text-white transition-all group">
                            <span class="text-3xl mb-3 group-hover:scale-110 transition-transform">📋</span>
                            <span class="font-medium text-center">Input Absensi Harian</span>
                        </a>
                        <a href="#" class="flex flex-col items-center justify-center p-6 rounded-xl bg-slate-50 border border-slate-100 text-slate-700 hover:bg-teal-600 hover:text-white transition-all group">
                            <span class="text-3xl mb-3 group-hover:scale-110 transition-transform">💯</span>
                            <span class="font-medium text-center">Input Nilai Akademik</span>
                        </a>
                        <a href="#" class="flex flex-col items-center justify-center p-6 rounded-xl bg-slate-50 border border-slate-100 text-slate-700 hover:bg-indigo-600 hover:text-white transition-all group">
                            <span class="text-3xl mb-3 group-hover:scale-110 transition-transform">📆</span>
                            <span class="font-medium text-center">Lihat Jadwal Mengajar</span>
                        </a>
                        <a href="#" class="flex flex-col items-center justify-center p-6 rounded-xl bg-slate-50 border border-slate-100 text-slate-700 hover:bg-rose-600 hover:text-white transition-all group">
                            <span class="text-3xl mb-3 group-hover:scale-110 transition-transform">👨‍👩‍👧</span>
                            <span class="font-medium text-center">Data Wali Kelas</span>
                        </a>
                    </div>
                </div>

                <!-- Schedule Widget -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-2xl border border-slate-100">
                    <div class="p-6 text-slate-900 border-b border-slate-100 bg-slate-50/50 flex justify-between items-center">
                        <h3 class="font-bold text-lg font-heading">Jadwal Hari Ini</h3>
                        <span class="text-xs font-semibold bg-blue-100 text-blue-700 px-2 py-1 rounded-full">{{ date('l, d M Y') }}</span>
                    </div>
                    <div class="p-0">
                        <ul class="divide-y divide-slate-100">
                            <li class="p-5 flex gap-4 hover:bg-slate-50 transition-colors">
                                <div class="flex-shrink-0 w-16 text-center">
                                    <p class="font-bold text-slate-800">07:30</p>
                                    <p class="text-xs text-slate-500">09:00</p>
                                </div>
                                <div class="w-1 bg-blue-500 rounded-full"></div>
                                <div>
                                    <p class="font-bold text-slate-800">Matematika Dasar</p>
                                    <p class="text-sm text-slate-500">Kelas 7A • Ruang 12</p>
                                </div>
                            </li>
                            <li class="p-5 flex gap-4 hover:bg-slate-50 transition-colors">
                                <div class="flex-shrink-0 w-16 text-center">
                                    <p class="font-bold text-slate-800">09:30</p>
                                    <p class="text-xs text-slate-500">11:00</p>
                                </div>
                                <div class="w-1 bg-teal-500 rounded-full"></div>
                                <div>
                                    <p class="font-bold text-slate-800">Ilmu Pengetahuan Alam (IPA)</p>
                                    <p class="text-sm text-slate-500">Kelas 8B • Lab IPA</p>
                                </div>
                            </li>
                        </ul>
                        <div class="p-4 border-t border-slate-100 text-center">
                            <a href="#" class="text-sm font-medium text-blue-600 hover:text-blue-800">Lihat Jadwal Lengkap &rarr;</a>
                        </div>
                    </div>
                </div>
                
            </div>
        </div>
    </div>
</x-app-layout>
