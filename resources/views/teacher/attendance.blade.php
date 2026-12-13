@extends('teacher.layouts.app')
@section('title', 'Take Attendance')

@section('content')
@once
<link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
@endonce

<style>
:root{--blue:#1B4FA8;--blue-2:#2D6FDB;--orange:#F5911E;--orange-dk:#C47010;--red:#DC2626;--text:#16233F;--muted:#5A6A85;--faint:#93A3BC;--card:rgba(255,255,255,0.5);--border:rgba(255,255,255,0.6);--glass-sh:0 8px 30px rgba(23,45,90,0.07);--bg:#F8F6F2;}
*{box-sizing:border-box}
.att-page{background:var(--bg);min-height:100vh;padding:40px 32px;font-family:'DM Sans',sans-serif;color:var(--text)}
.page-eyebrow{font-size:10px;letter-spacing:4px;text-transform:uppercase;color:var(--blue);margin-bottom:4px;font-weight:600}
.page-title{font-family:'Bebas Neue',sans-serif;font-size:34px;letter-spacing:4px;color:var(--text);margin:0}
.page-header{display:flex;align-items:flex-end;justify-content:space-between;margin-bottom:24px;flex-wrap:wrap;gap:12px}
.btn-back{display:inline-flex;align-items:center;gap:8px;padding:10px 18px;background:var(--card);-webkit-backdrop-filter:blur(10px);backdrop-filter:blur(10px);border:1px solid var(--border);border-radius:11px;color:var(--muted);font-size:10px;letter-spacing:2.5px;text-transform:uppercase;text-decoration:none;transition:all 0.3s}
.btn-back:hover{border-color:var(--blue);color:var(--blue);text-decoration:none}

.session-card{background:var(--card);-webkit-backdrop-filter:blur(22px) saturate(165%);backdrop-filter:blur(22px) saturate(165%);border:1px solid var(--border);border-radius:18px;padding:18px 22px;margin-bottom:20px;position:relative;overflow:hidden;box-shadow:var(--glass-sh)}
/* .session-card::before{content:'';position:absolute;top:0;left:0;right:0;height:2px;background:linear-gradient(90deg,transparent,var(--orange),var(--blue),transparent)} */
.session-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(130px,1fr));gap:16px}
.sg-label{font-size:8px;letter-spacing:2.5px;text-transform:uppercase;color:var(--faint);margin-bottom:4px}
.sg-val{font-size:13px;color:var(--text);font-weight:500}
.sg-time{font-family:'Bebas Neue',sans-serif;font-size:22px;color:var(--blue);letter-spacing:2px;line-height:1}

