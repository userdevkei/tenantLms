<?php
/*namespace App\Exports;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class StudentSheet implements FromCollection, WithHeadings
{
    protected int $chunkSize;
    protected int $offset;

    public function __construct(int $chunkSize = 2000, int $offset = 0)
    {
        $this->chunkSize = $chunkSize;
        $this->offset = $offset;

        Log::info("Creating new export chunk", [
            'chunk_size' => $this->chunkSize,
            'offset' => $this->offset,
            'memory_mb' => round(memory_get_usage(true) / 1024 / 1024, 2)
        ]);
    }

    public function collection()
    {
        Log::info("Querying chunk", [
            'offset' => $this->offset,
            'limit' => $this->chunkSize
        ]);

        $startTime = microtime(true);

        $results = DB::table('users')
            ->where('role_name', 'user')
            ->select([
                'full_name', 'middle_name', 'last_name',
                'gender', 'mobile', 'email',
                'country', 'state', 'lga', 'status'
            ])
            ->orderBy('id')
            ->offset($this->offset)
            ->limit($this->chunkSize) // ✅ Only limit by chunkSize
            ->get();

        Log::info("Chunk complete", [
            'offset' => $this->offset,
            'rows' => $results->count(),
            'time_ms' => round((microtime(true) - $startTime) * 1000, 2),
            'memory_mb' => round(memory_get_usage(true) / 1024 / 1024, 2)
        ]);

        return $results;
    }

    public function headings(): array
    {
        return [
            'Full Name', 'Middle Name', 'Last Name', 'Gender',
            'Mobile', 'Email', 'Country', 'State', 'LGA', 'Status'
        ];
    }
}*/

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class StudentSheet implements FromCollection, WithHeadings
{
    protected $rows;

    public function __construct(array $rows)
    {
        $this->rows = $rows;
    }

    public function collection()
    {
        return collect($this->rows);
    }

    public function headings(): array
    {
        return ['Full Name', 'Middle Name', 'Last Name', 'Gender', 'Mobile', 'Email', 'Country', 'State', 'LGA', 'Status'];
    }
}
