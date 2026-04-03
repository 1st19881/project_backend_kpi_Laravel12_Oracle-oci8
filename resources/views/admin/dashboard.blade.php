@extends('layouts.admin')

@section('title', 'แดชบอร์ด')

@push('head')
<style>{!! file_get_contents(public_path('css/dashboard.css')) !!}</style>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
@endpush

@section('content')
    <!-- Welcome Banner -->
    <div class="welcome-banner">
        <h2>👋 สวัสดี, {{ session('admin.NAMETH', 'Admin') }}</h2>
        <p>ยินดีต้อนรับเข้าสู่ระบบจัดการ KPI</p>
        <div class="welcome-date">
            📅 {{ \Carbon\Carbon::now()->locale('th')->translatedFormat('l ที่ j F Y') }}
            &nbsp;|&nbsp; 🏢 {{ session('admin.DEPT', '-') }}
        </div>
    </div>

    <!-- Year Filter -->
    <div class="filter-bar">
        <label>
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
            </svg>
            ปีงบประมาณ (ค.ศ.)
        </label>
        <select class="filter-select" id="yearFilter" data-url="{{ route('admin.dashboard') }}">
            @foreach($years as $year)
                <option value="{{ $year }}" @selected($selectedYear == $year)>{{ $year }}</option>
            @endforeach
        </select>
        <span class="filter-year-badge">กำลังดูข้อมูลปี {{ $selectedYear }}</span>
    </div>

    <!-- Stats Grid -->
    <div class="stats-grid">
        <div class="stat-card indigo">
            <div class="stat-info">
                <h3>KPI ทั้งหมด</h3>
                <div class="stat-value">{{ number_format($stats['total_kpi']) }}</div>
                <div class="stat-sub">เอกสาร KPI ในระบบ</div>
            </div>
            <div class="stat-icon indigo">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                </svg>
            </div>
        </div>

        <div class="stat-card emerald">
            <div class="stat-info">
                <h3>KPI ปี {{ $selectedYear }}</h3>
                <div class="stat-value">{{ number_format($stats['total_kpi_year']) }}</div>
                <div class="stat-sub">ปีงบประมาณที่เลือก</div>
            </div>
            <div class="stat-icon emerald">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
                </svg>
            </div>
        </div>

        <div class="stat-card blue">
            <div class="stat-info">
                <h3>ผู้ใช้งาน</h3>
                <div class="stat-value">{{ number_format($stats['total_users']) }}</div>
                <div class="stat-sub">ผู้ใช้ในระบบ</div>
            </div>
            <div class="stat-icon blue">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
                </svg>
            </div>
        </div>

        <div class="stat-card amber">
            <div class="stat-info">
                <h3>Helpdesk รอดำเนินการ</h3>
                <div class="stat-value">{{ number_format($stats['pending_helpdesk']) }}</div>
                <div class="stat-sub">จากทั้งหมด {{ number_format($stats['total_helpdesk']) }} รายการ</div>
            </div>
            <div class="stat-icon amber">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                </svg>
            </div>
        </div>

        <div class="stat-card violet">
            <div class="stat-info">
                <h3>ผู้อนุมัติ</h3>
                <div class="stat-value">{{ number_format($stats['total_approvers']) }}</div>
                <div class="stat-sub">ผู้อนุมัติในระบบ</div>
            </div>
            <div class="stat-icon violet">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 01-1.043 3.296 3.745 3.745 0 01-3.296 1.043A3.745 3.745 0 0112 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 01-3.296-1.043 3.745 3.745 0 01-1.043-3.296A3.745 3.745 0 013 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 011.043-3.296 3.746 3.746 0 013.296-1.043A3.746 3.746 0 0112 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 013.296 1.043 3.746 3.746 0 011.043 3.296A3.745 3.745 0 0121 12z" />
                </svg>
            </div>
        </div>

        <div class="stat-card teal">
            <div class="stat-info">
                <h3>โรงงาน / สาขา</h3>
                <div class="stat-value">{{ number_format($stats['total_plants']) }}</div>
                <div class="stat-sub">โรงงานในระบบ</div>
            </div>
            <div class="stat-icon teal">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 21h19.5m-18-18v18m10.5-18v18m6-13.5V21M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75M6.75 21v-3.375c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21M3 3h12m-.75 4.5H21m-3.75 3h.008v.008h-.008v-.008zm0 3h.008v.008h-.008v-.008zm0 3h.008v.008h-.008v-.008z" />
                </svg>
            </div>
        </div>
    </div>

    <!-- Charts Grid -->
    <div class="content-grid" style="margin-bottom:24px;">
        <!-- KPI Trend -->
        <div class="panel">
            <div class="panel-header">
                <h2>
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18L9 11.25l4.306 4.307a11.95 11.95 0 015.814-5.519l2.74-1.22m0 0l-5.94-2.28m5.94 2.28l-2.28 5.941" />
                    </svg>
                    KPI Trend (5 ปีย้อนหลัง)
                </h2>
            </div>
            <div class="panel-body" style="padding:20px;">
                <canvas id="chartKpiTrend" height="260"></canvas>
            </div>
        </div>

        <!-- KPI Status -->
        <div class="panel">
            <div class="panel-header">
                <h2>
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6a7.5 7.5 0 107.5 7.5h-7.5V6z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 10.5H21A7.5 7.5 0 0013.5 3v7.5z" />
                    </svg>
                    สถานะ KPI ปี {{ $selectedYear }}
                </h2>
            </div>
            <div class="panel-body" style="padding:20px;display:flex;align-items:center;justify-content:center;">
                <div style="max-width:280px;width:100%;">
                    <canvas id="chartKpiStatus" height="280"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="content-grid" style="margin-bottom:24px;">
        <!-- KPI by Plant -->
        <div class="panel">
            <div class="panel-header">
                <h2>
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z" />
                    </svg>
                    KPI แยกตาม Plant (ปี {{ $selectedYear }})
                </h2>
            </div>
            <div class="panel-body" style="padding:20px;">
                <canvas id="chartKpiPlant" height="260"></canvas>
            </div>
        </div>

        <!-- Helpdesk Status -->
        <div class="panel">
            <div class="panel-header">
                <h2>
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.879 7.519c1.171-1.025 3.071-1.025 4.242 0 1.172 1.025 1.172 2.687 0 3.712-.203.179-.43.326-.67.442-.745.361-1.45.999-1.45 1.827v.75M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9 5.25h.008v.008H12v-.008z" />
                    </svg>
                    สถานะ Helpdesk
                </h2>
            </div>
            <div class="panel-body" style="padding:20px;display:flex;align-items:center;justify-content:center;">
                <div style="max-width:280px;width:100%;">
                    <canvas id="chartHelpdesk" height="280"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Content Grid -->
    <div class="content-grid">
        <!-- Recent KPI -->
        <div class="panel">
            <div class="panel-header">
                <h2>
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                    </svg>
                    KPI ล่าสุด
                </h2>
                <span style="font-size:12px;color:var(--text-muted);">{{ $recentKpi->count() }} รายการ</span>
            </div>
            <div class="panel-body">
                @if($recentKpi->count() > 0)
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>รหัสพนักงาน</th>
                            <th>ชื่อพนักงาน</th>
                            <th>แผนก</th>
                            <th>สถานะ</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentKpi as $index => $kpi)
                        <tr>
                            <td style="color:var(--text-muted);font-size:12px;">{{ $index + 1 }}</td>
                            <td style="font-weight:600;color:var(--primary-light);font-size:12px;">{{ $kpi->employee_code ?? '-' }}</td>
                            <td>
                                <div style="font-weight:600;color:var(--text-primary);line-height:1.3;">{{ $kpi->emp_name ?? '-' }}</div>
                                <div style="font-size:11px;color:var(--text-muted);">ID: {{ $kpi->kpi_id }}</div>
                            </td>
                            <td style="font-size:12px;">{{ $kpi->dept_code ?? '-' }}</td>
                            <td>
                                @if($kpi->status == 'A')
                                    <span class="badge badge-success"><span class="badge-dot"></span> อนุมัติ</span>
                                @elseif($kpi->status == 'W')
                                    <span class="badge badge-warning"><span class="badge-dot"></span> รออนุมัติ</span>
                                @elseif($kpi->status == 'R')
                                    <span class="badge badge-danger"><span class="badge-dot"></span> ส่งกลับ</span>
                                @else
                                    <span class="badge badge-info"><span class="badge-dot"></span> {{ $kpi->status ?? 'N/A' }}</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                @else
                <div class="empty-state">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m6.75 12H9.75m3 0H9.75m0 0V18m0-4.757v4.757m0 0h4.5" />
                    </svg>
                    <p>ยังไม่มีข้อมูล KPI</p>
                </div>
                @endif
            </div>
        </div>

        <!-- Recent Helpdesk -->
        <div class="panel">
            <div class="panel-header">
                <h2>
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H8.25m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H12m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 01-2.555-.337A5.972 5.972 0 015.41 20.97a5.969 5.969 0 01-.474-.065 4.48 4.48 0 00.978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25z" />
                    </svg>
                    Helpdesk ล่าสุด
                </h2>
            </div>
            <div class="panel-body">
                @if($recentHelpdesk->count() > 0)
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>หัวข้อ</th>
                            <th>ผู้แจ้ง</th>
                            <th>สถานะ</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentHelpdesk as $ticket)
                        <tr>
                            <td style="max-width:200px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                                {{ $ticket->hel_title ?? $ticket->hel_detail ?? '-' }}
                            </td>
                            <td>{{ $ticket->hel_nameth ?? '-' }}</td>
                            <td>
                                @if($ticket->hel_status == 'Y')
                                    <span class="badge badge-success"><span class="badge-dot"></span> ตอบแล้ว</span>
                                @elseif($ticket->hel_status == 'W')
                                    <span class="badge badge-warning"><span class="badge-dot"></span> รอตอบ</span>
                                @else
                                    <span class="badge badge-info"><span class="badge-dot"></span> {{ $ticket->hel_status ?? 'N/A' }}</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                @else
                <div class="empty-state">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 8.511c.884.284 1.5 1.128 1.5 2.097v4.286c0 1.136-.847 2.1-1.98 2.193-.34.027-.68.052-1.02.072v3.091l-3-3c-1.354 0-2.694-.055-4.02-.163a2.115 2.115 0 01-.825-.242m9.345-8.334a2.126 2.126 0 00-.476-.095 48.64 48.64 0 00-8.048 0c-1.131.094-1.976 1.057-1.976 2.192v4.286c0 .837.46 1.58 1.155 1.951m9.345-8.334V6.637c0-1.621-1.152-3.026-2.76-3.235A48.455 48.455 0 0011.25 3c-2.115 0-4.198.137-6.24.402-1.608.209-2.76 1.614-2.76 3.235v6.226c0 1.621 1.152 3.026 2.76 3.235.577.075 1.157.14 1.74.194V21l4.155-4.155" />
                    </svg>
                    <p>ยังไม่มีข้อมูล Helpdesk</p>
                </div>
                @endif
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.getElementById('yearFilter').addEventListener('change', function () {
        var url = this.getAttribute('data-url');
        window.location.href = url + '?year=' + this.value;
    });

    // ==================== Chart.js Config ====================
    Chart.defaults.color = '#94a3b8';
    Chart.defaults.borderColor = 'rgba(148, 163, 184, 0.08)';
    Chart.defaults.font.family = "'Inter', 'Noto Sans Thai', sans-serif";

    var chartColors = {
        indigo: '#818cf8',
        emerald: '#34d399',
        amber: '#fbbf24',
        rose: '#fb7185',
        blue: '#60a5fa',
        violet: '#a78bfa',
        teal: '#2dd4bf',
        cyan: '#22d3ee',
        pink: '#f472b6',
        lime: '#a3e635'
    };

    // 1. KPI Trend (Line Chart)
    new Chart(document.getElementById('chartKpiTrend'), {
        type: 'line',
        data: {
            labels: @json($kpiTrend['labels']),
            datasets: [{
                label: 'จำนวน KPI',
                data: @json($kpiTrend['data']),
                borderColor: chartColors.indigo,
                backgroundColor: 'rgba(99, 102, 241, 0.1)',
                borderWidth: 3,
                fill: true,
                tension: 0.4,
                pointBackgroundColor: chartColors.indigo,
                pointBorderColor: '#1e293b',
                pointBorderWidth: 2,
                pointRadius: 5,
                pointHoverRadius: 7
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#1e293b',
                    borderColor: 'rgba(148,163,184,0.2)',
                    borderWidth: 1,
                    titleColor: '#f1f5f9',
                    bodyColor: '#94a3b8',
                    padding: 12,
                    cornerRadius: 8
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { precision: 0 },
                    grid: { color: 'rgba(148,163,184,0.06)' }
                },
                x: {
                    grid: { display: false }
                }
            }
        }
    });

    // 2. KPI Status (Doughnut)
    var kpiStatusData = @json($chartKpiStatus);
    new Chart(document.getElementById('chartKpiStatus'), {
        type: 'doughnut',
        data: {
            labels: kpiStatusData.labels,
            datasets: [{
                data: kpiStatusData.data,
                backgroundColor: [chartColors.emerald, chartColors.amber, chartColors.rose, chartColors.blue, chartColors.violet, chartColors.teal],
                borderColor: '#1e293b',
                borderWidth: 3,
                hoverBorderColor: '#334155',
                hoverOffset: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '65%',
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: { padding: 16, usePointStyle: true, pointStyle: 'circle', font: { size: 12 } }
                },
                tooltip: {
                    backgroundColor: '#1e293b',
                    borderColor: 'rgba(148,163,184,0.2)',
                    borderWidth: 1,
                    padding: 12,
                    cornerRadius: 8
                }
            }
        }
    });

    // 3. KPI by Plant (Bar Chart)
    var kpiPlantData = @json($chartKpiPlant);
    new Chart(document.getElementById('chartKpiPlant'), {
        type: 'bar',
        data: {
            labels: kpiPlantData.labels,
            datasets: [{
                label: 'จำนวน KPI',
                data: kpiPlantData.data,
                backgroundColor: [
                    'rgba(99,102,241,0.7)', 'rgba(16,185,129,0.7)', 'rgba(245,158,11,0.7)',
                    'rgba(59,130,246,0.7)', 'rgba(139,92,246,0.7)', 'rgba(244,63,94,0.7)',
                    'rgba(20,184,166,0.7)', 'rgba(34,211,238,0.7)', 'rgba(244,114,182,0.7)',
                    'rgba(163,230,53,0.7)'
                ],
                borderRadius: 6,
                borderSkipped: false,
                maxBarThickness: 40
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            indexAxis: 'y',
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#1e293b',
                    borderColor: 'rgba(148,163,184,0.2)',
                    borderWidth: 1,
                    padding: 12,
                    cornerRadius: 8
                }
            },
            scales: {
                x: {
                    beginAtZero: true,
                    ticks: { precision: 0 },
                    grid: { color: 'rgba(148,163,184,0.06)' }
                },
                y: {
                    grid: { display: false }
                }
            }
        }
    });

    // 4. Helpdesk Status (Doughnut)
    var helpdeskData = @json($chartHelpdesk);
    new Chart(document.getElementById('chartHelpdesk'), {
        type: 'doughnut',
        data: {
            labels: helpdeskData.labels,
            datasets: [{
                data: helpdeskData.data,
                backgroundColor: [chartColors.amber, chartColors.emerald, chartColors.rose, chartColors.blue, chartColors.violet],
                borderColor: '#1e293b',
                borderWidth: 3,
                hoverBorderColor: '#334155',
                hoverOffset: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '65%',
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: { padding: 16, usePointStyle: true, pointStyle: 'circle', font: { size: 12 } }
                },
                tooltip: {
                    backgroundColor: '#1e293b',
                    borderColor: 'rgba(148,163,184,0.2)',
                    borderWidth: 1,
                    padding: 12,
                    cornerRadius: 8
                }
            }
        }
    });
</script>
@endpush
