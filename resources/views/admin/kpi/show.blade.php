@extends('layouts.admin')

@section('title', 'ดูข้อมูล KPI')

@push('head')
<style>{!! file_get_contents(public_path('css/kpi_show.css')) !!}</style>
@endpush

@section('content')
<div class="page-header" style="margin-bottom: 16px;">
    <h1>
        <a href="{{ route('admin.kpi.index') }}" style="color:var(--text-muted);text-decoration:none;">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width:24px;cursor:pointer;">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
            </svg>
        </a>
        รายละเอียด KPI
    </h1>
</div>

<!-- Header Panel -->
<div class="kpi-header-panel">
    <div class="khi-top">
        <div class="logo">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
        </div>
        <h2>SUMMIT</h2>
    </div>

    <div class="kpi-h-details">
        <div class="dh-item">
            <span class="dh-label">KPI No.</span>
            <span class="dh-val">{{ $kpi->kpi_id }}</span>
        </div>
        <div class="dh-item">
            <span class="dh-label">รหัสพนักงาน</span>
            <span class="dh-val">{{ $kpi->employee_code }}</span>
        </div>
        <div class="dh-item">
            <span class="dh-label">ชื่อ-นามสกุล</span>
            <span class="dh-val">{{ $kpi->emp_name }}</span>
        </div>
        <div class="dh-item">
            <span class="dh-label">สายงาน / Plant</span>
            <span class="dh-val">{{ $kpi->plant ?? '-' }}</span>
        </div>
    </div>
    <div class="kpi-h-details">
        <div class="dh-item">
            <span class="dh-label">ฝ่าย</span>
            <span class="dh-val">{{ $kpi->dept_code ?? '-' }}</span>
        </div>
        <div class="dh-item">
            <span class="dh-label">แผนก</span>
            <span class="dh-val">{{ $kpi->cost_center ?? '-' }}</span>
        </div>
        <div class="dh-item">
            <span class="dh-label">Band</span>
            <span class="dh-val">{{ $kpi->position_group ?? '-' }}</span>
        </div>
        <div class="dh-item">
            <span class="dh-label">Grade</span>
            <span class="dh-val">{{ $kpi->position_level ?? '-' }}</span>
        </div>
    </div>
</div>

<!-- Details Table -->
<div class="kpi-details-table-wrapper">
    <table class="kdt-table">
        <thead>
            <tr>
                <th rowspan="2" style="width:30%;">Item</th>
                <th rowspan="2">Level</th>
                <th rowspan="2" class="center">Weight(%)</th>
                <th rowspan="2">Target</th>
                <th colspan="4" class="center">Achievement (%)</th>
                <th rowspan="2" class="center">Result</th>
                <th rowspan="2" class="center">Status</th>
            </tr>
            <tr>
                <th class="center">Q1</th>
                <th class="center">Q2</th>
                <th class="center">Q3</th>
                <th class="center">Q4</th>
            </tr>
        <tbody>
            @foreach($individuals as $idx => $item)
            @if($item->is_total == 1)
            {{-- Total Row --}}
            <tr class="kdt-total-row">
                <td colspan="2">{{ $item->item }}</td>
                <td class="center">{{ $item->weight }}</td>
                <td colspan="5"></td>
                <td class="center">{{ $item->result }}</td>
                <td></td>
            </tr>
            @elseif(empty($item->em_level))
            {{-- Group Header --}}
            <tr class="kdt-group-header">
                <td colspan="10">{{ $item->item }}</td>
            </tr>
            @else
            {{-- Normal Item Row --}}
            <tr>
                <td>{{ $item->item }}</td>
                <td>{{ $item->em_level }}</td>
                <td class="center">{{ $item->weight }}</td>
                <td>{{ $item->target }}</td>
                <td class="center">{{ $item->q1 }}</td>
                <td class="center">{{ $item->q2 }}</td>
                <td class="center">{{ $item->q3 }}</td>
                <td class="center">{{ $item->q4 }}</td>
                <td class="center">{{ $item->result }}</td>
                <td class="center">{{ $item->status ?? '-' }}</td>
            </tr>
            @endif
            @endforeach
        </tbody>
    </table>
