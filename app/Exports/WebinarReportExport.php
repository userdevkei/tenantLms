<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class WebinarReportExport implements FromCollection, WithHeadings, WithMapping, WithCustomStartCell, WithStyles, ShouldAutoSize
{
    protected $users;

    public function __construct($users)
    {
        $this->users = $users;
    }

    /**
     * @return Collection
     */
    public function collection()
    {
        return $this->users;
    }
       /**
     * Start cell for data (below the title).
     */
    public function startCell(): string
    {
        return 'A2'; // Data starts from row 3
    }

    /**
     * @inheritDoc
     */
   public function headings(): array
{
    return [
        'Student ID',
        'Full Name',
        'Email',
        'Course Name',
        'Reason',
        'Message',
        'Registered At',
    ];
}


    /**
     * @inheritDoc
     */
    public function map($user): array
{
    return [
        $user->id,
        $user->user->full_name,
        $user->user->email,
        ucwords(strtolower($user->webinar->title)),
        $user->reason,
        $user->message,
        dateTimeFormat($user->created_at, 'j M Y | H:i'),
    ];
}
/**
     * Apply styles to the sheet.
     */
    public function styles(Worksheet $sheet)
    {
        // Merge cells for the title
        $sheet->mergeCells('A1:G1'); // Adjust range based on the number of columns
        $sheet->setCellValue('A1', 'Webinar Reports Report'); // Title text

        return [
            'A1' => [ // Style for the title
                'font' => [
                    'bold' => true,
                    'size' => 16,
                ],
                'alignment' => [
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                ],
            ],
        ];
    }

}
