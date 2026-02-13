<?php

namespace App\Console\Commands;

use App\Models\Category;
use Illuminate\Console\Command;
use PhpOffice\PhpSpreadsheet\IOFactory;

class ImportCategories extends Command
{
    protected $signature = 'import:categories';
    protected $description = 'Import categories from Lynx_Keyword_Enhanced_Services.xlsx';

    public function handle()
    {
        $path = public_path('Lynx_Keyword_Enhanced_Services.xlsx');
        if (!file_exists($path)) {
            $this->error('File not found: Lynx_Keyword_Enhanced_Services.xlsx in public folder.');
            return 1;
        }

        $spreadsheet = IOFactory::load($path);
        $sheet = $spreadsheet->getActiveSheet();
        $rows = $sheet->toArray();
        array_shift($rows);

        foreach ($rows as $row) {
            if (empty($row[0]) && empty($row[1]) && empty($row[2]) && empty($row[3])) continue;
            if (count($row) < 4) continue;
            Category::create([
                'main_category' => trim((string) ($row[0] ?? '')),
                'sub_category'  => trim((string) ($row[1] ?? '')),
                'service'       => trim((string) ($row[2] ?? '')),
                'keywords'      => trim((string) ($row[3] ?? '')),
            ]);
        }

        $this->info('Import completed.');
        return 0;
    }
}
