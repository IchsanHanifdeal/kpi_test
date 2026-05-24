<?php

namespace App\Services;

use App\Repositories\KpiMarketingRepository;
use App\Imports\KpiMarketingImport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Collection;
use Carbon\Carbon;

class KpiMarketingService
{
    protected $repository;

    public function __construct(KpiMarketingRepository $repository)
    {
        $this->repository = $repository;
    }

    public function importExcel($file): void
    {
        Excel::import(new KpiMarketingImport, $file);
    }

    public function resetDatabase(): void
    {
        $this->repository->clearAllTasks();
        
        $samples = [
            ['tasklist' => 'Tasklist 1',  'kpi' => 'Sales',  'karyawan' => 'Budi', 'deadline' => '2022-01-10', 'aktual' => '2022-01-09'],
            ['tasklist' => 'Tasklist 2',  'kpi' => 'Sales',  'karyawan' => 'Budi', 'deadline' => '2022-01-10', 'aktual' => '2022-01-08'],
            ['tasklist' => 'Tasklist 3',  'kpi' => 'Report', 'karyawan' => 'Budi', 'deadline' => '2022-01-10', 'aktual' => '2022-01-07'],
            ['tasklist' => 'Tasklist 4',  'kpi' => 'Report', 'karyawan' => 'Budi', 'deadline' => '2022-01-10', 'aktual' => '2022-01-12'],
            ['tasklist' => 'Tasklist 5',  'kpi' => 'Sales',  'karyawan' => 'Adi',  'deadline' => '2022-01-10', 'aktual' => '2022-01-09'],
            ['tasklist' => 'Tasklist 6',  'kpi' => 'Sales',  'karyawan' => 'Adi',  'deadline' => '2022-01-10', 'aktual' => '2022-01-12'],
            ['tasklist' => 'Tasklist 7',  'kpi' => 'Report', 'karyawan' => 'Adi',  'deadline' => '2022-01-10', 'aktual' => '2022-01-07'],
            ['tasklist' => 'Tasklist 8',  'kpi' => 'Report', 'karyawan' => 'Adi',  'deadline' => '2022-01-10', 'aktual' => '2022-01-07'],
            ['tasklist' => 'Tasklist 9',  'kpi' => 'Sales',  'karyawan' => 'Rara', 'deadline' => '2022-01-10', 'aktual' => '2022-01-12'],
            ['tasklist' => 'Tasklist 10', 'kpi' => 'Sales',  'karyawan' => 'Rara', 'deadline' => '2022-01-10', 'aktual' => '2022-01-09'],
            ['tasklist' => 'Tasklist 11', 'kpi' => 'Report', 'karyawan' => 'Rara', 'deadline' => '2022-01-10', 'aktual' => '2022-01-12'],
            ['tasklist' => 'Tasklist 12', 'kpi' => 'Report', 'karyawan' => 'Doni', 'deadline' => '2022-01-10', 'aktual' => '2022-01-09'],
            ['tasklist' => 'Tasklist 13', 'kpi' => 'Sales',  'karyawan' => 'Doni', 'deadline' => '2022-01-10', 'aktual' => '2022-01-12'],
        ];

        foreach ($samples as $sample) {
            $this->repository->saveTask($sample);
        }
    }

    public function getDashboardSummary(): array
    {
        $tasks = $this->repository->getAllTasks();
        $settings = $this->repository->getKpiSettings();
        
        $kpiCalculations = $this->repository->getKpiCalculationRaw();
        $ontimeLateStats = $this->repository->getOntimeLateRaw();

        $totalTasksCount = $tasks->count();
        $totalEmployeesCount = $tasks->pluck('karyawan')->unique()->count();
        
        $totalOntime = 0;
        $totalLate = 0;
        
        foreach ($tasks as $task) {
            if ($task->aktual && $task->deadline) {
                $deadline = Carbon::parse($task->deadline);
                $aktual = Carbon::parse($task->aktual);
                
                if ($aktual->lte($deadline)) {
                    $totalOntime++;
                } else {
                    $totalLate++;
                }
            }
        }

        $ontimePercentage = $totalTasksCount > 0 ? round(($totalOntime / $totalTasksCount) * 100, 2) : 0;

        return [
            'tasks' => $tasks,
            'settings' => $settings,
            'kpi_calculations' => $kpiCalculations,
            'ontime_late_stats' => $ontimeLateStats,
            'company_stats' => [
                'total_tasks' => $totalTasksCount,
                'total_employees' => $totalEmployeesCount,
                'ontime_count' => $totalOntime,
                'late_count' => $totalLate,
                'ontime_percentage' => $ontimePercentage,
            ]
        ];
    }
}
