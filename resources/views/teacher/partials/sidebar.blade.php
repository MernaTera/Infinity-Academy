<style>
:root{
    --tsb-w: 230px;
    --tsb-w-collapsed: 64px;
    --tsb-bg: rgba(255,255,255,0.5);
    --tsb-border: rgba(27,79,168,0.08);
    --tsb-green: #1B4FA8;
    --tsb-active-bg: rgba(27,79,168,0.06);
    --tsb-active-text: #1B4FA8;
    --tsb-hover-bg: rgba(27,79,168,0.03);
    --tsb-text: #5A6A7A;
    --tsb-label: rgba(27,79,168,0.5);
    --tsb-transition: 0.25s cubic-bezier(0.16,1,0.3,1);
}

#teacherSidebar{
    width: var(--tsb-w);
    flex-shrink: 0;
    background: var(--tsb-bg);
    backdrop-filter: blur(20px) saturate(160%);
    -webkit-backdrop-filter: blur(20px) saturate(160%);
    border-right: 1px solid rgba(255,255,255,0.5);
    position: sticky;
    top: 62px;
    height: calc(100vh - 62px);
    display: flex;
    flex-direction: column;
    overflow: hidden;
    transition: width var(--tsb-transition);
    z-index: 40;
    font-family: 'DM Sans', sans-serif;
}
#teacherSidebar.collapsed{ width: var(--tsb-w-collapsed); }

.tsb-scroll{
    flex: 1;
    overflow-y: auto;
    overflow-x: hidden;
    padding: 16px 0 24px;
    scrollbar-width: thin;
    scrollbar-color: rgba(27,79,168,0.1) transparent;
}
.tsb-scroll::-webkit-scrollbar{ width: 3px; }
.tsb-scroll::-webkit-scrollbar-track{ background: transparent; }
.tsb-scroll::-webkit-scrollbar-thumb{ background: rgba(27,79,168,0.12); border-radius: 2px; }

.tsb-toggle{
    height: 48px;
    display: flex;
    align-items: center;
    justify-content: flex-end;
    padding: 0 16px;
    border-top: 1px solid var(--tsb-border);
    flex-shrink: 0;
}
.tsb-toggle-btn{
    width: 28px; height: 28px;
    border: 1px solid var(--tsb-border);
    border-radius: 6px;
    background: transparent;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--tsb-label);
    transition: all 0.2s;
}
.tsb-toggle-btn:hover{ background: var(--tsb-hover-bg); color: var(--tsb-green); border-color: rgba(27,79,168,0.2); }

.tsb-section{ margin-top: 4px; }
.tsb-section-header{
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 12px 18px 6px;
    cursor: pointer;
    user-select: none;
}
.tsb-section-label{
    font-size: 11px;
    letter-spacing: 2px;
    text-transform: uppercase;
    color: var(--tsb-green);
    font-weight: 700;
    white-space: nowrap;
    overflow: hidden;
    transition: opacity var(--tsb-transition);
}
.tsb-section-chevron{
    color: var(--tsb-label);
    transition: transform 0.2s;
    flex-shrink: 0;
    opacity: 0.7;
}
.tsb-section.collapsed-section .tsb-section-chevron{ transform: rotate(-90deg); }
.tsb-section-body{
    overflow: hidden;
    transition: max-height 0.3s cubic-bezier(0.16,1,0.3,1);
    max-height: 600px;
}
.tsb-section.collapsed-section .tsb-section-body{ max-height: 0; }

.tsl-link{
    display: flex;
    align-items: center;
    gap: 11px;
    padding: 9px 16px;
    font-size: 13px;
    letter-spacing: 0.5px;
    text-transform: uppercase;
    color: var(--tsb-text);
    text-decoration: none;
    transition: all 0.18s;
    border-left: 2px solid transparent;
    white-space: nowrap;
    overflow: hidden;
    position: relative;
}
.tsl-link:hover{
    color: var(--tsb-active-text);
    background: var(--tsb-hover-bg);
    border-left-color: rgba(27,79,168,0.2);
    text-decoration: none;
}
.tsl-link.active{
    color: var(--tsb-active-text);
    background: var(--tsb-active-bg);
    border-left-color: var(--tsb-green);
    font-weight: 600;
}
.tsl-link svg{ flex-shrink: 0; opacity: 0.55; transition: opacity 0.18s; min-width: 16px; }
.tsl-link:hover svg,.tsl-link.active svg{ opacity: 1; }
.tsl-link-text{ transition: opacity var(--tsb-transition); overflow: hidden; }

