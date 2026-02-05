<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Razorpay\Api\Api;
use Spatie\LaravelPdf\Facades\Pdf;
use Spatie\LaravelPdf\Enums\Orientation;
use Illuminate\Support\Facades\Storage;

class GeneratePaymentReportJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        protected string $startDate,
        protected string $endDate,
    ) {}

    public function handle()
    {
        
       $api = new Api('rzp_test_SXMFIVUiwVzXiE', 'Tqe63zXT0cHr2brDqF39Jkkf');
        
             $from = strtotime($this->startDate);
            $to = strtotime($this->endDate);
 
            $options = [
                'from' => $from,
                'to' => $to,
                'count' => 100, 
            ];

            $allPayments = [];
            $hasMore = true;
            $skip = 0;

            while ($hasMore) {
                $options['skip'] = $skip;
                $payments = $api->payment->all($options);
                
                $allPayments = array_merge($allPayments, $payments->items);
                 
                $hasMore = isset($payments->has_more) ? $payments->has_more : false;
                $skip += $options['count']; 
                if (count($payments->items) === 0) {
                    $hasMore = false;
                }
            }
 
            $data = [
                'title' => sprintf(
                    'Razorpay Payments Report (%s to %s)',
                    $this->startDate,
                    $this->endDate
                ),
                'date' => now()->format('Y-m-d H:i'),
                'payments' => $allPayments,
                'startDate' => $this->startDate,
                'endDate' => $this->endDate,
            ];

            
            $filename = 'payment_report_' . now()->format('Y_m_d_H_i_s') . '.pdf';
            $filePath = storage_path('app/public/reports/' . $filename);
 
            if (!file_exists(storage_path('app/public/reports'))) {
                mkdir(storage_path('app/public/reports'), 0755, true);
            }
 
            Pdf::view('pdf.paymentdata', $data)
                ->orientation(Orientation::Landscape)
                ->save($filePath); 

                 
        return $filePath;
    }
}