</div>

<!-- evaluation & timeline -->
<div class="kpi-tabs">
    <button class="kpi-tab-btn active" onclick="switchKpiTab('eval')">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width:18px;">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 3v11.25A2.25 2.25 0 006 16.5h2.25M3.75 3h-1.5m1.5 0h16.5m0 0h1.5m-1.5 0v11.25A2.25 2.25 0 0118 16.5h-2.25m-7.5 0h7.5m-7.5 0l-1 3m8.5-3l1 3m0 0l.5 1.5m-.5-1.5h-9.5m0 0l-.5 1.5M9 11.25v1.5M12 9v3.75m3-6v6" />
        </svg>
        ผลการประเมิน
    </button>
    <button class="kpi-tab-btn" onclick="switchKpiTab('timeline')">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width:18px;">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        Approval Timeline
    </button>
</div>

<div id="tab-eval" class="eval-card">
    <h3>ผลการประเมิน ( {{ $kpi->position_group ?? 'B4' }} )</h3>
    <table class="eval-table">
        <thead>
            <tr>
                <th style="width: 30%">หัวข้อประเมิน (Evaluation)</th>
                <th style="width: 15%" class="center">น้ำหนัก (% Weight)</th>
                <th style="width: 40%">% Result</th>
                <th style="width: 15%" class="center">คะแนน (Score)</th>
            </tr>
        </thead>
        <tbody>
            @php
            // Extract pre-calculated totals from individual items where is_total = 1
            $cSum = $individuals->first(fn($i) => $i->is_total == 1 && stripos((string)$i->group_item, 'Corp') !== false);
            $dSum = $individuals->first(fn($i) => $i->is_total == 1 && stripos((string)$i->group_item, 'Div') !== false);
            $iSum = $individuals->first(fn($i) => $i->is_total == 1 && stripos((string)$i->group_item, 'Ind') !== false);

            // Use weights from position tables joining (like the old code)
            $cWeight = $weightsData->corporate_weight ?? 0;
            $dWeight = $weightsData->division_weight ?? 0;
            $iWeight = $weightsData->individual_weight ?? 0;

            $cResult = (float) str_replace(',', '', $cSum->result ?? 0);
            $dResult = (float) str_replace(',', '', $dSum->result ?? 0);
            $iResult = (float) str_replace(',', '', $iSum->result ?? 0);

            $cScore = (float)$cWeight * ((float)$cResult) / 100;
            $dScore = (float)$dWeight * ((float)$dResult) / 100;
            $iScore = (float)$iWeight * ((float)$iResult) / 100;

            $tScore = $cScore + $dScore + $iScore;

            // Determine grade exactly as legacy code
            $grade = 'C';
            $gradeClass = 'bg-dark'; // C
            if($tScore >= 80) {
            $grade = 'A+';
            $gradeClass = 'bg-success';
            }
            elseif($tScore >= 70) {
            $grade = 'A';
            $gradeClass = 'bg-primary';
            }
            elseif($tScore >= 60) {
            $grade = 'B+';
            $gradeClass = 'bg-warning text-dark';
            }
            elseif($tScore >= 50) {
            $grade = 'B';
            $gradeClass = 'bg-danger';
            }
            @endphp
            <!-- Corporate -->
            <tr>
                <td>Corporate KPIs</td>
                <td class="center">{{ number_format($cWeight, 2) }}%</td>
                <td>
                    <div class="eval-bar-wrapper">
                        <div class="eval-bar-bg">
                            <div class="eval-bar-fill blue" style="width: {{ min(100, $cResult) }}%"></div>
                        </div>
                        <span style="font-size:11px; font-weight:600;">{{ number_format($cResult, 2) }}%</span>
                    </div>
                </td>
                <td class="center" style="color:var(--primary-light);font-weight:700;">{{ number_format($cScore, 2) }} %</td>
            </tr>
            <!-- Division -->
            <tr>
                <td>Division KPIs (function)</td>
                <td class="center">{{ number_format($dWeight, 2) }}%</td>
                <td>
                    <div class="eval-bar-wrapper">
                        <div class="eval-bar-bg">
                            <div class="eval-bar-fill emerald" style="width: {{ min(100, $dResult) }}%"></div>
                        </div>
                        <span style="font-size:11px; font-weight:600;">{{ number_format($dResult, 2) }}%</span>
                    </div>
                </td>
                <td class="center" style="color:#10b981;font-weight:700;">{{ number_format($dScore, 2) }} %</td>
            </tr>
            <!-- Individual -->
            <tr>
                <td>Individual KPIs</td>
                <td class="center">{{ number_format($iWeight, 2) }}%</td>
                <td>
                    <div class="eval-bar-wrapper">
                        <div class="eval-bar-bg">
                            <div class="eval-bar-fill amber" style="width: {{ min(100, $iResult) }}%"></div>
                        </div>
                        <span style="font-size:11px; font-weight:600;">{{ number_format($iResult, 2) }}%</span>
                    </div>
                </td>
                <td class="center" style="color:#f59e0b;font-weight:700;">{{ number_format($iScore, 2) }} %</td>
            </tr>

            <!-- Total -->
            <tr class="total-row">
                <td colspan="3" style="text-align:right;">คะแนนรวม (Total Score)</td>
                <td class="center" style="color:#10b981;font-size:15px;">{{ number_format($tScore, 2) }} %</td>
            </tr>
            <tr class="total-row">
                <td colspan="3" style="text-align:right;">เกรดที่ได้ (Grade)</td>
                <td class="center">
                    <span class="grade-badge">{{ $grade }}</span>
                </td>
            </tr>
        </tbody>
    </table>
