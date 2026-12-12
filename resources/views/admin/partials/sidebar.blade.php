<style>
:root {
    --sb-w: 230px;
    --sb-w-col: 64px;
    --sb-bg: rgba(255,255,255,0.5);
    --sb-border: rgba(27,79,168,0.08);
    --sb-blue: #1B4FA8;
    --sb-text: #5A6A7A;
    --sb-active-bg: rgba(27,79,168,0.10);
    --sb-hover-bg: rgba(27,79,168,0.06);
    --sb-label: #AAB8C8;
    --sb-ease: 0.22s cubic-bezier(0.16,1,0.3,1);
}

#adminSidebar {
    width: var(--sb-w);
    flex-shrink: 0;
    background: var(--sb-bg);
    backdrop-filter: blur(20px) saturate(160%);
    -webkit-backdrop-filter: blur(20px) saturate(160%);
    border-right: 1px solid rgba(255,255,255,0.5);
    position: sticky;
    top: 64px;
    height: calc(100vh - 64px);
    display: flex;
    flex-direction: column;
    overflow: hidden;
    transition: width var(--sb-ease);
    z-index: 40;
    font-family: 'DM Sans', sans-serif;
}
#adminSidebar.collapsed { width: var(--sb-w-col); }

.sb-nav {
    flex: 1;
    min-height: 0;
    display: flex;
    flex-direction: column;
    overflow-y: auto;
    overflow-x: hidden;
    overscroll-behavior: contain;
    padding: 6px 0 24px;
    scrollbar-width: thin;
    scrollbar-color: rgba(27,79,168,0.18) transparent;
}
.sb-nav::-webkit-scrollbar { width: 4px; }
.sb-nav::-webkit-scrollbar-track { background: transparent; }
.sb-nav::-webkit-scrollbar-thumb { background: rgba(27,79,168,0.18); border-radius: 2px; }
.sb-nav::-webkit-scrollbar-thumb:hover { background: rgba(27,79,168,0.32); }

.sb-group { flex-shrink: 0; }
.sb-group-head {
    width: 100%;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    padding: 10px 16px 6px;
    background: none;
    border: 0;
    cursor: pointer;
    user-select: none;
    font: inherit;
    text-align: left;
}
.sb-group-head:focus-visible { outline: 2px solid rgba(27,79,168,0.35); outline-offset: -2px; border-radius: 6px; }
.sb-group-label {
    font-size: 11px;
    letter-spacing: 2px;
    text-transform: uppercase;
    color: var(--sb-blue);
    font-weight: 700;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    transition: opacity var(--sb-ease);
}
.sb-group-chev {
    flex-shrink: 0;
    color: var(--sb-label);
    transition: transform 0.2s, color 0.2s;
}
.sb-group-head:hover .sb-group-chev { color: var(--sb-blue); }
.sb-group.closed .sb-group-chev { transform: rotate(-90deg); }

.sb-group-body {
    display: grid;
    grid-template-rows: 1fr;
    transition: grid-template-rows 0.3s cubic-bezier(0.16,1,0.3,1);
}
.sb-group.closed .sb-group-body { grid-template-rows: 0fr; }
.sb-group-inner { overflow: hidden; min-height: 0; }

.sl {
    display: flex;
    align-items: center;
    gap: 11px;
    padding: 9px 16px;
    font-size: 14px;
    letter-spacing: 0.2px;
    color: var(--sb-text);
    text-decoration: none;
    transition: all 0.16s;
    border-left: 3px solid transparent;
    white-space: nowrap;
    overflow: hidden;
    position: relative;
}
.sl:hover {
    color: var(--sb-blue);
    background: var(--sb-hover-bg);
    border-left-color: rgba(27,79,168,0.2);
    text-decoration: none;
}
.sl.active {
    color: var(--sb-blue);
    background: var(--sb-active-bg);
    border-left-color: var(--sb-blue);
    font-weight: 600;
}
.sl svg { flex-shrink:0; opacity:0.55; min-width:16px; transition:opacity 0.16s; }
.sl:hover svg, .sl.active svg { opacity:1; }
.sl-txt { transition: opacity var(--sb-ease); overflow:hidden; text-overflow: ellipsis; }
.sl-bdg {
    margin-left:auto; font-size:11px; font-weight:700;
    padding:1px 6px; border-radius:8px;
    background:#F5911E; color:#fff; flex-shrink:0;
    transition: opacity var(--sb-ease);
}

.sb-div { height:1px; background:var(--sb-border); margin:6px 14px; flex-shrink:0; }

.sb-no-anim, .sb-no-anim * { transition: none !important; }

