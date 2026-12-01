@extends('backend.layouts.master')

@section('title')
    Salary Processing Details
@endsection

@push('styles')
    <style>
        .salary-header-card {
            border: 0;
            overflow: hidden;
            border-radius: 8px;
        }

        .salary-header {
            padding: 25px;
            background: linear-gradient(135deg, #1b00ff 0%, #3b28cc 100%);
            color: #ffffff;
        }

        .salary-header h4,
        .salary-header p {
            color: #ffffff;
        }

        .salary-header .badge {
            font-size: 12px;
            padding: 7px 12px;
        }

        .summary-card {
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 18px;
            height: 100%;
            background: #ffffff;
        }

        .summary-card .summary-icon {
            width: 42px;
            height: 42px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #f0f3ff;
            color: #1b00ff;
            font-size: 18px;
        }

        .summary-card .summary-label {
            color: #6b7280;
            font-size: 12px;
            margin-bottom: 5px;
        }

        .summary-card .summary-value {
            color: #111827;
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 0;
        }

        .section-card {
            border: 0;
            border-radius: 8px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.04);
        }

        .section-title {
            padding: 18px 20px;
            border-bottom: 1px solid #eeeeee;
        }

        .section-title h4 {
            margin-bottom: 0;
            font-size: 16px;
            font-weight: 600;
            color: #1b00ff;
        }

        .section-body {
            padding: 20px;
        }

        .detail-item {
            margin-bottom: 18px;
        }

        .detail-item:last-child {
            margin-bottom: 0;
        }

        .detail-label {
            color: #7b8191;
            font-size: 12px;
            margin-bottom: 4px;
            text-transform: uppercase;
            letter-spacing: .3px;
        }

        .detail-value {
            color: #1f2937;
            font-size: 14px;
            font-weight: 600;
            word-break: break-word;
        }

        .driver-avatar {
            width: 62px;
            height: 62px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #eef1f6;
        }

        .driver-placeholder {
            width: 62px;
            height: 62px;
            border-radius: 50%;
            background: #f0f3ff;
            color: #1b00ff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            border: 3px solid #eef1f6;
        }

        .driver-name {
            font-size: 17px;
            font-weight: 700;
            color: #1f2937;
        }

        .driver-code {
            font-size: 12px;
            color: #7b8191;
        }

        .amount-table td {
            padding: 11px 8px;
            vertical-align: middle;
        }

        .amount-table .amount-label {
            color: #6b7280;
        }

        .amount-table .amount-value {
            text-align: right;
            font-weight: 600;
            color: #1f2937;
            white-space: nowrap;
        }

        .amount-table .total-row {
            border-top: 1px solid #dee2e6;
            font-weight: 700;
        }

        .amount-table .gross-row {
            background: #f7f9ff;
        }

        .amount-table .net-row {
            background: #f0fff5;
        }

        .net-salary-box {
            padding: 20px;
            border-radius: 8px;
            background: #f0fff5;
            border: 1px solid #c9f0d8;
        }

        .net-salary-label {
            color: #4b6352;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: .4px;
        }

        .net-salary-value {
            color: #16833b;
            font-size: 28px;
            font-weight: 800;
        }

        .status-badge {
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: capitalize;
        }

        .status-draft {
            background: #fff4d6;
            color: #9a6700;
        }

        .status-processed {
            background: #e8f1ff;
            color: #1d5dbf;
        }

        .status-approved {
            background: #e9e7ff;
            color: #5848c7;
        }

        .status-paid {
            background: #e6f8ed;
            color: #16833b;
        }

        .status-cancelled {
            background: #ffe8e8;
            color: #c62828;
        }

        .timeline-item {
            position: relative;
            padding-left: 32px;
            padding-bottom: 20px;
        }

        .timeline-item:last-child {
            padding-bottom: 0;
        }

        .timeline-item::before {
            content: '';
            position: absolute;
            left: 7px;
            top: 18px;
            bottom: -2px;
            width: 1px;
            background: #dee2e6;
        }

        .timeline-item:last-child::before {
            display: none;
        }

        .timeline-dot {
            position: absolute;
            left: 0;
            top: 3px;
            width: 15px;
            height: 15px;
            border-radius: 50%;
            background: #1b00ff;
            border: 3px solid #e7e9ff;
        }

        .timeline-title {
            font-weight: 600;
            color: #1f2937;
            font-size: 13px;
        }

        .timeline-meta {
            color: #7b8191;
            font-size: 12px;
        }

        .remarks-box {
            background: #f8f9fa;
            border-left: 4px solid #1b00ff;
            padding: 15px;
            border-radius: 4px;
            color: #4b5563;
            line-height: 1.7;
        }

        .action-buttons .btn {
            margin-left: 5px;
        }

        @media (max-width: 767px) {
            .salary-header {
                padding: 18px;
            }

            .action-buttons {
                margin-top: 15px;
            }

            .action-buttons .btn {
                margin-left: 0;
                margin-right: 5px;
                margin-bottom: 5px;
            }

            .net-salary-value {
                font-size: 24px;
            }
        }
    </style>
