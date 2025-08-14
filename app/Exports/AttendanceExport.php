<?php
namespace App\Exports;

use App\Models\StudentModel;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class AttendanceExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return StudentModel::select('id', 'NameKH', 'phone')->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'NameKH',
            'Phone',
        ];
    }
}