#adminSidebar.collapsed .sb-group-head { display: none; }
#adminSidebar.collapsed .sb-group-body { grid-template-rows: 1fr; }
#adminSidebar.collapsed .sl-txt,
#adminSidebar.collapsed .sl-bdg { opacity:0; width:0; pointer-events:none; }
#adminSidebar.collapsed .sl {
    padding: 10px 0;
    justify-content: center;
    border-left-color: transparent !important;
}
#adminSidebar.collapsed .sl.active { background: var(--sb-active-bg); }

.sb-overlay {
    display:none; position:fixed; inset:0;
    background:rgba(10,20,40,0.4); backdrop-filter:blur(2px); z-index:39;
}
.sb-overlay.show { display:block; }

@media(max-width:768px){
    #adminSidebar {
        position:fixed; top:0; left:0; height:100vh;
        z-index:50; transform:translateX(-100%);
        transition:transform var(--sb-ease), width var(--sb-ease);
        width:var(--sb-w) !important;
        background:rgba(255,255,255,0.92);
    }
    #adminSidebar.mobile-open { transform:translateX(0); }
}
</style>


<div class="sb-overlay" id="sbOverlay" onclick="closeMobileSidebar()"></div>

<aside id="adminSidebar">
<nav class="sb-nav" id="adminSidebarNav">

    <div class="sb-group" data-group="overview">
        <button type="button" class="sb-group-head" onclick="toggleSbGroup(this)">
            <span class="sb-group-label">Overview</span>
            <svg class="sb-group-chev" width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"/></svg>
        </button>
        <div class="sb-group-body"><div class="sb-group-inner">
        <a href="{{ route('admin.dashboard') }}" data-tip="Dashboard"
           class="sl {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
            <span class="sl-txt">Dashboard</span>
        </a>
        </div></div>
    </div>

    <div class="sb-div"></div>

    <div class="sb-group" data-group="human-resources">
        <button type="button" class="sb-group-head" onclick="toggleSbGroup(this)">
            <span class="sb-group-label">Human Resources</span>
            <svg class="sb-group-chev" width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"/></svg>
        </button>
        <div class="sb-group-body"><div class="sb-group-inner">
        <a href="{{ route('admin.employees.index') }}" data-tip="Employees"
           class="sl {{ request()->routeIs('admin.employees.*') ? 'active' : '' }}">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            <span class="sl-txt">Employees</span>
        </a>
        <a href="{{ route('students.index') }}" data-tip="Students"
           class="sl {{ request()->routeIs('students.*') ? 'active' : '' }}">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
            <span class="sl-txt">Students</span>
        </a>
        </div></div>
    </div>

    <div class="sb-div"></div>

    <div class="sb-group" data-group="academic">
        <button type="button" class="sb-group-head" onclick="toggleSbGroup(this)">
            <span class="sb-group-label">Academic</span>
            <svg class="sb-group-chev" width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"/></svg>
        </button>
        <div class="sb-group-body"><div class="sb-group-inner">
        <a href="{{ route('admin.patches.index') }}" data-tip="Batches"
           class="sl {{ request()->routeIs('admin.patches.*') ? 'active' : '' }}">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
            <span class="sl-txt">Batches</span>
        </a>
        <a href="{{ route('admin.slots.index') }}" data-tip="Slots"
        class="sl {{ request()->routeIs('admin.slots.*') ? 'active' : '' }}">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            <span class="sl-txt">Slots</span>
        </a>
        <a href="{{ route('admin.courses.index') }}" data-tip="Courses"
           class="sl {{ request()->routeIs('admin.courses.*') ? 'active' : '' }}">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
            <span class="sl-txt">Courses</span>
        </a>
        <a href="{{ route('admin.rooms.index') }}" data-tip="Rooms"
           class="sl {{ request()->routeIs('admin.rooms.*') ? 'active' : '' }}">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
            <span class="sl-txt">Rooms</span>
        </a>
        <a href="{{ route('admin.materials.index') }}" data-tip="Materials"
           class="sl {{ request()->routeIs('admin.materials.*') ? 'active' : '' }}">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
            <span class="sl-txt">Materials</span>
        </a>
        <a href="{{ route('admin.test-fees.index') }}" data-tip="Test Fees"
           class="sl {{ request()->routeIs('admin.test-fees.*') ? 'active' : '' }}">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 11l3 3L22 4"/><circle cx="12" cy="12" r="10"/></svg>
            <span class="sl-txt">Test Fees</span>
        </a>
        <a href="{{ route('admin.certificates.index') }}" data-tip="Certificates"
           class="sl {{ request()->routeIs('admin.certificates.*') ? 'active' : '' }}">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="6"/><path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/></svg>
            <span class="sl-txt">Certificates</span>
        </a>
        <a href="{{ route('admin.english-levels.index') }}" data-tip="English Levels"
           class="sl {{ request()->routeIs('admin.english-levels.*') ? 'active' : '' }}">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
            <span class="sl-txt">English Levels</span>
        </a>
        <a href="{{ route('admin.contract-types.index') }}" data-tip="Contract Types"
           class="sl {{ request()->routeIs('admin.contract-types.*') ? 'active' : '' }}">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
            <span class="sl-txt">Contract Types</span>
        </a>
        <a href="{{ route('admin.payment-policy.index') }}" data-tip="Payment Plans"
           class="sl {{ request()->routeIs('admin.payment-policy.*') ? 'active' : '' }}">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="4" width="22" height="16" rx="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>
            <span class="sl-txt">Payment Plans</span>
        </a>
        <a href="{{ route('admin.offers.index') }}" data-tip="Offers"
           class="sl {{ request()->routeIs('admin.offers.*') ? 'active' : '' }}">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/></svg>
            <span class="sl-txt">Offers</span>
        </a>
        <a href="{{ route('admin.packages.index') }}" data-tip="Packages"
           class="sl {{ request()->routeIs('admin.packages.*') ? 'active' : '' }}">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>
            <span class="sl-txt">Packages</span>
        </a>
        <a href="{{ route('admin.bundles.index') }}" data-tip="Bundles"
           class="sl {{ request()->routeIs('admin.bundles.*') ? 'active' : '' }}">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8M12 17v4"/></svg>
            <span class="sl-txt">Bundles</span>
        </a>
        </div></div>
    </div>

    <div class="sb-div"></div>

    <div class="sb-group" data-group="financial">
        <button type="button" class="sb-group-head" onclick="toggleSbGroup(this)">
            <span class="sb-group-label">Financial</span>
            <svg class="sb-group-chev" width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"/></svg>
        </button>
        <div class="sb-group-body"><div class="sb-group-inner">
        <a href="{{ route('admin.outstanding.index') }}" data-tip="Outstanding"
           class="sl {{ request()->routeIs('admin.outstanding.*') ? 'active' : '' }}">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            <span class="sl-txt">Outstanding</span>
        </a>
        <a href="{{ route('admin.installments.index') }}" data-tip="Installments"
           class="sl {{ request()->routeIs('admin.installments.*') ? 'active' : '' }}">
            @php $pi = \App\Models\Finance\InstallmentApprovalLog::whereHas('enrollment')->where('status','Pending')->count(); @endphp
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
            <span class="sl-txt">Installments</span>
            @if($pi > 0)<span class="sl-bdg">{{ $pi }}</span>@endif
        </a>
        <a href="{{ route('admin.refunds.index') }}" data-tip="Refunds"
           class="sl {{ request()->routeIs('admin.refunds.*') ? 'active' : '' }}">
            @php $pr = \App\Models\Finance\RefundRequest::where('status','Pending')->count(); @endphp
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 10h10a8 8 0 0 1 8 8v2M3 10l6 6m-6-6l6-6"/></svg>
            <span class="sl-txt">Refunds</span>
            @if($pr > 0)<span class="sl-bdg">{{ $pr }}</span>@endif
        </a>
        <a href="{{ route('admin.postponed.index') }}" data-tip="Postponed"
        class="sl {{ request()->routeIs('admin.postponed.*') ? 'active' : '' }}">
            @php $pp = \App\Models\Enrollment\Postponement::where('status','Active')->count(); @endphp
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="12" cy="12" r="10"/>
                <polyline points="12 6 12 12 16 14"/>
            </svg>
            <span class="sl-txt">Postponed</span>
            <!-- @if($pp > 0)<span class="sl-bdg">{{ $pp }}</span>@endif -->
        </a>
        <a href="{{ route('admin.manual-transactions.index') }}" class="sl {{ request()->routeIs('admin.manual-transactions.*') ? 'active' : '' }}" data-tip="Manual Transactions">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>
            <span class="sl-txt">Manual Transactions</span>
        </a>
        </div></div>
    </div>

    <div class="sb-div"></div>

    <div class="sb-group" data-group="monitoring">
        <button type="button" class="sb-group-head" onclick="toggleSbGroup(this)">
            <span class="sb-group-label">Monitoring</span>
            <svg class="sb-group-chev" width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"/></svg>
        </button>
        <div class="sb-group-body"><div class="sb-group-inner">
        <a href="{{ route('admin.reports.index') }}" data-tip="Reports"
           class="sl {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
            @php $prp = \App\Models\Reports\Report::where('status','Submitted')->count(); @endphp
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
            <span class="sl-txt">Reports</span>
            @if($prp > 0)<span class="sl-bdg">{{ $prp }}</span>@endif
        </a>
        <a href="{{ route('private-hours.index') }}" data-tip="Private Hours"
           class="sl {{ request()->routeIs('private-hours.*') ? 'active' : '' }}">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            <span class="sl-txt">Private Hours</span>
        </a>
        <a href="{{ route('packages-tracking.index') }}" data-tip="Group Packages"
        class="sl {{ request()->routeIs('packages-tracking.*') ? 'active' : '' }}">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/></svg>
            <span class="sl-txt">Group Packages</span>
        </a>
        <a href="{{ route('admin.sales.index') }}" data-tip="Sales"
           class="sl {{ request()->routeIs('admin.sales.*') ? 'active' : '' }}">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
            <span class="sl-txt">Sales</span>
        </a>
        <a href="{{ route('admin.audit.index') }}" data-tip="Audit Logs"
           class="sl {{ request()->routeIs('admin.audit.*') ? 'active' : '' }}">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
            <span class="sl-txt">Audit Logs</span>
        </a>
        <a href="{{ route('admin.branches.index') }}" data-tip="Branches"
        class="sl {{ request()->routeIs('admin.branches.*') ? 'active' : '' }}">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
            <span class="sl-txt">Branches</span>
        </a>
        </div></div>
    </div>