@endpush

@section('content')


@php
    $driver = $salaryProcessing->driver;

    $driverName = trim(
        ($driver->first_name ?? '') . ' ' .
        ($driver->last_name ?? '')
    );

    if ($driverName === '') {
        $driverName = $driver->name ?? 'Driver';
    }

    $money = fn ($value) => '₹' . number_format((float) ($value ?? 0), 2);

    $status = $salaryProcessing->status ?? 'draft';

    $statusClasses = [
        'draft' => 'badge-secondary',
        'processed' => 'badge-info',
        'approved' => 'badge-primary',
        'paid' => 'badge-success',
        'cancelled' => 'badge-danger',
    ];

    $statusClass = $statusClasses[$status] ?? 'badge-secondary';

    $workingSheetTotal = (float) (
        $salaryProcessing->calculated_working_sheet_total_amount
        ?? 0
    );

    $grossSalary = (float) ($salaryProcessing->gross_salary ?? 0);
    $totalDeductions = (float) ($salaryProcessing->total_deductions ?? 0);
    $netSalary = (float) ($salaryProcessing->net_salary ?? 0);
@endphp

<style>
    .payroll-page {
        color: #243247;
    }

    .payroll-hero {
        background: #fff;
        border: 1px solid #e5eaf0;
        border-radius: 12px;
        padding: 24px;
        margin-bottom: 24px;
    }

    .payroll-card {
        background: #fff;
        border: 1px solid #e5eaf0;
        border-radius: 12px;
        padding: 22px;
        margin-bottom: 22px;
    }

    .payroll-stat {
        background: #fff;
        border: 1px solid #e5eaf0;
        border-radius: 12px;
        padding: 20px;
        height: 100%;
    }

    .payroll-stat-label {
        color: #718096;
        font-size: 13px;
        margin-bottom: 8px;
    }

    .payroll-stat-value {
        font-size: 24px;
        font-weight: 700;
        margin: 0;
        color: #243247;
    }

    .payroll-section-title {
        font-size: 17px;
        font-weight: 700;
        margin-bottom: 18px;
        color: #243247;
    }

    .payroll-table td {
        padding: 11px 8px;
        vertical-align: middle;
        border-top: 1px solid #edf0f4;
    }

    .payroll-table .amount {
        text-align: right;
        font-weight: 600;
        white-space: nowrap;
    }

    .payroll-table .total-row td {
        background: #f5f8fc;
        font-weight: 700;
        border-top: 1px solid #dfe6ef;
    }

    .payroll-net {
        background: #f0f8f3;
        border: 1px solid #cfe8d7;
        border-radius: 12px;
        padding: 24px;
    }

    .payroll-net-value {
        font-size: 32px;
        font-weight: 800;
        color: #198754;
    }

    .payroll-muted {
        color: #718096;
        font-size: 13px;
    }

    .payroll-avatar {
        width: 64px;
        height: 64px;
        border-radius: 50%;
        object-fit: cover;
        background: #edf2f7;
    }

    .payroll-info-label {
        color: #718096;
        font-size: 12px;
        margin-bottom: 5px;
    }

    .payroll-info-value {
        font-weight: 600;
        overflow-wrap: anywhere;
    }

    @media print {
        .no-print,
        .page-header,
        .main-footer {
            display: none !important;
        }

        .payroll-card,
        .payroll-hero,
        .payroll-stat {
            break-inside: avoid;
            box-shadow: none !important;
        }

        body {
            background: #fff !important;
        }
    }
