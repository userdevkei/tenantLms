<?php
namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Illuminate\Support\Facades\Log;

class ExportStudentsToExcel implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tempFiles;

    public function __construct(array $tempFiles)
    {
        $this->tempFiles = $tempFiles;
    }

    public function handle()
    {
        // Increase memory limit
        ini_set('memory_limit', '5G'); // 2 GB, adjust as needed
        ini_set('max_execution_time', 0); // Unlimited execution time

        $finalFile = public_path('store/exports/merged_' . now()->format('Ymd_His') . '.xlsx');

        $exportDir = dirname($finalFile);
        if (!file_exists($exportDir)) {
            mkdir($exportDir, 0755, true);
            Log::info("📂 Created exports directory: " . $exportDir);
        }

        $spreadsheet = new Spreadsheet();
        if ($spreadsheet->getSheetCount() > 0) {
            $spreadsheet->removeSheetByIndex(0);
        }

        Log::info("🔄 Starting merge of " . count($this->tempFiles) . " temp files...");

        foreach ($this->tempFiles as $file) {
            if (!file_exists(public_path('store/'.$file))) {
                Log::warning("⚠ Temp file missing:". public_path('store/'.$file));
                continue;
            }

            try {
                $spreadsheet = IOFactory::load(public_path('store/'.$file));
                Log::info("Sheets in file:", $spreadsheet->getSheetNames());

                // Safely get the first sheet
                if ($spreadsheet->getSheetCount() > 0) {
                    $sheet = $spreadsheet->getSheet(0); // first sheet
                    $data  = $sheet->toArray();

                    // Append your rows here
                } else {
                    Log::warning("⚠ No sheets found in temp file: {$file}");
                }
            } catch (\Exception $e) {
                Log::error("❌ Failed to load {$file}: " . $e->getMessage());
            }
        }

        $writer = new Xlsx($spreadsheet);
        $writer->save($finalFile);

        Log::info("🎯 Final merged Excel saved → {$finalFile}");
    }
}
