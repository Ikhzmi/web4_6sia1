<?php

namespace App\Exports;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use App\Models\User;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Style\fill;
use PhpOffice\PhpSpreadsheet\Style\Style;
use PhpOffice\PhpSpreadsheet\Style\Color;

class UsersExport implements FromQuery, WithMapping, ShouldAutoSize, WithHeadings, WithStyles
{
    protected $no = 1;

    public function query()
    {
        return User::query();
    }

    public function map($row): array
    {
        return [
            $this->no++,
            $row ->name,
            $row ->email,
            $row ->username,
            $row ->gender  ? 'Pria' : 'Wanita',
            $row ->is_active ? 'Aktif' : 'Nonaktif',
            $row ->address,
        ];
    }
    public function styles(Worksheet $sheet)
    {
        return [
            // Style the first row as bold text.
            1    => ['font' => ['bold' => true]],
            'A1:G1' => ['fillstyle' => Fill::FILL_SOLID, 'color' => ['argb' => 'Color::COLOR_CYAN']],
        ];
    }
}