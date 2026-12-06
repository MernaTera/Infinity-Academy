@extends('admin.layouts.app')
@section('title', $employee->full_name)

@section('content')
@once
<link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
@endonce

<style>
:root{
    --blue:#1B4FA8;--blue-2:#2D6FDB;--blue-l:rgba(27,79,168,0.10);
    --orange:#F5911E;--orange-dk:#C47010;--orange-l:rgba(245,145,30,0.12);
    --green:#059669;--green-dk:#15803D;--green-l:rgba(5,150,105,0.10);
    --red:#DC2626;--red-l:rgba(220,38,38,0.08);
    --border:rgba(27,79,168,0.08);
    --bg:#F8F6F2;--card:rgba(255,255,255,0.5);
    --glass-bd:rgba(255,255,255,0.6);--glass-sh:0 8px 30px rgba(23,45,90,0.07);
    --text:#16233F;--muted:#5A6A85;--faint:#93A3BC;
}
*{box-sizing:border-box;}
.emp-show{background:var(--bg);min-height:100vh;padding:40px 32px;font-family:'DM Sans',sans-serif;color:var(--text);}
.orb{position:absolute;border-radius:50%;filter:blur(70px);opacity:0.1;z-index:0;pointer-events:none;}
.orb-2{width:300px;height:300px;background:radial-gradient(circle,#1B4FA8,transparent 70%);top:30px;right:1%;}
.orb-3{width:380px;height:380px;background:radial-gradient(circle,#7C3AED,transparent 70%);bottom:-140px;left:35%;}
.page-header{display:flex;align-items:flex-end;justify-content:space-between;margin-bottom:28px;flex-wrap:wrap;gap:12px;}
.page-eyebrow{font-size:10px;letter-spacing:4px;text-transform:uppercase;color:var(--blue);margin-bottom:4px;font-weight:600;}
.page-title{font-family:'Bebas Neue',sans-serif;font-size:34px;letter-spacing:4px;color:var(--text);margin:0;}
.btn-back{display:inline-flex;align-items:center;gap:8px;padding:9px 18px;background:rgba(255,255,255,0.6);-webkit-backdrop-filter:blur(10px);backdrop-filter:blur(10px);border:1px solid var(--glass-bd);border-radius:11px;color:var(--muted);font-size:10px;letter-spacing:2.5px;text-transform:uppercase;text-decoration:none;transition:all 0.3s;}
.btn-back:hover{border-color:var(--blue);color:var(--blue);text-decoration:none;}

.pcard{background:var(--card);-webkit-backdrop-filter:blur(22px) saturate(165%);backdrop-filter:blur(22px) saturate(165%);border:1px solid var(--glass-bd);border-radius:20px;overflow:hidden;margin-bottom:20px;position:relative;box-shadow:var(--glass-sh);}
/* .pcard::before{content:'';position:absolute;top:0;left:0;right:0;height:3px;background:linear-gradient(90deg,transparent,var(--blue),transparent);} */
.pcard-body{padding:22px 28px;}
.pcard-header{padding:20px 28px;border-bottom:1px solid var(--border);background:rgba(255,255,255,0.35);}
.pcard-title{font-family:'Bebas Neue',sans-serif;font-size:15px;letter-spacing:3px;color:var(--text);}

.sec-label{font-size:9px;letter-spacing:4px;text-transform:uppercase;color:var(--muted);margin-bottom:14px;padding-bottom:9px;border-bottom:1px solid rgba(27,79,168,0.1);margin-top:20px;font-weight:600;}
.sec-label:first-child{margin-top:0;}

.stat-grid{display:grid;gap:12px;margin-bottom:0;}
.stat-grid-4{grid-template-columns:repeat(4,1fr);}
.stat-grid-3{grid-template-columns:repeat(3,1fr);}
.stat-grid-5{grid-template-columns:repeat(5,1fr);}
.stat-mini{background:rgba(255,255,255,0.55);border:1px solid var(--glass-bd);border-radius:14px;padding:14px 16px;box-shadow:0 4px 14px rgba(23,45,90,0.04);}
.slabel{font-size:9px;letter-spacing:2px;text-transform:uppercase;color:var(--muted);margin-bottom:5px;font-weight:600;}
.sval{font-family:'Bebas Neue',sans-serif;font-size:24px;color:var(--blue);letter-spacing:1px;line-height:1;}

.role-badge{display:inline-block;font-size:9px;letter-spacing:1px;text-transform:uppercase;padding:3px 9px;border-radius:20px;font-weight:600;}
.role-cs{background:var(--blue-l);color:var(--blue);border:1px solid rgba(27,79,168,0.18);}
.role-teacher{background:var(--green-l);color:var(--green-dk);border:1px solid rgba(5,150,105,0.18);}
.role-sc{background:rgba(124,58,237,0.10);color:#7C3AED;border:1px solid rgba(124,58,237,0.18);}
.role-admin{background:var(--orange-l);color:var(--orange-dk);border:1px solid rgba(245,145,30,0.22);}
.leader-tag{display:inline-flex;align-items:center;gap:4px;font-size:9px;letter-spacing:1px;text-transform:uppercase;padding:3px 9px;border-radius:20px;background:var(--orange-l);color:var(--orange-dk);border:1px solid rgba(245,145,30,0.25);font-weight:600;}
.status-active{display:inline-flex;align-items:center;gap:5px;font-size:10px;color:var(--green-dk);}
.status-inactive{display:inline-flex;align-items:center;gap:5px;font-size:10px;color:var(--red);}
.dot{width:6px;height:6px;border-radius:50%;background:currentColor;}
.prog{background:rgba(27,79,168,0.10);border-radius:3px;height:4px;margin-top:8px;overflow:hidden;}
.prog-fill{height:4px;border-radius:3px;}

.info-pill{display:inline-flex;align-items:center;gap:8px;padding:8px 14px;background:var(--green-l);border:1px solid rgba(5,150,105,0.18);border-radius:12px;}
.info-pill-label{font-size:9px;letter-spacing:1px;text-transform:uppercase;color:var(--muted);}
.info-pill-val{font-size:11px;font-weight:600;color:var(--green-dk);}

.course-row{display:flex;align-items:center;gap:14px;padding:12px 16px;border-bottom:1px solid rgba(27,79,168,0.06);transition:background 0.15s;}
.course-row:last-child{border-bottom:none;}
.course-row:hover{background:rgba(27,79,168,0.04);}
.status-pill{font-size:9px;letter-spacing:1px;text-transform:uppercase;padding:3px 9px;border-radius:20px;border:1px solid;white-space:nowrap;font-weight:600;}

.form-control{width:100%;padding:10px 12px;border:1.5px solid rgba(27,79,168,0.12);border-radius:10px;font-family:'DM Sans',sans-serif;font-size:13px;color:var(--text);background:rgba(255,255,255,0.65);-webkit-backdrop-filter:blur(10px);backdrop-filter:blur(10px);outline:none;transition:border-color 0.2s,box-shadow 0.2s;}
.form-control:focus{border-color:var(--blue);box-shadow:0 0 0 3px rgba(27,79,168,0.08);}
.field-label{font-size:9px;letter-spacing:2px;text-transform:uppercase;color:var(--muted);display:block;margin-bottom:6px;font-weight:600;}
.field-group{display:flex;flex-direction:column;gap:5px;}
.edit-grid{display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:20px;}

.avail-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:10px;}
.avail-card{border:1.5px solid var(--border);border-radius:14px;padding:14px;transition:all 0.2s;background:rgba(255,255,255,0.45);}
.avail-card.has-slot{border-color:rgba(5,150,105,0.3);background:var(--green-l);}
.avail-card-title{font-size:11px;font-weight:600;color:var(--text);margin-bottom:10px;}
.avail-card.has-slot .avail-card-title{color:var(--green-dk);}
.slot-select{width:100%;padding:8px 10px;border:1px solid rgba(27,79,168,0.12);border-radius:8px;font-family:'DM Sans',sans-serif;font-size:11px;color:var(--text);background:rgba(255,255,255,0.7);outline:none;margin-top:6px;}
.slot-select:focus{border-color:var(--blue);}
.slot-card{background:rgba(255,255,255,0.45);border:1px solid rgba(27,79,168,0.1);border-radius:14px;padding:14px 16px;}
.day-label{display:inline-flex;align-items:center;gap:7px;padding:7px 14px;border:1px solid rgba(27,79,168,0.12);border-radius:10px;cursor:pointer;font-size:12px;color:var(--muted);background:rgba(255,255,255,0.65);transition:all 0.2s;user-select:none;}
.day-label:hover{border-color:var(--blue);}
.day-label input{accent-color:#1B4FA8;}
.day-label:has(input:checked){border-color:var(--blue);background:rgba(27,79,168,0.08);color:var(--blue);}

.btn-primary{padding:11px 28px;background:linear-gradient(120deg,var(--blue),var(--blue-2));border:none;border-radius:12px;color:#fff;font-family:'Bebas Neue',sans-serif;font-size:14px;letter-spacing:3px;cursor:pointer;transition:transform 0.2s,box-shadow 0.2s;box-shadow:0 10px 24px rgba(27,79,168,0.28);}
.btn-primary:hover{transform:translateY(-2px);box-shadow:0 14px 30px rgba(27,79,168,0.36);}
.btn-danger-outline{padding:9px 18px;background:rgba(255,255,255,0.5);border:1px solid rgba(220,38,38,0.3);border-radius:11px;color:var(--red);font-size:10px;letter-spacing:2px;text-transform:uppercase;cursor:pointer;transition:all 0.2s;font-family:'DM Sans',sans-serif;font-weight:600;}
.btn-danger-outline:hover{background:var(--red-l);}
.btn-green-outline{padding:9px 18px;background:rgba(255,255,255,0.5);border:1px solid rgba(5,150,105,0.3);border-radius:11px;color:var(--green-dk);font-size:10px;letter-spacing:2px;text-transform:uppercase;cursor:pointer;transition:all 0.2s;font-family:'DM Sans',sans-serif;font-weight:600;}
.btn-green-outline:hover{background:var(--green-l);}

.alert-success{background:var(--green-l);border:1px solid rgba(5,150,105,0.2);color:var(--green-dk);padding:12px 16px;border-radius:12px;margin-bottom:20px;font-size:13px;}
.alert-error{background:var(--red-l);border:1px solid rgba(220,38,38,0.2);color:var(--red);padding:12px 16px;border-radius:12px;margin-bottom:20px;font-size:13px;}
.divider{height:1px;background:var(--border);margin:20px 0;}

@media(max-width:900px){
    .emp-show{padding:18px 14px;}
    .stat-grid-4,.stat-grid-3,.stat-grid-5{grid-template-columns:1fr 1fr;}
    .edit-grid,.avail-grid{grid-template-columns:1fr;}
}

.pw-wrap{position:relative}
.pw-wrap .form-control{padding-right:42px}
.email-addon{display:flex;align-items:stretch}
.email-addon .form-control{border-top-right-radius:0;border-bottom-right-radius:0;flex:1;min-width:0}
.email-addon .email-suffix{display:flex;align-items:center;padding:0 12px;border:1.5px solid rgba(27,79,168,0.12);border-left:none;border-radius:0 10px 10px 0;background:rgba(27,79,168,0.05);color:var(--muted);font-size:13px;white-space:nowrap}
.pw-toggle{position:absolute;right:6px;top:50%;transform:translateY(-50%);width:30px;height:30px;display:grid;place-items:center;background:transparent;border:none;cursor:pointer;color:#93A3BC;border-radius:8px;transition:color 0.2s,background 0.2s}
.pw-toggle:hover{color:#1B4FA8;background:rgba(27,79,168,0.08)}
.pw-toggle .eye-off{display:none}
.pw-toggle.showing .eye-open{display:none}
.pw-toggle.showing .eye-off{display:block}
#empPassword::-ms-reveal,#empPassword::-ms-clear{display:none}

</style>

<div class="emp-show">
    <div class="orb orb-2"></div>
    <div class="orb orb-3"></div>

    <div class="page-header">
        <div>
            <div class="page-eyebrow">Employee Profile</div>
            <h1 class="page-title">{{ $employee->full_name }}</h1>
        </div>
        <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
            @if($employee->teacher)
            <a href="{{ route('admin.teachers.show', $employee->teacher->teacher_id) }}"
            style="display:inline-flex;align-items:center;gap:6px;
                    font-size:10px;color:var(--blue);text-decoration:none;
                    padding:8px 16px;background:var(--blue-l);
                    border:1px solid rgba(27,79,168,0.2);border-radius:4px;
                    letter-spacing:1.5px;text-transform:uppercase;font-weight:600;
                    margin-left:10px;transition:all 0.2s;font-family:'DM Sans',sans-serif;"
            onmouseover="this.style.background='var(--blue)';this.style.color='#fff';"
            onmouseout="this.style.background='var(--blue-l)';this.style.color='var(--blue)';">
                <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                    <circle cx="12" cy="7" r="4"/>
                </svg>
                View Full Teacher Profile
            </a>
            @endif
        <a href="{{ route('admin.employees.index') }}" class="btn-back">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
            Back
        </a>
</div>
    </div>

    @if(session('success'))
    <div class="alert-success">✓ {{ session('success') }}</div>
    @endif
    @if(session('error'))
    <div class="alert-error">{{ session('error') }}</div>
    @endif
    @if($errors->any())
    <div class="alert-error">{{ $errors->first() }}</div>
    @endif
    @if($employee->status === 'Deleted')
    <div class="alert-error">This employee was deleted. Their history stays in the system, but the account can't be edited or used to log in.</div>
    @endif

    @php
        $roleName  = $employee->user?->role?->role_name ?? '—';
        $isCsFamily = in_array($roleName, ['Customer Service', 'CS Leader']);
        $hasShift   = in_array($roleName, ['Customer Service', 'CS Leader', 'Student Care']);
        // A CS Leader is shown with the CS (blue) styling — just tagged "Leader".
        $roleCls   = match($roleName) { 'Customer Service'=>'role-cs', 'CS Leader'=>'role-cs', 'Teacher'=>'role-teacher', 'Student Care'=>'role-sc', 'Admin'=>'role-admin', default=>'role-cs' };
        $avatarBg  = match($roleName) { 'Customer Service'=>'var(--blue-l)', 'CS Leader'=>'var(--blue-l)', 'Teacher'=>'var(--green-l)', 'Student Care'=>'rgba(127,119,221,0.1)', default=>'var(--orange-l)' };
        $avatarClr = match($roleName) { 'Customer Service'=>'var(--blue)', 'CS Leader'=>'var(--blue)', 'Teacher'=>'var(--green)', 'Student Care'=>'#534AB7', default=>'#C47010' };
        $pairLabels= ['sat_tue'=>'Sat & Tue','sun_wed'=>'Sun & Wed','mon_thu'=>'Mon & Thu'];
        $allPairs  = ['sat_tue','sun_wed','mon_thu'];
    @endphp

    <div class="pcard">
        <div style="padding:24px 28px;display:flex;align-items:center;gap:20px;border-bottom:1px solid var(--border);">
            <div style="width:60px;height:60px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-family:'Bebas Neue',sans-serif;font-size:24px;flex-shrink:0;background:{{ $avatarBg }};color:{{ $avatarClr }};">
                {{ strtoupper(substr($employee->full_name, 0, 1)) }}
            </div>
            <div style="flex:1;">
                <div style="font-size:18px;font-weight:600;">{{ $employee->full_name }}</div>
                <div style="font-size:12px;color:var(--muted);margin-top:2px;">{{ $employee->status === 'Deleted' ? 'Deleted account' : ($employee->user?->email ?? '—') }}</div>
                <div style="display:flex;align-items:center;gap:10px;margin-top:8px;flex-wrap:wrap;">

                    <span class="role-badge {{ $roleCls }}">{{ $roleName === 'CS Leader' ? 'Customer Service' : $roleName }}</span>
                    @if($roleName === 'CS Leader')
                        <span class="leader-tag">★ Leader</span>
                    @endif
                    @if($employee->status === 'Active')
                        <span class="status-active"><div class="dot"></div> Active</span>
                    @else
                        <span class="status-inactive"><div class="dot"></div> {{ $employee->status }}</span>
                    @endif
                    <span style="font-size:10px;color:var(--faint);">{{ $employee->branch?->name ?? '—' }}</span>
                </div>
            </div>
            <div style="text-align:right;">
                <div style="font-family:'Bebas Neue',sans-serif;font-size:28px;color:var(--blue);letter-spacing:2px;">{{ $employee->salary ? number_format($employee->salary).' LE' : '—' }}</div>
                <div style="font-size:9px;letter-spacing:2px;text-transform:uppercase;color:var(--faint);">Monthly Salary</div>
                <div style="font-size:10px;color:var(--faint);margin-top:4px;">Hired {{ \Carbon\Carbon::parse($employee->hired_at)->format('d M Y') }}</div>
            </div>
        </div>
        <div class="pcard-body">
            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:16px;">
                <div><div class="slabel" style="font-size:8px;letter-spacing:2px;">Employee ID</div><div style="font-size:13px;font-weight:500;font-family:monospace;">#{{ $employee->employee_id }}</div></div>
                <div><div class="slabel" style="font-size:8px;letter-spacing:2px;">User ID</div><div style="font-size:13px;font-weight:500;font-family:monospace;">#{{ $employee->user_id }}</div></div>
                <div><div class="slabel" style="font-size:8px;letter-spacing:2px;">Last Login</div><div style="font-size:13px;font-weight:500;">{{ $employee->user?->last_login_at ? \Carbon\Carbon::parse($employee->user->last_login_at)->diffForHumans() : 'Never' }}</div></div>
                <div><div class="slabel" style="font-size:8px;letter-spacing:2px;">Account</div><div style="font-size:13px;font-weight:500;">{{ $employee->user?->is_active ? '✓ Active' : '✗ Suspended' }}</div></div>
            </div>
            @if($hasShift && ($employee->work_start_time || $employee->work_end_time))
            <div style="margin-top:16px;padding-top:16px;border-top:1px solid rgba(27,79,168,0.08);">
                <div style="display:inline-flex;align-items:center;gap:8px;padding:8px 16px;border-radius:10px;background:var(--orange-l);">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="var(--orange-dk)" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                    <span style="font-size:9px;letter-spacing:1.5px;text-transform:uppercase;color:var(--faint);">Working Hours</span>
                    <span style="font-family:'Bebas Neue',sans-serif;font-size:18px;color:var(--orange-dk);letter-spacing:1px;">
                        {{ $employee->work_start_time ? \Carbon\Carbon::parse($employee->work_start_time)->format('g:i A') : '—' }}
                        <span style="color:var(--faint);">→</span>
                        {{ $employee->work_end_time ? \Carbon\Carbon::parse($employee->work_end_time)->format('g:i A') : '—' }}
                    </span>
                </div>
            </div>
            @endif
        </div>
    </div>

    @if($isCsFamily && $csData)
    <div class="pcard">
        <div class="pcard-header"><div class="pcard-title">CS Performance — {{ now()->format('F Y') }}</div></div>
        <div class="pcard-body">
            <div class="stat-grid stat-grid-5">
                <div class="stat-mini"><div class="slabel">Target</div><div class="sval" style="color:var(--blue);">{{ number_format($csData['target']) }}</div><div style="font-size:9px;color:var(--faint);margin-top:2px;">LE</div></div>
                <div class="stat-mini"><div class="slabel">Achieved</div><div class="sval" style="color:var(--green);">{{ number_format($csData['achieved']) }}</div><div class="prog"><div class="prog-fill" style="width:{{ $csData['target']>0 ? min(100,round($csData['achieved']/$csData['target']*100)) : 0 }}%;background:var(--green);"></div></div></div>
                <div class="stat-mini"><div class="slabel">Registrations</div><div class="sval">{{ $csData['registrations'] }}</div></div>
                <div class="stat-mini"><div class="slabel">Total Leads</div><div class="sval">{{ $csData['total_leads'] }}</div></div>
                <div class="stat-mini"><div class="slabel">Active Leads</div><div class="sval" style="color:var(--orange);">{{ $csData['active_leads'] }}</div></div>
            </div>
        </div>
    </div>
    @endif

    @if($roleName === 'Teacher' && $teacherData)
    @php
        $availPairs = $employee->teacher?->availability
            ?->map(fn($a) => $a->time_slot_id . ':' . $a->day_of_week)
            ?->toArray() ?? [];
        $timeSlots= \App\Models\Academic\TimeSlot::where('is_active',true)->orderBy('start_time')->get();
    @endphp

    <div class="pcard">
        <div class="pcard-header"><div class="pcard-title">Teacher Overview</div></div>
        <div class="pcard-body">

            <div class="stat-grid stat-grid-4" style="margin-bottom:24px;">
                <div class="stat-mini"><div class="slabel">English Level</div><div class="sval" style="font-size:16px;font-family:'DM Sans',sans-serif;font-weight:600;">{{ $employee->teacher?->englishLevel?->level_name ?? '—' }}</div></div>
                <div class="stat-mini"><div class="slabel">Active Courses</div><div class="sval" style="color:var(--green);">{{ $teacherData['active_courses'] }}</div></div>
                <div class="stat-mini"><div class="slabel">Upcoming Courses</div><div class="sval" style="color:var(--blue);">{{ $teacherData['upcoming_courses'] }}</div></div>
                <div class="stat-mini"><div class="slabel">Active Students</div><div class="sval">{{ $teacherData['total_students'] }}</div></div>
            </div>

            <div class="sec-label">Current Contract</div>
            @if($teacherData['contract'])
            <div class="stat-grid stat-grid-3" style="margin-bottom:24px;">
                <div class="stat-mini">
                    <div class="slabel">Patch</div>
                    <div style="font-size:13px;font-weight:600;color:var(--text);margin-top:4px;">{{ $teacherData['contract']->patch?->name ?? '—' }}</div>
                </div>
                <div class="stat-mini">
                    <div class="slabel">Contract Type</div>
                    <div style="font-size:13px;font-weight:600;color:var(--text);margin-top:4px;">{{ $teacherData['contract']->contractType?->name ?? '—' }}</div>
                    <div style="font-size:10px;color:var(--faint);margin-top:2px;">max {{ $teacherData['contract']->contractType?->max_sessions_allowed ?? '—' }} sessions</div>
                </div>
                <div class="stat-mini">
                    <div class="slabel">Status</div>
                    <div style="font-size:13px;font-weight:600;margin-top:4px;color:{{ $teacherData['contract']->is_active ? 'var(--green)' : 'var(--red)' }};">{{ $teacherData['contract']->is_active ? '✓ Active' : '✗ Inactive' }}</div>
                </div>
            </div>
            @else
            <div style="padding:14px;background:var(--orange-l);border:1px solid rgba(245,145,30,0.2);border-radius:6px;font-size:12px;color:#C47010;margin-bottom:24px;">⚠ No contract assigned for the current patch.</div>
            @endif

            <div class="sec-label">Availability</div>
            @php
                $availByPair = $employee->teacher?->availability?->groupBy('day_of_week') ?? collect();
            @endphp
            <div style="display:flex;flex-direction:column;gap:8px;margin-bottom:24px;">
                @foreach($allPairs as $pair)
                @php $slots = $availByPair->get($pair, collect()); @endphp
                <div style="padding:12px 16px;border-radius:8px;border:1.5px solid {{ $slots->isNotEmpty() ? 'rgba(5,150,105,0.25)' : 'var(--border)' }};background:{{ $slots->isNotEmpty() ? 'var(--green-l)' : 'transparent' }};">
                    <div style="font-size:11px;font-weight:600;color:{{ $slots->isNotEmpty() ? 'var(--green)' : 'var(--faint)' }};margin-bottom:6px;">{{ $pairLabels[$pair] }}</div>
                    @if($slots->isNotEmpty())
                    <div style="display:flex;flex-wrap:wrap;gap:6px;">
                        @foreach($slots as $av)
                        <span style="font-size:10px;color:var(--muted);padding:3px 8px;background:#fff;border-radius:3px;border:1px solid rgba(5,150,105,0.15);">
                            {{ $av->timeSlot?->name ?? '—' }}
                            @if($av->timeSlot) · {{ \Carbon\Carbon::parse($av->timeSlot->start_time)->format('g:i A') }}–{{ \Carbon\Carbon::parse($av->timeSlot->end_time)->format('g:i A') }}@endif
                        </span>
                        @endforeach
                    </div>
                    @else
                    <div style="font-size:10px;color:var(--faint);">Not available</div>
                    @endif
                </div>
                @endforeach
            </div>

            <div class="sec-label">Assigned Courses</div>
            @if($teacherData['assigned_courses']->isNotEmpty())
            <div style="border:1px solid var(--border);border-radius:8px;overflow:hidden;">
                @foreach($teacherData['assigned_courses'] as $ci)
                @php $sc = match($ci->status) { 'Active'=>'var(--green)', 'Upcoming'=>'var(--blue)', 'Pending_Approval'=>'#C47010', default=>'var(--faint)' }; @endphp
                <div class="course-row">
                    <div style="width:7px;height:7px;border-radius:50%;background:{{ $sc }};flex-shrink:0;"></div>
                    <div style="flex:1;min-width:0;">
                        <div style="font-size:13px;font-weight:500;">{{ $ci->courseTemplate?->name ?? '—' }}@if($ci->level) <span style="font-size:10px;color:var(--faint);">· {{ $ci->level->name }}</span>@endif</div>
                        <div style="font-size:10px;color:var(--faint);margin-top:3px;display:flex;gap:10px;flex-wrap:wrap;">
                            <span>{{ $ci->patch?->name ?? '—' }}</span>
                            @foreach($ci->instanceSchedules as $sch)<span>{{ $pairLabels[$sch->day_of_week] ?? $sch->day_of_week }}{{ $sch->start_time ? ' · '.\Carbon\Carbon::parse($sch->start_time)->format('g:i A') : '' }}</span>@endforeach
                            <span>{{ $ci->total_hours }} hrs · {{ $ci->type }}</span>
                        </div>
                    </div>
                    <span class="status-pill" style="color:{{ $sc }};border-color:{{ $sc }}20;background:{{ $sc }}10;">{{ str_replace('_',' ',$ci->status) }}</span>
                </div>
                @endforeach
            </div>
            @else
            <div style="font-size:12px;color:var(--faint);padding:10px 0;">No courses assigned yet.</div>
            @endif

        </div>
    </div>
    @endif

    @if($employee->status !== 'Deleted')
    <div class="pcard">
        <div class="pcard-header">
            <div class="pcard-title">Edit Employee</div>
        </div>
        <div class="pcard-body">
            <form method="POST" action="{{ route('admin.employees.update-all', $employee->employee_id) }}" autocomplete="off">
                @csrf @method('PATCH')
                <input type="hidden" name="target_month" value="{{ now()->format('Y-m') }}">
                <input type="hidden" name="role_name"   value="{{ $roleName }}">

                <div class="sec-label">Basic Information</div>
                <div class="edit-grid">
                    <div class="field-group">
                        <label class="field-label">Full Name</label>
                        <input type="text" name="full_name" value="{{ $employee->full_name }}" class="form-control" required>
                    </div>
                    @if($employee->user)
                    <div class="field-group">
                        <label class="field-label">Email</label>
                        <div class="email-addon">
                            <input type="text" name="email" value="{{ \App\Support\StaffEmail::local(old('email', $employee->user?->email)) }}" class="form-control" required autocomplete="off" autocapitalize="none" spellcheck="false" oninput="if (this.value.includes('@')) this.value = this.value.split('@')[0]">
                            <span class="email-suffix">{{ \App\Support\StaffEmail::suffix() }}</span>
                        </div>
                    </div>
                    @endif
                    <div class="field-group">
                        <label class="field-label">Salary (LE)</label>
                        <input type="number" name="salary" value="{{ $employee->salary }}" class="form-control" min="0" step="0.01">
                    </div>
                    @if($hasShift)
                    <div class="field-group">
                        <label class="field-label">Shift Start</label>
                        <input type="time" name="work_start_time" value="{{ $employee->work_start_time ? \Carbon\Carbon::parse($employee->work_start_time)->format('H:i') : '' }}" class="form-control">
                    </div>
                    <div class="field-group">
                        <label class="field-label">Shift End</label>
                        <input type="time" name="work_end_time" value="{{ $employee->work_end_time ? \Carbon\Carbon::parse($employee->work_end_time)->format('H:i') : '' }}" class="form-control">
                    </div>
                    @endif
                    <div class="field-group">
                        <label class="field-label">New Password (Optional)</label>
                        <div class="pw-wrap">
                            <input type="password" name="new_password" id="empPassword" class="form-control" placeholder="Change current password" autocomplete="new-password" readonly onfocus="this.removeAttribute('readonly')">
                            <button type="button" class="pw-toggle" id="empPwToggle" onclick="toggleEmpPassword()" aria-label="Show password">
                                <svg class="eye-open" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                <svg class="eye-off" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>
                            </button>
                        </div>
                    </div>
                </div>

                @if($roleName === 'Teacher')
                <div class="sec-label">Teacher Settings</div>
                <div class="edit-grid" style="margin-bottom:20px;">
                    <div class="field-group">
                        <label class="field-label">English Level</label>
                        <select name="english_level_id" class="form-control">
                            <option value="">— Select —</option>
                            @foreach(\App\Models\Academic\EnglishLevel::all() as $lvl)
                            <option value="{{ $lvl->english_level_id }}" {{ $employee->teacher?->english_level_id == $lvl->english_level_id ? 'selected' : '' }}>
                                {{ $lvl->level_name }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="sec-label">Contract Assignment</div>
                <div style="font-size:11px;color:var(--muted);margin:-4px 0 12px;">
                    @if(!empty($teacherData['contract']))
                        Current: <strong>{{ $teacherData['contract']->contractType?->name ?? '—' }}</strong> since {{ $teacherData['contract']->patch?->name ?? '—' }}. Leave both on "No Change" to keep it.
                    @else
                        No contract yet. Choose a contract type and a patch to assign one.
                    @endif
                </div>
                <div class="edit-grid" style="margin-bottom:20px;">
                    <div class="field-group">
                        <label class="field-label">Contract Type</label>
                        <select name="contract_type_id" class="form-control" autocomplete="off">
                            <option value="">— No Change —</option>
                            @foreach(\App\Models\HR\ContractType::where('is_active',true)->get() as $ct)
                            <option value="{{ $ct->contract_type_id }}" {{ old('contract_type_id') == $ct->contract_type_id ? 'selected' : '' }}>
                                {{ $ct->name }} (max {{ $ct->max_sessions_allowed }} sessions)
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="field-group">
                        <label class="field-label">Patch</label>
                        <select name="patch_id" class="form-control" autocomplete="off">
                            <option value="">— No Change —</option>
                            @foreach(\App\Models\Academic\Patch::whereIn('status',['Active','Upcoming'])->get() as $p)
                            <option value="{{ $p->patch_id }}" {{ old('patch_id') == $p->patch_id ? 'selected' : '' }}>
                                {{ $p->name }} ({{ $p->status }})
                            </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="sec-label">Teaching Availability</div>
                <div class="avail-grid" style="margin-bottom:20px;">
                <div style="display:flex;flex-direction:column;gap:10px">
                    @foreach($timeSlots as $slot)
                    <div class="slot-card">
                        <div style="margin-bottom:10px">
                            <span style="font-weight:600;color:#16233F;font-size:13px">{{ $slot->name }}</span>
                            <span style="font-size:11px;color:#5A6A85;margin-left:8px">
                                {{ \Carbon\Carbon::parse($slot->start_time)->format('g:i A') }} – {{ \Carbon\Carbon::parse($slot->end_time)->format('g:i A') }}
                            </span>
                        </div>
                        <div style="display:flex;gap:10px;flex-wrap:wrap">
                            @foreach($pairLabels as $day => $label)
                            <label class="day-label">
                                <input type="checkbox"
                                    name="availability[]"
                                    value="{{ $slot->time_slot_id }}:{{ $day }}"
                                    {{ in_array($slot->time_slot_id . ':' . $day, $availPairs) ? 'checked' : '' }}>
                                {{ $label }}
                            </label>
                            @endforeach
                        </div>
                    </div>
                    @endforeach
                </div>
                </div>
                @endif

                @if($isCsFamily)
                <div class="sec-label">Monthly Target</div>
                <div class="edit-grid" style="margin-bottom:20px;">
                    <div class="field-group">
                        <label class="field-label">Target Amount (LE) — {{ now()->format('M Y') }}</label>
                        <input type="number" name="target_amount" value="{{ $csData['target'] ?? '' }}" placeholder="e.g. 15000" step="0.01" min="0" class="form-control">
                    </div>
                </div>
                @endif

                <div class="divider"></div>
                    @if($isCsFamily)
                    <div style="margin-top:16px;padding:14px 16px;border:1px solid rgba(27,79,168,0.15);border-radius:8px;background:rgba(27,79,168,0.03)">
                        <label style="display:flex;align-items:center;gap:10px;cursor:pointer;font-size:13px;color:#16233F">
                            <input type="checkbox" name="is_cs_leader" value="1"
                                {{ $roleName === 'CS Leader' ? 'checked' : '' }}
                                style="width:16px;height:16px;accent-color:#1B4FA8">
                            <span>
                                <strong>CS Leader</strong>
                                <span style="display:block;font-size:11px;color:#5A6A85;margin-top:2px">
                                    Team oversight over the branch's CS (team sales + all leads). Uncheck to make them a regular CS.
                                </span>
                            </span>
                        </label>
                    </div>
                    @endif
                <div class="divider"></div>

                <div style="display:flex;align-items:center;gap:12px;flex-wrap:wrap;">
                    <button type="submit" class="btn-primary">Save All Changes</button>
                </div>
            </form>

            <div class="divider"></div>
            <form method="POST" action="{{ route('admin.employees.toggle', $employee->employee_id) }}" style="display:inline;">
                @csrf @method('PATCH')
                <button type="submit" class="{{ $employee->status === 'Active' ? 'btn-danger-outline' : 'btn-green-outline' }}">
                    {{ $employee->status === 'Active' ? '⊗ Deactivate Account' : '✓ Activate Account' }}
                </button>
            </form>
            <button type="button" class="btn-danger-outline btn-delete" style="margin-left:8px;" onclick="openEmployeeDelete({{ $employee->employee_id }})">Delete Employee</button>
        </div>
    </div>
    @endif

</div>

@include('admin.employees.partials.delete-modal')

<script>
function toggleEmpPassword() {
    const input = document.getElementById('empPassword');
    const btn   = document.getElementById('empPwToggle');
    const show  = input.type === 'password';
    input.type  = show ? 'text' : 'password';
    btn.classList.toggle('showing', show);
    btn.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
}
function toggleAvailCard(pair, checked) {
    const select = document.getElementById(`slot_select_${pair}`);
    const card   = document.getElementById(`avail_card_${pair}`);
    const empty  = document.getElementById(`slot_empty_${pair}`);
    if (checked) {
        if (select) select.style.display = 'block';
        if (empty)  empty.style.display  = 'none';
        card?.classList.add('has-slot');
    } else {
        if (select) select.style.display = 'none';
        if (empty)  empty.style.display  = 'block';
        card?.classList.remove('has-slot');
    }
}
</script>
@endsection