</style>

<div class="pd-ltr-20 xs-pd-20-10 payroll-page">

    <div class="min-height-200px">

        {{-- PAGE HEADER --}}
        <div class="page-header no-print">
            <div class="row align-items-center">
                <div class="col-md-7">
                    <h4 class="text-blue">Salary Statement</h4>
                    <p class="mb-0 text-muted">
                        Complete monthly salary and payroll breakdown.
                    </p>
                </div>

                <div class="col-md-5 text-md-right mt-3 mt-md-0">
                    <a href="{{ route('salary-processing.index') }}"
                       class="btn btn-secondary">
                        <i class="fa fa-arrow-left"></i> Back
                    </a>

                    <a href="{{ route('salary-processing.edit', $salaryProcessing->id) }}"
                       class="btn btn-warning">
                        <i class="fa fa-pencil"></i> Edit
                    </a>

                    <button type="button"
                            onclick="window.print()"
                            class="btn btn-primary">
                        <i class="fa fa-print"></i> Print
                    </button>
                </div>
            </div>
        </div>

        {{-- DRIVER AND PROCESSING HEADER --}}
        <div class="payroll-hero">

            <div class="row align-items-center">

                <div class="col-md-8">
                    <div class="d-flex align-items-center">

                        @if(!empty($driver?->profile_image))
                            <img
                                src="{{ asset('storage/' . $driver->profile_image) }}"
                                class="payroll-avatar mr-3"
                                alt="Driver">
                        @else
                            <div class="payroll-avatar mr-3 d-flex align-items-center justify-content-center">
                                <i class="fa fa-user fa-2x text-muted"></i>
                            </div>
                        @endif

                        <div>
                            <h4 class="mb-1">{{ $driverName }}</h4>

                            <div class="payroll-muted">
                                Driver Code:
                                <strong>{{ $driver->driver_code ?? '-' }}</strong>
                            </div>

                            <div class="payroll-muted">
                                Mobile:
                                {{ $driver->mobile ?? '-' }}
                            </div>
                        </div>

                    </div>
                </div>

                <div class="col-md-4 text-md-right mt-3 mt-md-0">

                    <span class="badge {{ $statusClass }} p-2">
                        {{ ucfirst($status) }}
                    </span>

                    <div class="mt-2">
                        <small class="payroll-muted">Processing Number</small>
                        <div>
                            <strong>{{ $salaryProcessing->processing_no }}</strong>
                        </div>
                    </div>

                    <div class="mt-1">
                        <small class="payroll-muted">
                            {{ $salaryProcessing->salary_period }}
                            | #{{ $salaryProcessing->id }}
                        </small>
                    </div>

                </div>

            </div>

        </div>

        {{-- FINANCIAL SUMMARY --}}
        <div class="row mb-3">

            <div class="col-lg-4 col-md-6 mb-3">
                <div class="payroll-stat">
                    <div class="payroll-stat-label">Gross Earnings</div>
                    <p class="payroll-stat-value">
                        {{ $money($grossSalary) }}
                    </p>
                    <small class="payroll-muted">
                        Basic Salary + Working Sheet Earnings + Other Earnings
                    </small>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 mb-3">
                <div class="payroll-stat">
                    <div class="payroll-stat-label">Total Deductions</div>
                    <p class="payroll-stat-value text-danger">
                        {{ $money($totalDeductions) }}
                    </p>
                    <small class="payroll-muted">
                        Advance, Loan, Penalty and Other Deductions
                    </small>
                </div>
            </div>

            <div class="col-lg-4 col-md-12 mb-3">
                <div class="payroll-stat">
                    <div class="payroll-stat-label">Net Payable Salary</div>
                    <p class="payroll-stat-value text-success">
                        {{ $money($netSalary) }}
                    </p>
                    <small class="payroll-muted">
                        Final amount payable to driver
                    </small>
                </div>
            </div>

        </div>

        {{-- EMPLOYMENT AND PERIOD INFORMATION --}}
        <div class="payroll-card">

            <h5 class="payroll-section-title">
                <i class="fa fa-user mr-2"></i>
                Payroll Information
            </h5>

            <div class="row">

                <div class="col-md-3 col-6 mb-3">
                    <div class="payroll-info-label">Driver Name</div>
                    <div class="payroll-info-value">{{ $driverName }}</div>
                </div>

                <div class="col-md-3 col-6 mb-3">
                    <div class="payroll-info-label">Driver Code</div>
                    <div class="payroll-info-value">
                        {{ $driver->driver_code ?? '-' }}
                    </div>
                </div>

                <div class="col-md-3 col-6 mb-3">
                    <div class="payroll-info-label">Salary Period</div>
                    <div class="payroll-info-value">
                        {{ $salaryProcessing->salary_period }}
                    </div>
                </div>

                <div class="col-md-3 col-6 mb-3">
                    <div class="payroll-info-label">Role</div>
                    <div class="payroll-info-value">
                        {{ ucfirst($salaryProcessing->role ?? 'driver') }}
                    </div>
                </div>

                <div class="col-md-3 col-6">
                    <div class="payroll-info-label">Salary Month</div>
                    <div class="payroll-info-value">
                        {{ $salaryProcessing->salary_month }}
                    </div>
                </div>

                <div class="col-md-3 col-6">
                    <div class="payroll-info-label">Salary Year</div>
                    <div class="payroll-info-value">
                        {{ $salaryProcessing->salary_year }}
                    </div>
                </div>

                <div class="col-md-3 col-6">
                    <div class="payroll-info-label">Created At</div>
                    <div class="payroll-info-value">
                        {{ $salaryProcessing->created_at?->format('d M Y, h:i A') ?? '-' }}
                    </div>
                </div>

                <div class="col-md-3 col-6">
                    <div class="payroll-info-label">Payment Date</div>
                    <div class="payroll-info-value">
                        {{ $salaryProcessing->payment_date?->format('d M Y') ?? '-' }}
                    </div>
                </div>

            </div>

        </div>

        {{-- ATTENDANCE SUMMARY --}}
        <div class="payroll-card">

            <h5 class="payroll-section-title">
                <i class="fa fa-calendar-check-o mr-2"></i>
                Attendance and Working Summary
            </h5>

            <div class="row">

                <div class="col-lg-2 col-md-4 col-6 mb-3">
                    <div class="payroll-info-label">Working Days</div>
                    <h4>{{ number_format((float) $salaryProcessing->total_working_days, 2) }}</h4>
                </div>

                <div class="col-lg-2 col-md-4 col-6 mb-3">
                    <div class="payroll-info-label">Present Days</div>
                    <h4 class="text-success">
                        {{ number_format((float) $salaryProcessing->present_days, 2) }}
                    </h4>
                </div>

                <div class="col-lg-2 col-md-4 col-6 mb-3">
                    <div class="payroll-info-label">Absent Days</div>
                    <h4 class="text-danger">
                        {{ number_format((float) $salaryProcessing->absent_days, 2) }}
                    </h4>
                </div>

                <div class="col-lg-2 col-md-4 col-6 mb-3">
                    <div class="payroll-info-label">Paid Days</div>
                    <h4 class="text-primary">
                        {{ number_format((float) $salaryProcessing->paid_days, 2) }}
                    </h4>
                </div>

                <div class="col-lg-2 col-md-4 col-6 mb-3">
                    <div class="payroll-info-label">Duty Days</div>
                    <h4>
                        {{ number_format((float) $salaryProcessing->total_duty_days, 2) }}
                    </h4>
                </div>

                <div class="col-lg-2 col-md-4 col-6 mb-3">
                    <div class="payroll-info-label">Total KM</div>
                    <h4>
                        {{ number_format((float) $salaryProcessing->total_km, 2) }}
                    </h4>
                </div>

                <div class="col-md-6">
                    <div class="payroll-info-label">Overtime Hours</div>
                    <div class="payroll-info-value">
                        {{ number_format((float) $salaryProcessing->overtime_hours, 2) }} Hours
                    </div>
                </div>

            </div>

        </div>

        {{-- EARNINGS BREAKDOWN --}}
        <div class="payroll-card">

            <h5 class="payroll-section-title">
                <i class="fa fa-plus-circle text-success mr-2"></i>
                Earnings Breakdown
            </h5>

            <p class="payroll-muted">
                Detailed breakdown of monthly salary and eligible Working Sheet earnings.
            </p>

            <div class="table-responsive">

                <table class="table payroll-table">

                    <tbody>

                        <tr>
                            <td>
                                <strong>Basic Salary</strong>
                                <div class="payroll-muted">
                                    Monthly salary calculated according to paid days
                                </div>
                            </td>
                            <td class="amount">
                                {{ $money($salaryProcessing->basic_salary) }}
                            </td>
                        </tr>

                        <tr>
                            <td>
                                Working Sheet - Base Amount
                            </td>
                            <td class="amount">
                                {{ $money($salaryProcessing->working_sheet_base_amount) }}
                            </td>
                        </tr>

                        <tr>
                            <td>Working Sheet - Extra KM</td>
                            <td class="amount">
                                {{ $money($salaryProcessing->extra_km_amount) }}
                            </td>
                        </tr>

                        <tr>
                            <td>Working Sheet - Allowance</td>
                            <td class="amount">
                                {{ $money($salaryProcessing->allowance_amount) }}
                            </td>
                        </tr>

                        <tr>
                            <td>Working Sheet - Overtime Amount</td>
                            <td class="amount">
                                {{ $money($salaryProcessing->overtime_amount) }}
                            </td>
                        </tr>

                        <tr>
                            <td>Working Sheet - Expense Reimbursement</td>
                            <td class="amount">
                                {{ $money($salaryProcessing->expense_reimbursement_amount) }}
                            </td>
                        </tr>

                        <tr>
                            <td>Working Sheet - Other Amount</td>
                            <td class="amount">
                                {{ $money($salaryProcessing->working_sheet_other_amount) }}
                            </td>
                        </tr>

                        <tr class="total-row">
                            <td>Working Sheet Total</td>
                            <td class="amount">
                                {{ $money($workingSheetTotal) }}
                            </td>
                        </tr>

                        <tr>
                            <td>Bonus</td>
                            <td class="amount">
                                {{ $money($salaryProcessing->bonus_amount) }}
                            </td>
                        </tr>

                        <tr>
                            <td>Other Earnings</td>
                            <td class="amount">
                                {{ $money($salaryProcessing->other_earnings) }}
                            </td>
                        </tr>

                        <tr class="total-row">
                            <td>Gross Salary</td>
                            <td class="amount text-primary">
                                {{ $money($grossSalary) }}
                            </td>
                        </tr>

                    </tbody>

                </table>

            </div>

        </div>

        {{-- DEDUCTIONS BREAKDOWN --}}
        <div class="payroll-card">

            <h5 class="payroll-section-title">
                <i class="fa fa-minus-circle text-danger mr-2"></i>
                Deductions Breakdown
            </h5>

            <div class="table-responsive">

                <table class="table payroll-table">

                    <tbody>

                        <tr>
                            <td>Advance Deduction</td>
                            <td class="amount">
                                {{ $money($salaryProcessing->advance_deduction) }}
                            </td>
                        </tr>

                        <tr>
                            <td>Loan Deduction</td>
                            <td class="amount">
                                {{ $money($salaryProcessing->loan_deduction) }}
                            </td>
                        </tr>

                        <tr>
                            <td>Penalty Deduction</td>
                            <td class="amount">
                                {{ $money($salaryProcessing->penalty_deduction) }}
                            </td>
                        </tr>

                        <tr>
                            <td>Other Deductions</td>
                            <td class="amount">
                                {{ $money($salaryProcessing->other_deductions) }}
                            </td>
                        </tr>

                        <tr class="total-row">
                            <td>Total Deductions</td>
                            <td class="amount text-danger">
                                {{ $money($totalDeductions) }}
                            </td>
                        </tr>

                    </tbody>

                </table>

            </div>

        </div>

        {{-- FINAL PAYABLE --}}
        <div class="payroll-card">

            <div class="row align-items-center">

                <div class="col-md-7">
                    <h5 class="payroll-section-title mb-2">
                        Final Salary Payable
                    </h5>

                    <p class="payroll-muted mb-0">
                        Net payable amount after subtracting all applicable deductions
                        from gross earnings.
                    </p>
                </div>

                <div class="col-md-5 mt-3 mt-md-0">
                    <div class="payroll-net text-md-right">
                        <div class="payroll-muted">NET PAYABLE</div>
                        <div class="payroll-net-value">
                            {{ $money($netSalary) }}
                        </div>
                        <small class="text-success">
                            Gross Salary - Total Deductions
                        </small>
                    </div>
                </div>

            </div>

        </div>

        {{-- REMARKS --}}
        @if(filled($salaryProcessing->remarks))

            <div class="payroll-card">
                <h5 class="payroll-section-title">
                    <i class="fa fa-commenting-o mr-2"></i>
                    Remarks
                </h5>

                <div>
                    {!! nl2br(e($salaryProcessing->remarks)) !!}
                </div>
            </div>

        @endif

        {{-- AUDIT INFORMATION --}}
        <div class="payroll-card">

            <h5 class="payroll-section-title">
                <i class="fa fa-history mr-2"></i>
                Processing and Approval History
            </h5>

            <div class="row">

                <div class="col-md-3 col-6 mb-3">
                    <div class="payroll-info-label">Created By</div>
                    <div class="payroll-info-value">
                        {{ $salaryProcessing->createdBy?->name ?? 'System' }}
                    </div>
                </div>

                <div class="col-md-3 col-6 mb-3">
                    <div class="payroll-info-label">Processed By</div>
                    <div class="payroll-info-value">
                        {{ $salaryProcessing->processedBy?->name ?? '-' }}
                    </div>
                </div>

                <div class="col-md-3 col-6 mb-3">
                    <div class="payroll-info-label">Approved By</div>
                    <div class="payroll-info-value">
                        {{ $salaryProcessing->approvedBy?->name ?? '-' }}
                    </div>
                </div>

                <div class="col-md-3 col-6 mb-3">
                    <div class="payroll-info-label">Paid By</div>
                    <div class="payroll-info-value">
                        {{ $salaryProcessing->paidBy?->name ?? '-' }}
                    </div>
                </div>

                <div class="col-md-3 col-6">
                    <div class="payroll-info-label">Last Updated By</div>
                    <div class="payroll-info-value">
                        {{ $salaryProcessing->updatedBy?->name ?? '-' }}
                    </div>
                </div>

                <div class="col-md-3 col-6">
                    <div class="payroll-info-label">Last Updated</div>
                    <div class="payroll-info-value">
                        {{ $salaryProcessing->updated_at?->format('d M Y, h:i A') ?? '-' }}
                    </div>
                </div>

            </div>

        </div>

        {{-- FOOTER ACTIONS --}}
        <div class="payroll-card no-print">

            <div class="d-flex justify-content-between align-items-center flex-wrap">

                <div>
                    <strong>
                        {{ $salaryProcessing->processing_no }}
                    </strong>

                    <div class="payroll-muted">
                        {{ $salaryProcessing->salary_period }}
                    </div>
                </div>

                <div class="mt-3 mt-md-0">

                    <a href="{{ route('salary-processing.index') }}"
                       class="btn btn-secondary">
                        <i class="fa fa-list"></i>
                        Salary Processing List
                    </a>

                    <a href="{{ route('salary-processing.edit', $salaryProcessing->id) }}"
                       class="btn btn-warning">
                        <i class="fa fa-pencil"></i>
                        Edit Processing
                    </a>

                    <button type="button"
                            onclick="window.print()"
                            class="btn btn-primary">
                        <i class="fa fa-print"></i>
                        Print Statement
                    </button>

                </div>

            </div>

        </div>

        <x-backend.footer />

    </div>
</div>

@endsection
