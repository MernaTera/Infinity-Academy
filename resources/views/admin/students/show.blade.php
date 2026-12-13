@extends(auth()->user()->panelLayout())
@section('title', 'Student Profile')

@section('content')
@once
<link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
@endonce

<style>
:root{
    --blue:#1B4FA8; --blue-2:#2D6FDB; --blue-dk:#12305F; --blue-l:rgba(27,79,168,0.06);
    --orange:#12305F; --orange-l:rgba(27,79,168,0.06);
    --green:#2D6FDB; --green-l:rgba(45,111,219,0.08);
    --red:#5A6A85; --red-l:rgba(90,106,133,0.08);
    --purple:#2D6FDB; --purple-l:rgba(45,111,219,0.08);
    --border:rgba(255,255,255,0.6); --line:rgba(27,79,168,0.08);
    --bg:#F8F6F2; --card:rgba(255,255,255,0.72);
    --text:#16233F; --muted:#5A6A85; --faint:#93A3BC;
    --glass-sh:0 12px 34px -14px rgba(23,45,90,0.2);
}
*{box-sizing:border-box;}
.sp-page{
    min-height:100vh; padding:40px 32px 52px; font-family:'DM Sans',sans-serif; color:var(--text);
    background:#F8F6F2;
}
    .orb { position:absolute; border-radius:50%; filter:blur(70px); opacity:0.1; z-index:0; pointer-events:none; }
    .orb-2 { width:300px; height:300px; background:radial-gradient(circle,#1B4FA8,transparent 70%); top:30px; right:1%; }
    .orb-3 { width:380px; height:380px; background:radial-gradient(circle,#7C3AED,transparent 70%); bottom:-140px; left:35%; }

.page-eyebrow{font-size:10px;letter-spacing:4px;text-transform:uppercase;color:var(--blue);margin-bottom:4px;}
.page-title{font-family:'Bebas Neue',sans-serif;font-size:34px;letter-spacing:4px;color:var(--blue);margin:0;}
.page-header{display:flex;align-items:flex-end;justify-content:space-between;margin-bottom:28px;flex-wrap:wrap;gap:12px;}
.btn-back{display:inline-flex;align-items:center;gap:8px;padding:9px 18px;border:1px solid var(--border);border-radius:11px;color:var(--muted);font-size:10px;letter-spacing:2px;text-transform:uppercase;text-decoration:none;background:rgba(255,255,255,0.5);transition:all 0.2s;}
.btn-back:hover{border-color:var(--blue);color:var(--blue);text-decoration:none;}

.layout{display:grid;grid-template-columns:300px 1fr;gap:20px;align-items:start;}
@media(max-width:1000px){.layout{grid-template-columns:1fr;}}

.card{background:var(--card);-webkit-backdrop-filter:blur(20px) saturate(150%);backdrop-filter:blur(20px) saturate(150%);border:1px solid var(--border);border-radius:18px;overflow:hidden;margin-bottom:16px;position:relative;box-shadow:var(--glass-sh);}
/* .card::before{content:'';position:absolute;top:0;left:0;right:0;height:3px;background:linear-gradient(90deg,transparent,var(--blue-2),var(--blue),transparent);} */
.card-header{padding:14px 20px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;}
.card-title{font-family:'Bebas Neue',sans-serif;font-size:15px;letter-spacing:3px;color:var(--blue);}
.card-body{padding:18px 20px;}
.sec-label{font-size:9px;letter-spacing:4px;text-transform:uppercase;color:var(--blue);margin-bottom:12px;padding-bottom:8px;border-bottom:1px solid rgba(27,79,168,0.15);display:block;}

.profile-avatar{width:72px;height:72px;border-radius:50%;background:linear-gradient(135deg,var(--blue-l),rgba(27,79,168,0.15));display:flex;align-items:center;justify-content:center;font-family:'Bebas Neue',sans-serif;font-size:28px;color:var(--blue);margin:0 auto 14px;letter-spacing:2px;border:2px solid rgba(27,79,168,0.1);}
.profile-name{font-family:'Bebas Neue',sans-serif;font-size:20px;letter-spacing:2px;color:var(--text);text-align:center;margin-bottom:4px;}
.profile-email{font-size:12px;color:var(--faint);text-align:center;margin-bottom:16px;}

.meta-row{display:flex;justify-content:space-between;align-items:center;padding:8px 0;border-bottom:1px solid rgba(27,79,168,0.06);font-size:12px;}
.meta-row:last-child{border-bottom:none;}
.meta-key{color:var(--faint);font-size:10px;letter-spacing:1px;text-transform:uppercase;}
.meta-val{color:var(--text);font-weight:500;text-align:right;}

.badge{display:inline-flex;align-items:center;gap:4px;font-size:9px;letter-spacing:1px;text-transform:uppercase;padding:3px 8px;border-radius:20px;font-weight:600;}
/* .badge::before{content:'';width:4px;height:4px;border-radius:50%;background:currentColor;flex-shrink:0;} */
.badge-active{color:var(--blue);background:var(--blue-l);border:1px solid rgba(27,79,168,0.2);}
.badge-restricted{color:var(--muted);background:rgba(90,106,133,0.1);border:1px solid rgba(90,106,133,0.2);}
.badge-archived{color:var(--faint);background:rgba(147,163,188,0.12);border:1px solid rgba(147,163,188,0.25);}
.badge-pending_approval{color:var(--blue-2);background:rgba(45,111,219,0.1);border:1px solid rgba(45,111,219,0.22);}
.badge-completed{color:var(--blue);background:var(--blue-l);border:1px solid rgba(27,79,168,0.2);}
.badge-waiting{color:var(--blue-2);background:rgba(45,111,219,0.1);border:1px solid rgba(45,111,219,0.22);}
.badge-cancelled{color:var(--faint);background:rgba(147,163,188,0.1);border:1px solid rgba(147,163,188,0.2);}
.badge-postponed{color:var(--blue-dk);background:rgba(18,48,95,0.08);border:1px solid rgba(18,48,95,0.2);}

.enrollment-card{background:rgba(27,79,168,0.03);border:1px solid rgba(27,79,168,0.1);border-radius:12px;padding:16px;margin-bottom:12px;position:relative;}
.enrollment-card.active-enroll{border-color:rgba(45,111,219,0.28);background:rgba(45,111,219,0.05);}
.enrollment-card.active-enroll::before{content:'Active';position:absolute;top:10px;right:12px;font-size:8px;letter-spacing:2px;text-transform:uppercase;color:var(--blue-2);background:rgba(45,111,219,0.1);border:1px solid rgba(45,111,219,0.22);padding:2px 7px;border-radius:20px;}
.enroll-course{font-family:'Bebas Neue',sans-serif;font-size:16px;letter-spacing:2px;color:var(--blue);margin-bottom:4px;}
.enroll-meta{font-size:11px;color:var(--faint);margin-bottom:12px;}

.pay-row{display:flex;justify-content:space-between;padding:6px 0;border-bottom:1px solid rgba(27,79,168,0.06);font-size:12px;}
.pay-row:last-child{border-bottom:none;font-weight:600;color:var(--text);}
.pay-key{color:var(--muted);}
.pay-val{font-family:'Bebas Neue',sans-serif;font-size:14px;letter-spacing:1px;}

.inst-tbl{width:100%;border-collapse:collapse;margin-top:10px;}
.inst-tbl th{font-size:8px;letter-spacing:2px;text-transform:uppercase;color:var(--faint);padding:6px 8px;text-align:left;border-bottom:1px solid var(--border);}
.inst-tbl td{font-size:11px;color:var(--muted);padding:7px 8px;border-bottom:1px solid rgba(27,79,168,0.06);}
.inst-tbl tr:last-child td{border-bottom:none;}

.history-item{display:flex;gap:12px;padding:10px 0;border-bottom:1px solid rgba(27,79,168,0.06);}
.history-item:last-child{border-bottom:none;}
.history-dot{width:8px;height:8px;border-radius:50%;background:var(--blue-l);border:2px solid var(--blue);flex-shrink:0;margin-top:4px;}
.history-text{font-size:12px;color:var(--text);}
.history-meta{font-size:10px;color:var(--faint);margin-top:2px;}

.total-banner{background:linear-gradient(135deg,#12305F,var(--blue));border-radius:16px;padding:18px 22px;display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;box-shadow:0 12px 30px -12px rgba(27,79,168,0.5);}
.total-banner-label{font-size:9px;letter-spacing:3px;text-transform:uppercase;color:rgba(255,255,255,0.6);margin-bottom:4px;}
.total-banner-val{font-family:'Bebas Neue',sans-serif;font-size:28px;letter-spacing:2px;color:#fff;}

.phones-block{padding:10px 0 4px;border-bottom:1px solid rgba(27,79,168,0.06);}
.phones-head{display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;}
.phones-count{font-size:9px;color:var(--faint);letter-spacing:1px;}
.phone-item{display:flex;align-items:center;gap:6px;padding:7px 0;border-bottom:1px solid rgba(27,79,168,0.06);}
.phone-item:last-child{border-bottom:none;}
.phone-num{font-family:monospace;font-size:12px;color:var(--text);flex:1;word-break:break-all;}
.phone-star{cursor:pointer;color:var(--blue-2);font-size:14px;line-height:1;background:none;border:none;padding:0;}
.phone-star.inactive{color:var(--faint);opacity:.45;}
.phone-star.inactive:hover{opacity:1;color:var(--blue-2);}
.phone-tag{font-size:7px;letter-spacing:1px;text-transform:uppercase;color:var(--blue);background:var(--blue-l);border:1px solid rgba(27,79,168,0.2);padding:1px 5px;border-radius:20px;}
.phone-wa{color:var(--blue-2);display:inline-flex;align-items:center;}
.phone-wa:hover{opacity:.7;}
.phone-del{background:none;border:none;color:var(--faint);cursor:pointer;font-size:16px;line-height:1;padding:0 2px;}
.phone-del:hover{color:var(--red);}
.phone-add{display:flex;gap:6px;margin-top:10px;}
.phone-add input{flex:1;min-width:0;padding:7px 9px;border:1px solid rgba(27,79,168,0.15);border-radius:9px;font-size:12px;font-family:monospace;outline:none;background:rgba(255,255,255,0.6);}
.phone-add input:focus{border-color:var(--blue);box-shadow:0 0 0 3px var(--blue-l);}
.phone-add button{padding:7px 13px;background:var(--blue);color:#fff;border:none;border-radius:9px;font-size:11px;letter-spacing:1px;cursor:pointer;font-family:'DM Sans',sans-serif;}
.phone-add button:hover{background:#153e85;}
.flash-ok{background:var(--blue-l);border:1px solid rgba(27,79,168,0.2);color:var(--blue);font-size:11px;padding:6px 10px;border-radius:9px;margin-bottom:10px;}
.flash-err{background:rgba(90,106,133,0.08);border:1px solid rgba(90,106,133,0.2);color:var(--muted);font-size:11px;padding:6px 10px;border-radius:9px;margin-bottom:10px;}
.pi-edit-btn{display:inline-flex;align-items:center;gap:6px;margin-top:12px;padding:7px 16px;font-size:9px;letter-spacing:1.5px;text-transform:uppercase;font-weight:600;border-radius:9px;border:1px solid rgba(27,79,168,0.25);color:var(--blue);background:rgba(27,79,168,0.06);cursor:pointer;transition:all .2s;}
.pi-edit-btn:hover{background:var(--blue);color:#fff;border-color:transparent;}
.pi-form{text-align:left;margin-top:8px;}
.pi-field{display:flex;flex-direction:column;gap:4px;margin-bottom:11px;}
.pi-field label{font-size:9px;letter-spacing:1.5px;text-transform:uppercase;color:var(--muted);font-weight:600;}
.pi-field input,.pi-field select{padding:8px 11px;border:1px solid rgba(27,79,168,0.15);border-radius:9px;font-size:13px;color:var(--text);font-family:'DM Sans',sans-serif;background:rgba(255,255,255,0.7);outline:none;}
.pi-field input:focus,.pi-field select:focus{border-color:var(--blue);box-shadow:0 0 0 3px var(--blue-l);}
.pi-actions{display:flex;gap:8px;margin-top:4px;}
.pi-save{flex:1;padding:9px;background:linear-gradient(120deg,var(--blue),var(--blue-2));color:#fff;border:none;border-radius:9px;font-size:11px;letter-spacing:1.5px;text-transform:uppercase;font-weight:600;cursor:pointer;}
.pi-save:hover{box-shadow:0 8px 18px rgba(27,79,168,0.3);}
.pi-cancel{padding:9px 16px;background:rgba(255,255,255,0.5);border:1px solid var(--border);border-radius:9px;color:var(--muted);font-size:11px;letter-spacing:1.5px;text-transform:uppercase;font-weight:600;cursor:pointer;}
.pi-cancel:hover{border-color:var(--blue);color:var(--blue);}
.pi-err{color:#5A6A85;font-size:10px;margin-top:3px;}
.mat-list{margin-top:10px;padding:10px 12px;background:rgba(255,255,255,0.55);border:1px solid rgba(27,79,168,0.10);border-radius:12px;}
.mat-list-title{font-size:9px;letter-spacing:2px;text-transform:uppercase;color:var(--muted);font-weight:600;margin-bottom:6px;}
.mat-item{display:flex;justify-content:space-between;align-items:center;gap:8px;padding:4px 0;font-size:12px;color:var(--text);}
.mat-item-price{font-family:'Bebas Neue',sans-serif;font-size:14px;letter-spacing:1px;color:var(--blue);}
.mat-item-tag{font-size:8px;letter-spacing:1px;text-transform:uppercase;padding:1px 7px;border-radius:20px;background:var(--blue-l);color:var(--blue);border:1px solid rgba(27,79,168,0.15);margin-left:6px;}
.btn-buy-mat{display:inline-flex;align-items:center;gap:6px;margin-top:10px;padding:7px 14px;font-size:9px;letter-spacing:1.5px;text-transform:uppercase;font-weight:600;border-radius:9px;border:1px solid rgba(27,79,168,0.25);color:var(--blue);background:rgba(255,255,255,0.6);cursor:pointer;transition:all .2s;font-family:'DM Sans',sans-serif;}
.btn-buy-mat:hover{background:linear-gradient(120deg,var(--blue),var(--blue-2));color:#fff;border-color:transparent;box-shadow:0 8px 18px rgba(27,79,168,0.28);}
.bm-backdrop{display:none;position:fixed;inset:0;background:rgba(209,216,231,0.55);-webkit-backdrop-filter:blur(6px);backdrop-filter:blur(6px);z-index:999;align-items:center;justify-content:center;padding:20px;}
.bm-backdrop.open{display:flex;animation:bmFade .2s ease both;}
@keyframes bmFade{from{opacity:0}to{opacity:1}}
.bm-box{width:100%;max-width:440px;background:rgba(255,255,255,0.8);-webkit-backdrop-filter:blur(26px) saturate(170%);backdrop-filter:blur(26px) saturate(170%);border:1px solid rgba(255,255,255,0.7);border-radius:20px;overflow:hidden;position:relative;box-shadow:0 24px 60px rgba(23,45,90,0.18);animation:bmUp .3s cubic-bezier(.16,1,.3,1) both;}
@keyframes bmUp{from{opacity:0;transform:translateY(20px)}to{opacity:1;transform:none}}
.bm-box::before{content:'';position:absolute;top:0;left:0;right:0;height:3px;background:linear-gradient(90deg,transparent,var(--blue),transparent);}
.bm-head{padding:18px 22px 14px;border-bottom:1px solid rgba(27,79,168,0.08);}
.bm-eyebrow{font-size:9px;letter-spacing:3px;text-transform:uppercase;color:var(--blue);font-weight:600;margin-bottom:3px;}
.bm-title{font-family:'Bebas Neue',sans-serif;font-size:20px;letter-spacing:2px;color:var(--text);}
.bm-sub{font-size:11px;color:var(--muted);margin-top:3px;}
.bm-body{padding:18px 22px;}
.bm-field{display:flex;flex-direction:column;gap:5px;margin-bottom:14px;}
.bm-field label{font-size:9px;letter-spacing:2px;text-transform:uppercase;color:var(--muted);font-weight:600;}
.bm-field select,.bm-field textarea{width:100%;padding:10px 12px;border:1px solid rgba(27,79,168,0.14);border-radius:10px;font-size:13px;color:var(--text);font-family:'DM Sans',sans-serif;background:rgba(255,255,255,0.75);outline:none;}
.bm-field select:focus,.bm-field textarea:focus{border-color:var(--blue);box-shadow:0 0 0 3px var(--blue-l);}
.bm-field textarea{resize:vertical;min-height:64px;}
.bm-summary{display:none;justify-content:space-between;align-items:center;padding:10px 14px;background:var(--blue-l);border:1px solid rgba(27,79,168,0.15);border-radius:12px;margin-bottom:14px;font-size:12px;color:var(--muted);}
.bm-summary b{font-family:'Bebas Neue',sans-serif;font-size:20px;letter-spacing:1px;color:var(--blue);font-weight:400;}
.bm-foot{padding:14px 22px 18px;border-top:1px solid rgba(27,79,168,0.08);display:flex;gap:10px;justify-content:flex-end;}
.bm-cancel{padding:9px 18px;background:rgba(255,255,255,0.6);border:1px solid rgba(27,79,168,0.15);border-radius:11px;color:var(--muted);font-family:'DM Sans',sans-serif;font-size:10px;letter-spacing:2px;text-transform:uppercase;cursor:pointer;font-weight:600;}
.bm-submit{padding:10px 22px;background:linear-gradient(120deg,#1B4FA8,#2D6FDB);border:none;border-radius:12px;color:#fff;box-shadow:0 10px 24px rgba(27,79,168,0.28);font-family:'Bebas Neue',sans-serif;font-size:14px;letter-spacing:3px;cursor:pointer;}
.bm-submit:disabled{opacity:.5;cursor:not-allowed;}
</style>

<div class="sp-page">
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>
    <div class="orb orb-3"></div>
    <div class="page-header">
        <div>
            <div class="page-eyebrow">{{ auth()->user()->panelLabel() }} — Students</div>
            <h1 class="page-title">{{ $student->full_name }}</h1>
        </div>
        <a href="{{ route('students.index') }}" class="btn-back">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
            Back to Students
        </a>
    </div>
    @php
        $allTx = $student->enrollments->flatMap->financialTransactions;

        $totalFees = $student->enrollments->sum(function($e) {
            return $e->final_price
                + $e->financialTransactions->where('transaction_category','Material')->sum('amount')
                + $e->financialTransactions->where('transaction_category','Test')->sum('amount');
        });

        $totalPaid = $student->enrollments->sum(function($e) {
            $payments = $e->financialTransactions
                ->where('transaction_type', 'Payment')->sum('amount');
            $paidInstallmentTxIds = $e->installmentSchedules
                ->where('status', 'Paid')->pluck('transaction_id')->filter()->all();
            $installments = $e->financialTransactions
                ->where('transaction_type', 'Installment')
                ->whereIn('transaction_id', $paidInstallmentTxIds)
                ->sum('amount');
            return $payments + $installments;
        });

        $remaining = $student->enrollments->sum(function($e) {
            $depositAmt = $e->paymentPlan
                ? ($e->final_price * $e->paymentPlan->deposit_percentage / 100)
                : $e->final_price;
            $paidInstTxIds = $e->installmentSchedules
                ->where('status','Paid')->pluck('transaction_id')->filter()->all();
            $instPaid = $e->financialTransactions
                ->where('transaction_type','Installment')
                ->whereIn('transaction_id', $paidInstTxIds)
                ->sum('amount');
            return max(0, $e->final_price - $depositAmt - $instPaid);
        });
    @endphp

    <div class="layout">

        
        <div>

            
            @php $piEditOpen = $errors->hasAny(['full_name','email','birthdate','degree','location']); @endphp
            <div class="card">
                <div class="card-body" style="text-align:center;padding-top:24px;">
                    <div class="profile-avatar">{{ strtoupper(substr($student->full_name ?? 'S', 0, 2)) }}</div>
                    <div class="js-pi-view" @if($piEditOpen)style="display:none;"@endif>
                        <div class="profile-name">{{ $student->full_name }}</div>
                        <div class="profile-email">{{ $student->email ?? 'No email' }}</div>
                        <span class="badge badge-{{ strtolower($student->status) }}">{{ $student->status }}</span>
                        <div><button type="button" class="pi-edit-btn" onclick="piEdit(true)">&#9998; Edit Info</button></div>
                    </div>
                    <form method="POST" action="{{ route('students.update', $student->student_id) }}" class="pi-form js-pi-edit" @if(!$piEditOpen)style="display:none;"@endif>
                        @csrf
                        @method('PATCH')
                        <div class="pi-field">
                            <label>Full Name</label>
                            <input type="text" name="full_name" value="{{ old('full_name', $student->full_name) }}" placeholder="First Father Grandfather Family" required>
                            @error('full_name')<div class="pi-err">{{ $message }}</div>@enderror
                        </div>
                        <div class="pi-field">
                            <label>Email</label>
                            <input type="email" name="email" value="{{ old('email', $student->email) }}" placeholder="No email">
                            @error('email')<div class="pi-err">{{ $message }}</div>@enderror
                        </div>
                        <div class="pi-field">
                            <label>Birthdate</label>
                            <input type="date" name="birthdate" value="{{ old('birthdate', $student->birthdate ? \Carbon\Carbon::parse($student->birthdate)->format('Y-m-d') : '') }}">
                            @error('birthdate')<div class="pi-err">{{ $message }}</div>@enderror
                        </div>
                        <div class="pi-field">
                            <label>Degree</label>
                            <select name="degree" required>
                                <option value="">— Select —</option>
                                @foreach(['Student','Graduate'] as $deg)
                                <option value="{{ $deg }}" {{ old('degree', $student->degree) === $deg ? 'selected' : '' }}>{{ $deg }}</option>
                                @endforeach
                            </select>
                            @error('degree')<div class="pi-err">{{ $message }}</div>@enderror
                        </div>
                        <div class="pi-field">
                            <label>Location</label>
                            <input type="text" name="location" value="{{ old('location', $student->location) }}">
                            @error('location')<div class="pi-err">{{ $message }}</div>@enderror
                        </div>
                        <div class="pi-actions">
                            <button type="submit" class="pi-save">Save</button>
                            <button type="button" class="pi-cancel" onclick="piEdit(false)">Cancel</button>
                        </div>
                    </form>
                </div>
                <div class="card-body" style="border-top:1px solid var(--border);padding-top:14px;">
                    <div class="phones-block">
                        <div class="phones-head">
                            <span class="meta-key">Phone Numbers</span>
                            <span class="phones-count">{{ $student->phones->count() }}</span>
                        </div>

                        @if(session('success'))
                            <div class="flash-ok">{{ session('success') }}</div>
                        @endif
                        @error('phone_number')
                            <div class="flash-err">{{ $message }}</div>
                        @enderror

                        @forelse($student->phones->sortByDesc('is_primary') as $ph)
                            <div class="phone-item">
                                @if($ph->is_primary)
                                    <span class="phone-star" title="Primary number">★</span>
                                @else
                                    <form method="POST" action="{{ route('students.phones.primary', [$student->student_id, $ph->phone_id]) }}" style="display:inline;">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="phone-star inactive" title="Set as primary">☆</button>
                                    </form>
                                @endif

                                <span class="phone-num">{{ $ph->phone_number }}</span>

                                @if($ph->is_primary)<span class="phone-tag">Primary</span>@endif

                                <a class="phone-wa" href="https://wa.me/{{ $ph->whatsappFormat() }}" target="_blank" rel="noopener" title="Open in WhatsApp">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M17.5 14.4c-.3-.15-1.7-.85-2-.95-.25-.1-.45-.15-.65.15-.2.3-.75.95-.9 1.15-.15.2-.35.2-.65.05-1.5-.75-2.5-1.35-3.5-3.05-.25-.45.25-.4.75-1.35.1-.2 0-.4-.05-.55-.05-.15-.65-1.6-.9-2.2-.25-.55-.5-.5-.65-.5h-.6c-.2 0-.5.05-.8.35-.3.3-1.05 1-1.05 2.5s1.1 2.9 1.25 3.1c.15.2 2.1 3.25 5.1 4.55 3 1.3 3 .85 3.55.8.55-.05 1.75-.7 2-1.4.25-.7.25-1.3.15-1.4-.05-.1-.25-.15-.55-.3M12 2a10 10 0 0 0-8.55 15.15L2 22l4.95-1.3A10 10 0 1 0 12 2"/></svg>
                                </a>

                                <form method="POST" action="{{ route('students.phones.destroy', [$student->student_id, $ph->phone_id]) }}" style="display:inline;" onsubmit="return confirm('Remove this number?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="phone-del" title="Remove">×</button>
                                </form>
                            </div>
                        @empty
                            <div style="font-size:11px;color:var(--faint);padding:6px 0;">No numbers yet.</div>
                        @endforelse

                        <form method="POST" action="{{ route('students.phones.store', $student->student_id) }}" class="phone-add">
                            @csrf
                            <input type="text" name="phone_number" placeholder="Add number…" value="{{ old('phone_number') }}" required>
                            <button type="submit">Add</button>
                        </form>
                    </div>
                    <div class="meta-row js-pi-view">
                        <span class="meta-key">Degree</span>
                        <span class="meta-val">{{ $student->degree ?? '—' }}</span>
                    </div>
                    <div class="meta-row js-pi-view">
                        <span class="meta-key">Location</span>
                        <span class="meta-val">{{ $student->location ?? '—' }}</span>
                    </div>
                    <div class="meta-row">
                        <span class="meta-key">Enrolled</span>
                        <span class="meta-val">{{ $student->created_at?->format('d M Y') }}</span>
                    </div>
                    <div class="meta-row">
                        <span class="meta-key">Enrollments</span>
                        <span class="meta-val" style="font-family:'Bebas Neue',sans-serif;font-size:18px;color:var(--blue);">{{ $student->enrollments->count() }}</span>
                    </div>
                </div>
            </div>

            
            <div class="card">
                <div class="card-header"><div class="card-title">Financial Summary</div></div>
                <div class="card-body">
                    <div class="meta-row">
                        <span class="meta-key">Total Fees</span>
                        <span class="meta-val" style="font-family:'Bebas Neue',sans-serif;font-size:16px;color:var(--blue);">{{ number_format($totalFees, 0) }} LE</span>
                    </div>
                    <div class="meta-row">
                        <span class="meta-key">Total Paid</span>
                        <span class="meta-val" style="font-family:'Bebas Neue',sans-serif;font-size:16px;color:var(--green);">{{ number_format($totalPaid, 0) }} LE</span>
                    </div>
                    <div class="meta-row">
                        <span class="meta-key">Outstanding</span>
                        <span class="meta-val" style="font-family:'Bebas Neue',sans-serif;font-size:16px;color:{{ $remaining > 0 ? 'var(--orange)' : 'var(--green)' }};">
                            {{ $remaining > 0 ? number_format($remaining, 0) . ' LE' : '✓ Paid' }}
                        </span>
                    </div>
                </div>
            </div>

            
            @if($student->lead)
            <div class="card">
                <div class="card-header"><div class="card-title">Lead Info</div></div>
                <div class="card-body">
                    <div class="meta-row">
                        <span class="meta-key">Source</span>
                        <span class="meta-val">{{ $student->lead->source ?? '—' }}</span>
                    </div>
                    <div class="meta-row">
                        <span class="meta-key">CS Owner</span>
                        <span class="meta-val">{{ $student->lead->owner?->full_name ?? '—' }}</span>
                    </div>
                    <div class="meta-row">
                        <span class="meta-key">Lead Status</span>
                        <span class="meta-val">{{ $student->lead->status }}</span>
                    </div>
                    <div class="meta-row">
                        <span class="meta-key">Lead Created</span>
                        <span class="meta-val">{{ $student->lead->created_at?->format('d M Y') }}</span>
                    </div>
                    @if($student->lead->notes)
                    <div style="margin-top:10px;padding:10px;background:var(--bg);border-radius:4px;font-size:12px;color:var(--muted);line-height:1.6;">
                        {{ $student->lead->notes }}
                    </div>
                    @endif
                </div>
            </div>
            @endif

        </div>

        
        <div>

            
            <div class="card">
                <div class="card-header">
                    <div class="card-title">Enrollments ({{ $student->enrollments->count() }})</div>
                </div>
                <div class="card-body">
                    @if(session('material_success'))
                        <div class="flash-ok">{{ session('material_success') }}</div>
                    @endif
                    @if(session('material_error'))
                        <div class="flash-err">{{ session('material_error') }}</div>
                    @endif
                    @foreach(['material_id','payment_method','notes'] as $bmField)
                        @error($bmField)
                            <div class="flash-err">{{ $message }}</div>
                        @enderror
                    @endforeach
                    @php
                        $allDepositPayments = \DB::table('deposit_payment')
                            ->whereIn('enrollment_id', $student->enrollments->pluck('enrollment_id'))
                            ->get();
                    @endphp
                    @forelse($student->enrollments as $e)
                    @php
                        $ePaid = $e->financialTransactions
                            ->where('transaction_type', 'Payment')->sum('amount');
                        $eRemaining = max(0, $e->final_price - $ePaid);
                    @endphp
                    <div class="enrollment-card {{ $e->status === 'Active' ? 'active-enroll' : '' }}">
                        <div class="enroll-course">
                            {{ $e->courseTemplate?->name ?? '—' }}
                            @if($e->level) — {{ $e->level->name }} @endif
                            @if($e->sublevel) › {{ $e->sublevel->name }} @endif
                        </div>
                        <div class="enroll-meta">
                            {{ ucfirst($e->enrollment_type) }} · {{ $e->delivery_mood }}
                            @php $eTeacher = $e->teacher ?? $e->courseInstance?->teacher; @endphp
                            @if($eTeacher) · {{ $eTeacher->name }} @endif
                            · Registered by {{ $e->createdByCs?->full_name ?? '—' }}
                        </div>

                        <div style="display:flex;gap:8px;margin-bottom:12px;flex-wrap:wrap;">
                            <span class="badge badge-{{ strtolower(str_replace('_','-',$e->status)) }}">{{ $e->status }}</span>
                            @if($e->paymentPlan)
                            <span style="font-size:10px;color:var(--muted);background:rgba(27,79,168,0.04);border:1px solid var(--border);padding:2px 8px;border-radius:3px;">{{ $e->paymentPlan->name }}</span>
                            @endif
                        </div>

                        
                        @php
                            $materialTotal = $e->financialTransactions
                                ->where('transaction_category', 'Material')->sum('amount');
                            $testTotal = $e->financialTransactions
                                ->where('transaction_category', 'Test')->sum('amount');
                            $totalEnrollmentFees = $e->final_price + $materialTotal + $testTotal;
                        @endphp

                        
                        <div class="pay-row">
                            <span class="pay-key">Course Price</span>
                            <span class="pay-val" style="color:var(--blue);">{{ number_format($e->final_price, 0) }} LE</span>
                        </div>
                        @if($materialTotal > 0)
                        <div class="pay-row">
                            <span class="pay-key">Material</span>
                            <span class="pay-val" style="color:var(--muted);">{{ number_format($materialTotal, 0) }} LE</span>
                        </div>
                        @endif
                        @if($testTotal > 0)
                        <div class="pay-row">
                            <span class="pay-key">Test Fee</span>
                            <span class="pay-val" style="color:var(--muted);">{{ number_format($testTotal, 0) }} LE</span>
                        </div>
                        @endif
                        <div class="pay-row">
                            <span class="pay-key">Total Fees</span>
                            <span class="pay-val" style="color:var(--blue);">{{ number_format($totalEnrollmentFees, 0) }} LE</span>
                        </div>

                        
                        @if($e->paymentPlan)
                        <div style="background:#fff;border:1px solid var(--border);border-radius:6px;padding:12px 14px;margin-bottom:10px;">
                            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px;">
                                <span style="font-size:12px;font-weight:600;color:var(--text);">{{ $e->paymentPlan->name }}</span>
                                <span style="font-size:9px;letter-spacing:2px;text-transform:uppercase;padding:3px 8px;border-radius:10px;background:var(--blue-l);color:var(--blue);border:1px solid rgba(27,79,168,0.15);">
                                    {{ $e->paymentPlan->deposit_percentage }}% Deposit
                                </span>
                            </div>
                            @php
                                $depositAmt = ($e->final_price * $e->paymentPlan->deposit_percentage) / 100;
                                $instCount  = $e->paymentPlan->installment_count ?? 0;
                                $instAmt    = $instCount > 0 ? ($e->final_price - $depositAmt) / $instCount : 0;
                                $courseRemaining = $e->installmentSchedules
                                    ->whereIn('status', ['Pending', 'Overdue'])
                                    ->sum('amount');
                            @endphp
                            <div class="pay-row">
                                <span class="pay-key">Deposit ({{ $e->paymentPlan->deposit_percentage }}%)</span>
                                <span class="pay-val" style="color:var(--orange);">{{ number_format($depositAmt, 0) }} LE</span>
                            </div>
                            <div class="pay-row">
                                <span class="pay-key">Remaining Balance</span>
                                <span class="pay-val" style="color:var(--{{ $courseRemaining > 0 ? 'orange' : 'green' }});">
                                    {{ $courseRemaining > 0 ? number_format($courseRemaining, 0) . ' LE' : '✓ Fully Paid' }}
                                </span>
                            </div>
                            @if($instCount > 0)
                            <div class="pay-row">
                                <span class="pay-key">Installments</span>
                                <span class="pay-val">{{ $instCount }} × {{ number_format($instAmt, 0) }} LE</span>
                            </div>
                            @endif
                            @if($e->paymentPlan->requires_admin_approval)
                            <div style="margin-top:8px;padding:7px 10px;background:var(--orange-l);border:1px solid rgba(27,79,168,0.2);border-left:3px solid var(--orange);border-radius:4px;font-size:11px;color:var(--blue);">
                                ⚠ Requires Admin Approval
                            </div>
                            @endif
                        </div>
                        @endif

                        
                        @php
                            $depositPayments = \DB::table('deposit_payment')
                                ->where('enrollment_id', $e->enrollment_id)
                                ->get();
                        @endphp
                        @if($depositPayments->count() > 0)
                        <div style="background:#fff;border:1px solid var(--border);border-radius:6px;padding:12px 14px;margin-bottom:10px;">
                            <div style="font-size:9px;letter-spacing:3px;text-transform:uppercase;color:var(--orange);margin-bottom:10px;">Deposit Payment Methods</div>
                            @foreach($depositPayments as $dp)
                            <div class="pay-row">
                                <span class="pay-key">{{ str_replace('_',' ',$dp->method) }}</span>
                                <span class="pay-val" style="color:var(--green);">{{ number_format($dp->amount, 0) }} LE</span>
                            </div>
                            @endforeach
                            <div style="height:1px;background:rgba(27,79,168,0.06);margin:6px 0;"></div>
                            <div class="pay-row">
                                <span class="pay-key">Total Paid at Registration</span>
                                <span class="pay-val" style="color:var(--green);">{{ number_format($depositPayments->sum('amount'), 0) }} LE</span>
                            </div>
                        </div>
                        @endif
                        
                        
                        @if($e->installmentSchedules->count() > 0)
                        <details style="margin-top:6px;">
                            <summary style="font-size:10px;letter-spacing:2px;text-transform:uppercase;color:var(--blue);cursor:pointer;padding:4px 0;">
                                Installment Schedule ({{ $e->installmentSchedules->count() }})
                            </summary>
                            <div class="rwd-scroll">
                            <table class="inst-tbl">
                                <thead>
                                    <tr><th>#</th><th>Amount</th><th>Due Date</th><th>Method</th><th>Status</th></tr>
                                </thead>
                                <tbody>
                                @foreach($e->installmentSchedules->sortBy('installment_number') as $inst)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td style="font-family:'Bebas Neue',sans-serif;font-size:13px;color:var(--blue);">{{ number_format($inst->amount, 0) }} LE</td>
                                    <td>{{ \Carbon\Carbon::parse($inst->due_date)->format('d M Y') }}</td>
                                    <td style="font-size:10px;color:var(--muted);">
                                        {{ $inst->financialTransaction ? str_replace('_',' ', $inst->financialTransaction->payment_method) : '—' }}
                                    </td>
                                    <td>
                                        <span style="font-size:9px;color:{{ $inst->status === 'Paid' ? 'var(--green)' : ($inst->status === 'Overdue' ? 'var(--red)' : 'var(--muted)') }};">
                                            {{ $inst->status }}
                                        </span>
                                    </td>
                                </tr>
                                @endforeach
                                </tbody>
                            </table>
                            </div>
                        </details>
                        @endif

                        
                        @if($e->placementTest)
                        <div style="margin-top:10px;padding:8px 12px;background:var(--purple-l);border:1px solid rgba(45,111,219,0.2);border-radius:4px;font-size:11px;color:var(--purple);display:flex;gap:16px;">
                            <span>Test Score: <strong>{{ $e->placementTest->score }}</strong></span>
                            <span>Test Fee: <strong>{{ $e->placementTest->test_fee }} LE</strong></span>
                        </div>
                        @endif

                        @if($e->enrollmentMaterials->isNotEmpty())
                        <div class="mat-list">
                            <div class="mat-list-title">Materials ({{ $e->enrollmentMaterials->count() }})</div>
                            @foreach($e->enrollmentMaterials as $em)
                            <div class="mat-item">
                                <span>
                                    {{ $em->material?->name ?? 'Material #'.$em->material_id }}
                                    <span class="mat-item-tag">{{ ($em->created_at && $e->created_at && $em->created_at->gt($e->created_at->copy()->addMinutes(5))) ? 'Bought '.$em->created_at->format('d M Y') : 'At registration' }}</span>
                                </span>
                                <span class="mat-item-price">{{ number_format($em->price, 0) }} LE</span>
                            </div>
                            @endforeach
                        </div>
                        @endif

                        @if($canBuyMaterial && $e->status !== 'Cancelled' && $buyableMaterials->isNotEmpty())
                        <button type="button" class="btn-buy-mat"
                                onclick="openBuyMaterial({{ $e->enrollment_id }}, '{{ addslashes(($e->courseTemplate?->name ?? 'Enrollment').($e->level ? ' — '.$e->level->name : '')) }}')">
                            <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                            Buy Material
                        </button>
                        @endif

                        <div style="font-size:10px;color:var(--faint);margin-top:8px;">
                            Registered {{ $e->created_at?->format('d M Y') }}
                        </div>
                    </div>
                    @empty
                    <div style="text-align:center;padding:32px;color:var(--faint);font-size:13px;">No enrollments found.</div>
                    @endforelse
                </div>
            </div>

            
            @if($student->lead && $student->lead->leadHistories->count() > 0)
            <div class="card">
                <div class="card-header"><div class="card-title">Lead History</div></div>
                <div class="card-body">
                    @foreach($student->lead->leadHistories->sortByDesc('created_at') as $h)
                    <div class="history-item">
                        <div class="history-dot"></div>
                        <div>
                            <div class="history-text">
                                Status changed:
                                <span style="color:var(--muted);">{{ $h->old_status ?? '—' }}</span>
                                →
                                <span style="color:var(--blue);font-weight:500;">{{ $h->new_status }}</span>
                                @if($h->notes) — {{ $h->notes }} @endif
                            </div>
                            <div class="history-meta">
                                {{ $h->changedBy?->full_name ?? 'System' }} · {{ $h->created_at?->format('d M Y g:i A') }}
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

        </div>
    </div>
</div>

@if($canBuyMaterial)
<div class="bm-backdrop" id="buyMaterialModal">
    <div class="bm-box">
        <div class="bm-head">
            <div class="bm-eyebrow">Sell Material</div>
            <div class="bm-title">Buy Material</div>
            <div class="bm-sub">{{ $student->full_name }} · <span id="bmEnrollmentLabel">—</span></div>
        </div>
        <form method="POST" id="buyMaterialForm" onsubmit="document.getElementById('bmSubmit').disabled = true;">
            @csrf
            <div class="bm-body">
                <div class="bm-field">
                    <label>Material <span style="color:#DC2626">*</span></label>
                    <select name="material_id" id="bmMaterial" required onchange="bmUpdateSummary()">
                        <option value="">— Select material —</option>
                        @foreach($buyableMaterials as $bm)
                        <option value="{{ $bm->material_id }}" data-price="{{ $bm->price }}">{{ $bm->name }} — {{ number_format($bm->price, 2) }} LE</option>
                        @endforeach
                    </select>
                </div>
                <div class="bm-summary" id="bmSummary">
                    <span>Amount to collect</span>
                    <span><b id="bmAmount">0</b> LE</span>
                </div>
                <div class="bm-field">
                    <label>Payment Method <span style="color:#DC2626">*</span></label>
                    <select name="payment_method" required>
                        <option value="Cash">Cash</option>
                        <option value="Card">Card</option>
                        <option value="Instapay">Instapay</option>
                        <option value="Vodafone_Cash">Vodafone Cash</option>
                    </select>
                </div>
                <div class="bm-field" style="margin-bottom:0">
                    <label>Notes <span style="color:var(--faint);font-weight:400;text-transform:none;letter-spacing:0">(optional)</span></label>
                    <textarea name="notes" maxlength="500" placeholder="Any details about this sale..."></textarea>
                </div>
            </div>
            <div class="bm-foot">
                <button type="button" class="bm-cancel" onclick="closeBuyMaterial()">Cancel</button>
                <button type="submit" class="bm-submit" id="bmSubmit">Confirm Sale</button>
            </div>
        </form>
    </div>
</div>
@endif

<script>
function piEdit(on){
    document.querySelectorAll('.js-pi-view').forEach(function(e){ e.style.display = on ? 'none' : ''; });
    var f = document.querySelector('.js-pi-edit');
    if (f) { f.style.display = on ? 'block' : 'none'; }
}

function openBuyMaterial(enrollmentId, label) {
    var m = document.getElementById('buyMaterialModal');
    if (!m) return;
    document.getElementById('buyMaterialForm').action = '/students/enrollments/' + enrollmentId + '/buy-material';
    document.getElementById('bmEnrollmentLabel').textContent = label;
    document.getElementById('bmMaterial').value = '';
    document.getElementById('bmSubmit').disabled = false;
    bmUpdateSummary();
    m.classList.add('open');
}
function closeBuyMaterial() {
    var m = document.getElementById('buyMaterialModal');
    if (m) m.classList.remove('open');
}
function bmUpdateSummary() {
    var sel = document.getElementById('bmMaterial');
    var box = document.getElementById('bmSummary');
    if (!sel || !box) return;
    var opt = sel.options[sel.selectedIndex];
    var price = opt ? parseFloat(opt.getAttribute('data-price') || 0) : 0;
    if (sel.value && price > 0) {
        document.getElementById('bmAmount').textContent = price.toLocaleString(undefined, {minimumFractionDigits: 0, maximumFractionDigits: 2});
        box.style.display = 'flex';
    } else {
        box.style.display = 'none';
    }
}
(function () {
    var m = document.getElementById('buyMaterialModal');
    if (!m) return;
    m.addEventListener('click', function (e) { if (e.target === m) closeBuyMaterial(); });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') closeBuyMaterial(); });
})();
</script>
@endsection