.timer-banner{background:linear-gradient(135deg,var(--blue),var(--blue-2));border-radius:14px;padding:14px 22px;margin-bottom:20px;display:flex;align-items:center;justify-content:space-between;box-shadow:0 10px 30px rgba(27,79,168,0.22)}
.timer-text{color:rgba(255,255,255,0.8);font-size:12px}
.timer-val{font-family:'Bebas Neue',sans-serif;font-size:28px;color:#fff;letter-spacing:2px}
.timer-warn{background:rgba(245,145,30,0.12);border:1px solid rgba(245,145,30,0.3);border-radius:14px;padding:14px 22px;margin-bottom:20px;display:flex;align-items:center;gap:10px;font-size:12px;color:var(--orange-dk)}
.timer-closed{background:rgba(220,38,38,0.06);border:1px solid rgba(220,38,38,0.18);border-radius:14px;padding:14px 22px;margin-bottom:20px;display:flex;align-items:center;gap:10px;font-size:12px;color:var(--red)}
.timer-done{background:rgba(27,79,168,0.06);border:1px solid rgba(27,79,168,0.18);border-radius:14px;padding:14px 22px;margin-bottom:20px;font-size:12px;color:var(--blue)}

.att-card{background:var(--card);-webkit-backdrop-filter:blur(22px) saturate(165%);backdrop-filter:blur(22px) saturate(165%);border:1px solid var(--border);border-radius:18px;overflow:hidden;box-shadow:var(--glass-sh)}
.att-card-header{padding:14px 20px;border-bottom:1px solid rgba(27,79,168,0.08);display:flex;align-items:center;justify-content:space-between}
.att-card-title{font-family:'Bebas Neue',sans-serif;font-size:16px;letter-spacing:2px;color:var(--text)}

.att-row{display:flex;align-items:center;gap:16px;padding:14px 20px;border-bottom:1px solid rgba(27,79,168,0.05);transition:background 0.2s}
.att-row:last-child{border-bottom:none}
.att-row:hover{background:rgba(27,79,168,0.03)}
.att-row.restricted{background:rgba(220,38,38,0.03)}

.att-avatar{width:34px;height:34px;border-radius:50%;background:rgba(27,79,168,0.1);display:flex;align-items:center;justify-content:center;font-family:'Bebas Neue',sans-serif;font-size:14px;color:var(--blue);flex-shrink:0}
.att-avatar.restricted{background:rgba(220,38,38,0.1);color:var(--red)}
.att-name{font-weight:500;color:var(--text);font-size:13px;flex:1}
.att-phone{font-size:10px;color:var(--faint);font-family:monospace;margin-top:2px}

.att-toggle{display:flex;border:1px solid rgba(27,79,168,0.2);border-radius:8px;overflow:hidden;flex-shrink:0;background:rgba(255,255,255,0.4);-webkit-backdrop-filter:blur(10px);backdrop-filter:blur(10px)}
.att-toggle label{display:flex;align-items:center;gap:6px;padding:8px 16px;cursor:pointer;font-size:11px;letter-spacing:1px;text-transform:uppercase;transition:all 0.2s;white-space:nowrap}
.att-toggle input{position:absolute;opacity:0;pointer-events:none}
.att-toggle input[value="Present"]:checked ~ label.present,
.att-toggle .present-wrap input:checked ~ label{background:var(--blue);color:#fff}
.att-toggle input[value="Absent"]:checked ~ label.absent{background:var(--red);color:#fff}
.att-toggle .divider{width:1px;background:rgba(27,79,168,0.2)}

.att-risk{display:inline-flex;align-items:center;gap:5px;margin-top:5px;padding:3px 9px;border-radius:20px;font-size:9px;letter-spacing:1px;text-transform:uppercase;font-weight:600;color:var(--orange-dk);background:rgba(245,145,30,0.1);border:1px solid rgba(245,145,30,0.25)}
.risk-overlay{display:none;position:fixed;inset:0;z-index:1000;background:rgba(209,216,231,0.55);-webkit-backdrop-filter:blur(6px);backdrop-filter:blur(6px);align-items:center;justify-content:center;padding:20px}
.risk-box{width:100%;max-width:460px;background:rgba(255,255,255,0.85);-webkit-backdrop-filter:blur(26px) saturate(170%);backdrop-filter:blur(26px) saturate(170%);border:1px solid rgba(255,255,255,0.7);border-radius:20px;overflow:hidden;position:relative;box-shadow:0 24px 60px rgba(23,45,90,0.18)}
.risk-box::before{content:'';position:absolute;top:0;left:0;right:0;height:3px;background:linear-gradient(90deg,transparent,var(--red),transparent)}
.risk-head{padding:24px 24px 10px;text-align:center}
.risk-icon{width:50px;height:50px;border-radius:15px;background:rgba(220,38,38,0.1);display:flex;align-items:center;justify-content:center;margin:0 auto 12px}
.risk-eyebrow{font-size:9px;letter-spacing:4px;text-transform:uppercase;color:var(--red);font-weight:600;margin-bottom:3px}
.risk-title{font-family:'Bebas Neue',sans-serif;font-size:22px;letter-spacing:3px;color:var(--text)}
.risk-list{padding:6px 24px 4px;max-height:45vh;overflow-y:auto}
.risk-item{padding:12px 14px;border-radius:12px;background:rgba(220,38,38,0.05);border:1px solid rgba(220,38,38,0.15);margin-bottom:10px}
.risk-name{font-weight:600;font-size:13px;color:var(--text);margin-bottom:4px}
.risk-msg{font-size:12px;color:var(--muted);line-height:1.5}
.risk-foot{padding:14px 24px 22px;display:flex;gap:10px;justify-content:center}
.risk-cancel{padding:10px 20px;background:rgba(255,255,255,0.6);border:1px solid rgba(27,79,168,0.15);border-radius:11px;color:var(--muted);font-family:'DM Sans',sans-serif;font-size:10px;letter-spacing:3px;text-transform:uppercase;cursor:pointer}
.risk-ok{padding:10px 24px;background:linear-gradient(120deg,#DC2626,#EF4444);border:none;border-radius:12px;color:#fff;font-family:'Bebas Neue',sans-serif;font-size:14px;letter-spacing:3px;cursor:pointer;box-shadow:0 10px 24px rgba(220,38,38,0.28)}
.submit-wrap{padding:20px;border-top:1px solid rgba(27,79,168,0.08);display:flex;justify-content:flex-end;gap:10px}
.btn-submit{padding:12px 32px;background:transparent;border:1.5px solid var(--blue);border-radius:10px;color:var(--blue);font-family:'Bebas Neue',sans-serif;font-size:14px;letter-spacing:3px;cursor:pointer;position:relative;overflow:hidden;transition:color 0.4s}
.btn-submit::before{content:'';position:absolute;inset:0;background:linear-gradient(90deg,var(--blue),var(--blue-2));transform:scaleX(0);transform-origin:left;transition:transform 0.4s cubic-bezier(0.16,1,0.3,1)}
.btn-submit:hover::before{transform:scaleX(1)}
.btn-submit:hover{color:#fff}
.btn-submit span,.btn-submit svg{position:relative;z-index:1}

.quick-btns{display:flex;gap:8px;padding:12px 20px;border-bottom:1px solid rgba(27,79,168,0.06)}
.quick-btn{padding:6px 14px;font-size:9px;letter-spacing:1.5px;text-transform:uppercase;border-radius:6px;border:1px solid;background:transparent;cursor:pointer;font-family:'DM Sans',sans-serif;transition:all 0.2s}
.quick-all-present{color:var(--blue);border-color:rgba(27,79,168,0.25)}
.quick-all-present:hover{background:rgba(27,79,168,0.07)}
.quick-all-absent{color:var(--red);border-color:rgba(220,38,38,0.2)}
.quick-all-absent:hover{background:rgba(220,38,38,0.06)}

@media(max-width:768px){.att-page{padding:18px 14px}.att-toggle label{padding:7px 10px;font-size:10px}}
@media(max-width:600px){.att-row{flex-wrap:wrap;padding:14px 16px}.att-row .att-toggle{width:100%}.att-row .att-toggle label{flex:1;justify-content:center}}
</style>

<div class="att-page">

    <div class="page-header">
        <div>
            <div class="page-eyebrow">Instructor</div>
            <h1 class="page-title">Attendance</h1>
        </div>
        <a href="{{ route('teacher.courses.show', $session->courseInstance->course_instance_id) }}" class="btn-back">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
            Back
        </a>
    </div>

    <div class="session-card">
        <div class="session-grid">
            <div>
                <div class="sg-label">Course</div>
                <div class="sg-val">{{ $session->courseInstance?->courseTemplate?->name ?? '—' }}</div>
            </div>
            <div>
                <div class="sg-label">Session #</div>
                <div class="sg-time">{{ $session->session_number }}</div>
            </div>
            <div>
                <div class="sg-label">Date</div>
                <div class="sg-val">{{ \Carbon\Carbon::parse($session->session_date)->format('l, d M Y') }}</div>
            </div>
            <div>
                <div class="sg-label">Time</div>
                <div class="sg-val">
                    {{ \Carbon\Carbon::parse($session->start_time)->format('g:i A') }}
                    → {{ \Carbon\Carbon::parse($session->end_time)->format('g:i A') }}
                </div>
            </div>
            <div>
                <div class="sg-label">Students</div>
                <div class="sg-time">{{ $session->courseInstance?->enrollments?->count() ?? 0 }}</div>
            </div>
            <div>
                <div class="sg-label">Status</div>
                <div class="sg-val" style="color:{{ $session->status === 'Completed' ? '#1B4FA8' : '#C47010' }}">
                    {{ $session->status }}
                </div>
            </div>
        </div>
    </div>

    @if($isPrivate)
    <div class="timer-closed">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
        Attendance for private sessions is taken by Student Care.
    </div>
    @elseif($session->status === 'Completed')
    <div class="timer-done">
        ✓ Attendance already saved for this session.
    </div>
    @elseif($isOpen)
    <div class="timer-banner" id="timerBanner">
        <div>
            <div class="timer-text">Attendance window closes in</div>
            <div class="timer-val" id="timerDisplay">{{ $minutesLeft }}:00</div>
        </div>
        <div style="text-align:right;color:rgba(255,255,255,0.7);font-size:11px">
            Window closes at {{ \App\Support\AttendanceWindow::deadline($session)->format('g:i A') }}
        </div>
    </div>
    @elseif($isLocked)
    <div class="timer-closed">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
        Attendance window is closed. Ask the admin if it needs to be changed.
    </div>
    @else
    <div class="timer-warn">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
        Session hasn't started yet or is not today.
    </div>
    @endif

    @if(session('success'))
    <div style="background:rgba(27,79,168,0.08);border:1px solid rgba(27,79,168,0.2);color:#1B4FA8;padding:12px 16px;border-radius:10px;margin-bottom:20px;font-size:13px">
        {{ session('success') }}
    </div>
    @endif

    <div class="att-card">
        <div class="att-card-header">
            <div class="att-card-title">Student Attendance</div>
            @if($isOpen)
            <span style="font-size:10px;color:#1B4FA8;letter-spacing:1px;text-transform:uppercase">Window Open</span>
            @endif
        </div>

        @if($isOpen)
        <div class="quick-btns">
            <button type="button" class="quick-btn quick-all-present" onclick="markAll('Present')">
                ✓ All Present
            </button>
            <button type="button" class="quick-btn quick-all-absent" onclick="markAll('Absent')">
                ✕ All Absent
            </button>
        </div>
        @endif

        <form method="POST" action="{{ route('teacher.attendance.store', $session->course_session_id) }}" id="attForm" onsubmit="return confirmAbsenceRisk(event)">
            @csrf

            @forelse($session->courseInstance->enrollments as $enrollment)
            @php
                $existing     = $existingAttendance[$enrollment->enrollment_id] ?? null;
                $isRestricted = $enrollment->status === 'Restricted';
            @endphp
            <div class="att-row {{ $isRestricted ? 'restricted' : '' }}">
                <div class="att-avatar {{ $isRestricted ? 'restricted' : '' }}">
                    {{ strtoupper(substr($enrollment->student?->full_name ?? '?', 0, 1)) }}
                </div>
                <div style="flex:1">
                    <div class="att-name">{{ $enrollment->student?->full_name ?? '—' }}</div>
                    <div class="att-phone">
                        {{ $enrollment->student?->phones?->first()?->phone_number ?? '—' }}
                        @if($isRestricted)
                        <span style="color:#DC2626;margin-left:8px;letter-spacing:1px;text-transform:uppercase;font-size:9px">• Restricted</span>
                        @endif
                    </div>
                    @if($isOpen && isset($absenceRisk[$enrollment->enrollment_id]))
                    <div class="att-risk">
                        <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                        Last allowed absence{{ $absenceRisk[$enrollment->enrollment_id]['package'] ? ' · Package' : '' }}
                    </div>
                    @endif
                </div>

                @if($isRestricted || !$isOpen)
                    <span style="display:inline-flex;align-items:center;gap:6px;padding:8px 16px;font-size:11px;letter-spacing:1px;text-transform:uppercase;border-radius:8px;
                        {{ $isRestricted ? 'color:#DC2626;background:rgba(220,38,38,0.06);border:1px solid rgba(220,38,38,0.2)' : ($existing === 'Present' ? 'color:#1B4FA8;background:rgba(27,79,168,0.08);border:1px solid rgba(27,79,168,0.2)' : 'color:#5A6A85;background:rgba(90,106,133,0.06);border:1px solid rgba(90,106,133,0.15)') }}">
                        {{ $isRestricted ? 'Restricted' : ($existing ?? '—') }}
                    </span>
                    @if(!$isRestricted)
                    <input type="hidden" name="attendance[{{ $enrollment->enrollment_id }}]"
                           value="{{ $existing ?? 'Absent' }}">
                    @endif
                @else
                    <div class="att-toggle" id="toggle_{{ $enrollment->enrollment_id }}">
                        <label style="{{ ($existing ?? 'Absent') === 'Present' ? 'background:#1B4FA8;color:#fff' : 'color:#1B4FA8' }}"
                               onclick="setAttendance({{ $enrollment->enrollment_id }}, 'Present', this)">
                            <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                            Present
                        </label>
                        <div class="divider"></div>
                        <label style="{{ ($existing ?? 'Absent') === 'Absent' ? 'background:#DC2626;color:#fff' : 'color:#DC2626' }}"
                               onclick="setAttendance({{ $enrollment->enrollment_id }}, 'Absent', this)">
                            <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                            Absent
                        </label>
                        <input type="hidden" name="attendance[{{ $enrollment->enrollment_id }}]"
                               id="att_{{ $enrollment->enrollment_id }}"
                               value="{{ $existing ?? 'Absent' }}">
                    </div>
                @endif
            </div>
            @empty
            <div style="padding:40px;text-align:center;color:#93A3BC;font-size:12px">No students enrolled</div>
            @endforelse

            @if($isOpen)
            <div class="submit-wrap">
                <button type="submit" class="btn-submit">Save Attendance</button>
            </div>
            @endif
        </form>
    </div>

</div>

@if($isOpen)
<div id="riskModal" class="risk-overlay">
    <div class="risk-box">
        <div class="risk-head">
            <div class="risk-icon">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#DC2626" stroke-width="2"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
            </div>
            <div class="risk-eyebrow">Absence Limit</div>
            <div class="risk-title">Confirm Absence</div>
        </div>
        <div class="risk-list" id="riskList"></div>
        <div class="risk-foot">
            <button type="button" class="risk-cancel" onclick="closeRiskModal()">Go Back</button>
            <button type="button" class="risk-ok" onclick="submitWithRisk()">Save Anyway</button>
        </div>
    </div>
</div>

<script>
const ABSENCE_RISK = @json($absenceRisk ?? []);
let riskConfirmed = false;

function riskMessage(r) {
    if (r.package && r.units > 0) {
        return 'This is their last allowed absence. They will be removed from this level and will repeat it from the start. One level will be used from their package.';
    }
    if (r.package) {
        return 'This is their last allowed absence. They will be removed from this level. They have no package levels left, so Customer Service will follow up.';
    }
    return 'This is their last allowed absence. They will be removed from this course.';
}

function confirmAbsenceRisk(e) {
    if (riskConfirmed) return true;
    const flagged = Object.keys(ABSENCE_RISK).filter(function (id) {
        const input = document.getElementById('att_' + id);
        return input && input.value === 'Absent';
    });
    if (!flagged.length) return true;

    e.preventDefault();
    const list = document.getElementById('riskList');
    list.innerHTML = '';
    flagged.forEach(function (id) {
        const r = ABSENCE_RISK[id];
        const item = document.createElement('div');
        item.className = 'risk-item';
        const name = document.createElement('div');
        name.className = 'risk-name';
        name.textContent = r.name;
        const msg = document.createElement('div');
        msg.className = 'risk-msg';
        msg.textContent = riskMessage(r);
        item.appendChild(name);
        item.appendChild(msg);
        list.appendChild(item);
    });
    document.getElementById('riskModal').style.display = 'flex';
    return false;
}

function closeRiskModal() {
    document.getElementById('riskModal').style.display = 'none';
}

function submitWithRisk() {
    riskConfirmed = true;
    closeRiskModal();
    const form = document.getElementById('attForm');
    if (form.requestSubmit) { form.requestSubmit(); } else { form.submit(); }
}

document.getElementById('riskModal').addEventListener('click', function (e) {
    if (e.target === this) closeRiskModal();
});

let seconds = {{ $minutesLeft }} * 60;
const display = document.getElementById('timerDisplay');

function updateTimer() {
    if (seconds <= 0) {
        display.textContent = '00:00';
        document.getElementById('attForm').querySelector('button[type=submit]')?.setAttribute('disabled','true');
        return;
    }
    const m = Math.floor(seconds / 60);
    const s = seconds % 60;
    display.textContent = String(m).padStart(2,'0') + ':' + String(s).padStart(2,'0');
    if (seconds <= 120) display.style.color = '#FFD700';
    seconds--;
    setTimeout(updateTimer, 1000);
}
updateTimer();

function setAttendance(id, status, clickedLabel) {
    document.getElementById('att_' + id).value = status;
    const toggle = document.getElementById('toggle_' + id);
    const labels = toggle.querySelectorAll('label');
    labels.forEach(l => {
        l.style.background = '';
        l.style.color = l === labels[0] ? '#1B4FA8' : '#DC2626';
    });
    clickedLabel.style.background = status === 'Present' ? '#1B4FA8' : '#DC2626';
    clickedLabel.style.color = '#fff';
}

function markAll(status) {
    document.querySelectorAll('[id^="att_"]').forEach(input => {
        const id = input.id.replace('att_','');
        const toggle = document.getElementById('toggle_' + id);
        if (!toggle) return;
        const labels = toggle.querySelectorAll('label');
        labels.forEach(l => {
            l.style.background = '';
            l.style.color = l === labels[0] ? '#1B4FA8' : '#DC2626';
        });
        if (status === 'Present') {
            labels[0].style.background = '#1B4FA8';
            labels[0].style.color = '#fff';
        } else {
            labels[1].style.background = '#DC2626';
            labels[1].style.color = '#fff';
        }
        input.value = status;
    });
}
</script>
@endif
@endsection