</nav>
</aside>

<script>
const _sb  = document.getElementById('adminSidebar');
const _sbo = document.getElementById('sbOverlay');
const _sbn = document.getElementById('adminSidebarNav');
const _KEY = 'adm_sb_col';
const _GROUP_KEY = 'adm_sb_group_';
const _SCROLL_KEY = 'adm_sb_scroll';

function _sbGet(store, key) { try { return window[store].getItem(key); } catch (e) { return null; } }
function _sbSet(store, key, value) { try { window[store].setItem(key, value); } catch (e) {} }

_sb.classList.add('sb-no-anim');

if (_sbGet('localStorage', _KEY) === '1' && window.innerWidth > 768) _sb.classList.add('collapsed');

function _sbSyncTips() {
    const iconsOnly = _sb.classList.contains('collapsed');
    _sb.querySelectorAll('.sl[data-tip]').forEach(link => {
        if (iconsOnly) link.setAttribute('title', link.dataset.tip);
        else link.removeAttribute('title');
    });
}
_sbSyncTips();

_sb.querySelectorAll('.sb-group').forEach(group => {
    const hasActive = group.querySelector('.sl.active') !== null;
    if (_sbGet('localStorage', _GROUP_KEY + group.dataset.group) === '1' && !hasActive) group.classList.add('closed');
    group.querySelector('.sb-group-head').setAttribute('aria-expanded', group.classList.contains('closed') ? 'false' : 'true');
});

