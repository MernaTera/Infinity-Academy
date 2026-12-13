@extends('student-care.layouts.app')

@section('title', $instance->courseTemplate->name ?? 'Instance')

@section('content')

@once
<link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=DM+Sans:wght@300;400;500&family=Cormorant+Garamond:ital@1&display=swap" rel="stylesheet">
<meta name="csrf-token" content="{{ csrf_token() }}">
@endonce

<style>
    :root {
        --blue:#1B4FA8; --blue-2:#2D6FDB; --orange:#F5911E; --orange-dk:#C47010;
        --green:#059669; --green-dk:#15803D; --purple:#7C3AED; --red:#DC2626;
        --text:#16233F; --muted:#5A6A85; --faint:#93A3BC;
        --card:rgba(255,255,255,0.5); --border:rgba(255,255,255,0.6);
        --glass-sh:0 8px 30px rgba(23,45,90,0.07);
        --bg:#F8F6F2;
    }
    * { box-sizing:border-box; }
    body, .ci-show * { font-family: 'DM Sans', sans-serif; }

    .ci-show { background:var(--bg); min-height:100vh; padding:36px 32px; color:var(--text); }

    .page-header { display:flex; align-items:flex-end; justify-content:space-between; margin-bottom:24px; padding-bottom:18px; border-bottom:1px solid rgba(27,79,168,0.1); flex-wrap:wrap; gap:16px; }
    .page-eyebrow  { font-size:12px; letter-spacing:3px; text-transform:uppercase; color:var(--blue); font-weight:600; margin-bottom:7px; }
    .page-title    { font-family:'Bebas Neue',sans-serif; font-size:40px; letter-spacing:2px; color:var(--text); line-height:0.95; }
    .page-subtitle { font-size:12px; color:var(--muted); margin-top:7px; }

    .btn-back { display:inline-flex; align-items:center; gap:8px; padding:10px 18px; background:rgba(255,255,255,0.5); -webkit-backdrop-filter:blur(10px); backdrop-filter:blur(10px); border:1px solid var(--border); border-radius:11px; color:var(--muted); font-size:10px; letter-spacing:2px; text-transform:uppercase; text-decoration:none; transition:all 0.25s; font-family:'DM Sans',sans-serif; }
    .btn-back:hover { border-color:var(--blue); color:var(--blue); text-decoration:none; }

    .overview-card { background:var(--card); -webkit-backdrop-filter:blur(22px) saturate(165%); backdrop-filter:blur(22px) saturate(165%); border:1px solid var(--border); border-radius:20px; padding:24px 26px; margin-bottom:20px; box-shadow:var(--glass-sh); position:relative; overflow:hidden; }
    /* .overview-card::before { content:''; position:absolute; top:0; left:0; right:0; height:2px; background:linear-gradient(90deg, transparent, var(--orange), var(--blue), transparent); } */
    .overview-grid { display:grid; grid-template-columns:repeat(auto-fit, minmax(130px, 1fr)); gap:18px; }
    .ov-label { font-size:8.5px; letter-spacing:2px; text-transform:uppercase; color:var(--faint); margin-bottom:5px; }
    .ov-value { font-size:13px; color:var(--text); font-weight:500; }
    .ov-divider { height:1px; background:rgba(27,79,168,0.06); margin:18px 0; }

    .tag { display:inline-block; font-size:9px; letter-spacing:1px; padding:2px 8px; border-radius:6px; white-space:nowrap; text-transform:uppercase; font-weight:600; }
    .tag-group   { background:rgba(27,79,168,0.05);  border:1px solid rgba(27,79,168,0.12);  color:var(--blue-2); }
    .tag-private { background:rgba(245,145,30,0.05); border:1px solid rgba(245,145,30,0.15); color:var(--orange-dk); }
    .tag-online  { background:rgba(5,150,105,0.05);  border:1px solid rgba(5,150,105,0.15);  color:var(--green-dk); }
    .tag-offline { background:rgba(122,138,154,0.06);border:1px solid rgba(122,138,154,0.15);color:var(--muted); }

    .status-badge { display:inline-flex; align-items:center; gap:5px; font-size:9px; letter-spacing:1.2px; text-transform:uppercase; padding:4px 10px; border-radius:20px; white-space:nowrap; font-weight:600; }
    /* .status-badge::before { content:''; width:4px; height:4px; border-radius:50%; background:currentColor; flex-shrink:0; } */
    .s-active      { color:var(--green-dk); background:rgba(21,128,61,0.1);   border:1px solid rgba(21,128,61,0.2); }
    .s-upcoming    { color:var(--blue-2); background:rgba(45,111,219,0.1);  border:1px solid rgba(45,111,219,0.2); }
    .s-completed   { color:var(--muted); background:rgba(122,138,154,0.1); border:1px solid rgba(122,138,154,0.2); }
    .s-cancelled   { color:var(--red); background:rgba(220,38,38,0.08);   border:1px solid rgba(220,38,38,0.2); }
    .s-waiting     { color:var(--orange-dk); background:rgba(245,145,30,0.1);  border:1px solid rgba(245,145,30,0.25); }
    .s-restricted  { color:var(--red); background:rgba(220,38,38,0.08);   border:1px solid rgba(220,38,38,0.2); }
    .s-scheduled   { color:var(--blue-2); background:rgba(45,111,219,0.1);  border:1px solid rgba(45,111,219,0.2); }
    .s-default     { color:var(--muted); background:rgba(122,138,154,0.1); border:1px solid rgba(122,138,154,0.2); }

    .cap-wrap  { display:flex; align-items:center; gap:8px; }
    .cap-track { width:70px; height:6px; background:rgba(27,79,168,0.08); border-radius:6px; overflow:hidden; }
    .cap-fill  { height:100%; border-radius:6px; }

    .tab-nav { display:flex; gap:2px; margin-bottom:20px; border-bottom:1px solid rgba(27,79,168,0.1); }
    .tab-btn { padding:10px 20px; font-size:10px; letter-spacing:2px; text-transform:uppercase; background:transparent; border:none; cursor:pointer; color:var(--muted); font-family:'DM Sans',sans-serif; font-weight:600; position:relative; transition:color 0.2s; border-radius:8px 8px 0 0; }
    .tab-btn::after { content:''; position:absolute; bottom:-1px; left:0; right:0; height:2px; background:var(--blue); transform:scaleX(0); transition:transform 0.3s cubic-bezier(0.16,1,0.3,1); }
    .tab-btn:hover { color:var(--blue); }
    .tab-btn.active { color:var(--blue); }
    .tab-btn.active::after { transform:scaleX(1); }
    @media (max-width:600px) {
        .tab-nav { overflow-x:auto; scrollbar-width:none; }
        .tab-nav::-webkit-scrollbar { display:none; }
        .tab-btn { flex-shrink:0; padding:10px 12px; }
        .tab-btn::after { bottom:0; }
    }

    .table-card { background:var(--card); -webkit-backdrop-filter:blur(22px) saturate(165%); backdrop-filter:blur(22px) saturate(165%); border:1px solid var(--border); border-radius:20px; overflow:hidden; box-shadow:var(--glass-sh); }
    .table-scroll { overflow-x:auto; -webkit-overflow-scrolling:touch; }
    .table-card table { width:100%; border-collapse:collapse; min-width:600px; }
    .table-card thead tr { border-bottom:1px solid var(--border); }
    .table-card thead th { padding:13px 16px; font-size:9px; letter-spacing:2px; text-transform:uppercase; color:var(--muted); font-weight:600; background:rgba(255,255,255,0.4); text-align:left; white-space:nowrap; }
    .table-card tbody tr { border-bottom:1px solid rgba(27,79,168,0.06); transition:background 0.2s; animation:rowFadeIn 0.3s ease both; }
    .table-card tbody tr:hover { background:rgba(27,79,168,0.04); }
    .table-card tbody tr:last-child { border-bottom:none; }
    .table-card tbody td { padding:13px 16px; font-size:13px; color:var(--muted); vertical-align:middle; }

    @keyframes rowFadeIn { from { opacity:0; transform:translateY(4px); } to { opacity:1; transform:translateY(0); } }

    .st-name  { font-weight:600; color:var(--text); font-size:13px; }
    .st-phone { font-size:11px; color:var(--muted); font-family:monospace; margin-top:2px; }

    .att-link { display:inline-flex; align-items:center; gap:5px; padding:6px 12px; font-size:9px; letter-spacing:1.5px; text-transform:uppercase; border-radius:8px; font-family:'DM Sans',sans-serif; font-weight:600; border:1px solid rgba(27,79,168,0.25); color:var(--blue); background:transparent; text-decoration:none; transition:all 0.25s; white-space:nowrap; }
    .att-link:hover { background:rgba(27,79,168,0.07); border-color:var(--blue); text-decoration:none; }
    .att-link.done  { color:var(--green-dk); border-color:rgba(21,128,61,0.25); }
    .att-link.done:hover { background:rgba(21,128,61,0.07); border-color:var(--green-dk); }

    .empty-state { padding:50px 24px; text-align:center; }
    .empty-state svg { margin:0 auto 12px; opacity:0.15; }
    .empty-title { font-family:'Bebas Neue',sans-serif; font-size:16px; letter-spacing:3px; color:var(--muted); }
    .empty-sub   { font-size:12px; color:var(--faint); margin-top:4px; }

    .tab-placeholder { padding:60px 24px; text-align:center; background:var(--card); -webkit-backdrop-filter:blur(22px) saturate(165%); backdrop-filter:blur(22px) saturate(165%); border:1px solid var(--border); border-radius:20px; box-shadow:var(--glass-sh); }
    .tab-placeholder svg { margin:0 auto 12px; opacity:0.15; }
    .tab-placeholder-title { font-family:'Bebas Neue',sans-serif; font-size:16px; letter-spacing:3px; color:var(--muted); }
    .tab-placeholder-sub   { font-size:12px; color:var(--faint); margin-top:4px; }

    @media (max-width: 768px) { .ci-show { padding:20px 14px; } }
    @media (max-width: 480px) { .page-header { flex-direction:column; align-items:flex-start; } }
