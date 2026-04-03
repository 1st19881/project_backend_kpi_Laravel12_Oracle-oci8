@extends('layouts.admin')

@section('title', 'จัดการ KPI')

@push('head')
<style>{!! file_get_contents(public_path('css/kpi.css')) !!}</style>
@endpush

@section('content')
<!-- Page Header -->
<div class="page-header">
    <h1>
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
        </svg>
        จัดการ KPI
        <span class="record-count">{{ number_format($totalRecords) }} รายการ</span>
    </h1>
</div>

<!-- Status Summary -->
@php
$statusMap = [
'approve 1' => ['label' => 'Approve 1', 'class' => 'approved'],
'approve 2' => ['label' => 'Approve 2', 'class' => 'approved'],
'approve 3' => ['label' => 'Approve 3', 'class' => 'approved'],
'approve 4' => ['label' => 'Approve 4', 'class' => 'approved'],
'wait approve 1' => ['label' => 'Wait Approve 1', 'class' => 'pending'],
'wait approve 2' => ['label' => 'Wait Approve 2', 'class' => 'pending'],
'wait approve 3' => ['label' => 'Wait Approve 3', 'class' => 'pending'],
'wait approve 4' => ['label' => 'Wait Approve 4', 'class' => 'pending'],
'reject' => ['label' => 'Reject', 'class' => 'rejected'],
];
@endphp
<div class="status-summary">
    @foreach($statusSummary as $code => $row)
    @php
    $info = $statusMap[strtolower($code)] ?? ['label' => $code ?: 'N/A', 'class' => 'other'];
    @endphp
    <div class="status-chip">
        <span class="chip-dot {{ $info['class'] }}"></span>
        {{ $info['label'] }}
        <span class="chip-count">{{ number_format($row->cnt) }}</span>
    </div>
    @endforeach
</div>

<!-- Filter Bar -->
<form action="{{ route('admin.kpi.index') }}" method="GET" class="kpi-filter-bar" id="kpiFilterForm">
    <div class="filter-group">
        <label>ปี (ค.ศ.)</label>
        <select name="year" id="yearFilter">
            @foreach($years as $year)
            <option value="{{ $year }}" @selected($selectedYear==$year)>{{ $year }}</option>
            @endforeach
        </select>
    </div>

    <div class="filter-divider"></div>

    <div class="filter-group">
        <label>สถานะ</label>
        <select name="status">
            <option value="">ทั้งหมด</option>
            <optgroup label="Approved">
                <option value="APPROVE 1" @selected($status==='APPROVE 1' )>Approve 1</option>
                <option value="APPROVE 2" @selected($status==='APPROVE 2' )>Approve 2</option>
                <option value="APPROVE 3" @selected($status==='APPROVE 3' )>Approve 3</option>
                <option value="APPROVE 4" @selected($status==='APPROVE 4' )>Approve 4</option>
            </optgroup>
            <optgroup label="Wait Approve">
                <option value="WAIT APPROVE 1" @selected($status==='WAIT APPROVE 1' )>Wait Approve 1</option>
                <option value="WAIT APPROVE 2" @selected($status==='WAIT APPROVE 2' )>Wait Approve 2</option>
                <option value="WAIT APPROVE 3" @selected($status==='WAIT APPROVE 3' )>Wait Approve 3</option>
                <option value="WAIT APPROVE 4" @selected($status==='WAIT APPROVE 4' )>Wait Approve 4</option>
            </optgroup>
            <option value="REJECT" @selected($status==='REJECT' )>Reject</option>
        </select>
    </div>

    <div class="filter-divider"></div>

    <div class="filter-group">
        <label>Plant</label>
        <select name="plant">
            <option value="">ทั้งหมด</option>
            @foreach($plants as $p)
            <option value="{{ $p->plantno }}" @selected($plant==$p->plantno)>{{ $p->plantno }} - {{ $p->plantname }}</option>
            @endforeach
        </select>
    </div>

    <div class="filter-divider"></div>

    <div class="filter-group" style="flex:1; min-width:200px;">
        <label>ค้นหา</label>
        <input type="text" name="search" value="{{ $search }}" placeholder="รหัส KPI, รหัสพนักงาน, ชื่อ..." style="width:100%;">
    </div>

    <button type="submit" class="btn-filter">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
        </svg>
        ค้นหา
    </button>

    <a href="{{ route('admin.kpi.index', ['year' => $selectedYear]) }}" class="btn-reset">ล้าง</a>
