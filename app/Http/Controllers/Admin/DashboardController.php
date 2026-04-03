<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Show admin dashboard.
     */
    public function index(Request $request)
    {
        $defaultYear = (int) date('Y'); // ค.ศ. ปัจจุบัน
        $selectedYear = (int) $request->input('year', $defaultYear);

        // สร้างรายการปี ค.ศ. 2025 ถึง +50 ปี
        $startYear = 2025;
        $endYear = $startYear + 50;
        $years = range($startYear, $endYear);

        // สรุปข้อมูลจาก Oracle
        $stats = [
            'total_kpi'      => DB::connection('oracle')->table('HRMSIT.KPI_HEADER')->count(),
            'total_kpi_year' => DB::connection('oracle')->table('HRMSIT.KPI_HEADER')->where('KPI_YEAR', $selectedYear)->count(),
            'total_users'    => DB::connection('oracle')->table('HRMSIT.KPI_USERS')->count(),
            'total_helpdesk' => DB::connection('oracle')->table('HRMSIT.KPI_HELPDESK')->count(),
            'pending_helpdesk' => DB::connection('oracle')->table('HRMSIT.KPI_HELPDESK')
                ->where('HEL_STATUS', 0)
                ->count(),
            'total_approvers' => DB::connection('oracle')->table('HRMSIT.KPI_APPROVER')->count(),
            'total_plants'    => DB::connection('oracle')->table('HRMSIT.KPI_PLANT')->count(),
        ];

        // ===== Chart Data =====

        // 1. KPI Status Distribution (ปีที่เลือก)
        $kpiStatusRaw = DB::connection('oracle')
            ->table('HRMSIT.KPI_HEADER')
            ->selectRaw('STATUS, COUNT(*) as CNT')
            ->where('KPI_YEAR', $selectedYear)
            ->groupBy('STATUS')
            ->get();

        $statusLabels = [
            'A' => 'อนุมัติ',
            'W' => 'รออนุมัติ',
            'R' => 'ส่งกลับ',
            'D' => 'แบบร่าง',
        ];

        $chartKpiStatus = [
            'labels' => [],
            'data'   => [],
        ];
        foreach ($kpiStatusRaw as $row) {
            $code = $row->status ?? 'Other';
            $chartKpiStatus['labels'][] = $statusLabels[$code] ?? $code;
            $chartKpiStatus['data'][] = (int) $row->cnt;
        }

        // 2. KPI by Plant (Top 10 ปีที่เลือก)
        $kpiByPlant = DB::connection('oracle')
            ->table('HRMSIT.KPI_HEADER')
            ->selectRaw('PLANT, COUNT(*) as CNT')
            ->where('KPI_YEAR', $selectedYear)
            ->groupBy('PLANT')
            ->orderByRaw('COUNT(*) DESC')
            ->limit(10)
            ->get();

        $chartKpiPlant = [
            'labels' => [],
            'data'   => [],
        ];
        foreach ($kpiByPlant as $row) {
            $chartKpiPlant['labels'][] = $row->plant ?? 'N/A';
            $chartKpiPlant['data'][] = (int) $row->cnt;
        }

        // 3. Helpdesk Status Distribution
        $helpdeskStatusRaw = DB::connection('oracle')
            ->table('HRMSIT.KPI_HELPDESK')
            ->selectRaw('HEL_STATUS, COUNT(*) as CNT')
            ->groupBy('HEL_STATUS')
            ->get();

        $helStatusLabels = [
            '0' => 'รอดำเนินการ',
            '1' => 'ดำเนินการแล้ว',
        ];

        $chartHelpdesk = [
            'labels' => [],
            'data'   => [],
        ];
        foreach ($helpdeskStatusRaw as $row) {
            $code = (string) ($row->hel_status ?? 'Other');
            $chartHelpdesk['labels'][] = $helStatusLabels[$code] ?? "สถานะ {$code}";
            $chartHelpdesk['data'][] = (int) $row->cnt;
        }

        // 4. KPI Trend (5 ปีย้อนหลัง)
        $trendYears = range($selectedYear - 4, $selectedYear);
        $kpiTrend = [
            'labels' => $trendYears,
            'data'   => [],
        ];
        foreach ($trendYears as $y) {
            $kpiTrend['data'][] = DB::connection('oracle')
                ->table('HRMSIT.KPI_HEADER')
                ->where('KPI_YEAR', $y)
                ->count();
        }

        // Helpdesk ล่าสุด 5 รายการ
        $recentHelpdesk = DB::connection('oracle')
            ->table('HRMSIT.KPI_HELPDESK')
            ->select('HEL_TITLE', 'HEL_DETAIL', 'HEL_NAMETH', 'HEL_STATUS', 'CREATE_DATE')
            ->orderByRaw('CREATE_DATE DESC')
            ->limit(5)
            ->get();

        // KPI Header ล่าสุด 5 รายการ
        $recentKpi = DB::connection('oracle')
            ->table('HRMSIT.KPI_HEADER')
            ->select('KPI_ID', 'EMPLOYEE_CODE', 'EMP_NAME', 'DEPT_CODE', 'PLANT', 'KPI_YEAR', 'STATUS', 'CREATE_DATE')
            ->orderByRaw('CREATE_DATE DESC')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'stats', 'recentHelpdesk', 'recentKpi',
            'selectedYear', 'years',
            'chartKpiStatus', 'chartKpiPlant', 'chartHelpdesk', 'kpiTrend'
        ));
    }
}
