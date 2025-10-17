<?php

namespace App\Exports;

use App\Models\AffiliateCode;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class AffiliateReport implements FromCollection, WithHeadings, ShouldAutoSize, WithStyles
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public $request;
    public function __construct($request)
    {
        $this->request = $request;
    }
    public function collection()
    {
        ini_set('memory_limit', '-1');
        ini_set('max_execution_time', 0);
        $code = $this->request->affiliateCode;
        $status = $this->request->status;

        // Main affiliates query
        $affiliates = DB::table('affiliates as a')
            ->join('affiliates_codes as ac', 'ac.user_id', '=', 'a.affiliate_user_id')
            ->join('users', 'users.id', '=', 'a.referred_user_id')
            ->leftJoin('sales as s', 's.buyer_id', '=', 'a.referred_user_id')
            ->select(
                'users.id', 'country', 'state', 'lga',
                DB::raw("CONCAT(COALESCE(users.full_name,''),' ',COALESCE(users.middle_name,''),' ',COALESCE(users.last_name,'')) as affiliate_name"),
                'users.gender', 'email', 'mobile as phone',
                DB::raw("FROM_UNIXTIME(users.created_at, '%Y-%m-%d') AS registered_date"),
                DB::raw("CASE WHEN s.webinar_id IS NULL THEN 'No' ELSE 'Yes' END AS enrolled"),
            )
            ->where('ac.code', $code)
            ->groupBy('users.id')
            ->orderByDesc('enrolled')
            ->orderBy('registered_date', 'desc')
            ->orderByDesc('affiliate_name', 'asc');

        if ($status){
            if ($status == 'enrolled'){
                $affiliates = $affiliates->whereNotNull('s.webinar_id');
            }else{
                $affiliates = $affiliates->where('s.webinar_id', null);
            }
        }

        $rows = $affiliates->get();

        return $rows->map(function ($row) {
            return [
                $row->id,
                $row->affiliate_name,
                $row->gender,
                $row->email,
                $row->phone,
                $row->country,
                $row->state,
                $row->lga,
                $row->registered_date,
                $row->enrolled,
            ];
        });
    }
    public function headings(): array
    {
        return [
            'Learning ID',
            'Learning Name',
            'Gender',
            'Email',
            'Phone',
            'Country',
            'State',
            'LGA',
            'Registered Date',
            'Enrolled',
        ];
    }
    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]], // row 1 (headings) bold
        ];
    }
}