</form>

<!-- KPI Table -->
<div class="kpi-table-wrapper">
    @if($kpiList->count() > 0)
    <table class="kpi-table">
        <thead>
            <tr>
                <th>#</th>
                <th>KPI ID</th>
                <th>พนักงาน</th>
                <th>แผนก</th>
                <th>Plant</th>
                <th>สถานะ</th>
                <th>วันที่สร้าง</th>
                <th style="text-align:center;">จัดการ</th>
            </tr>
        </thead>
        <tbody>
            @foreach($kpiList as $index => $kpi)
            <tr>
                <td style="color:var(--text-muted);font-size:12px;">
                    {{ $kpiList->firstItem() + $index }}
                </td>
                <td class="kpi-id-cell">{{ $kpi->kpi_id }}</td>
                <td>
                    <div class="emp-cell">
                        <span class="emp-name">{{ $kpi->emp_name ?? '-' }}</span>
                        <span class="emp-code">{{ $kpi->employee_code ?? '-' }}</span>
                    </div>
                </td>
                <td>{{ $kpi->dept_code ?? '-' }}</td>
                <td>{{ $kpi->plant ?? '-' }}</td>
                <td>
                    @php
                    $si = $statusMap[strtolower($kpi->status ?? '')] ?? ['label' => $kpi->status ?: 'N/A', 'class' => 'other'];
                    @endphp
                    <span class="status-badge status-{{ $si['class'] }}">
                        <span class="status-dot"></span>
                        {{ $si['label'] }}
                    </span>
                </td>
                <td style="font-size:12px;white-space:nowrap;">
                    {{ $kpi->create_date_fmt ?? '-' }}
                </td>
                <td style="text-align:center;">
                    <a href="{{ route('admin.kpi.show', $kpi->kpi_id) }}" class="btn-view">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        ดู
                    </a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Pagination -->
    @if($kpiList->hasPages())
    <div class="pagination-wrapper">
        <div class="pagination-info">
            แสดง {{ $kpiList->firstItem() }}-{{ $kpiList->lastItem() }} จาก {{ number_format($kpiList->total()) }} รายการ
        </div>
        <div class="pagination-links">
            @if($kpiList->onFirstPage())
            <span class="disabled">&laquo;</span>
            @else
            <a href="{{ $kpiList->previousPageUrl() }}">&laquo;</a>
            @endif

            @foreach($kpiList->getUrlRange(max(1, $kpiList->currentPage() - 2), min($kpiList->lastPage(), $kpiList->currentPage() + 2)) as $page => $url)
            @if($page == $kpiList->currentPage())
            <span class="active">{{ $page }}</span>
            @else
            <a href="{{ $url }}">{{ $page }}</a>
            @endif
            @endforeach

            @if($kpiList->hasMorePages())
            <a href="{{ $kpiList->nextPageUrl() }}">&raquo;</a>
            @else
            <span class="disabled">&raquo;</span>
            @endif
        </div>
    </div>
    @endif

    @else
    <div class="kpi-empty">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m6.75 12H9.75m3 0H9.75m0 0V18m0-4.757v4.757m0 0h4.5" />
        </svg>
        <h3>ไม่พบข้อมูล KPI</h3>
        <p>ลองเปลี่ยนเงื่อนไขการค้นหาหรือเลือกปีอื่น</p>
    </div>
    @endif
</div>
@endsection