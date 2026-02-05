<?php

namespace App\Exports;

use App\Models\Booking;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Cartalyst\Sentinel\Laravel\Facades\Sentinel;
use Carbon\Carbon;

class BookingsExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    protected $user;
    
    public function __construct()
    {
        $this->user = Sentinel::getUser();
    }

    public function collection()
    {
        return Booking::with('user')
            ->when(!$this->user->hasAccess('admin'), function($query) { 
                return $query->where('user_id', $this->user->id);
            })
            ->get();
    }

    public function headings(): array
    {
        return [
            'Booking ID',
            'PNR',
            'Customer Name',
            'Email',
            'Phone',
            'Start Date',
            'End Date',
            'Status',
            'Payment Status',
            'Amount', 
            'Booked On'
        ];
    }

   public function map($booking): array
{
    return [
        $booking->id,
        $booking->booking_pnr,
        $booking->user->first_name . ' ' . $booking->user->last_name,
        $booking->user->email,
        $booking->user->phone,
        Carbon::parse($booking->starttrip)->format('Y-m-d H:i A'),
        Carbon::parse($booking->endtrip)->format('Y-m-d H:i A'),
        ucfirst($booking->status),
        ucfirst($booking->payment_status),
        $booking->amount - $booking->discount, 
        Carbon::parse($booking->booking_datetime)->format('Y-m-d H:i A')
    ];
}
public function styles(Worksheet $sheet)
{
    // First insert the title rows (this should be in registerEvents, but we'll handle it here)
    $sheet->insertNewRowBefore(1, 2);
    $sheet->setCellValue('A1', 'Goridez Booking Details');
    $sheet->mergeCells('A1:K2');

    return [
        // Title row styling (A1:K2)
        'A1:K2' => [
            'font' => [
                'bold' => true,
                'size' => 18,
                'color' => ['rgb' => '000000']
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'FFFFFF']
            ],
            'alignment' => [
                'horizontal' => 'center',
                'vertical' => 'center'
            ],
            'borders' => [
                'outline' => [
                    'borderStyle' => 'thin',
                    'color' => ['rgb' => '000000']
                ]
            ]
        ],
        
        // Header row styling (row 3)
        'A3:K3' => [
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
                'size' => 16
            ],
            'fill' => [
                'fillType' => 'solid',
                'startColor' => ['rgb' => '3490DC']
            ],
            'alignment' => [
                'horizontal' => 'center'
            ]
        ],
        
        // Data rows styling (starting from row 4)
        'A4:K' . ($sheet->getHighestRow()) => [
            'font' => ['size' => 16]
        ],
        
        // Status column (H)
        'H4:H' . ($sheet->getHighestRow()) => [
            'font' => [
                'size' => 16,
                'color' => ['value' => function($cellValue) {
                    return $cellValue == 'confirmed' ? '008000' : 'FF0000';
                }]
            ]
        ],
        
        // Amount column (J)
        'J4:J' . ($sheet->getHighestRow()) => [
            'numberFormat' => ['formatCode' => '#,##0.00'],
            'font' => ['size' => 16]
        ],
        
        // All borders for the entire sheet
        'A1:K' . ($sheet->getHighestRow()) => [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => 'thin',
                    'color' => ['rgb' => '000000']
                ]
            ]
        ]
    ];
}
}