.tsl-badge{
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 18px; height: 18px;
    padding: 0 5px;
    border-radius: 9px;
    background: rgba(220,38,38,0.1);
    color: #DC2626;
    font-size: 11px;
    font-weight: 600;
    margin-left: auto;
    flex-shrink: 0;
}

.tsl-div{ height: 1px; background: var(--tsb-border); margin: 6px 16px; }
.tsl-view-tag{
    font-size: 10px; letter-spacing: 1px; text-transform: uppercase;
    color: #AAB8C8; margin-left: auto; flex-shrink: 0;
}

#teacherSidebar.collapsed .tsl-link-text,
#teacherSidebar.collapsed .tsl-badge,
#teacherSidebar.collapsed .tsl-view-tag{
    opacity: 0; width: 0; pointer-events: none;
}

#teacherSidebar.collapsed .tsb-section-header{
    display: none;
}

#teacherSidebar.collapsed .tsb-section-body{
    max-height: 600px !important;
}

#teacherSidebar.collapsed .tsb-section{
    margin-top: 0;
}

#teacherSidebar.collapsed .tsb-section + .tsb-section{
    border-top: 1px solid var(--tsb-border);
    margin-top: 6px;
    padding-top: 6px;
}

#teacherSidebar.collapsed .tsl-link{
    padding: 11px 0;
    justify-content: center;
    border-left: none !important;
    position: relative;
}

#teacherSidebar.collapsed .tsl-link.active{
    background: var(--tsb-active-bg);
}
#teacherSidebar.collapsed .tsl-link.active svg{
    color: var(--tsb-green);
    opacity: 1;
}

#teacherSidebar.collapsed .tsl-link.active::before{
    content: '';
    position: absolute;
    right: 0;
    top: 50%;
    transform: translateY(-50%);
    width: 3px;
    height: 20px;
    background: var(--tsb-green);
    border-radius: 2px 0 0 2px;
}

#teacherSidebar.collapsed .tsl-div{
    display: none;
}

#teacherSidebar.collapsed .tsl-link svg{
    min-width: 16px;
    width: 16px;
    height: 16px;
}

#teacherSidebar.collapsed .tsb-toggle-btn svg{ transform: rotate(180deg); }

#teacherSidebar.collapsed .tsl-link::after{
    content: attr(data-label);
    position: absolute;
    left: calc(var(--tsb-w-collapsed) + 8px);
    top: 50%; transform: translateY(-50%);
    background: #1A2A4A; color: #fff;
    font-size: 10px; letter-spacing: 1px; text-transform: uppercase;
    padding: 5px 10px; border-radius: 4px;
    white-space: nowrap; pointer-events: none;
    opacity: 0; transition: opacity 0.15s; z-index: 999;
}
#teacherSidebar.collapsed .tsl-link:hover::after{ opacity: 1; }

#teacherSidebar.collapsed .tsl-link::after{
    content: attr(data-label);
    position: absolute;
    left: calc(var(--tsb-w-collapsed) + 8px);
    top: 50%; transform: translateY(-50%);
    background: #1A2A4A; color: #fff;
    font-size: 10px; letter-spacing: 1px; text-transform: uppercase;
    padding: 5px 10px; border-radius: 4px;
    white-space: nowrap; pointer-events: none;
    opacity: 0; transition: opacity 0.15s; z-index: 999;
}
#teacherSidebar.collapsed .tsl-link:hover::after{ opacity: 1; }

.tsb-overlay{
    display: none;
    position: fixed; inset: 0;
    background: rgba(10,20,40,0.4);
    backdrop-filter: blur(2px);
    z-index: 39;
}
.tsb-overlay.show{ display: block; }

@media(max-width:900px){
    #teacherSidebar{
        position: fixed; top: 0; left: 0; height: 100vh;
        z-index: 50;
        transform: translateX(-100%);
        transition: transform var(--tsb-transition);
        width: var(--tsb-w) !important;
        box-shadow: 4px 0 24px rgba(27,79,168,0.15);
    }
    #teacherSidebar.mobile-open{ transform: translateX(0); }
    .tsb-toggle{ display: none; }
}
</style>

<div class="tsb-overlay" id="tsbOverlay" onclick="closeTSidebar()"></div>

