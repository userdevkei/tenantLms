<?php

namespace App\Exports;

use App\Models\Api\User;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class StudentsExport implements WithMultipleSheets
{
    protected $chunkSize;

    public function __construct($chunkSize = 50000)
    {
        $this->chunkSize = $chunkSize;
    }

    public function sheets(): array
    {
        $sheets = [];
        $totalUsers = User::where('role_name', 'user')->count();
        $totalPages = ceil($totalUsers / $this->chunkSize);

        for ($page = 1; $page <= $totalPages; $page++) {
            $sheets[] = new StudentSheet($page, $this->chunkSize);
        }

        return $sheets;
    }
}
