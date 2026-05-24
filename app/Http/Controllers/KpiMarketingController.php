<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\KpiMarketingService;

class KpiMarketingController extends Controller
{
    protected $service;

    public function __construct(KpiMarketingService $service)
    {
        $this->service = $service;
    }

    public function index()
    {
        $data = $this->service->getDashboardSummary();
        return view('dashboard', $data);
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv|max:4096',
        ]);

        try {
            $this->service->importExcel($request->file('file'));
            return redirect()->route('dashboard')->with('success', 'Data Excel berhasil diimport!');
        } catch (\Exception $e) {
            return redirect()->route('dashboard')->with('error', 'Gagal mengimport data Excel: ' . $e->getMessage());
        }
    }

    public function reset()
    {
        try {
            $this->service->resetDatabase();
            return redirect()->route('dashboard')->with('success', 'Database berhasil direset ke data sampel!');
        } catch (\Exception $e) {
            return redirect()->route('dashboard')->with('error', 'Gagal mereset database: ' . $e->getMessage());
        }
    }
}