<aside id="teacherSidebar">
    <div class="tsb-scroll">

        <div class="tsb-section">
            <div class="tsb-section-header" onclick="toggleTSection(this)">
                <span class="tsb-section-label">Overview</span>
                <svg class="tsb-section-chevron" width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"/></svg>
            </div>
            <div class="tsb-section-body">
                <a href="{{ route('teacher.dashboard') }}" class="tsl-link {{ request()->routeIs('teacher.dashboard') ? 'active' : '' }}" data-label="Dashboard">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
                    <span class="tsl-link-text">Dashboard</span>
                </a>
            </div>
        </div>

        <div class="tsl-div"></div>

        <div class="tsb-section">
            <div class="tsb-section-header" onclick="toggleTSection(this)">
                <span class="tsb-section-label">Academic</span>
                <svg class="tsb-section-chevron" width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"/></svg>
            </div>
            <div class="tsb-section-body">
                <a href="{{ route('teacher.schedule') }}" class="tsl-link {{ request()->routeIs('teacher.schedule') ? 'active' : '' }}" data-label="Patch Schedule">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                    <span class="tsl-link-text">Batch Schedule</span>
                </a>
                <a href="{{ route('teacher.courses') }}" class="tsl-link {{ request()->routeIs('teacher.courses*') ? 'active' : '' }}" data-label="My Courses">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
                    <span class="tsl-link-text">My Courses</span>
                </a>
                <a href="{{ route('teacher.pending-approvals') }}"
                class="tsl-link {{ request()->routeIs('teacher.pending-approvals') ? 'active' : '' }}"
                data-label="Pending Approvals">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                    <span class="tsl-link-text">Pending Approvals</span>
                    @php
                        $teacher = \App\Models\HR\Teacher::where('employee_id',
                            \App\Models\HR\Employee::where('user_id', auth()->id())->value('employee_id')
                        )->value('teacher_id');
                        $pendingCount = $teacher ? \App\Models\Academic\CourseInstance::where('teacher_id', $teacher)->where('status','Pending_Approval')->count() : 0;
                    @endphp
                    @if($pendingCount > 0)
                        <span class="tsl-badge">{{ $pendingCount }}</span>
                    @endif
                </a>
            </div>
        </div>

        <div class="tsl-div"></div>

        <div class="tsb-section">
            <div class="tsb-section-header" onclick="toggleTSection(this)">
                <span class="tsb-section-label">Reports</span>
                <svg class="tsb-section-chevron" width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"/></svg>
            </div>
            <div class="tsb-section-body">
                <a href="{{ route('teacher.reports.index') }}" class="tsl-link {{ request()->routeIs('teacher.reports*') ? 'active' : '' }}" data-label="Reports">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                    <span class="tsl-link-text">Reports</span>
                </a>
            </div>
        </div>

    </div>

    <div class="tsb-toggle">
        <button class="tsb-toggle-btn" onclick="toggleSidebar()" title="Toggle sidebar">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="15 18 9 12 15 6"/></svg>
        </button>
    </div>
</aside>

<script>
const tSidebar   = document.getElementById('teacherSidebar');
const tsbOverlay = document.getElementById('tsbOverlay');
const T_PREF_KEY = 'teacher_sb_collapsed';

if(localStorage.getItem(T_PREF_KEY)==='1' && window.innerWidth>900){
    tSidebar.classList.add('collapsed');
}

function toggleSidebar(){
    tSidebar.classList.toggle('collapsed');
    localStorage.setItem(T_PREF_KEY, tSidebar.classList.contains('collapsed')?'1':'0');
}

function openTSidebar(){
    tSidebar.classList.add('mobile-open');
    tsbOverlay.classList.add('show');
    document.body.style.overflow='hidden';
}
function closeTSidebar(){
    tSidebar.classList.remove('mobile-open');
    tsbOverlay.classList.remove('show');
    document.body.style.overflow='';
}

function toggleTSection(header){
    const section = header.closest('.tsb-section');
    const key = 'tsb_sec_' + header.querySelector('.tsb-section-label').textContent.trim();
    section.classList.toggle('collapsed-section');
    localStorage.setItem(key, section.classList.contains('collapsed-section')?'1':'0');
}

document.querySelectorAll('.tsb-section-header').forEach(header=>{
    const key='tsb_sec_'+header.querySelector('.tsb-section-label').textContent.trim();
    if(localStorage.getItem(key)==='1') header.closest('.tsb-section').classList.add('collapsed-section');
});

document.addEventListener('keydown',e=>{ if(e.key==='Escape') closeTSidebar(); });
document.querySelectorAll('.tsl-link').forEach(link=>{
    link.addEventListener('click',()=>{ if(window.innerWidth<=900) closeTSidebar(); });
});
</script>