</style>

<div class="ci-show">

    @if(session('error'))
    <div style="background:rgba(220,38,38,0.06);border:1px solid rgba(220,38,38,0.15);color:#DC2626;padding:12px 16px;border-radius:10px;margin-bottom:18px;font-size:13px">{{ session('error') }}</div>
    @endif
    @if(session('success'))
    <div style="background:rgba(5,150,105,0.08);border:1px solid rgba(5,150,105,0.2);color:#059669;padding:12px 16px;border-radius:10px;margin-bottom:18px;font-size:13px">{{ session('success') }}</div>
    @endif

    <div class="page-header">
        <div>
            <div class="page-eyebrow">Course Instance</div>
            <h1 class="page-title">{{ $instance->courseTemplate->name ?? '—' }}</h1>
            <p class="page-subtitle">
                @if($instance->level) {{ $instance->level->name }} @endif
                @if($instance->sublevel) — {{ $instance->sublevel->name }} @endif
            </p>
        </div>
        <a href="{{ route('student-care.instances') }}" class="btn-back">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M19 12H5M12 19l-7-7 7-7"/>
            </svg>
            Back
        </a>
    </div>

    @php
        $count    = $instance->enrollments->count();
        $capacity = $instance->capacity;
        $pct      = $capacity > 0 ? round(($count / $capacity) * 100) : 0;
        $capColor = $count >= $capacity ? '#DC2626' : ($pct >= 80 ? '#C47010' : '#1B4FA8');
        $statusClass = match($instance->status) {
            'Active'    => 's-active',
            'Upcoming'  => 's-upcoming',
            'Completed' => 's-completed',
            'Cancelled' => 's-cancelled',
            default     => 's-default',
        };
        $typeClass = match($instance->type) {
            'Group'   => 'tag-group',
            'Private' => 'tag-private',
            default   => 'tag-group',
        };
        $modeClass = match($instance->delivery_mood) {
            'Online'  => 'tag-online',
            'Offline' => 'tag-offline',
            default   => 'tag-offline',
        };
    @endphp

    <div class="overview-card">
        <div class="overview-grid">
            <div>
                <div class="ov-label">Teacher</div>
                <div class="ov-value">{{ $instance->teacher->full_name ?? $instance->teacher->name ?? '—' }}</div>
            </div>
            <div>
                <div class="ov-label">Branch</div>
                <div class="ov-value">{{ $instance->branch->name ?? '—' }}</div>
            </div>
            <div>
                <div class="ov-label">Room</div>
                <div class="ov-value">{{ $instance->room->name ?? '—' }}</div>
            </div>
            <div>
                <div class="ov-label">Patch</div>
                <div class="ov-value">{{ $instance->patch->name ?? '—' }}</div>
            </div>
            <div>
                <div class="ov-label">Type</div>
                <div class="ov-value"><span class="tag {{ $typeClass }}">{{ $instance->type ?? '—' }}</span></div>
            </div>
            <div>
                <div class="ov-label">Mode</div>
                <div class="ov-value"><span class="tag {{ $modeClass }}">{{ $instance->delivery_mood }}</span></div>
            </div>
            <div>
                <div class="ov-label">Capacity</div>
                <div class="ov-value">
                    <div class="cap-wrap">
                        <span style="font-family:'Bebas Neue',sans-serif;font-size:18px;color:{{ $capColor }};letter-spacing:1px;">
                            {{ $count }}/{{ $capacity }}
                        </span>
                        <div class="cap-track">
                            <div class="cap-fill" style="width:{{ $pct }}%;background:{{ $capColor }};"></div>
                        </div>
                    </div>
                </div>
            </div>
            <div>
                <div class="ov-label">Schedule</div>
                <div class="ov-value">
                    {{ \Carbon\Carbon::parse($instance->start_date)->format('d M Y') }}
                    <span style="color:#AAB8C8;"> → </span>
                    {{ \Carbon\Carbon::parse($instance->end_date)->format('d M Y') }}
                </div>
            </div>
            <div>
                <div class="ov-label">Total Hours</div>
                <div class="ov-value">
                    <span style="font-family:'Bebas Neue',sans-serif;font-size:18px;color:#1B4FA8;letter-spacing:1px;">
                        {{ $instance->total_hours }}
                    </span>
                    <span style="font-size:10px;color:#AAB8C8;"> hrs</span>
                </div>
            </div>
            <div>
                <div class="ov-label">Session Duration</div>
                <div class="ov-value">{{ $instance->session_duration }} hr/session</div>
            </div>
            <div>
                <div class="ov-label">Status</div>
                <div class="ov-value">
                    <span class="status-badge {{ $statusClass }}">{{ $instance->status }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="tab-nav">
        <button onclick="showTab('students')" class="tab-btn active">
            Students ({{ $count }})
        </button>
        <button onclick="showTab('attendance')" class="tab-btn">Attendance</button>
        <button onclick="showTab('schedule')" class="tab-btn">Schedule</button>
    </div>

    <div id="studentsTab">
        <div class="table-card">
            <div class="table-scroll">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Student</th>
                            <th>Phone</th>
                            <th>Status</th>
                            <th>Hours Remaining</th>
                            <th>Start Date</th>
                            <th>Payment</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse($instance->enrollments as $i => $enrollment)
                    @php
                        $eClass = match($enrollment->status) {
                            'Active'           => 's-active',
                            'Waiting'          => 's-waiting',
                            'Restricted'       => 's-restricted',
                            'Cancelled'        => 's-cancelled',
                            'Postponed'        => 's-waiting',
                            'Pending_Approval' => 's-scheduled',
                            default            => 's-default',
                        };
                    @endphp
                    <tr>
                        <td style="color:#AAB8C8;font-size:11px;">{{ $i + 1 }}</td>
                        <td>
                            <div class="st-name">{{ $enrollment->student->full_name ?? '—' }}</div>
                        </td>
                        <td>
                            <div class="st-phone">
                                {{ $enrollment->student->phones->first()->phone_number ?? '—' }}
                            </div>
                        </td>
                        <td>
                            <span class="status-badge {{ $eClass }}">{{ $enrollment->status }}</span>
                        </td>
                        <td>
                            @if($enrollment->hours_remaining !== null)
                                <span style="font-family:'Bebas Neue',sans-serif;font-size:16px;color:#1B4FA8;letter-spacing:1px;">
                                    {{ $enrollment->hours_remaining }}
                                </span>
                                <span style="font-size:10px;color:#AAB8C8;"> hrs</span>
                            @else
                                <span style="color:#AAB8C8;">—</span>
                            @endif
                        </td>
                        <td>
                            <span style="font-size:12px;color:#1A2A4A;">
                                {{ $enrollment->actual_start_date ? \Carbon\Carbon::parse($enrollment->actual_start_date)->format('d M Y') : '—' }}
                            </span>
                        </td>
                        <td>
                        @php
                            $insts   = $enrollment->installmentSchedules ?? collect();
                            $allPaid = $insts->count() > 0 && $insts->every(fn($i) => $i->status === 'Paid');
                            $overdue = $insts->where('status','Overdue')->count() > 0;
                        @endphp
                        @if($insts->count() === 0)
                            <span style="font-size:9px;letter-spacing:1px;text-transform:uppercase;color:#1B4FA8;">Full Cash</span>
                        @elseif($allPaid)
                            <span style="font-size:9px;letter-spacing:1px;text-transform:uppercase;color:#059669;">Settled</span>
                        @elseif($overdue)
                            <span style="font-size:9px;letter-spacing:1px;text-transform:uppercase;color:#DC2626;">Overdue</span>
                        @else
                            <span style="font-size:9px;letter-spacing:1px;text-transform:uppercase;color:#C47010;">Pending</span>
                        @endif
                        </td>

                        <td>
                            <div style="display:flex;gap:6px;flex-wrap:wrap">
                                @php $due = $balanceDue[$enrollment->enrollment_id] ?? ['blocked' => false, 'remaining' => 0]; @endphp
                                @if(in_array($enrollment->status, ['Active', 'Restricted']) && $due['blocked'])
                                <span title="Postponement requires full payment. Remaining: {{ number_format($due['remaining'], 2) }} AED"
                                    style="display:inline-flex;align-items:center;gap:4px;padding:5px 11px;font-size:9px;letter-spacing:1.5px;text-transform:uppercase;border-radius:3px;border:1px dashed rgba(122,138,154,0.35);background:transparent;color:#AAB8C8;cursor:not-allowed;font-family:'DM Sans',sans-serif">
                                    <svg width="9" height="9" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                                    Postpone
                                </span>
                                @elseif($enrollment->status === 'Active')
                                <button onclick="openPostponeModal({{ $enrollment->enrollment_id }}, '{{ addslashes($enrollment->student?->full_name) }}')"
                                    style="display:inline-flex;align-items:center;gap:4px;padding:5px 11px;font-size:9px;letter-spacing:1.5px;text-transform:uppercase;border-radius:3px;border:1px solid rgba(245,145,30,0.25);background:transparent;color:#C47010;cursor:pointer;font-family:'DM Sans',sans-serif;transition:all 0.2s"
                                    onmouseover="this.style.background='rgba(245,145,30,0.07)'"
                                    onmouseout="this.style.background='transparent'">
                                    <svg width="9" height="9" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                    Postpone
                                </button>
                                @endif

                                @if($enrollment->status === 'Active')
                                <button type="button" onclick="openRemoveModal({{ $enrollment->enrollment_id }}, '{{ addslashes($enrollment->student?->full_name) }}')"
                                    style="display:inline-flex;align-items:center;gap:4px;padding:5px 11px;font-size:9px;letter-spacing:1.5px;text-transform:uppercase;border-radius:3px;border:1px solid rgba(220,38,38,0.25);background:transparent;color:#DC2626;cursor:pointer;font-family:'DM Sans',sans-serif;transition:all 0.2s"
                                    onmouseover="this.style.background='rgba(220,38,38,0.06)'"
                                    onmouseout="this.style.background='transparent'">
                                    <svg width="9" height="9" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><line x1="17" y1="11" x2="23" y2="11"/></svg>
                                    Remove
                                </button>
                                @endif

                                <button type="button"
                                    onclick="openNotes({{ $enrollment->enrollment_id }})"
                                    style="display:inline-flex;align-items:center;gap:4px;padding:5px 11px;font-size:9px;letter-spacing:1.5px;text-transform:uppercase;border-radius:3px;border:1px solid rgba(27,79,168,0.25);background:transparent;color:#1B4FA8;cursor:pointer;font-family:'DM Sans',sans-serif;transition:all 0.2s"
                                    onmouseover="this.style.background='rgba(27,79,168,0.07)'"
                                    onmouseout="this.style.background='transparent'">
                                    <svg width="9" height="9" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="8" y1="13" x2="16" y2="13"/><line x1="8" y1="17" x2="13" y2="17"/></svg>
                                    Notes
                                    @if(($enrollment->notes?->count() ?? 0) > 0)
                                        <span style="background:#1B4FA8;color:#fff;border-radius:9px;padding:0 5px;font-size:8px;line-height:14px;min-width:14px;text-align:center;">{{ $enrollment->notes->count() }}</span>
                                    @endif
                                </button>

                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8">
                            <div class="empty-state">
                                <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="#AAB8C8" stroke-width="1">
                                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                                    <circle cx="9" cy="7" r="4"/>
                                </svg>
                                <div class="empty-title">No Students Yet</div>
                                <div class="empty-sub">No active enrollments in this instance</div>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div id="attendanceTab" style="display:none;">
        <div class="table-card">
            <div class="table-scroll">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($instance->sessions->sortBy('session_number') as $session)
                        @php
                            $sClass = match($session->status) {
                                'Scheduled' => 's-scheduled',
                                'Completed' => 's-completed',
                                'Cancelled' => 's-cancelled',
                                default     => 's-default',
                            };
                        @endphp
                        <tr>
                            <td style="color:#AAB8C8;font-size:11px;">{{ $session->session_number ?? '—' }}</td>
                            <td>
                                <span style="font-size:12px;color:#1A2A4A;font-weight:500;">
                                    {{ $session->session_date ? \Carbon\Carbon::parse($session->session_date)->format('d M Y') : '—' }}
                                </span>
                            </td>
                            <td>
                                @if($session->start_time && $session->end_time)
                                    <span style="font-size:11px;color:#7A8A9A;font-family:monospace;">
                                        {{ \Carbon\Carbon::parse($session->start_time)->format('g:i A') }}
                                        – {{ \Carbon\Carbon::parse($session->end_time)->format('g:i A') }}
                                    </span>
                                @else
                                    <span style="color:#AAB8C8;">—</span>
                                @endif
                            </td>
                            <td>
                                <span class="status-badge {{ $sClass }}">{{ $session->status }}</span>
                            </td>
                            <td>
                                @if($session->status !== 'Cancelled')
                                    <a href="{{ route('student-care.attendance.show', $session->course_session_id) }}"
                                       class="att-link {{ $session->status === 'Completed' ? 'done' : '' }}">
                                        <svg width="9" height="9" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                                            <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                                        </svg>
                                        {{ ($instance->type === 'Private' && \App\Support\AttendanceWindow::canStudentCareRecord($session)) ? 'Take Attendance' : 'View Attendance' }}
                                    </a>
                                @else
                                    <span style="font-size:10px;color:#AAB8C8;letter-spacing:1px;">Cancelled</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5">
                                <div class="empty-state">
                                    <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="#AAB8C8" stroke-width="1">
                                        <rect x="3" y="4" width="18" height="18" rx="2"/>
                                        <line x1="3" y1="10" x2="21" y2="10"/>
                                    </svg>
                                    <div class="empty-title">No Sessions Yet</div>
                                    <div class="empty-sub">Sessions will appear once generated</div>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

<div id="scheduleTab" style="display:none;">

    @php
        $schedules = $instance->instanceSchedules;
        $schedule  = $schedules->first();
        $sessions = $instance->sessions->sortBy('session_number');

        $pairLabels = [
            'sun_wed' => 'Sunday & Wednesday',
            'sat_tue' => 'Saturday & Tuesday',
            'mon_thu' => 'Monday & Thursday',
        ];

        $completedCount  = $sessions->where('status','Completed')->count();
        $scheduledCount  = $sessions->where('status','Scheduled')->count();
        $cancelledCount  = $sessions->where('status','Cancelled')->count();
        $totalCount      = $sessions->count();
        $progressPct     = $totalCount > 0 ? round(($completedCount / $totalCount) * 100) : 0;
    @endphp

    @if(!$schedule)

        <div style="text-align:center;padding:60px 24px;
                    background:rgba(255,255,255,0.75);
                    border:1px solid rgba(27,79,168,0.08);
                    border-radius:6px;">
            <svg width="44" height="44" viewBox="0 0 24 24" fill="none" stroke="#AAB8C8" stroke-width="1" style="margin:0 auto 14px;display:block">
                <rect x="3" y="4" width="18" height="18" rx="2"/>
                <line x1="16" y1="2" x2="16" y2="6"/>
                <line x1="8" y1="2" x2="8" y2="6"/>
                <line x1="3" y1="10" x2="21" y2="10"/>
            </svg>
            <div style="font-family:'Bebas Neue',sans-serif;font-size:18px;letter-spacing:3px;color:#7A8A9A;margin-bottom:6px">
                No Schedule Set
            </div>
            <div style="font-size:12px;color:#AAB8C8">
                Go to Course Instances list and click "Set Schedule" to generate sessions.
            </div>
        </div>

    @else

        <div style="background:rgba(255,255,255,0.85);border:1px solid rgba(27,79,168,0.1);
                    border-radius:6px;padding:20px 24px;margin-bottom:20px;
                    position:relative;overflow:hidden;">
            <div style="position:absolute;top:0;left:0;right:0;height:2px;
                        background:linear-gradient(90deg,transparent,#1B4FA8,transparent)"></div>

            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:18px;margin-bottom:18px">
                <div>
                    <div style="font-size:8px;letter-spacing:2.5px;text-transform:uppercase;color:#AAB8C8;margin-bottom:5px">Day Pair</div>
                    <div style="font-size:13px;color:#1A2A4A;font-weight:500">
                        @foreach($schedules as $sch)
                        <div>{{ $pairLabels[$sch->day_of_week] ?? $sch->day_of_week }}</div>
                        @endforeach
                    </div>
                </div>
                <div>
                    <div style="font-size:8px;letter-spacing:2.5px;text-transform:uppercase;color:#AAB8C8;margin-bottom:5px">Time Slot</div>
                    <div style="font-size:13px;color:#1A2A4A;font-weight:500">
                        {{ $schedule->timeSlot?->name ?? '—' }}
                    </div>
                    <div style="font-size:10px;color:#7A8A9A;margin-top:2px">
                        {{ $schedule->timeSlot ? \Carbon\Carbon::parse($schedule->timeSlot->start_time)->format('g:i A').' – '.\Carbon\Carbon::parse($schedule->timeSlot->end_time)->format('g:i A') : '' }}
                    </div>
                </div>
                <div>
                    <div style="font-size:8px;letter-spacing:2.5px;text-transform:uppercase;color:#AAB8C8;margin-bottom:5px">Session Start</div>
                    <div style="font-family:'Bebas Neue',sans-serif;font-size:22px;color:#1B4FA8;letter-spacing:2px;line-height:1">
                        {{ \Carbon\Carbon::parse($schedule->start_time)->format('g:i A') }}
                    </div>
                </div>
                <div>
                    <div style="font-size:8px;letter-spacing:2.5px;text-transform:uppercase;color:#AAB8C8;margin-bottom:5px">Session End</div>
                    <div style="font-family:'Bebas Neue',sans-serif;font-size:22px;color:#1B4FA8;letter-spacing:2px;line-height:1">
                        {{ \Carbon\Carbon::parse($schedule->start_time)->addHours((float)$instance->session_duration)->format('g:i A') }}
                    </div>
                </div>
                <div>
                    <div style="font-size:8px;letter-spacing:2.5px;text-transform:uppercase;color:#AAB8C8;margin-bottom:5px">Total Sessions</div>
                    <div style="font-family:'Bebas Neue',sans-serif;font-size:22px;color:#1B4FA8;letter-spacing:2px;line-height:1">
                        {{ $totalCount }}
                    </div>
                </div>
                <div>
                    <div style="font-size:8px;letter-spacing:2.5px;text-transform:uppercase;color:#AAB8C8;margin-bottom:5px">Duration</div>
                    <div style="font-size:13px;color:#1A2A4A;font-weight:500">
                        {{ $instance->session_duration }} hr / session
                    </div>
                </div>
            </div>

            <div style="border-top:1px solid rgba(27,79,168,0.06);padding-top:16px">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px">
                    <span style="font-size:9px;letter-spacing:2px;text-transform:uppercase;color:#7A8A9A">Course Progress</span>
                    <div style="display:flex;gap:14px">
                        <span style="font-size:10px;color:#059669">
                            <span style="font-family:'Bebas Neue',sans-serif;font-size:16px">{{ $completedCount }}</span> Completed
                        </span>
                        <span style="font-size:10px;color:#1B4FA8">
                            <span style="font-family:'Bebas Neue',sans-serif;font-size:16px">{{ $scheduledCount }}</span> Upcoming
                        </span>
                        @if($cancelledCount > 0)
                        <span style="font-size:10px;color:#DC2626">
                            <span style="font-family:'Bebas Neue',sans-serif;font-size:16px">{{ $cancelledCount }}</span> Cancelled
                        </span>
                        @endif
                    </div>
                </div>
                <div style="background:#F0F0F0;border-radius:4px;height:6px;overflow:hidden">
                    <div style="height:6px;border-radius:4px;background:linear-gradient(90deg,#1B4FA8,#059669);
                                width:{{ $progressPct }}%;transition:width 0.6s ease"></div>
                </div>
                <div style="font-size:10px;color:#AAB8C8;margin-top:6px;text-align:right">
                    {{ $progressPct }}% complete
                </div>
            </div>
        </div>

        @if($sessions->isNotEmpty())
        <div class="table-card">
            <div class="table-scroll">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Date</th>
                            <th>Day</th>
                            <th>Time</th>
                            <th>Duration</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($sessions as $session)
                        @php
                            $isToday    = \Carbon\Carbon::parse($session->session_date)->isToday();
                            $isPast     = \Carbon\Carbon::parse($session->session_date)->isPast();
                            $sClass     = match($session->status) {
                                'Scheduled' => 's-scheduled',
                                'Completed' => 's-completed',
                                'Cancelled' => 's-cancelled',
                                default     => 's-default',
                            };
                        @endphp
                        <tr style="{{ $isToday ? 'background:rgba(27,79,168,0.03)' : '' }}">

                            <td>
                                <span style="font-family:'Bebas Neue',sans-serif;font-size:18px;
                                             color:{{ $session->status === 'Completed' ? '#059669' : ($isToday ? '#1B4FA8' : '#AAB8C8') }};
                                             letter-spacing:1px;line-height:1">
                                    {{ $session->session_number }}
                                </span>
                            </td>

                            <td>
                                <div style="font-size:12px;color:#1A2A4A;font-weight:500">
                                    {{ \Carbon\Carbon::parse($session->session_date)->format('d M Y') }}
                                </div>
                                @if($isToday)
                                <div style="font-size:9px;color:#1B4FA8;letter-spacing:1px;text-transform:uppercase;margin-top:2px">
                                    Today
                                </div>
                                @endif
                            </td>

                            <td style="font-size:12px;color:#7A8A9A">
                                {{ \Carbon\Carbon::parse($session->session_date)->format('l') }}
                            </td>

                            <td>
                                @if($session->start_time && $session->end_time)
                                <span style="font-size:12px;color:#1A2A4A;font-family:monospace">
                                    {{ \Carbon\Carbon::parse($session->start_time)->format('g:i A') }}
                                    <span style="color:#AAB8C8"> → </span>
                                    {{ \Carbon\Carbon::parse($session->end_time)->format('g:i A') }}
                                </span>
                                @else
                                <span style="color:#AAB8C8">—</span>
                                @endif
                            </td>

                            <td style="font-size:12px;color:#7A8A9A">
                                {{ $instance->session_duration }} hr
                            </td>

                            <td>
                                <div style="display:flex;gap:6px;flex-wrap:wrap">

                                    <span class="status-badge {{ $sClass }}">{{ $session->status }}</span>

                                    @if($session->status === 'Active')
                                    <button onclick="openPostponeModal({{ $enrollment->enrollment_id }}, '{{ addslashes($enrollment->student?->full_name) }}')"
                                        style="display:inline-flex;align-items:center;gap:4px;padding:4px 10px;font-size:9px;letter-spacing:1.5px;text-transform:uppercase;border-radius:3px;border:1px solid rgba(245,145,30,0.25);background:transparent;color:#C47010;cursor:pointer;font-family:'DM Sans',sans-serif;transition:all 0.2s"
                                        onmouseover="this.style.background='rgba(245,145,30,0.07)'"
                                        onmouseout="this.style.background='transparent'">
                                        <svg width="9" height="9" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                        Postpone
                                    </button>
                                    @endif

                                </div>
                            </td>

                        </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>
        </div>
        @endif

    @endif
</div>

</div>

<script>
function showTab(tab) {
    document.getElementById('studentsTab').style.display   = 'none';
    document.getElementById('attendanceTab').style.display = 'none';
    document.getElementById('scheduleTab').style.display   = 'none';
    document.getElementById(tab + 'Tab').style.display     = 'block';
    document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
    event.target.classList.add('active');
}

function openAttendance(sessionId) {
    document.getElementById('session_id').value = sessionId;
    document.getElementById('attendanceTab').style.display = 'block';
}
</script>

<div id="postponeModal" style="display:none;position:fixed;inset:0;background:rgba(209,216,231,0.55);backdrop-filter:blur(6px);align-items:center;justify-content:center;z-index:999;padding:20px;font-family:'DM Sans',sans-serif">
    <div style="width:100%;max-width:460px;background:#F8F6F2;border:1px solid rgba(27,79,168,0.15);border-radius:8px;overflow:hidden;position:relative;box-shadow:0 20px 60px rgba(27,79,168,0.18)">
        <div style="position:absolute;top:0;left:0;right:0;height:2px;background:linear-gradient(90deg,transparent,#F5911E,#1B4FA8,transparent)"></div>

        <div style="padding:18px 22px 14px;border-bottom:1px solid rgba(27,79,168,0.07)">
            <div style="font-size:9px;letter-spacing:4px;text-transform:uppercase;color:#F5911E;margin-bottom:3px">Student Care</div>
            <div style="font-family:'Bebas Neue',sans-serif;font-size:20px;letter-spacing:3px;color:#1B4FA8">Postpone Student</div>
            <div style="font-size:12px;color:#7A8A9A;margin-top:3px" id="postponeStudentName">—</div>
        </div>

        <form id="postponeForm" method="POST">
            @csrf
            <div style="padding:18px 22px">

                <div style="background:rgba(245,145,30,0.04);border:1px solid rgba(245,145,30,0.15);border-radius:4px;padding:10px 14px;font-size:11px;color:#C47010;margin-bottom:16px;line-height:1.5">
                    ⚠ Postponement allowed only for students with <strong>100% payment completed</strong> and no outstanding balance. Max duration: <strong>3 months</strong>.
                </div>

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:12px">
                    <div style="display:flex;flex-direction:column;gap:5px">
                        <label style="font-size:9px;letter-spacing:2px;text-transform:uppercase;color:#7A8A9A">Start Date *</label>
                        <input type="date" name="start_date" id="postponeStart"
                            style="padding:10px 12px;border:1px solid rgba(27,79,168,0.12);border-radius:4px;font-family:'DM Sans',sans-serif;font-size:13px;color:#1A2A4A;background:#fff;outline:none;box-sizing:border-box;width:100%"
                            value="{{ now()->toDateString() }}"
                            onchange="updateMaxReturn()" required>
                    </div>
                    <div style="display:flex;flex-direction:column;gap:5px">
                        <label style="font-size:9px;letter-spacing:2px;text-transform:uppercase;color:#7A8A9A">Expected Return *</label>
                        <input type="date" name="expected_return_date" id="postponeReturn"
                            style="padding:10px 12px;border:1px solid rgba(27,79,168,0.12);border-radius:4px;font-family:'DM Sans',sans-serif;font-size:13px;color:#1A2A4A;background:#fff;outline:none;box-sizing:border-box;width:100%"
                            onchange="checkDuration()" required>
                    </div>
                </div>

                <div id="durationWarning" style="display:none;background:rgba(220,38,38,0.06);border:1px solid rgba(220,38,38,0.15);border-radius:4px;padding:8px 12px;font-size:11px;color:#DC2626;margin-bottom:12px">
                    ⚠ Duration exceeds 3 months maximum. Enrollment will automatically expire.
                </div>

                <div style="display:flex;flex-direction:column;gap:5px">
                    <label style="font-size:9px;letter-spacing:2px;text-transform:uppercase;color:#7A8A9A">Reason (optional)</label>
                    <textarea name="reason" rows="3"
                        style="padding:10px 12px;border:1px solid rgba(27,79,168,0.12);border-radius:4px;font-family:'DM Sans',sans-serif;font-size:13px;color:#1A2A4A;background:#fff;outline:none;resize:none;box-sizing:border-box;width:100%"
                        placeholder="Travel, health, work..."></textarea>
                </div>

            </div>

            <div style="padding:12px 22px 18px;border-top:1px solid rgba(27,79,168,0.07);display:flex;gap:10px;justify-content:flex-end">
                <button type="button" onclick="closePostponeModal()"
                    style="padding:9px 18px;background:transparent;border:1px solid rgba(27,79,168,0.15);border-radius:4px;color:#7A8A9A;font-family:'DM Sans',sans-serif;font-size:10px;letter-spacing:2px;text-transform:uppercase;cursor:pointer">
                    Cancel
                </button>
                <button type="submit"
                    style="padding:10px 22px;background:#C47010;border:none;border-radius:4px;color:#fff;font-family:'Bebas Neue',sans-serif;font-size:14px;letter-spacing:3px;cursor:pointer">
                    Confirm Postpone
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function openPostponeModal(enrollmentId, studentName) {
    document.getElementById('postponeStudentName').textContent = studentName;
    document.getElementById('postponeForm').action = `/student-care/enrollments/${enrollmentId}/postpone`;

    const tomorrow = new Date();
    tomorrow.setDate(tomorrow.getDate() + 1);
    document.getElementById('postponeReturn').min = tomorrow.toISOString().split('T')[0];
    updateMaxReturn();
    document.getElementById('postponeModal').style.display = 'flex';
}

function closePostponeModal() {
    document.getElementById('postponeModal').style.display = 'none';
}

function updateMaxReturn() {
    const start = document.getElementById('postponeStart').value;
    if (!start) return;
    const maxDate = new Date(start);
    maxDate.setMonth(maxDate.getMonth() + 3);

    document.getElementById('postponeReturn').min = start;
    checkDuration();
}

function checkDuration() {
    const start  = new Date(document.getElementById('postponeStart').value);
    const ret    = new Date(document.getElementById('postponeReturn').value);
    if (!start || !ret) return;
    const diffDays = (ret - start) / (1000 * 60 * 60 * 24);
    document.getElementById('durationWarning').style.display = diffDays > 90 ? 'block' : 'none';
}

document.getElementById('postponeModal').addEventListener('click', function(e) {
    if (e.target === this) closePostponeModal();
});
</script>

<div id="removeModal" style="display:none;position:fixed;inset:0;background:rgba(209,216,231,0.55);backdrop-filter:blur(6px);align-items:center;justify-content:center;z-index:999;padding:20px;font-family:'DM Sans',sans-serif">
    <div style="width:100%;max-width:460px;background:#F8F6F2;border:1px solid rgba(27,79,168,0.15);border-radius:8px;overflow:hidden;position:relative;box-shadow:0 20px 60px rgba(27,79,168,0.18)">
        <div style="position:absolute;top:0;left:0;right:0;height:2px;background:linear-gradient(90deg,transparent,#DC2626,#1B4FA8,transparent)"></div>

        <div style="padding:18px 22px 14px;border-bottom:1px solid rgba(27,79,168,0.07)">
            <div style="font-size:9px;letter-spacing:4px;text-transform:uppercase;color:#DC2626;margin-bottom:3px">Student Care</div>
            <div style="font-family:'Bebas Neue',sans-serif;font-size:20px;letter-spacing:3px;color:#1B4FA8">Remove From Course</div>
            <div style="font-size:12px;color:#7A8A9A;margin-top:3px" id="removeStudentName">—</div>
        </div>

        <form id="removeForm" method="POST">
            @csrf
            <div style="padding:18px 22px">

                <div style="background:rgba(27,79,168,0.04);border:1px solid rgba(27,79,168,0.12);border-radius:4px;padding:10px 14px;font-size:11px;color:#1B4FA8;margin-bottom:16px;line-height:1.6">
                    The student leaves this course and goes back to the <strong>waiting list</strong> with the same course, level and remaining hours. Attended sessions stay counted. Use it to move the student to another time.
                </div>

                <div style="display:flex;flex-direction:column;gap:5px">
                    <label style="font-size:9px;letter-spacing:2px;text-transform:uppercase;color:#7A8A9A">Reason (optional)</label>
                    <textarea name="reason" rows="3"
                        style="padding:10px 12px;border:1px solid rgba(27,79,168,0.12);border-radius:4px;font-family:'DM Sans',sans-serif;font-size:13px;color:#1A2A4A;background:#fff;outline:none;resize:none;box-sizing:border-box;width:100%"
                        placeholder="Wants a different time, schedule conflict..."></textarea>
                </div>

            </div>

            <div style="padding:12px 22px 18px;border-top:1px solid rgba(27,79,168,0.07);display:flex;gap:10px;justify-content:flex-end">
                <button type="button" onclick="closeRemoveModal()"
                    style="padding:9px 18px;background:transparent;border:1px solid rgba(27,79,168,0.15);border-radius:4px;color:#7A8A9A;font-family:'DM Sans',sans-serif;font-size:10px;letter-spacing:2px;text-transform:uppercase;cursor:pointer">
                    Cancel
                </button>
                <button type="submit"
                    style="padding:10px 22px;background:#DC2626;border:none;border-radius:4px;color:#fff;font-family:'Bebas Neue',sans-serif;font-size:14px;letter-spacing:3px;cursor:pointer">
                    Confirm Remove
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function openRemoveModal(enrollmentId, studentName) {
    document.getElementById('removeStudentName').textContent = studentName;
    document.getElementById('removeForm').action = `/student-care/enrollments/${enrollmentId}/remove`;
    document.getElementById('removeModal').style.display = 'flex';
}

function closeRemoveModal() {
    document.getElementById('removeModal').style.display = 'none';
}

document.getElementById('removeModal').addEventListener('click', function(e) {
    if (e.target === this) closeRemoveModal();
});
</script>

<style>
    .notes-overlay{display:none;position:fixed;inset:0;background:rgba(209,216,231,0.55);backdrop-filter:blur(6px);align-items:center;justify-content:center;z-index:1000;padding:20px;font-family:'DM Sans',sans-serif}
    .notes-overlay.show{display:flex}
    .notes-box{width:100%;max-width:460px;max-height:88vh;display:flex;flex-direction:column;background:#F8F6F2;border:1px solid rgba(27,79,168,0.15);border-radius:8px;overflow:hidden;box-shadow:0 20px 60px rgba(27,79,168,0.18)}
    .notes-head{padding:16px 20px 13px;border-bottom:1px solid rgba(27,79,168,0.08);display:flex;align-items:center;justify-content:space-between;gap:10px}
    .notes-head-title{font-family:'Bebas Neue',sans-serif;font-size:18px;letter-spacing:2px;color:#1B4FA8;line-height:1}
    .notes-head-sub{font-size:11px;color:#7A8A9A;margin-top:2px}
    .notes-list{flex:1;overflow-y:auto;padding:14px 20px;display:flex;flex-direction:column;gap:10px}
    .note-card{background:#fff;border:1px solid rgba(27,79,168,0.1);border-radius:6px;padding:10px 12px}
    .note-body{font-size:13px;color:#1A2A4A;line-height:1.5;white-space:pre-wrap;word-break:break-word}
    .note-meta{display:flex;align-items:center;justify-content:space-between;gap:8px;margin-top:7px}
    .note-by{font-size:10px;color:#AAB8C8}
    .note-del{background:none;border:none;color:#DC2626;cursor:pointer;font-size:9px;letter-spacing:1px;text-transform:uppercase;padding:2px 4px}
    .note-del:hover{text-decoration:underline}
    .notes-empty{text-align:center;color:#AAB8C8;font-size:12px;padding:22px 0}
    .notes-foot{padding:12px 20px 16px;border-top:1px solid rgba(27,79,168,0.08)}
    .notes-foot textarea{width:100%;box-sizing:border-box;border:1px solid rgba(27,79,168,0.15);border-radius:5px;padding:9px 11px;font-family:'DM Sans',sans-serif;font-size:13px;color:#1A2A4A;resize:vertical;min-height:64px;outline:none}
    .notes-foot textarea:focus{border-color:#1B4FA8;box-shadow:0 0 0 3px rgba(27,79,168,0.07)}
    .notes-add-btn{margin-top:9px;width:100%;padding:9px;background:#1B4FA8;border:none;border-radius:5px;color:#fff;font-family:'Bebas Neue',sans-serif;font-size:14px;letter-spacing:3px;cursor:pointer}
    .notes-close{background:none;border:none;color:#AAB8C8;cursor:pointer;padding:4px}
    .notes-close:hover{color:#DC2626}
</style>

@foreach($instance->enrollments as $enrollment)
<div class="notes-overlay" id="notesModal-{{ $enrollment->enrollment_id }}">
    <div class="notes-box">
        <div class="notes-head">
            <div>
                <div class="notes-head-title">Notes</div>
                <div class="notes-head-sub">{{ $enrollment->student?->full_name ?? '—' }}</div>
            </div>
            <button type="button" class="notes-close" onclick="closeNotes({{ $enrollment->enrollment_id }})">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>

        <div class="notes-list">
            @forelse($enrollment->notes as $note)
            <div class="note-card">
                <div class="note-body">{{ $note->note }}</div>
                <div class="note-meta">
                    <span class="note-by">{{ $note->createdBy?->full_name ?? 'Staff' }} · {{ \Carbon\Carbon::parse($note->created_at)->format('d M Y · g:i A') }}</span>
                    <form method="POST" action="{{ route('student-care.enrollment.notes.destroy', $note->note_id) }}" onsubmit="return confirm('Delete this note?')" style="margin:0">
                        @csrf @method('DELETE')
                        <button type="submit" class="note-del">Delete</button>
                    </form>
                </div>
            </div>
            @empty
            <div class="notes-empty">No notes yet for this student.</div>
            @endforelse
        </div>

        <div class="notes-foot">
            <form method="POST" action="{{ route('student-care.enrollment.notes.store', $enrollment->enrollment_id) }}">
                @csrf
                <textarea name="note" required maxlength="2000" placeholder="Write a note about this student…"></textarea>
                <button type="submit" class="notes-add-btn">Add Note</button>
            </form>
        </div>
    </div>
</div>
@endforeach

<script>
function openNotes(id){ const m=document.getElementById('notesModal-'+id); if(m) m.classList.add('show'); }
function closeNotes(id){ const m=document.getElementById('notesModal-'+id); if(m) m.classList.remove('show'); }
document.querySelectorAll('.notes-overlay').forEach(function(o){
    o.addEventListener('click', function(e){ if(e.target===this) this.classList.remove('show'); });
});
</script>
@endsection