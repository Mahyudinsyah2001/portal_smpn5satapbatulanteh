<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-slate-800 leading-tight">
            Edit Data Siswa: {{ $student->user->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-2xl border border-slate-100 p-8">

                @if ($errors->any())
                    <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl">
                        <ul class="list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('students.update', $student) }}" method="POST">
                    @csrf
                    @method('PATCH')

                    <h3 class="text-lg font-bold text-slate-900 border-b border-slate-200 pb-2 mb-6">Data Diri Siswa</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Nama Lengkap</label>
                            <input type="text" name="name" value="{{ old('name', $student->user->name) }}" class="w-full rounded-lg border-slate-300 focus:border-teal-500 focus:ring-teal-500" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Email</label>
                            <input type="email" value="{{ $student->user->email }}" class="w-full rounded-lg border-slate-300 bg-slate-100 cursor-not-allowed" disabled>
                            <p class="text-xs text-slate-400 mt-1">Email tidak dapat diubah dari sini.</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">NIS</label>
                            <input type="text" name="nis" value="{{ old('nis', $student->nis) }}" class="w-full rounded-lg border-slate-300 focus:border-teal-500 focus:ring-teal-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">NISN</label>
                            <input type="text" name="nisn" value="{{ old('nisn', $student->nisn) }}" class="w-full rounded-lg border-slate-300 focus:border-teal-500 focus:ring-teal-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Tempat Lahir</label>
                            <input type="text" name="place_of_birth" value="{{ old('place_of_birth', $student->place_of_birth) }}" class="w-full rounded-lg border-slate-300 focus:border-teal-500 focus:ring-teal-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Tanggal Lahir</label>
                            <input type="date" name="date_of_birth" value="{{ old('date_of_birth', $student->date_of_birth) }}" class="w-full rounded-lg border-slate-300 focus:border-teal-500 focus:ring-teal-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Tanggal Masuk</label>
                            <input type="date" name="enrollment_date" value="{{ old('enrollment_date', $student->enrollment_date) }}" class="w-full rounded-lg border-slate-300 focus:border-teal-500 focus:ring-teal-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Jenis Kelamin</label>
                            <select name="gender" class="w-full rounded-lg border-slate-300 focus:border-teal-500 focus:ring-teal-500" required>
                                <option value="L" {{ old('gender', $student->gender) == 'L' ? 'selected' : '' }}>Laki-Laki</option>
                                <option value="P" {{ old('gender', $student->gender) == 'P' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-slate-700 mb-1">Alamat Lengkap</label>
                            <textarea name="address" rows="3" class="w-full rounded-lg border-slate-300 focus:border-teal-500 focus:ring-teal-500">{{ old('address', $student->address) }}</textarea>
                        </div>
                    </div>

                    <h3 class="text-lg font-bold text-slate-900 border-b border-slate-200 pb-2 mb-6">Data Orang Tua / Wali</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Nama Orang Tua / Wali</label>
                            <input type="text" name="parent_name" value="{{ old('parent_name', $student->parent_name) }}" class="w-full rounded-lg border-slate-300 focus:border-teal-500 focus:ring-teal-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">No. HP / WhatsApp Wali</label>
                            <input type="text" name="parent_phone" value="{{ old('parent_phone', $student->parent_phone) }}" class="w-full rounded-lg border-slate-300 focus:border-teal-500 focus:ring-teal-500">
                        </div>
                    </div>

                    <div class="flex justify-end gap-3 mt-8">
                        <a href="{{ route('students.index') }}" class="px-6 py-2 bg-slate-100 text-slate-700 font-medium rounded-lg hover:bg-slate-200 transition-colors">Batal</a>
                        <button type="submit" class="px-6 py-2 bg-teal-600 text-white font-medium rounded-lg shadow hover:bg-teal-700 transition-colors">Perbarui Data Siswa</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
