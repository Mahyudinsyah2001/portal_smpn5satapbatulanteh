<?php

namespace App\Exports;

use App\Models\Student;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class StudentsExport implements FromCollection, WithHeadings, WithMapping
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Student::with('user')->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama Lengkap',
            'Email Akun',
            'NIS',
            'NISN',
            'Jenis Kelamin',
            'Tempat Lahir',
            'Tanggal Lahir',
            'Nama Orang Tua',
            'No. HP Orang Tua',
        ];
    }

    public function map($student): array
    {
        static $index = 1;
        return [
            $index++,
            $student->user->name ?? '-',
            $student->user->email ?? '-',
            $student->nis ?? '-',
            $student->nisn ?? '-',
            $student->gender == 'L' ? 'Laki-laki' : 'Perempuan',
            $student->place_of_birth ?? '-',
            $student->date_of_birth ?? '-',
            $student->parent_name ?? '-',
            $student->parent_phone ?? '-',
        ];
    }
}
