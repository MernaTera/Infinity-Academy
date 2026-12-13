@extends('layouts.leads')

@section('title', 'Register Student')

@section('content')

@once
<link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
@endonce

<style>
    :root {
        --blue:#1B4FA8; --blue-2:#2D6FDB; --blue-l:rgba(27,79,168,0.06);
        --orange:#F5911E; --orange-dk:#C47010; --orange-l:rgba(245,145,30,0.07);
        --green:#059669; --green-dk:#15803D; --green-l:rgba(5,150,105,0.07);
        --red:#DC2626; --red-l:rgba(220,38,38,0.05); --purple:#7C3AED;
        --dark:#0F1F3D; --text:#16233F; --muted:#5A6A85; --faint:#93A3BC;
        --bg:#F8F6F2; --card:rgba(255,255,255,0.72); --border:rgba(255,255,255,0.6);
        --line:rgba(27,79,168,0.08); --glass-sh:0 12px 34px -14px rgba(23,45,90,0.2);
    }
    * { box-sizing:border-box; }

    .create-page {
        min-height:100vh; padding:40px 32px 56px; color:var(--text); font-family:'DM Sans',sans-serif;
        background:#F8F6F2;
    }
    .orb { position:absolute; border-radius:50%; filter:blur(70px); opacity:0.1; z-index:0; pointer-events:none; }
    .orb-2 { width:300px; height:300px; background:radial-gradient(circle,#1B4FA8,transparent 70%); top:30px; right:1%; }
    .orb-3 { width:380px; height:380px; background:radial-gradient(circle,#7C3AED,transparent 70%); bottom:-140px; left:35%; }

    .reg-header {
        max-width:1080px; margin:0 auto 22px;
        display:flex; align-items:flex-end; justify-content:space-between;
        flex-wrap:wrap; gap:16px;
    }
    .reg-header-left { position:relative; z-index:1; }
    .reg-eyebrow {
        font-size:12px; letter-spacing:3px; text-transform:uppercase; color:var(--blue);
        margin-bottom:8px; font-weight:600; display:flex; align-items:center; gap:8px;
    }
    .reg-eyebrow::before {
        content:''; width:6px; height:6px; border-radius:50%; background:var(--blue);
        box-shadow:0 0 8px var(--blue);
    }
    .reg-title {
        font-family:'Bebas Neue',sans-serif; font-size:44px; letter-spacing:2px;
        color:var(--text); line-height:0.92; margin:0;
    }
    .reg-sub { font-size:12px; color:var(--muted); margin-top:6px; letter-spacing:0.3px; }
    .btn-back {
        display:inline-flex; align-items:center; gap:8px;
        padding:11px 18px; background:rgba(255,255,255,0.5);
        -webkit-backdrop-filter:blur(14px) saturate(150%); backdrop-filter:blur(14px) saturate(150%);
        border:1px solid var(--border); border-radius:13px;
        color:var(--muted); font-size:10px; letter-spacing:2px;
        text-transform:uppercase; text-decoration:none; transition:color .25s, border-color .25s, background .25s;
        position:relative; z-index:1; font-weight:600; box-shadow:0 6px 18px rgba(23,45,90,0.06);
    }
    .btn-back:hover { background:rgba(255,255,255,0.7); color:var(--blue); border-color:var(--blue); text-decoration:none; }

    .lead-bar {
        max-width:1080px; margin:0 auto 20px;
        background:var(--card); border:1px solid var(--border); border-radius:18px;
        padding:18px 26px; display:flex; align-items:center; gap:28px; flex-wrap:wrap;
        box-shadow:var(--glass-sh); position:relative; overflow:hidden;
    }
    .lead-bar::before {
        content:''; position:absolute; left:0; top:0; bottom:0; width:4px;
        background:linear-gradient(180deg, var(--orange), var(--blue));
    }
    .lead-avatar {
        width:52px; height:52px; border-radius:50%;
        background:linear-gradient(135deg, var(--blue-l), var(--orange-l));
        display:flex; align-items:center; justify-content:center;
        font-family:'Bebas Neue',sans-serif; font-size:22px; color:var(--blue);
        border:2px solid rgba(255,255,255,0.8); box-shadow:0 4px 12px rgba(27,79,168,0.12); flex-shrink:0;
    }
    .lead-badge { display:flex; flex-direction:column; gap:3px; }
    .lead-badge-label { font-size:8px; letter-spacing:2px; text-transform:uppercase; color:var(--faint); font-weight:600; }
    .lead-badge-value { font-size:13px; color:var(--text); font-weight:600; }

    .reg-layout {
        max-width:1080px; margin:0 auto;
        display:grid; grid-template-columns:1fr; gap:20px;
    }

    .sec-card {
        background:var(--card); border:1px solid var(--border); border-radius:20px;
        overflow:hidden; box-shadow:var(--glass-sh);
        animation:secIn 0.4s ease both;
    }
    @keyframes secIn { from{opacity:0;transform:translateY(8px)} to{opacity:1;transform:none} }
    .sec-head {
        padding:16px 22px; background:rgba(255,255,255,0.4);
        border-bottom:1px solid var(--border); display:flex; align-items:center; gap:12px;
    }
    .sec-num {
        width:28px; height:28px; background:linear-gradient(135deg,var(--blue),var(--blue-2)); color:#fff;
        border-radius:9px; display:flex; align-items:center; justify-content:center;
        font-family:'Bebas Neue',sans-serif; font-size:14px; flex-shrink:0;
        box-shadow:0 6px 14px rgba(27,79,168,0.28);
    }
    .sec-title {
        font-family:'Bebas Neue',sans-serif; font-size:17px; letter-spacing:2px;
        color:var(--text); line-height:1;
    }
    .sec-hint { font-size:10px; color:var(--muted); letter-spacing:0.5px; margin-left:auto; }
    .sec-body { padding:24px 22px; }

    .form-grid        { display:grid; grid-template-columns:1fr 1fr; gap:16px 20px; }
    .form-grid.cols-1 { grid-template-columns:1fr; }
    .form-grid.cols-3 { grid-template-columns:1fr 1fr 1fr; }
    .form-grid.cols-4 { grid-template-columns:repeat(4,1fr); }

    @media (max-width:820px) {
        .form-grid, .form-grid.cols-3, .form-grid.cols-4 { grid-template-columns:1fr; }
        .create-page { padding:20px 14px 40px; }
        .reg-title { font-size:36px; }
    }

    .form-field { display:flex; flex-direction:column; gap:7px; }
    .form-label {
        font-size:9px; letter-spacing:2px; text-transform:uppercase;
        color:var(--muted); font-weight:600;
    }
    .form-label .required { color:var(--orange); margin-left:2px; }

    .form-control-inf {
        width:100%; padding:12px 14px; background:rgba(255,255,255,0.55);
        border:1px solid rgba(27,79,168,0.1); border-radius:13px;
        box-shadow:inset 0 1px 2px rgba(255,255,255,0.8);
        color:var(--text); font-family:'DM Sans',sans-serif;
        font-size:13px; font-weight:400; outline:none;
        transition:border-color 0.25s, box-shadow 0.25s, background 0.25s;
        appearance:none; -webkit-appearance:none;
    }
    .form-control-inf::placeholder { color:var(--faint); }
    .form-control-inf:focus {
        border-color:var(--blue); background:rgba(255,255,255,0.85); box-shadow:0 0 0 3px rgba(27,79,168,0.12);
    }
    .form-control-inf[readonly] { background:rgba(27,79,168,0.04); color:var(--muted); cursor:default; }
    textarea.form-control-inf { resize:vertical; min-height:80px; }

    select.form-control-inf {
        background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='%235A6A85'%3E%3Cpath d='M7 10l5 5 5-5z'/%3E%3C/svg%3E");
        background-repeat:no-repeat; background-position:right 13px center;
        padding-right:34px; cursor:pointer;
    }
    select.form-control-inf option { background:#fff; color:var(--text); }

    .segmented {
        display:inline-flex; background:rgba(27,79,168,0.06); border:1px solid var(--border);
        border-radius:14px; padding:4px; gap:3px; width:100%;
    }
    .segmented label {
        flex:1; display:flex; align-items:center; justify-content:center; gap:8px;
        padding:11px 16px; border-radius:11px; cursor:pointer;
        font-size:12px; font-weight:600; color:var(--muted);
        letter-spacing:1px; transition:all 0.2s; position:relative;
        text-transform:uppercase;
    }
    .segmented label:has(input:checked) {
        background:#fff; color:var(--blue);
        box-shadow:0 4px 12px rgba(27,79,168,0.18);
    }
    .segmented input { position:absolute; opacity:0; pointer-events:none; }
    .segmented label svg { opacity:0.6; }
    .segmented label:has(input:checked) svg { opacity:1; }

    .mode-select-wrap { position:relative; }

    .mat-item {
        display:flex; align-items:center; gap:12px; padding:12px 14px; margin-bottom:8px;
        border:1px solid var(--border); border-radius:12px; background:rgba(255,255,255,0.5); transition:all 0.2s; cursor:pointer;
    }
    .mat-item:has(input:checked) { border-color:var(--blue); background:rgba(27,79,168,0.08); }
    .mat-item.mandatory { border-color:rgba(245,145,30,0.3); background:rgba(245,145,30,0.06); cursor:default; }
    .mat-item input[type="checkbox"] { accent-color:var(--blue); width:16px; height:16px; flex-shrink:0; }
    .mat-item input:disabled { accent-color:#C47010; }
    .mat-item-body { flex:1; min-width:0; }
    .mat-item-name { font-size:13px; font-weight:600; color:var(--text); }
    .mat-item-meta { font-size:10px; color:var(--muted); margin-top:2px; display:flex; gap:8px; align-items:center; }
    .mat-item-price { font-family:'Bebas Neue',sans-serif; font-size:16px; letter-spacing:0.5px; color:var(--blue); white-space:nowrap; }
    .mat-tag { font-size:8px; letter-spacing:1px; text-transform:uppercase; padding:2px 7px; border-radius:20px; font-weight:600; }
    .mat-tag-mand { color:#C47010; background:rgba(245,145,30,0.12); }
    .mat-tag-shared { color:#7C3AED; background:rgba(124,58,237,0.1); }
    .mat-tag-indiv { color:#1B4FA8; background:rgba(27,79,168,0.08); }
    .mat-total-row {
        display:flex; align-items:center; justify-content:space-between;
        padding:12px 14px; margin-top:6px; border-top:2px solid var(--border);
        font-size:12px;
    }
    .mat-total-label { color:var(--muted); letter-spacing:0.5px; font-weight:600; }
    .mat-total-val { font-family:'Bebas Neue',sans-serif; font-size:20px; letter-spacing:1px; color:var(--green-dk); }

    .material-toggle {
        display:flex; align-items:center; gap:11px;
        padding:14px 16px; background:rgba(27,79,168,0.05);
        border:1px solid var(--border); border-radius:12px; cursor:pointer;
        font-size:13px; color:var(--text); font-weight:500;
        transition:all 0.2s; margin-bottom:14px;
    }
    .material-toggle:has(input:checked) {
        border-color:var(--blue); background:rgba(27,79,168,0.08);
    }
    .material-toggle input { accent-color:var(--blue); width:16px; height:16px; }

    .material-split {
        display:inline-flex; align-items:center; gap:8px;
        padding:8px 13px; margin-top:10px;
        background:var(--orange-l); border:1px solid rgba(245,145,30,0.2);
        border-radius:11px; font-size:10px; color:var(--orange-dk); letter-spacing:0.5px; font-weight:500;
    }

    .pricing-grid { display:grid; grid-template-columns:1fr 1fr 1fr; gap:14px; }
    @media (max-width:680px){ .pricing-grid{ grid-template-columns:1fr; } }
    .pricing-card {
        background:rgba(255,255,255,0.5); border:1px solid var(--border);
        border-radius:16px; padding:16px 18px;
        position:relative; overflow:hidden;
    }
    .pricing-card::before {
        content:''; position:absolute; top:0; left:0; right:0; height:3px;
        background:var(--pc, var(--blue));
    }
    .pricing-card.accent-orange { --pc:var(--orange); }
    .pricing-card.accent-green  { --pc:var(--green); }
    .pricing-card-label {
        font-size:9px; letter-spacing:2px; text-transform:uppercase;
        color:var(--muted); margin-bottom:10px; font-weight:600;
    }
    .pricing-card .form-control-inf {
        border:none; background:transparent; padding:0;
        font-family:'Bebas Neue',sans-serif; font-size:26px;
        color:var(--pc, var(--blue)); letter-spacing:2px;
        box-shadow:none !important;
    }

    .mt-2 { margin-top:12px; }
    .mt-3 { margin-top:18px; }

    .sub-label {
        font-size:9px; letter-spacing:3px; text-transform:uppercase;
        color:var(--orange-dk); margin-bottom:14px; padding-bottom:8px;
        border-bottom:1px solid var(--orange-l); font-weight:600;
    }
    .sub-label.spaced { margin-top:22px; }
    .divider-soft { height:1px; background:var(--line); margin:22px 0; }

    #payment_details { display:none; margin-top:18px; }
    .inf-pay-summary {
        background:rgba(27,79,168,0.05); border:1px solid var(--border);
        border-radius:14px; padding:16px 18px; margin-bottom:14px;
    }
    .inf-pay-row {
        display:flex; justify-content:space-between; align-items:baseline;
        padding:7px 0; border-bottom:1px solid rgba(27,79,168,0.06);
    }
    .inf-pay-row:last-child { border-bottom:none; }
    .inf-pay-key { font-size:10px; letter-spacing:1.5px; text-transform:uppercase; color:var(--muted); font-weight:600; }
    .inf-pay-val { font-size:13px; color:var(--text); font-weight:600; }
    .inf-pay-val.accent  { color:var(--orange-dk); }
    .inf-pay-val.blue    { color:var(--blue); }
    .inf-pay-val.success { color:var(--green); }

    .inf-inst-label {
        font-size:9px; letter-spacing:3px; text-transform:uppercase;
        color:var(--orange-dk); margin:16px 0 10px; padding-bottom:8px;
        border-bottom:1px solid var(--orange-l); font-weight:600;
    }

    #installments_table { width:100%; border-collapse:collapse; display:none; }
    #installments_table thead th {
        font-size:8px; letter-spacing:2px; text-transform:uppercase;
        color:var(--muted); padding:8px 10px; text-align:left;
        border-bottom:1px solid var(--border); font-weight:600;
    }
    #installments_table tbody td {
        font-size:12px; color:var(--text); font-weight:400;
        padding:9px 10px; border-bottom:1px solid rgba(27,79,168,0.05);
    }
    #installments_table tbody td:last-child { text-align:right; color:var(--orange-dk); }
    #installments_table tbody tr:last-child td { border-bottom:none; }

    .deposit-notice {
        font-size:12px; color:var(--muted); margin-bottom:14px; padding:13px 16px;
        background:rgba(27,79,168,0.05); border:1px solid var(--border); border-radius:14px;
        display:flex; align-items:center; justify-content:space-between; gap:12px;
    }
    .deposit-notice strong {
        color:var(--blue); font-family:'Bebas Neue',sans-serif; font-size:18px; letter-spacing:1px;
    }
    .payment-method-row {
        display:grid; grid-template-columns:1.5fr 1fr auto; gap:12px;
        align-items:end; margin-bottom:12px; padding:14px 16px;
        background:rgba(255,255,255,0.5); border:1px solid var(--border);
        border-radius:14px; animation:rowIn 0.25s ease both;
    }
    @keyframes rowIn { from{opacity:0;transform:translateY(-4px)} to{opacity:1;transform:none} }
    .payment-method-row .form-control-inf { margin:0; }
    .btn-remove-method {
        width:40px; height:40px; display:flex; align-items:center; justify-content:center;
        background:rgba(255,255,255,0.6); border:1px solid rgba(220,38,38,0.2); border-radius:11px;
        cursor:pointer; color:var(--red); transition:all 0.2s; flex-shrink:0;
    }
    .btn-remove-method:hover { background:var(--red-l); border-color:rgba(220,38,38,0.4); }
    .btn-add-method {
        display:inline-flex; align-items:center; gap:7px;
        padding:11px 18px; margin-top:4px; background:rgba(255,255,255,0.5);
        border:1px dashed rgba(27,79,168,0.3); border-radius:12px; color:var(--muted);
        font-family:'DM Sans',sans-serif; font-size:11px; letter-spacing:2px;
        text-transform:uppercase; cursor:pointer; transition:all 0.2s; font-weight:600;
    }
    .btn-add-method:hover { border-color:var(--blue); color:var(--blue); background:rgba(27,79,168,0.06); }
    .payment-total-row {
        display:flex; justify-content:space-between; align-items:center;
        padding:15px 18px; margin-top:12px; background:linear-gradient(120deg,var(--blue),var(--blue-2));
        border-radius:14px; font-size:12px; box-shadow:0 10px 24px rgba(27,79,168,0.3);
    }
    .payment-total-label { color:rgba(255,255,255,0.7); letter-spacing:2px; text-transform:uppercase; font-size:10px; font-weight:600; }
    .payment-total-value { font-family:'Bebas Neue',sans-serif; font-size:22px; letter-spacing:2px; color:#fff; }
    .payment-total-value.error { color:#FFD2D2; }
    .payment-total-value.success { color:#C7F9E3; }
    .payment-validation-msg {
        font-size:11px; margin-top:8px; padding:10px 14px;
        border-radius:11px; display:none; font-weight:500;
    }
    .payment-validation-msg.error { color:var(--red); background:var(--red-l); border:1px solid rgba(220,38,38,0.15); }
    .payment-validation-msg.success { color:var(--green); background:var(--green-l); border:1px solid rgba(5,150,105,0.15); }

    .deposit-error {
        display:flex; align-items:center; gap:8px; margin-top:12px;
        padding:12px 16px; background:var(--red-l);
        border:1px solid rgba(220,38,38,0.2); border-left:3px solid var(--red);
        border-radius:12px; font-size:12px; color:var(--red); font-weight:500;
    }

    .package-card {
        padding:16px 20px; background:rgba(255,255,255,0.5);
        border:1.5px solid var(--border); border-radius:16px; cursor:pointer;
        transition:all 0.25s; min-width:170px; position:relative; overflow:hidden;
    }
    .package-card::before {
        content:''; position:absolute; top:0; left:0; right:0; height:3px;
        background:var(--blue); opacity:0; transition:opacity 0.25s;
    }
    .package-card:hover { border-color:rgba(27,79,168,0.3); transform:translateY(-2px); }
    .package-card.selected { border-color:var(--blue); background:rgba(27,79,168,0.08); }
    .package-card.selected::before { opacity:1; }
    .package-card-levels {
        font-family:'Bebas Neue',sans-serif; font-size:28px; letter-spacing:2px;
        color:var(--blue); line-height:1;
    }
    .package-card-label { font-size:10px; letter-spacing:2px; text-transform:uppercase; color:var(--faint); margin-bottom:8px; font-weight:600; }
    .package-card-price { font-size:13px; color:var(--text); font-weight:600; margin-top:6px; }
    .package-card-per { font-size:10px; color:var(--muted); margin-top:3px; }
    .package-card-check {
        position:absolute; top:10px; right:10px; width:20px; height:20px;
        border-radius:50%; background:var(--blue);
        display:none; align-items:center; justify-content:center;
    }
    .package-card.selected .package-card-check { display:flex; }
    .optional-label { color:var(--faint); font-size:8px; letter-spacing:1px; }

    .reg-footer {
        max-width:1080px; margin:20px auto 0;
        background:var(--card); border:1px solid var(--border); border-radius:18px;
        padding:18px 26px; display:flex; align-items:center; justify-content:space-between;
        gap:14px; box-shadow:var(--glass-sh);
        position:sticky; bottom:16px; z-index:10;
    }
    .reg-footer-hint {
        font-size:11px; color:var(--muted); display:flex; align-items:center; gap:8px;
    }
    .reg-footer-actions { display:flex; align-items:center; gap:10px; }
    @media (max-width:680px) {
        .reg-footer { flex-direction:column; align-items:stretch; padding:12px 14px; gap:10px; }
        .reg-footer-hint { display:none; }
        .reg-footer-actions { width:100%; flex-direction:column-reverse; align-items:stretch; }
        .reg-footer-actions .btn-cancel, .reg-footer-actions .btn-submit { width:100%; justify-content:center; text-align:center; }
    }
    .btn-cancel {
        padding:12px 24px; background:rgba(255,255,255,0.5);
        border:1px solid var(--border); border-radius:12px;
        color:var(--muted); font-family:'DM Sans',sans-serif;
        font-size:11px; letter-spacing:2px; text-transform:uppercase;
        text-decoration:none; transition:all 0.25s; cursor:pointer; font-weight:600;
    }
    .btn-cancel:hover { border-color:var(--blue); color:var(--blue); text-decoration:none; }
    .btn-submit {
        display:inline-flex; align-items:center; gap:9px;
        padding:14px 34px; background:linear-gradient(135deg, var(--blue), var(--blue-2));
        border:none; border-radius:13px; color:#fff;
        font-family:'Bebas Neue',sans-serif; font-size:16px; letter-spacing:3px;
        cursor:pointer; transition:all 0.25s; box-shadow:0 12px 28px rgba(27,79,168,0.34);
    }
    .btn-submit:hover { transform:translateY(-2px); box-shadow:0 18px 40px rgba(27,79,168,0.44); }
    .btn-submit svg { stroke:#fff; }

    .reg-alert {
        max-width:1080px; margin:0 auto 16px; padding:14px 20px;
        background:var(--red-l); border:1px solid rgba(220,38,38,0.2);
        border-left:3px solid var(--red); border-radius:14px;
        display:flex; align-items:center; gap:12px; font-size:13px; color:var(--red);
    }
</style>

<div class="create-page">
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>
    <div class="orb orb-3"></div>
    <div class="reg-header">
        <div class="reg-header-left">
            <div class="reg-eyebrow">Registration</div>
            <h1 class="reg-title">Register Student</h1>
            <div class="reg-sub">Enroll a lead into a course &amp; set up payment</div>
        </div>
        <a href="{{ route('leads.index') }}" class="btn-back">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M19 12H5M12 19l-7-7 7-7"/>
            </svg>
            Back to Leads
        </a>
    </div>

    @if(session('error'))
    <div class="reg-alert">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="flex-shrink:0;">
            <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
        </svg>
        {{ session('error') }}
    </div>
    @endif

    <div class="lead-bar">
        <div class="lead-avatar">{{ strtoupper(substr($lead->full_name, 0, 1)) }}</div>
        <div class="lead-badge">
            <span class="lead-badge-label">Full Name</span>
            <span class="lead-badge-value">{{ $lead->full_name }}</span>
        </div>
        <div class="lead-badge">
            <span class="lead-badge-label">Phone</span>
            <span class="lead-badge-value">{{ $lead->phone }}</span>
        </div>
        <div class="lead-badge">
            <span class="lead-badge-label">Degree</span>
            <span class="lead-badge-value">{{ $lead->degree ?? '—' }}</span>
        </div>
        <div class="lead-badge">
            <span class="lead-badge-label">Location</span>
            <span class="lead-badge-value">{{ $lead->location ?? '—' }}</span>
        </div>
        @if($lead->start_preference_type)
        <div class="lead-badge">
            <span class="lead-badge-label">Start Preference</span>
            <span class="lead-badge-value">{{ $lead->start_preference_type }}</span>
        </div>
        @endif
    </div>

    <form id="main_form" method="POST" action="{{ route('registration.store') }}">
        @csrf
        <input type="hidden" name="lead_id"      value="{{ $lead->lead_id }}">
        <input type="hidden" name="final_price"  id="final_price_hidden">
        <input type="hidden" name="discount_value" id="discount_hidden">
        <input type="hidden" name="material_price" id="material_price_hidden">
        @if(!empty($resumeContext))
        <input type="hidden" name="resume_postponement_id" value="{{ $resumeContext['postponement_id'] }}">
        @endif

        @if(!empty($resumeContext))
        
        <div style="margin-bottom:18px; margin:0 auto 22px; padding:14px 18px;border-radius:10px;background:rgba(5, 92, 150, 0.06);border:1px solid rgba(5, 80, 150, 0.25);border-left:3px solid #054996;color:#1B4FA8;font-size:13px;line-height:1.55;display:flex;align-items:center;gap:12px; max-width:1080px;">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#056196" stroke-width="2" style="flex-shrink:0;"><polygon points="5 3 19 12 5 21 5 3"/></svg>
            <div>
                <strong>Resuming a postponed student.</strong>
                This re-registration is <strong>FREE</strong> — the course
                @if($resumeContext['type'] === 'private')
                    hours ({{ rtrim(rtrim(number_format((float) ($resumeContext['hours_remaining'] ?? 0), 2), '0'), '.') }}h remaining) are
                @elseif(!empty($resumeContext['package_id']))
                    package ({{ $resumeContext['package_name'] ?? 'level package' }}, {{ (int) ($resumeContext['package_units'] ?? 0) }} prepaid {{ \Illuminate\Support\Str::plural('unit', (int) ($resumeContext['package_units'] ?? 0)) }}) is
                @else
                    was already
                @endif
                carried over. Keep the same level/sublevel that was postponed
                @if($resumeContext['level_name'])(<strong>{{ $resumeContext['level_name'] }}@if($resumeContext['sublevel_name']) · {{ $resumeContext['sublevel_name'] }}@endif</strong>)@endif;
                you may not advance to a higher level on a free resume.
            </div>
        </div>
        @endif

        @if(!empty($packageInfo) && ($packageInfo['remaining'] ?? 0) > 0)
        
        <div style="margin-bottom:18px; margin:0 auto 22px; padding:14px 18px;border-radius:10px;background:rgba(58, 91, 237, 0.06);border:1px solid rgba(58, 121, 237, 0.25);border-left:3px solid #3a82ed;color:#1B4FA8;font-size:13px;line-height:1.55;display:flex;align-items:center;gap:12px; max-width:1080px;">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#3a55ed" stroke-width="2" style="flex-shrink:0;"><path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/></svg>
            <div>
                This student is on the <strong>{{ $packageInfo['name'] }}</strong> package with
                <strong>{{ $packageInfo['remaining'] }} {{ \Illuminate\Support\Str::plural('level', $packageInfo['remaining']) }}</strong>
                still prepaid ({{ ($packageInfo['total'] ?? 0) - ($packageInfo['remaining'] ?? 0) }} of {{ $packageInfo['total'] ?? 0 }} used).
                Register the next <strong>group</strong> level{{ !empty($packageInfo['course_name']) ? ' of ' . $packageInfo['course_name'] : '' }} below — it will be added at no charge (FREE) and won't count as a new paid level.
            </div>
        </div>
        @endif

        <div class="reg-layout">

            <div class="sec-card">
                <div class="sec-head">
                    <div class="sec-num">1</div>
                    <div class="sec-title">Course Setup</div>
                    <div class="sec-hint">Select course, level &amp; sublevel</div>
                </div>
                <div class="sec-body">
                    <div class="form-grid cols-3">
                        <div class="form-field">
                            <label class="form-label">Course <span class="required">*</span></label>
                            <select id="course_select" name="course_template_id" class="form-control-inf">
                                <option value="">— Select Course —</option>
                                @foreach($courses as $course)
                                    <option value="{{ $course->course_template_id }}"
                                        data-hours="{{ $course->total_hours ?? '' }}"
                                        {{ $lead->interested_course_template_id == $course->course_template_id ? 'selected' : '' }}>
                                        {{ $course->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-field">
                            <label class="form-label">Level</label>
                            <select id="level_select" name="level_id" class="form-control-inf"
                                    data-selected="{{ $lead->interested_level_id }}">
                                <option value="">— Select Level —</option>
                                @foreach($levels as $level)
                                    <option value="{{ $level->level_id }}"
                                        data-hours="{{ $level->total_hours ?? '' }}"
                                        {{ $lead->interested_level_id == $level->level_id ? 'selected' : '' }}>
                                        {{ $level->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-field">
                            <label class="form-label">Sublevel</label>
                            <select id="sublevel_select" name="sublevel_id" class="form-control-inf"
                                    data-selected="{{ $lead->interested_sublevel_id }}">
                                <option value="">— Select Sublevel —</option>
                                @foreach($sublevels as $sublevel)
                                    <option value="{{ $sublevel->sublevel_id }}"
                                        data-hours="{{ $sublevel->total_hours ?? '' }}"
                                        {{ $lead->interested_sublevel_id == $sublevel->sublevel_id ? 'selected' : '' }}>
                                        {{ $sublevel->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <div class="sec-card">
                <div class="sec-head">
                    <div class="sec-num">2</div>
                    <div class="sec-title">Enrollment &amp; Schedule</div>
                    <div class="sec-hint">Type, mode &amp; start</div>
                </div>
                <div class="sec-body">
                    <div class="form-grid">
                        
                        <div class="form-field">
                            @php $__privateDefault = (!empty($leftoverHours) && $leftoverHours > 0) || (!empty($resumeContext) && ($resumeContext['type'] ?? '') === 'private'); @endphp
                            <label class="form-label">Enrollment Type <span class="required">*</span></label>
                            <div class="segmented">
                                <label>
                                    <input type="radio" name="type" value="group" @if(!$__privateDefault) checked @endif>
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                                    Group
                                </label>
                                <label>
                                    <input type="radio" name="type" value="private" @if($__privateDefault) checked @endif>
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                                    Private
                                </label>
                            </div>
                        </div>

                        <div class="form-field">
                            <label class="form-label">Delivery Mode <span class="required">*</span></label>
                            <div class="segmented">
                                <label>
                                    <input type="radio" name="mode" value="Offline" checked>
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 21h18"/><path d="M5 21V7l8-4v18"/><path d="M19 21V11l-6-4"/></svg>
                                    Offline
                                </label>
                                <label>
                                    <input type="radio" name="mode" value="Online">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M23 7l-7 5 7 5V7z"/><rect x="1" y="5" width="15" height="14" rx="2" ry="2"/></svg>
                                    Online
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="divider-soft"></div>

                    <div class="form-field">
                        <label class="form-label">Start Option <span class="required">*</span></label>
                        <select id="patch_select" name="patch_option" class="form-control-inf"></select>
                        <input type="hidden" id="patch_id" name="patch_id">
                        <input type="hidden" name="course_instance_id" id="course_instance_id" value="">
                    </div>

                    <div id="custom_date_wrap" style="display:none;" class="mt-3">
                        <div class="form-field">
                            <label class="form-label">Specific Start Date <span class="required">*</span></label>
                            <input type="date" id="custom_date" name="custom_date"
                                   class="form-control-inf" style="color-scheme:light;">
                        </div>
                    </div>

                    <div id="private_extra" style="@if(!$__privateDefault)display:none;@endif">
                        <div class="divider-soft"></div>

                        <div id="teacher_block">
                            <div class="form-field">
                                <label class="form-label">Teacher</label>
                                <select id="teacher_select" name="teacher_id" class="form-control-inf">
                                    <option value="">— Select Teacher —</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-grid mt-3">
                            <div class="form-field">
                                <label class="form-label">Preferred Days</label>
                                <select id="day_select" name="day" class="form-control-inf">
                                    <option value="">— Select Days —</option>
                                    <option value="sat_tue">Saturday - Tuesday</option>
                                    <option value="sun_wed">Sunday - Wednesday</option>
                                    <option value="mon_thu">Monday - Thursday</option>
                                </select>
                            </div>
                            <div class="form-field">
                                @if(!empty($leftoverHours) && $leftoverHours > 0)
                                
                                <div style="margin-bottom:12px;padding:12px 15px;border-radius:8px;background:rgba(5, 68, 150, 0.06);border:1px solid rgba(5, 80, 150, 0.25);border-left:3px solid #055c96;color:#1B4FA8;font-size:12px;line-height:1.5;">
                                    <strong>{{ rtrim(rtrim(number_format($leftoverHours, 2), '0'), '.') }} hours</strong> carried over from this student's completed courses. These will be added to the new enrollment automatically — a new bundle is optional.
                                </div>
                                <label class="form-label">Bundle <span style="color:#7A8A9A;font-weight:400;">(optional — student already has {{ rtrim(rtrim(number_format($leftoverHours, 2), '0'), '.') }}h)</span></label>
                                @else
                                <label class="form-label">Bundle</label>
                                @endif
                                <select id="bundle_select" name="bundle_id" class="form-control-inf" data-leftover="{{ $leftoverHours ?? 0 }}">
                                    <option value="">@if(!empty($leftoverHours) && $leftoverHours > 0)— No extra bundle (use existing hours) —@else— Select Bundle —@endif</option>
                                    @foreach($bundles as $b)
                                        <option value="{{ $b->bundle_id }}" data-price="{{ $b->price }}" data-hours="{{ $b->hours }}" data-course="{{ $b->course_template_id ?? '' }}">
                                            {{ $b->name ? $b->name . ' — ' : '' }}{{ $b->hours }} hrs — {{ $b->price }} LE
                                        </option>
                                    @endforeach
                                </select>
                                
                                <div id="bundle_hours_warning" style="display:none;margin-top:8px;padding:10px 13px;border-radius:7px;background:rgba(245,145,30,0.07);border:1px solid rgba(245,145,30,0.25);border-left:3px solid #F5911E;color:#C47010;font-size:11px;line-height:1.5;">
                                    <strong>Heads up:</strong> <span id="bundle_hours_warning_text"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="sec-card" id="material_package_card">
                <div class="sec-head">
                    <div class="sec-num">3</div>
                    <div class="sec-title">Material &amp; Package</div>
                    <div class="sec-hint">Optional add-ons</div>
                </div>
                <div class="sec-body">
                    
                    <div id="material_section" style="display:none;">
                        <div class="sub-label">Study Materials</div>
                        <div id="materials_list"></div>
                        
                        <div id="material_ids_container"></div>
                        <input type="hidden" name="material_price" id="material_price_hidden" value="0">
                    </div>

                    <div id="package_section" style="display:none;">
                        <div class="sub-label spaced">Level Package <span class="optional-label">(Optional)</span></div>
                        <div id="package_options" style="display:flex;gap:12px;flex-wrap:wrap;margin-bottom:12px;"></div>
                        <input type="hidden" name="package_id" id="package_id_hidden">
                        <div id="package_selected_notice" style="display:none;
                            padding:12px 16px;margin-top:4px;
                            background:var(--blue-l);border:1px solid var(--border);
                            border-radius:8px;font-size:12px;color:var(--blue);">
                        </div>
                    </div>

                    <div id="addon_empty_hint" style="text-align:center;padding:20px;color:var(--faint);font-size:12px;">
                        Select a course to see available materials &amp; packages.
                    </div>
                </div>
            </div>

            <div class="sec-card">
                <div class="sec-head">
                    <div class="sec-num">4</div>
                    <div class="sec-title">Pricing &amp; Placement</div>
                    <div class="sec-hint">Course price &amp; test</div>
                </div>
                <div class="sec-body">
                    <div class="sub-label">Course Pricing</div>
                    <div class="pricing-grid">
                        <div class="pricing-card">
                            <div class="pricing-card-label">Base Price</div>
                            <input id="base_price" class="form-control-inf" readonly placeholder="—">
                        </div>
                        <div class="pricing-card">
                            <div class="pricing-card-label">Discount</div>
                            <input id="discount" class="form-control-inf" readonly placeholder="—">
                        </div>
                        <div class="pricing-card">
                            <div class="pricing-card-label">Final Price (Course)</div>
                            <input id="final_price" class="form-control-inf" readonly placeholder="—">
                        </div>
                    </div>

                    <div style="margin-top:14px;padding:16px 20px;border-radius:14px;background:rgba(27,79,168,0.07);border:1px solid rgba(27,79,168,0.16);display:flex;align-items:center;justify-content:space-between;gap:14px;flex-wrap:wrap;">
                        <span style="font-size:11px;letter-spacing:2px;text-transform:uppercase;color:#5A6A85;font-weight:700;">Grand Total <span style="color:#93A3BC;font-weight:500;text-transform:none;letter-spacing:0;">(course + material + test)</span></span>
                        <span id="grand_total_val" style="font-family:'Bebas Neue',sans-serif;font-size:28px;letter-spacing:1px;color:#1B4FA8;line-height:1;">0.00 LE</span>
                    </div>

                    <div class="sub-label spaced">Placement Test</div>
                    <div class="form-grid cols-3">
                        <div class="form-field">
                            <label class="form-label">Test Type</label>
                            <select id="test_fee_select" class="form-control-inf" onchange="onTestFeeChange()">
                                <option value="">— No Test —</option>
                                @foreach($testFees as $tf)
                                <option value="{{ $tf->id }}"
                                        data-fee="{{ $tf->fee }}"
                                        data-name="{{ $tf->name }}">
                                    {{ $tf->name }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-field">
                            <label class="form-label">Test Fee (LE)</label>
                            <input name="test_fee" id="test_fee_input" class="form-control-inf"
                                readonly placeholder="Auto-filled"
                                value="{{ old('test_fee', 0) }}">
                            <input type="hidden" name="test_fee_setting_id" id="test_fee_setting_id">
                        </div>
                        
                    </div>
                </div>
            </div>

            <div class="sec-card">
                <div class="sec-head">
                    <div class="sec-num">5</div>
                    <div class="sec-title">Payment</div>
                    <div class="sec-hint">Plan &amp; deposit</div>
                </div>
                <div class="sec-body">
                    <div class="form-field">
                        <label class="form-label">Payment Plan <span class="required">*</span></label>
                        <select id="payment_plan_id" name="payment_plan_id" class="form-control-inf">
                            <option value="">— Select Plan —</option>
                            @foreach($paymentPlans as $plan)
                                <option
                                    value="{{ $plan->payment_plan_id }}"
                                    data-deposit="{{ $plan->deposit_percentage }}"
                                    data-installments="{{ $plan->installment_count }}"
                                    data-grace="{{ $plan->grace_period_days }}"
                                    data-approval="{{ $plan->requires_admin_approval ? 1 : 0 }}">
                                    {{ $plan->name }}
                                    ({{ $plan->deposit_percentage }}% deposit
                                    @if($plan->installment_count > 0)
                                        · {{ $plan->installment_count }} installments
                                    @else
                                        · Full payment
                                    @endif)
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div id="payment_details">
                        <div class="inf-pay-summary" id="payment_summary"></div>
                        <div class="inf-inst-label" id="installments_label" style="display:none;">Installment Schedule</div>
                        <table id="installments_table">
                            <thead>
                                <tr><th>#</th><th>Amount</th><th>Due Date</th></tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>

                    <div id="deposit_section" style="display:none;">
                        <div class="divider-soft"></div>
                        <div class="sub-label">Deposit Payment Methods</div>

                        <div class="deposit-notice">
                            <span>Deposit required</span>
                            <strong id="deposit_required_amount">— LE</strong>
                        </div>

                        <div class="payment-methods-section">
                            <div id="payment_methods_container">
                                <div class="payment-method-row" id="method_row_0">
                                    <div class="form-field">
                                        <label class="form-label">Method</label>
                                        <select name="deposit_methods[0][method]" class="form-control-inf method-select">
                                            <option value="Cash">Cash</option>
                                            <option value="Instapay">Instapay</option>
                                            <option value="Vodafone_Cash">Vodafone Cash</option>
                                        </select>
                                    </div>
                                    <div class="form-field">
                                        <label class="form-label">Amount (LE)</label>
                                        <input type="number" name="deposit_methods[0][amount]"
                                            class="form-control-inf method-amount"
                                            placeholder="0.00" step="0.01" min="0"
                                            oninput="updatePaymentTotal()">
                                    </div>
                                    <div></div>
                                </div>
                            </div>

                            <button type="button" class="btn-add-method" onclick="addPaymentMethod()">
                                <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                    <path d="M12 5v14M5 12h14"/>
                                </svg>
                                Add Another Method
                            </button>

                            <div class="payment-total-row">
                                <span class="payment-total-label">Total Entered</span>
                                <span class="payment-total-value" id="payment_total_display">0.00 LE</span>
                            </div>

                            <div class="payment-validation-msg" id="payment_validation_msg"></div>
                        </div>
                    </div>

                    @error('deposit_methods')
                        <div class="deposit-error">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="10"/><path d="M12 8v4m0 4h.01"/>
                            </svg>
                            {{ $message }}
                        </div>
                    @enderror
                </div>
            </div>

            <div class="sec-card">
                <div class="sec-head">
                    <div class="sec-num">6</div>
                    <div class="sec-title">Registration Notes</div>
                    <div class="sec-hint">Optional</div>
                </div>
                <div class="sec-body">
                    <div class="form-field">
                        <label class="form-label">Notes</label>
                        <textarea name="notes" class="form-control-inf"
                                  placeholder="Any additional notes about this registration..."></textarea>
                    </div>
                </div>
            </div>

        </div>

        <input type="hidden" id="student_name"  value="{{ $lead->full_name }}">
        <input type="hidden" id="student_phone" value="{{ $lead->phone }}">

        <div class="reg-footer">
            <div class="reg-footer-hint">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/>
                </svg>
                Review the invoice before confirming registration.
            </div>
            <div class="reg-footer-actions">
                <a href="{{ route('leads.index') }}" class="btn-cancel">Cancel</a>
                <button type="button" id="preview_invoice_btn" class="btn-submit">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                        <polyline points="14 2 14 8 20 8"/>
                    </svg>
                    <span>Review &amp; Register</span>
                </button>
            </div>
        </div>
    </form>

    @include('registration.invoice')

</div>

<script>
    window.__pkgContinuation = {{ (!empty($packageInfo) && ($packageInfo['remaining'] ?? 0) > 0) ? 'true' : 'false' }};
    window.__pkgContinuationCourse = @json($packageInfo['course_template_id'] ?? null);
    window.__resume = {{ !empty($resumeContext) ? 'true' : 'false' }};
</script>
<script src="{{ asset('js/register/register-modal.js') }}"></script>

<script>
    (function() {
        const hint = document.getElementById('addon_empty_hint');
        const matSection = document.getElementById('material_section');
        const pkgSection = document.getElementById('package_section');
        if (!hint) return;

        const observer = new MutationObserver(() => {
            const matVisible = matSection && matSection.style.display !== 'none';
            const pkgVisible = pkgSection && pkgSection.style.display !== 'none';
            hint.style.display = (matVisible || pkgVisible) ? 'none' : 'block';
        });

        [matSection, pkgSection].forEach(el => {
            if (el) observer.observe(el, { attributes:true, attributeFilter:['style'] });
        });
    })();
</script>

<script>
    (function() {
        const courseSel   = document.getElementById('course_select');
        const levelSel     = document.getElementById('level_select');
        const sublevelSel  = document.getElementById('sublevel_select');
        const bundleSel   = document.getElementById('bundle_select');
        const warnBox     = document.getElementById('bundle_hours_warning');
        const warnText    = document.getElementById('bundle_hours_warning_text');
        if (!courseSel || !bundleSel || !warnBox) return;

        function currentRequiredHours() {
            const sublevelOpt = sublevelSel?.options[sublevelSel.selectedIndex];
            if (sublevelSel?.value && sublevelOpt?.dataset.hours) {
                return { hours: parseFloat(sublevelOpt.dataset.hours || 0), label: 'sublevel' };
            }
            const levelOpt = levelSel?.options[levelSel.selectedIndex];
            if (levelSel?.value && levelOpt?.dataset.hours) {
                return { hours: parseFloat(levelOpt.dataset.hours || 0), label: 'level' };
            }
            const courseOpt = courseSel.options[courseSel.selectedIndex];
            return { hours: parseFloat(courseOpt?.dataset.hours || 0), label: 'course' };
        }

        function checkBundleHours() {
            const bundleOpt = bundleSel.options[bundleSel.selectedIndex];

            const { hours: courseHours, label: scopeLabel } = currentRequiredHours();
            const bundleHours = parseFloat(bundleOpt?.dataset.hours || 0);
            const leftover    = parseFloat(bundleSel.dataset.leftover || 0);

            const totalAvailable = leftover + bundleHours;

            if (!courseHours || totalAvailable <= 0) { warnBox.style.display = 'none'; return; }

            if (totalAvailable < courseHours) {
                const diff = (courseHours - totalAvailable).toFixed(courseHours % 1 === 0 && totalAvailable % 1 === 0 ? 0 : 1);
                const haveStr = leftover > 0
                    ? `${totalAvailable} hours available (${leftover} carried + ${bundleHours} bundle)`
                    : `the selected bundle only has ${bundleHours}`;
                warnText.textContent =
                    `This ${scopeLabel} needs ${courseHours} hours but ${haveStr}. `
                    + `The student will need ${diff} more hour(s) to finish the ${scopeLabel}.`;
                warnBox.style.display = 'block';
            } else {
                warnBox.style.display = 'none';
            }
        }

        function filterBundlesByCourse() {
            const courseId = courseSel.value;
            let visible = 0;
            Array.from(bundleSel.options).forEach(opt => {
                if (!opt.value) return;
                const bc = opt.dataset.course || '';
                const ok = !bc || (courseId && String(bc) === String(courseId));
                opt.hidden = !ok;
                opt.disabled = !ok;
                if (ok) visible++;
            });
            const current = bundleSel.options[bundleSel.selectedIndex];
            if (current && current.value && current.disabled) {
                bundleSel.value = '';
                bundleSel.dispatchEvent(new Event('change'));
            }
            if (!visible && !parseFloat(bundleSel.dataset.leftover || 0)) {
                bundleSel.options[0].textContent = courseId ? '— No bundles for this course —' : '— Select a course first —';
            } else if (!parseFloat(bundleSel.dataset.leftover || 0)) {
                bundleSel.options[0].textContent = '— Select Bundle —';
            }
        }

        courseSel.addEventListener('change', filterBundlesByCourse);
        courseSel.addEventListener('change', checkBundleHours);
        levelSel?.addEventListener('change', checkBundleHours);
        sublevelSel?.addEventListener('change', checkBundleHours);
        bundleSel.addEventListener('change', checkBundleHours);

        filterBundlesByCourse();
        checkBundleHours();
    })();
</script>

<script>
window.addEventListener('pageshow', function (e) {
    if (e.persisted) {
        window.location.reload();
    }
});
</script>

@endsection