<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KpiController extends Controller
{
    /**
     * Show KPI management list.
     */
    public function index(Request $request)
    {
        $defaultYear = (int) date('Y');
        $selectedYear = (int) $request->input('year', $defaultYear);

        // สร้างรายการปี ค.ศ. 2025 ถึง +50 ปี
        $startYear = 2025;
        $endYear = $startYear + 50;
        $years = range($startYear, $endYear);

        // Search & Filter
        $search = $request->input('search');
        $status = $request->input('status');
        $plant = $request->input('plant');
        $perPage = (int) $request->input('per_page', 20);

        // รายการ Plant สำหรับ dropdown
        $plants = DB::connection('oracle')
            ->table('HRMSIT.KPI_PLANT')
            ->select('PLANTNO', 'PLANTNAME', 'PLANTSHORTNAME')
            ->orderBy('PLANTNO')
            ->get();

        // KPI Query
        $query = DB::connection('oracle')
            ->table('HRMSIT.KPI_HEADER')
            ->select(
                'KPI_ID',
                'EMPLOYEE_CODE',
                'EMP_NAME',
                'DEPT_CODE',
                'COST_CENTER',
                'COST_NAME',
                'PLANT',
                'KPI_YEAR',
                'STATUS',
                'APPROVE_DATE',
                DB::raw("TO_CHAR(CREATE_DATE, 'DD/MM/YYYY HH24:MI') as CREATE_DATE_FMT"),
                'SEQ_DOC'
            )
            ->where('KPI_YEAR', $selectedYear);

        // Apply search
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('KPI_ID', 'LIKE', "%{$search}%")
                    ->orWhere('EMPLOYEE_CODE', 'LIKE', "%{$search}%")
                    ->orWhere('EMP_NAME', 'LIKE', "%{$search}%");
            });
        }

        // Apply status filter
        if ($status !== null && $status !== '') {
            $query->where('STATUS', $status);
        }

        // Apply plant filter
        if ($plant) {
            $query->where('PLANT', $plant);
        }

        // Get total count before pagination
        $totalRecords = $query->count();

        // Order & Paginate
        $kpiList = $query
            ->orderByRaw('CREATE_DATE DESC')
            ->paginate($perPage)
            ->appends($request->query());

        // Status summary for the selected year
        $statusSummary = DB::connection('oracle')
            ->table('HRMSIT.KPI_HEADER')
            ->selectRaw('STATUS, COUNT(*) as CNT')
            ->where('KPI_YEAR', $selectedYear)
            ->groupBy('STATUS')
            ->get()
            ->keyBy('status');

        return view('admin.kpi.index', compact(
            'kpiList',
            'selectedYear',
            'years',
            'plants',
            'search',
            'status',
            'plant',
            'perPage',
            'totalRecords',
            'statusSummary'
        ));
    }

    /**
     * Show KPI detail.
     */
    public function show($id)
    {
        $kpi = DB::connection('oracle')
            ->table('HRMSIT.KPI_HEADER')
            ->where('KPI_ID', $id)
            ->first();

        if (!$kpi) {
            abort(404);
        }

        // KPI Individual items using the detailed Oracle SQL for totals and grouping
        $sql = "SELECT
            KPI_ID,
            KPI_YEAR,
            RECORD_ID,
            ITEM,
            EM_LEVEL,
            WEIGHT,
            TARGET,
            Q1, Q2, Q3, Q4,
            RESULT,
            GROUP_ITEM,
            RNUM,
            STATUS,
            TARGET_VAL,
            SEQ,
            STATUS_REJECT,
            NOTE_REJECT,
            IS_TOTAL
        FROM (
            SELECT
                d.KPI_ID,
                d.KPI_YEAR,
                d.RECORD_ID,
                d.ITEM,
                d.EM_LEVEL,
                d.WEIGHT,
                d.TARGET,
                d.Q1, d.Q2, d.Q3, d.Q4,
                d.RESULT,
                d.GROUP_ITEM,
                d.RNUM,
                d.STATUS,
                d.TARGET_VAL,
                t2.SEQ,
                t2.STATUS_REJECT,
                t2.NOTE_REJECT,
                0 AS IS_TOTAL
            FROM HRMSIT.KPI_INDIVIDUAL d
            LEFT JOIN HRMSIT.KPI_REJECT_LOG t2
                ON d.KPI_ID    = t2.KPI_ID
               AND d.RECORD_ID = t2.RECORD_ID
               AND d.KPI_YEAR  = t2.KPI_YEAR
               AND d.RNUM      = t2.RNUM
               AND t2.SEQ      = :seq
            WHERE d.EMPLOYEE_CODE = :employee_code
              AND d.KPI_ID        = :kpi_id
              AND UPPER(NVL(d.ITEM,'-')) <> 'TOTAL'

            UNION ALL

            SELECT
                MIN(b.KPI_ID)               AS KPI_ID,
                b.KPI_YEAR                  AS KPI_YEAR,
                CAST(NULL AS VARCHAR2(20))  AS RECORD_ID,
                'TOTAL'                     AS ITEM,
                CAST(NULL AS VARCHAR2(20))  AS EM_LEVEL,
                SUM(NVL(b.WEIGHT,0))        AS WEIGHT,
                CAST(NULL AS VARCHAR2(500)) AS TARGET,
                CAST(NULL AS NUMBER)        AS Q1,
                CAST(NULL AS NUMBER)        AS Q2,
                CAST(NULL AS NUMBER)        AS Q3,
                CAST(NULL AS NUMBER)        AS Q4,
                TO_CHAR(
                    SUM(TO_NUMBER(REPLACE(NVL(b.RESULT,'0'), ',', '')))
                )                           AS RESULT,
                b.GROUP_ITEM                AS GROUP_ITEM,
                '9999'                      AS RNUM,
                CAST(NULL AS VARCHAR2(100)) AS STATUS,
                CAST(NULL AS VARCHAR2(300)) AS TARGET_VAL,
                NULL                        AS SEQ,
                NULL                        AS STATUS_REJECT,
                NULL                        AS NOTE_REJECT,
                1                           AS IS_TOTAL
            FROM (
                SELECT
                    t1.KPI_ID,
                    t1.KPI_YEAR,
                    t1.GROUP_ITEM,
                    t1.WEIGHT,
                    t1.RESULT
                FROM HRMSIT.KPI_INDIVIDUAL t1
                WHERE t1.EMPLOYEE_CODE = :employee_code_2
                  AND t1.KPI_ID        = :kpi_id_2
                  AND UPPER(NVL(t1.ITEM,'-')) <> 'TOTAL'
            ) b
            GROUP BY b.KPI_YEAR, b.GROUP_ITEM
        ) all_rows
        ORDER BY
            CASE GROUP_ITEM
                WHEN 'Corporate KPIs'  THEN 1
                WHEN 'Division KPIs ( function)'   THEN 2
                WHEN 'Individual KPIs' THEN 3
                ELSE 4
            END,
            IS_TOTAL,
            RNUM";

        // Assuming seq is 0 if not explicitly dealing with previous rejects on this generic view page
        $individuals = collect(DB::connection('oracle')->select($sql, [
            'seq' => 0,
            'employee_code' => $kpi->employee_code,
            'kpi_id' => $id,
            'employee_code_2' => $kpi->employee_code,
            'kpi_id_2' => $id
        ]));

        // Weights query from POSITION tables based on user's code
        $weightsSql = "SELECT 
            MAX(CASE WHEN g.GROUP_NAME = 'CORPORATE'  THEN w.WEIGHT END) AS CORPORATE_WEIGHT,
            MAX(CASE WHEN g.GROUP_NAME = 'DIVISION'   THEN w.WEIGHT END) AS DIVISION_WEIGHT,
            MAX(CASE WHEN g.GROUP_NAME = 'INDIVIDUAL' THEN w.WEIGHT END) AS INDIVIDUAL_WEIGHT
        FROM HRMSIT.KPI_HEADER h
        LEFT JOIN HRMSIT.KPI_POSITIONS p
               ON TO_NUMBER(
               CASE 
                 WHEN SUBSTR(h.POSITION_GROUP,1,1) = 'B' 
                   THEN SUBSTR(h.POSITION_GROUP,2) 
                   ELSE TO_CHAR(h.POSITION_GROUP) 
               END
             )
           =
           TO_NUMBER(
               CASE 
                 WHEN SUBSTR(p.BAND_LEVEL,1,1) = 'B' 
                   THEN SUBSTR(p.BAND_LEVEL,2) 
                   ELSE TO_CHAR(p.BAND_LEVEL) 
               END
             )
        LEFT JOIN HRMSIT.KPI_POSITION_WEIGHTS w
               ON p.POSITION_ID = w.POSITION_ID
        LEFT JOIN HRMSIT.KPI_WEIGHT_GROUPS g
               ON w.GROUP_ID = g.GROUP_ID
          WHERE h.KPI_ID = :kpi_id
          AND h.EMPLOYEE_CODE = :employee_code";

        $weightsData = DB::connection('oracle')->selectOne($weightsSql, [
            'kpi_id' => $id,
            'employee_code' => $kpi->employee_code
        ]);

        $score = DB::connection('oracle')
            ->table('HRMSIT.KPI_SCORE')
            ->where('KPI_ID', $id)
            ->first();

        // Approval Timeline Data
        $apprSql = "SELECT 
            t1.*,
            (SELECT v.NAMEMPT 
               FROM HRMS.V_EMP01 v 
              WHERE v.CODEMPID = t1.APP1_ID) AS name_appr
        FROM HRMSIT.KPI_APPR_LOG t1
        WHERE t1.kpi_id = :kpi_id
        ORDER BY t1.SEQ ASC";

        $approvals = collect(DB::connection('oracle')->select($apprSql, [
            'kpi_id' => $id
        ]))->keyBy('seq');

        $kpi_year = $kpi->kpi_year;

        return view('admin.kpi.show', compact('kpi', 'individuals', 'score', 'kpi_year', 'weightsData', 'approvals'));
    }
}
