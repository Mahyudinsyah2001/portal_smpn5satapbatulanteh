<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-slate-800 leading-tight">
            {{ __('Dashboard Orang Tua') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-gradient-to-r from-orange-500 to-rose-500 rounded-2xl p-8 mb-8 text-white shadow-lg">
                <h3 class="text-2xl font-bold font-heading mb-2">Selamat Datang, Wali Murid! 👨‍👩‍👧</h3>
                <p class="text-orange-50">Pantau perkembangan akademik dan tagihan putra-putri Anda melalui portal terpadu ini.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-2xl p-6 border border-slate-100 border-l-4 border-l-blue-500">
                    <p class="text-sm text-slate-500 font-medium mb-1">Siswa Terhubung</p>
                    <p class="text-2xl font-bold text-slate-800 font-heading">1 Anak</p>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-2xl p-6 border border-slate-100 border-l-4 border-l-rose-500">
                    <p class="text-sm text-slate-500 font-medium mb-1">Tagihan SPP Belum Lunas</p>
                    <p class="text-2xl font-bold text-slate-800 font-heading">Rp 150.000</p>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-2xl p-6 border border-slate-100 border-l-4 border-l-teal-500">
                    <p class="text-sm text-slate-500 font-medium mb-1">Status Kehadiran Anak (Bulan Ini)</p>
                    <p class="text-2xl font-bold text-slate-800 font-heading">Hadir 100%</p>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-2xl border border-slate-100">
                <div class="p-6 text-slate-900 border-b border-slate-100 bg-slate-50/50">
                    <h3 class="font-bold text-lg font-heading">Layanan Akses Orang Tua</h3>
                </div>
                <div class="p-6 grid grid-cols-2 md:grid-cols-4 gap-4">
                    <a href="#" class="p-4 rounded-xl bg-slate-50 border border-slate-200 text-slate-700 hover:bg-orange-600 hover:text-white transition-all text-center group">
                        <div class="text-3xl mb-2 group-hover:scale-110 transition-transform">📊</div>
                        <div class="font-medium text-sm">Lihat Nilai Rapor</div>
                    </a>
                    <a href="#" class="p-4 rounded-xl bg-slate-50 border border-slate-200 text-slate-700 hover:bg-rose-600 hover:text-white transition-all text-center group">
                        <div class="text-3xl mb-2 group-hover:scale-110 transition-transform">💳</div>
                        <div class="font-medium text-sm">Bayar SPP / Keuangan</div>
                    </a>
                    <a href="#" class="p-4 rounded-xl bg-slate-50 border border-slate-200 text-slate-700 hover:bg-teal-600 hover:text-white transition-all text-center group">
                        <div class="text-3xl mb-2 group-hover:scale-110 transition-transform">✅</div>
                        <div class="font-medium text-sm">Riwayat Absensi</div>
                    </a>
                    <a href="#" class="p-4 rounded-xl bg-slate-50 border border-slate-200 text-slate-700 hover:bg-blue-600 hover:text-white transition-all text-center group">
                        <div class="text-3xl mb-2 group-hover:scale-110 transition-transform">💬</div>
                        <div class="font-medium text-sm">Pesan ke Wali Kelas</div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
