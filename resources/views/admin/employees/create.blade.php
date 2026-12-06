@extends('admin.layouts.app')
@section('title', 'New Employee')

@section('content')
@once
<link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
@endonce

<style>
:root{--blue:#1B4FA8;--blue-2:#2D6FDB;--orange:#F5911E;--orange-dk:#C47010;--text:#16233F;--muted:#5A6A85;--faint:#93A3BC;--card:rgba(255,255,255,0.5);--glass-bd:rgba(255,255,255,0.6);--glass-sh:0 8px 30px rgba(23,45,90,0.07);--bg:#F8F6F2;}
.create-page{background:var(--bg);min-height:100vh;padding:40px 32px;font-family:'DM Sans',sans-serif;color:var(--text);position:relative;overflow:hidden;}
.orb{position:absolute;border-radius:50%;filter:blur(70px);opacity:0.1;z-index:0;pointer-events:none}
.orb-2{width:300px;height:300px;background:radial-gradient(circle,#1B4FA8,transparent 70%);top:30px;right:1%}
.orb-3{width:380px;height:380px;background:radial-gradient(circle,#7C3AED,transparent 70%);bottom:-140px;left:35%}
.page-header{display:flex;align-items:flex-end;justify-content:space-between;margin-bottom:28px;flex-wrap:wrap;gap:12px}
.page-eyebrow{font-size:10px;letter-spacing:4px;text-transform:uppercase;color:var(--blue);margin-bottom:4px;font-weight:600}
.page-title{font-family:'Bebas Neue',sans-serif;font-size:34px;letter-spacing:4px;color:var(--text);margin:0}
.btn-back{display:inline-flex;align-items:center;gap:8px;padding:9px 18px;background:rgba(255,255,255,0.6);-webkit-backdrop-filter:blur(10px);backdrop-filter:blur(10px);border:1px solid var(--glass-bd);border-radius:11px;color:var(--muted);font-size:10px;letter-spacing:2.5px;text-transform:uppercase;text-decoration:none;transition:all 0.3s}
.btn-back:hover{border-color:var(--blue);color:var(--blue);text-decoration:none}
.form-card{max-width:860px;background:var(--card);-webkit-backdrop-filter:blur(22px) saturate(165%);backdrop-filter:blur(22px) saturate(165%);border:1px solid var(--glass-bd);border-radius:20px;overflow:hidden;position:relative;box-shadow:var(--glass-sh)}
/* .form-card::before{content:'';position:absolute;top:0;left:0;right:0;height:3px;background:linear-gradient(90deg,transparent,var(--blue),transparent)} */
.form-body{padding:28px 32px}
.sec-label{font-size:9px;letter-spacing:4px;text-transform:uppercase;color:var(--muted);margin-bottom:14px;padding-bottom:9px;border-bottom:1px solid rgba(27,79,168,0.1);margin-top:4px;font-weight:600}
.form-grid{display:grid;grid-template-columns:1fr 1fr;gap:14px 20px;margin-bottom:20px}
.form-field{display:flex;flex-direction:column;gap:5px}
.form-label{font-size:9px;letter-spacing:2px;text-transform:uppercase;color:var(--muted);font-weight:600}
.req{color:var(--orange);margin-left:2px}
.form-control{width:100%;padding:10px 12px;border:1px solid rgba(27,79,168,0.12);border-radius:10px;font-family:'DM Sans',sans-serif;font-size:13px;color:var(--text);background:rgba(255,255,255,0.65);-webkit-backdrop-filter:blur(10px);backdrop-filter:blur(10px);outline:none;box-sizing:border-box;appearance:none}
.form-control:focus{border-color:var(--blue);box-shadow:0 0 0 3px rgba(27,79,168,0.08)}
.form-divider{height:1px;background:rgba(27,79,168,0.08);margin:20px 0}
.form-footer{padding:20px 32px;border-top:1px solid rgba(27,79,168,0.08);display:flex;gap:10px;justify-content:flex-end}
.btn-submit{padding:11px 28px;background:linear-gradient(120deg,var(--blue),var(--blue-2));border:none;border-radius:12px;color:#fff;font-family:'Bebas Neue',sans-serif;font-size:14px;letter-spacing:4px;cursor:pointer;position:relative;overflow:hidden;transition:transform 0.2s,box-shadow 0.2s;box-shadow:0 10px 24px rgba(27,79,168,0.28)}
.btn-submit::before{display:none}
.btn-submit:hover::before{transform:none}
.btn-submit:hover{color:#fff;transform:translateY(-2px);box-shadow:0 14px 30px rgba(27,79,168,0.36)}
.btn-cancel{padding:10px 20px;background:rgba(255,255,255,0.6);border:1px solid var(--glass-bd);border-radius:11px;color:var(--muted);font-family:'DM Sans',sans-serif;font-size:10px;letter-spacing:3px;text-transform:uppercase;text-decoration:none;transition:all 0.2s}
.btn-cancel:hover{border-color:rgba(27,79,168,0.3);color:var(--blue);text-decoration:none}
.slot-card{background:rgba(255,255,255,0.45);border:1px solid rgba(27,79,168,0.1);border-radius:14px;padding:14px 16px}
.day-label{display:inline-flex;align-items:center;gap:7px;padding:7px 14px;border:1px solid rgba(27,79,168,0.12);border-radius:10px;cursor:pointer;font-size:12px;color:var(--muted);background:rgba(255,255,255,0.65);transition:all 0.2s;user-select:none}
.day-label:hover{border-color:var(--blue)}
.day-label input{accent-color:#1B4FA8}
.day-label input:checked ~ *{color:var(--blue)}
@media(max-width:680px){.form-grid{grid-template-columns:1fr}.create-page{padding:18px 14px}.form-body{padding:18px 20px}}

.email-addon{display:flex;align-items:stretch}
.email-addon .form-control{border-top-right-radius:0;border-bottom-right-radius:0;flex:1;min-width:0}
.email-addon .email-suffix{display:flex;align-items:center;padding:0 12px;border:1px solid rgba(27,79,168,0.12);border-left:none;border-radius:0 10px 10px 0;background:rgba(27,79,168,0.05);color:var(--muted);font-size:13px;white-space:nowrap}
.pw-wrap{position:relative}
.pw-wrap .form-control{padding-right:42px}
.pw-toggle{position:absolute;right:6px;top:50%;transform:translateY(-50%);width:30px;height:30px;display:grid;place-items:center;background:transparent;border:none;cursor:pointer;color:#93A3BC;border-radius:8px;transition:color 0.2s,background 0.2s}
.pw-toggle:hover{color:#1B4FA8;background:rgba(27,79,168,0.08)}
.pw-toggle .eye-off{display:none}
.pw-toggle.showing .eye-open{display:none}
.pw-toggle.showing .eye-off{display:block}
#empPassword::-ms-reveal,#empPassword::-ms-clear{display:none}

</style>

<div class="create-page">
    <div class="orb orb-2"></div>
    <div class="orb orb-3"></div>
    <div class="page-header">
        <div>
            <div class="page-eyebrow">Admin Panel</div>
            <h1 class="page-title">New Employee</h1>
        </div>
        <a href="{{ route('admin.employees.index') }}" class="btn-back">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
            Back
        </a>
    </div>

    @if($errors->any())
    <div style="background:rgba(220,38,38,0.06);border:1px solid rgba(220,38,38,0.15);color:#DC2626;padding:12px 16px;border-radius:4px;margin-bottom:20px;font-size:13px;max-width:860px">
        @foreach($errors->all() as $e)<div>• {{ $e }}</div>@endforeach
    </div>
    @endif

    <div class="form-card">
        <form method="POST" action="{{ route('admin.employees.store') }}" onsubmit="return validateForm()" autocomplete="off">
            @csrf
            <div class="form-body">

                <div class="sec-label">Account Information</div>
                <div class="form-grid">
                    <div class="form-field">
                        <label class="form-label">Full Name <span class="req">*</span></label>
                        <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                    </div>
                    <div class="form-field">
                        <label class="form-label">Email <span class="req">*</span></label>
                        <div class="email-addon">
                            <input type="text" name="email" class="form-control" value="{{ \App\Support\StaffEmail::local(old('email')) }}" placeholder="email name" required autocomplete="off" autocapitalize="none" spellcheck="false" readonly onfocus="this.removeAttribute('readonly')" oninput="if (this.value.includes('@')) this.value = this.value.split('@')[0]">
                            <span class="email-suffix">{{ \App\Support\StaffEmail::suffix() }}</span>
                        </div>
                    </div>
                    <div class="form-field">
                        <label class="form-label">Password <span class="req">*</span></label>
                        <div class="pw-wrap">
                            <input type="password" name="password" id="empPassword" class="form-control" required autocomplete="new-password" readonly onfocus="this.removeAttribute('readonly')">
                            <button type="button" class="pw-toggle" id="empPwToggle" onclick="toggleEmpPassword()" aria-label="Show password">
                                <svg class="eye-open" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                <svg class="eye-off" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>
                            </button>
                        </div>
                    </div>
                    <div class="form-field">
                        <label class="form-label">Role <span class="req">*</span></label>
                        <select name="role_id" id="roleSelect" class="form-control" onchange="onRoleChange()" required>
                            <option value="">— Select Role —</option>
                            @foreach($roles as $role)
                            <option value="{{ $role->role_id }}" data-name="{{ $role->role_name }}"
                                {{ old('role_id') == $role->role_id ? 'selected' : '' }}>
                                {{ $role->role_name }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="form-divider"></div>

                <div class="sec-label">Employment Details</div>
                <div class="form-grid">
                    <div class="form-field">
                        <label class="form-label">Branch <span class="req">*</span></label>
                        <select name="branch_id" class="form-control" required>
                            <option value="">— Select Branch —</option>
                            @foreach($branches as $b)
                            <option value="{{ $b->branch_id }}" {{ old('branch_id') == $b->branch_id ? 'selected' : '' }}>
                                {{ $b->name }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-field">
                        <label class="form-label">Salary (LE/month)</label>
                        <input type="number" name="salary" class="form-control" value="{{ old('salary') }}" placeholder="e.g. 8000">
                    </div>
                </div>

                <div id="workHoursSection" style="display:none">
                    <div style="margin:8px 0 14px;padding-top:14px;border-top:1px solid rgba(27,79,168,0.08);">
                        <div style="font-size:10px;letter-spacing:2px;text-transform:uppercase;color:#F5911E;font-weight:600;margin-bottom:10px;">Working Hours</div>
                        <div class="form-row">
                            <div class="form-field">
                                <label class="form-label">Shift Start</label>
                                <input type="time" name="work_start_time" class="form-control" value="{{ old('work_start_time') }}">
                            </div>
                            <div class="form-field">
                                <label class="form-label">Shift End</label>
                                <input type="time" name="work_end_time" class="form-control" value="{{ old('work_end_time') }}">
                            </div>
                        </div>
                    </div>
                </div>

                <div id="teacherSection" style="display:none">
                    <div class="form-divider"></div>
                    <div class="sec-label">Teacher Details</div>
                    <div class="form-grid">
                        <div class="form-field">
                            <label class="form-label">English Level <span class="req">*</span></label>
                            <select name="english_level_id" class="form-control">
                                <option value="">— Select Level —</option>
                                @foreach($englishLevels as $lvl)
                                <option value="{{ $lvl->english_level_id }}">{{ $lvl->level_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-field">
                            <label class="form-label">Contract Type</label>
                            <select name="contract_type_id" id="contractTypeSelect" class="form-control" onchange="fillMaxSessions()">
                                <option value="" data-max="">— Select —</option>
                                @foreach($contractTypes as $ct)
                                <option value="{{ $ct->contract_type_id }}" data-max="{{ $ct->max_sessions_allowed }}">
                                    {{ $ct->name }} (max {{ $ct->max_sessions_allowed }} sessions)
                                </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-field">
                            <label class="form-label">Max Sessions / Patch</label>
                            <input type="number" name="max_sessions" id="maxSessionsInput" class="form-control"
                                   readonly placeholder="Auto from contract type" min="1"
                                   style="background:rgba(27,79,168,0.03);cursor:not-allowed;color:#5A6A85">
                        </div>
                        <div class="form-field">
                            <label class="form-label">Assign to Patch</label>
                            <select name="patch_id" class="form-control">
                                <option value="">— Select Patch —</option>
                                @foreach($patches as $p)
                                <option value="{{ $p->patch_id }}">{{ $p->name }} ({{ $p->status }})</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="form-divider"></div>
                    <div class="sec-label">Availability — Teaching Slots</div>
                    <div style="font-size:11px;color:#5A6A85;margin-bottom:14px">
                        Select which day pairs this teacher is available for each time slot.
                    </div>

                    @php
                        $dayPairs = ['sat_tue' => 'Sat & Tue', 'sun_wed' => 'Sun & Wed', 'mon_thu' => 'Mon & Thu'];
                    @endphp

                    <div style="display:flex;flex-direction:column;gap:10px">
                        @foreach($timeSlots as $slot)
                        <div class="slot-card">
                            <div style="margin-bottom:10px">
                                <span style="font-weight:600;color:#16233F;font-size:13px">{{ $slot->name }}</span>
                                <span style="font-size:11px;color:#5A6A85;margin-left:8px">
                                    {{ \Carbon\Carbon::parse($slot->start_time)->format('g:i A') }} – {{ \Carbon\Carbon::parse($slot->end_time)->format('g:i A') }}
                                </span>
                                <span style="font-size:9px;letter-spacing:1px;text-transform:uppercase;color:#93A3BC;margin-left:8px">
                                    {{ $slot->slot_type }}
                                </span>
                            </div>
                            <div style="display:flex;gap:10px;flex-wrap:wrap">
                                @foreach($dayPairs as $day => $label)
                                <label class="day-label" id="lbl-{{ $slot->time_slot_id }}-{{ $day }}">
                                    <input type="checkbox"
                                           name="availability[]"
                                           value="{{ $slot->time_slot_id }}:{{ $day }}"
                                           onchange="styleLabel(this)">
                                    {{ $label }}
                                </label>
                                @endforeach
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <div id="csSection" style="display:none">
                    <div class="form-divider"></div>
                    <div class="sec-label">CS Target (Current Patch)</div>
                    <div class="form-grid">
                        <div class="form-field">
                            <label class="form-label">Monthly Target (LE)</label>
                            <input type="number" name="target_amount" class="form-control" placeholder="e.g. 20000">
                        </div>
                        <div class="form-field">
                            <label class="form-label">Assign to Patch</label>
                            <select name="cs_patch_id" class="form-control">
                                <option value="">— Select Patch —</option>
                                @foreach($patches as $p)
                                <option value="{{ $p->patch_id }}">{{ $p->name }} ({{ $p->status }})</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

            </div>
            <div class="form-footer">
                <a href="{{ route('admin.employees.index') }}" class="btn-cancel">Cancel</a>
                <button type="submit" class="btn-submit">Create Employee</button>
            </div>
        </form>
    </div>
</div>

<script>
function toggleEmpPassword() {
    const input = document.getElementById('empPassword');
    const btn   = document.getElementById('empPwToggle');
    const show  = input.type === 'password';
    input.type  = show ? 'text' : 'password';
    btn.classList.toggle('showing', show);
    btn.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
}
function onRoleChange() {
    const sel      = document.getElementById('roleSelect');
    const roleName = sel.options[sel.selectedIndex]?.dataset.name ?? '';
    const isCsRole = (roleName === 'Customer Service' || roleName === 'CS Leader');
    document.getElementById('teacherSection').style.display = roleName === 'Teacher' ? 'block' : 'none';
    document.getElementById('csSection').style.display      = isCsRole ? 'block' : 'none';
    document.getElementById('workHoursSection').style.display = (isCsRole || roleName === 'Student Care') ? 'block' : 'none';
}

function fillMaxSessions() {
    const sel   = document.getElementById('contractTypeSelect');
    const max   = sel.options[sel.selectedIndex]?.dataset.max ?? '';
    document.getElementById('maxSessionsInput').value = max;
}

function styleLabel(checkbox) {
    const label = checkbox.closest('label');
    if (checkbox.checked) {
        label.style.borderColor = '#1B4FA8';
        label.style.background  = 'rgba(27,79,168,0.05)';
        label.style.color       = '#1B4FA8';
    } else {
        label.style.borderColor = 'rgba(27,79,168,0.12)';
        label.style.background  = '#fff';
        label.style.color       = '#4A5A7A';
    }
}
function validateForm() {
    const teacherSection = document.getElementById('teacherSection');
    if (teacherSection.style.display === 'none') return true; // مش teacher → مش محتاج

    const checked = document.querySelectorAll('input[name="availability[]"]:checked');
    if (checked.length === 0) {
        let err = document.getElementById('availabilityError');
        if (!err) {
            err = document.createElement('div');
            err.id = 'availabilityError';
            err.style.cssText = 'color:#DC2626;font-size:11px;padding:10px 14px;background:rgba(220,38,38,0.06);border:1px solid rgba(220,38,38,0.15);border-radius:4px;margin-top:10px';
            err.textContent = '⚠ Please select at least one availability slot.';
            document.querySelector('.slot-card')?.closest('div[style]')?.after(err);
        }
        err.scrollIntoView({ behavior: 'smooth', block: 'center' });
        return false;
    }
    return true;
}

onRoleChange();
</script>
@endsection