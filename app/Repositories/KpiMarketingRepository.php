<?php

namespace App\Repositories;

use App\Models\KpiSetting;
use App\Models\KpiMarketing;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Collection;

class KpiMarketingRepository
{
    public function getAllTasks(): Collection
    {
        return KpiMarketing::orderBy('karyawan')->orderBy('id')->get();
    }

    public function getKpiSettings(): Collection
    {
        return KpiSetting::all();
    }

    public function saveTask(array $data): KpiMarketing
    {
        return KpiMarketing::create($data);
    }

    public function clearAllTasks(): void
    {
        KpiMarketing::truncate();
    }

    public function getKpiCalculationRaw(): Collection
    {
        $query = "
            SELECT 
                karyawan,
                MAX(s_target) AS target_sales,
                COALESCE(SUM(CASE WHEN kpi = 'Sales' THEN 1 ELSE 0 END), 0) AS actual_sales,
                
                CASE 
                    WHEN (COALESCE(SUM(CASE WHEN kpi = 'Sales' THEN 1 ELSE 0 END), 0) * 100.0 / NULLIF(MAX(s_target), 0)) > 100.0 
                    THEN 100.0 
                    ELSE (COALESCE(SUM(CASE WHEN kpi = 'Sales' THEN 1 ELSE 0 END), 0) * 100.0 / NULLIF(MAX(s_target), 0)) 
                END AS pencapaian_sales,
                
                MAX(s_weight) AS bobot_sales,
                COALESCE(SUM(CASE WHEN kpi = 'Sales' AND aktual > deadline THEN 1 ELSE 0 END), 0) AS late_sales,
                (COALESCE(SUM(CASE WHEN kpi = 'Sales' AND aktual > deadline THEN 1 ELSE 0 END), 0) * MAX(s_penalty)) AS penalti_sales,
                
                (CASE 
                    WHEN (COALESCE(SUM(CASE WHEN kpi = 'Sales' THEN 1 ELSE 0 END), 0) * MAX(s_weight) / NULLIF(MAX(s_target), 0)) > MAX(s_weight) 
                    THEN MAX(s_weight) 
                    ELSE (COALESCE(SUM(CASE WHEN kpi = 'Sales' THEN 1 ELSE 0 END), 0) * MAX(s_weight) / NULLIF(MAX(s_target), 0)) 
                END + (COALESCE(SUM(CASE WHEN kpi = 'Sales' AND aktual > deadline THEN 1 ELSE 0 END), 0) * MAX(s_penalty))) AS total_bobot_sales,
                
                MAX(r_target) AS target_report,
                COALESCE(SUM(CASE WHEN kpi = 'Report' THEN 1 ELSE 0 END), 0) AS actual_report,
                
                CASE 
                    WHEN (COALESCE(SUM(CASE WHEN kpi = 'Report' THEN 1 ELSE 0 END), 0) * 100.0 / NULLIF(MAX(r_target), 0)) > 100.0 
                    THEN 100.0 
                    ELSE (COALESCE(SUM(CASE WHEN kpi = 'Report' THEN 1 ELSE 0 END), 0) * 100.0 / NULLIF(MAX(r_target), 0)) 
                END AS pencapaian_report,
                
                MAX(r_weight) AS bobot_report,
                COALESCE(SUM(CASE WHEN kpi = 'Report' AND aktual > deadline THEN 1 ELSE 0 END), 0) AS late_report,
                (COALESCE(SUM(CASE WHEN kpi = 'Report' AND aktual > deadline THEN 1 ELSE 0 END), 0) * MAX(r_penalty)) AS penalti_report,
                
                (CASE 
                    WHEN (COALESCE(SUM(CASE WHEN kpi = 'Report' THEN 1 ELSE 0 END), 0) * MAX(r_weight) / NULLIF(MAX(r_target), 0)) > MAX(r_weight) 
                    THEN MAX(r_weight) 
                    ELSE (COALESCE(SUM(CASE WHEN kpi = 'Report' THEN 1 ELSE 0 END), 0) * MAX(r_weight) / NULLIF(MAX(r_target), 0)) 
                END + (COALESCE(SUM(CASE WHEN kpi = 'Report' AND aktual > deadline THEN 1 ELSE 0 END), 0) * MAX(r_penalty))) AS total_bobot_report,
                
                (
                    (CASE 
                        WHEN (COALESCE(SUM(CASE WHEN kpi = 'Sales' THEN 1 ELSE 0 END), 0) * MAX(s_weight) / NULLIF(MAX(s_target), 0)) > MAX(s_weight) 
                        THEN MAX(s_weight) 
                        ELSE (COALESCE(SUM(CASE WHEN kpi = 'Sales' THEN 1 ELSE 0 END), 0) * MAX(s_weight) / NULLIF(MAX(s_target), 0)) 
                    END + (COALESCE(SUM(CASE WHEN kpi = 'Sales' AND aktual > deadline THEN 1 ELSE 0 END), 0) * MAX(s_penalty))) + 
                    
                    (CASE 
                        WHEN (COALESCE(SUM(CASE WHEN kpi = 'Report' THEN 1 ELSE 0 END), 0) * MAX(r_weight) / NULLIF(MAX(r_target), 0)) > MAX(r_weight) 
                        THEN MAX(r_weight) 
                        ELSE (COALESCE(SUM(CASE WHEN kpi = 'Report' THEN 1 ELSE 0 END), 0) * MAX(r_weight) / NULLIF(MAX(r_target), 0)) 
                    END + (COALESCE(SUM(CASE WHEN kpi = 'Report' AND aktual > deadline THEN 1 ELSE 0 END), 0) * MAX(r_penalty)))
                ) AS skor_kpi
            FROM table_kpi_marketing
            CROSS JOIN (
                SELECT 
                    MAX(CASE WHEN kpi_name = 'Sales' THEN target END) AS s_target,
                    MAX(CASE WHEN kpi_name = 'Sales' THEN weight END) AS s_weight,
                    MAX(CASE WHEN kpi_name = 'Sales' THEN penalty_rate END) AS s_penalty,
                    MAX(CASE WHEN kpi_name = 'Report' THEN target END) AS r_target,
                    MAX(CASE WHEN kpi_name = 'Report' THEN weight END) AS r_weight,
                    MAX(CASE WHEN kpi_name = 'Report' THEN penalty_rate END) AS r_penalty
                FROM kpi_settings
            ) AS settings
            GROUP BY karyawan
        ";

        return collect(DB::select($query));
    }

    public function getOntimeLateRaw(): Collection
    {
        $query = "
            SELECT 
                karyawan,
                COUNT(*) AS total_task,
                COALESCE(SUM(CASE WHEN aktual <= deadline THEN 1 ELSE 0 END), 0) AS count_ontime,
                COALESCE(SUM(CASE WHEN aktual > deadline THEN 1 ELSE 0 END), 0) AS count_late,
                ROUND((COALESCE(SUM(CASE WHEN aktual <= deadline THEN 1 ELSE 0 END), 0) * 100.0 / COUNT(*)), 2) AS persentase_ontime,
                ROUND((COALESCE(SUM(CASE WHEN aktual > deadline THEN 1 ELSE 0 END), 0) * 100.0 / COUNT(*)), 2) AS persentase_late
            FROM table_kpi_marketing
            GROUP BY karyawan
        ";

        return collect(DB::select($query));
    }
}
