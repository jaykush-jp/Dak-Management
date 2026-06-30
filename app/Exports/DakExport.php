<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class DakExport implements FromCollection, WithHeadings
{
    protected $daks;

    public function __construct($daks)
    {
        $this->daks = $daks;
    }

    public function collection()
    {
        return $this->daks->map(function ($dak, $index) {
            return [
                $index + 1,
                ucfirst($dak->type),
                $dak->letter_number,
                $dak->received_date,
                $dak->subject,
                $dak->user->name,
                $dak->status,
                // $dak->priority_days,
            ];
        });
    }

    public function headings(): array
    {
        return [
            'Sr.No',
            'Source',
            'Letter No',
            'Date',
            'Subject',
            'Current User',
            'Status',
            // 'Priority',
        ];
    }
}