const _sbSavedScroll = parseInt(_sbGet('sessionStorage', _SCROLL_KEY) || '0', 10);
if (_sbSavedScroll > 0) _sbn.scrollTop = _sbSavedScroll;
const _sbActive = _sbn.querySelector('.sl.active');
if (_sbActive) {
    const navBox = _sbn.getBoundingClientRect();
    const linkBox = _sbActive.getBoundingClientRect();
    if (linkBox.top < navBox.top || linkBox.bottom > navBox.bottom) {
        _sbn.scrollTop += linkBox.top - navBox.top - (navBox.height - linkBox.height) / 2;
    }
}

requestAnimationFrame(() => requestAnimationFrame(() => _sb.classList.remove('sb-no-anim')));

_sbn.addEventListener('scroll', () => _sbSet('sessionStorage', _SCROLL_KEY, String(_sbn.scrollTop)), { passive: true });

function toggleSbGroup(head) {
    const group = head.closest('.sb-group');
    const closed = group.classList.toggle('closed');
    head.setAttribute('aria-expanded', closed ? 'false' : 'true');
    _sbSet('localStorage', _GROUP_KEY + group.dataset.group, closed ? '1' : '0');
}

function toggleSidebar() {
    _sb.classList.toggle('collapsed');
    _sbSet('localStorage', _KEY, _sb.classList.contains('collapsed') ? '1' : '0');
    _sbSyncTips();
}
function openMobileSidebar()  { _sb.classList.add('mobile-open');    _sbo.classList.add('show');    document.body.style.overflow='hidden'; }
function closeMobileSidebar() { _sb.classList.remove('mobile-open'); _sbo.classList.remove('show'); document.body.style.overflow=''; }
</script>
