<?php

namespace App\Exports;

use App\Models\StudentModel as Student;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class StudentExport implements FromCollection, WithHeadings
{
    protected $from;
    protected $to;
    protected $academicYearId;
    protected $programId;

    public function __construct($from = null, $to = null, $academicYearId = null, $programId = null)
    {
        $this->from = $from;
        $this->to = $to;
        $this->academicYearId = $academicYearId;
        $this->programId = $programId;
    }

    public function collection()
    {
        $query = Student::with(['academicYear', 'nationality', 'studentType']);

        if (!empty($this->academicYearId)) {
            $query->where('academic_year_id', $this->academicYearId);
        }

        if (!empty($this->from)) {
            $query->whereDate('enrollment_date', '>=', $this->from);
        }

        if (!empty($this->to)) {
            $query->whereDate('enrollment_date', '<=', $this->to);
        }

        if (!empty($this->programId)) {
            $query->where('program_id', $this->programId);
        }

        return $query->orderBy('enrollment_date', 'asc')->get()->map(function ($student) {
            return [
                'ID' => $student->id,
                'NameKH' => $student->NameKH,
                'NameEN' => $student->NameEN,
                'Gender' => $student->gender,
                'Date of Birth' => $student->date_of_birth 
                    ? $student->date_of_birth->format('d-F-Y') 
                    : '',
                // 'Email' => $student->email,
                // 'Phone' => $student->phone,
                // 'Academic Year' => $student->academicYear->year ?? '',
                // 'Nationality' => $student->nationality->name ?? '',
                // 'Student Type' => $student->studentType->name ?? '',
                // 'Enrollment Date' => $student->enrollment_date 
                //     ? $student->enrollment_date->format('d-F-Y') 
                //     : '',
            ];
        });
    }

    public function headings(): array
    {
        return [
            'ID',
            'NameKH',
            'NameEN',
            'Gender',
            'Date of Birth',
            // 'Email',
            // 'Phone',
            // 'Academic Year',
            // 'Nationality',
            // 'Student Type',
            // 'Enrollment Date',
        ];
    }
}