</div>

<div id="tab-timeline" class="eval-card" style="display: none;">
    <h3><i class="fas fa-history pr-2"></i> Approval Timeline</h3>
    <div class="timeline mt-4">
        @for($i = 1; $i <= 4; $i++)
            @php
            $row=$approvals->get($i);
            $status = $row->app1_status ?? null;

            $cls = 'is-wait';
            $icon = '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width:12px;">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>';
            $txt = 'WAIT APPROVE';

            if($status === '1' || $status === 1) {
            $cls = 'is-approve';
            $txt = 'APPROVE';
            $icon = '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width:12px;">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
            </svg>';
            } elseif($status === '00') {
            $cls = 'is-reject';
            $txt = 'REJECT';
            $icon = '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width:12px;">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>';
            }

            $dateTxt = '-';
            if($row && $row->app1_date) {
            $dateTxt = date('d/m/Y H:i', strtotime($row->app1_date));
            }
            @endphp
            <div class="timeline-item {{ $cls }}">
                <span class="timeline-dot"></span>
                <div class="timeline-card">
                    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:8px;">
                        <div style="display:flex; align-items:center; gap:8px;">
                            <span class="q-chip">Q {{ $i }}</span>
                            @if(!$row)
                            <span class="status-badge" style="background:rgba(15,23,42,0.1); color:#475569;">
                                ยังไม่มีการอนุมัติ
                            </span>
                            @else
                            <span class="status-badge">
                                {!! $icon !!}
                                {{ $txt }}
                            </span>
                            @endif
                        </div>
                        <div class="muted">{{ $dateTxt }}</div>
                    </div>
                    <div style="margin-bottom:4px;">
                        <strong>ผู้อนุมัติ:</strong> {{ $row->name_appr ?? '-' }}
                    </div>
                    @if(!empty($row->remark))
                    <div class="muted"><strong>หมายเหตุ:</strong> {{ $row->remark }}</div>
                    @endif
                </div>
            </div>
            @endfor
    </div>
</div>

<script>
    function switchKpiTab(tabId) {
        document.querySelectorAll('.kpi-tab-btn').forEach((btn, idx) => {
            if (tabId === 'eval' && idx === 0) btn.classList.add('active');
            else if (tabId === 'timeline' && idx === 1) btn.classList.add('active');
            else btn.classList.remove('active');
        });

        if (tabId === 'eval') {
            document.getElementById('tab-eval').style.display = 'block';
            document.getElementById('tab-timeline').style.display = 'none';
        } else {
            document.getElementById('tab-eval').style.display = 'none';
            document.getElementById('tab-timeline').style.display = 'block';
        }
    }
</script>

@endsection