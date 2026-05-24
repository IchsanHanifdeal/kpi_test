<?php

namespace App\Imports;

use App\Models\KpiMarketing;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Carbon\Carbon;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;

class KpiMarketingImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        $parseDate = function ($value) {
            if (empty($value)) {
                return null;
            }
            if (is_numeric($value)) {
                try {
                    return ExcelDate::excelToDateTimeObject($value)->format('Y-m-d');
                } catch (\Exception $e) {
                    return null;
                }
            }
            try {
                return Carbon::parse($value)->format('Y-m-d');
            } catch (\Exception $e) {
                return null;
            }
        };

        $tasklist = $row['tasklist'] ?? $row['Tasklist'] ?? $row['task_list'] ?? $row['Task_List'] ?? null;
        $kpi = $row['kpi'] ?? $row['Kpi'] ?? $row['KPI'] ?? null;
        $karyawan = $row['karyawan'] ?? $row['Karyawan'] ?? $row['employee'] ?? $row['Employee'] ?? null;
        $deadline = $parseDate($row['deadline'] ?? $row['Deadline'] ?? null);
        $aktual = $parseDate($row['aktual'] ?? $row['Aktual'] ?? $row['actual'] ?? $row['Actual'] ?? null);

        if (empty($karyawan) && empty($kpi) && empty($tasklist)) {
            return null;
        }

        return new KpiMarketing([
            'tasklist' => $tasklist,
            'kpi' => $kpi,
            'karyawan' => $karyawan,
            'deadline' => $deadline,
            'aktual' => $aktual,
        ]);
    }
}
