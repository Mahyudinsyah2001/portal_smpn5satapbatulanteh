<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-slate-800 leading-tight">
            {{ __('Dashboard Siswa') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-gradient-to-r from-teal-500 to-emerald-500 rounded-2xl p-8 mb-8 text-white shadow-lg">
                <h3 class="text-2xl font-bold font-heading mb-2">Halo, {{ Auth::user()->name }}! 🎓</h3>
                <p class="text-teal-50">Siap untuk belajar hari ini? Cek jadwal dan absensi kamu di sini.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Quick Menu -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-2xl border border-slate-100">
                    <div class="p-6 text-slate-900 border-b border-slate-100 bg-slate-50/50">
                        <h3 class="font-bold text-lg font-heading">Menu Utama</h3>
                    </div>
                    <div class="p-6 grid grid-cols-2 gap-4">
                        <a href="#" class="p-4 rounded-xl bg-teal-50 border border-teal-100 text-teal-700 hover:bg-teal-600 hover:text-white transition-all text-center group">
                            <div class="text-3xl mb-2 group-hover:scale-110 transition-transform">📅</div>
                            <div class="font-medium">Jadwal Pelajaran</div>
                        </a>
                        <a href="#" class="p-4 rounded-xl bg-blue-50 border border-blue-100 text-blue-700 hover:bg-blue-600 hover:text-white transition-all text-center group">
                            <div class="text-3xl mb-2 group-hover:scale-110 transition-transform">💯</div>
                            <div class="font-medium">Rapor Nilai</div>
                        </a>
                        <a href="#" class="p-4 rounded-xl bg-rose-50 border border-rose-100 text-rose-700 hover:bg-rose-600 hover:text-white transition-all text-center group">
                            <div class="text-3xl mb-2 group-hover:scale-110 transition-transform">✅</div>
                            <div class="font-medium">Rekap Kehadiran</div>
                        </a>
                        <a href="#" class="p-4 rounded-xl bg-indigo-50 border border-indigo-100 text-indigo-700 hover:bg-indigo-600 hover:text-white transition-all text-center group">
                            <div class="text-3xl mb-2 group-hover:scale-110 transition-transform">📚</div>
                            <div class="font-medium">Materi & Tugas</div>
                        </a>
                    </div>
                </div>

                <!-- Info Card -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-2xl border border-slate-100">
                    <div class="p-6 text-slate-900 border-b border-slate-100 bg-slate-50/50">
                        <h3 class="font-bold text-lg font-heading">Kehadiran Bulan Ini</h3>
                    </div>
                    <div class="p-6 text-center">
                        <div class="inline-flex items-center justify-center w-32 h-32 rounded-full border-8 border-teal-500 mb-4">
                            <span class="text-3xl font-bold text-slate-800">100%</span>
                        </div>
                        <p class="text-slate-500">Hebat! Kamu belum pernah absen bulan ini.</p>
                        
                        <div class="mt-6 flex justify-around border-t border-slate-100 pt-6">
                            <div class="text-center">
                                <div class="text-xl font-bold text-slate-800">22</div>
                                <div class="text-xs text-slate-500 uppercase">Hadir</div>
                            </div>
                            <div class="text-center">
                                <div class="text-xl font-bold text-slate-800">0</div>
                                <div class="text-xs text-slate-500 uppercase">Sakit</div>
                            </div>
                            <div class="text-center">
                                <div class="text-xl font-bold text-slate-800">0</div>
                                <div class="text-xs text-slate-500 uppercase">Izin</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
