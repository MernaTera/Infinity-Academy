@extends('teacher.layouts.app')
@section('title', 'My Courses')

@section('content')
@once
<link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
@endonce

<style>
:root{--blue:#1B4FA8;--blue-2:#2D6FDB;--orange:#F5911E;--orange-dk:#C47010;--red:#DC2626;--text:#16233F;--muted:#5A6A85;--faint:#93A3BC;--card:rgba(255,255,255,0.5);--border:rgba(255,255,255,0.6);--glass-sh:0 8px 30px rgba(23,45,90,0.07);--bg:#F8F6F2;}
*{box-sizing:border-box}
.crs-page{background:var(--bg);min-height:100vh;padding:40px 32px;font-family:'DM Sans',sans-serif;color:var(--text)}
.page-eyebrow{font-size:12px;letter-spacing:3px;text-transform:uppercase;color:var(--blue);margin-bottom:6px;font-weight:600}
.page-title{font-family:'Bebas Neue',sans-serif;font-size:40px;letter-spacing:2px;color:var(--text);margin:0}
.page-header{margin-bottom:28px}
    .orb{ position:absolute; border-radius:50%; filter:blur(70px); opacity:0.1; z-index:0; pointer-events:none; }
    .orb-2{ width:300px; height:300px; background:radial-gradient(circle,#1B4FA8,transparent 70%); top:30px; right:1%; }
    .orb-3{ width:380px; height:380px; background:radial-gradient(circle,#7C3AED,transparent 70%); bottom:-140px; left:35%; }
.kpi-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:12px;margin-bottom:28px}
.kpi-card{background:var(--card);-webkit-backdrop-filter:blur(22px) saturate(165%);backdrop-filter:blur(22px) saturate(165%);border:1px solid var(--border);border-radius:18px;padding:18px 20px;position:relative;overflow:hidden;box-shadow:var(--glass-sh)}
/* .kpi-card::before{content:'';position:absolute;top:0;left:0;right:0;height:3px;background:var(--kc,var(--blue))} */
.kpi-label{font-size:10px;letter-spacing:1.5px;text-transform:uppercase;color:var(--muted);margin-bottom:5px;font-weight:600}
.kpi-val{font-family:'Bebas Neue',sans-serif;font-size:28px;letter-spacing:1px;color:var(--kc,var(--blue));line-height:1}

.sec-label{font-size:10px;letter-spacing:3px;text-transform:uppercase;color:var(--muted);margin-bottom:14px;display:block;padding-bottom:8px;border-bottom:1px solid rgba(27,79,168,0.1);font-weight:600}

.courses-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(340px,1fr));gap:16px;margin-bottom:28px}
.course-card{background:var(--card);-webkit-backdrop-filter:blur(22px) saturate(165%);backdrop-filter:blur(22px) saturate(165%);border:1px solid var(--border);border-radius:18px;overflow:hidden;text-decoration:none;color:inherit;display:block;transition:transform 0.2s, box-shadow 0.2s;position:relative;box-shadow:var(--glass-sh)}
.course-card:hover{box-shadow:0 16px 38px rgba(23,45,90,0.13);transform:translateY(-3px);text-decoration:none;color:inherit}
.course-card.active::before{content:'';position:absolute;top:0;left:0;right:0;height:3px;background:linear-gradient(90deg,transparent,var(--blue),transparent)}
.course-card.upcoming::before{content:'';position:absolute;top:0;left:0;right:0;height:3px;background:linear-gradient(90deg,transparent,var(--blue-2),transparent)}
.course-card.ci-soon{border-color:rgba(245,145,30,0.55);box-shadow:0 0 0 2px rgba(245,145,30,0.25),0 8px 22px rgba(245,145,30,0.1)}
.course-card.ci-soon::before{content:'';position:absolute;top:0;left:0;right:0;height:3px;background:var(--orange)}
.course-card.ci-live{border-color:rgba(21,128,61,0.55);box-shadow:0 0 0 2px rgba(21,128,61,0.3),0 8px 22px rgba(21,128,61,0.12)}
.course-card.ci-live::before{content:'';position:absolute;top:0;left:0;right:0;height:3px;background:#15803D}
.course-card.ci-late::before{content:'';position:absolute;top:0;left:0;right:0;height:3px;background:#DC2626}
.ci-live-badge{display:none;align-items:center;gap:5px;font-size:9px;letter-spacing:1px;text-transform:uppercase;font-weight:700;padding:3px 9px;border-radius:10px}
.ci-live-badge.is-live{color:#15803D;background:rgba(21,128,61,0.12);border:1px solid rgba(21,128,61,0.3)}
.ci-live-badge.is-soon{color:var(--orange-dk);background:rgba(245,145,30,0.12);border:1px solid rgba(245,145,30,0.3)}
#liveAlerts{display:flex;flex-direction:column;gap:10px;margin-bottom:18px}
#liveAlerts:empty{display:none}
.live-alert{display:flex;align-items:center;gap:14px;padding:13px 18px;border-radius:16px;border:1px solid;box-shadow:var(--glass-sh);-webkit-backdrop-filter:blur(16px);backdrop-filter:blur(16px)}
.live-alert.is-soon{background:linear-gradient(90deg,rgba(245,145,30,0.14),rgba(255,255,255,0.5));border-color:rgba(245,145,30,0.35)}
.live-alert.is-live{background:linear-gradient(90deg,rgba(21,128,61,0.14),rgba(255,255,255,0.5));border-color:rgba(21,128,61,0.35)}
.la-dot{width:12px;height:12px;border-radius:50%;flex-shrink:0}
.live-alert.is-soon .la-dot{background:var(--orange);box-shadow:0 0 0 4px rgba(245,145,30,0.18)}
.live-alert.is-live .la-dot{background:#15803D;box-shadow:0 0 0 4px rgba(21,128,61,0.18)}
.la-body{flex:1;min-width:0}
.la-title{font-size:13px;font-weight:600;color:var(--text)}
.la-title .la-when-soon{color:var(--orange-dk)}
.la-title .la-when-live{color:#15803D}
.la-meta{font-size:11px;color:var(--muted);margin-top:2px;display:flex;gap:12px;flex-wrap:wrap}
.la-meta b{color:var(--text);font-weight:600}
.la-meta svg{display:inline-block;vertical-align:-2px}
.la-go{font-size:9px;letter-spacing:1.5px;text-transform:uppercase;padding:6px 12px;border-radius:10px;text-decoration:none;border:1px solid rgba(27,79,168,0.25);color:var(--blue);white-space:nowrap;background:rgba(255,255,255,0.55);font-weight:600}
.la-go:hover{background:rgba(27,79,168,0.08);text-decoration:none}
.course-card.completed::before{content:'';position:absolute;top:0;left:0;right:0;height:3px;background:rgba(122,138,154,0.3)}

.cc-header{padding:18px 20px 14px;border-bottom:1px solid rgba(27,79,168,0.06)}
.cc-name{font-family:'Bebas Neue',sans-serif;font-size:20px;letter-spacing:2px;color:var(--text)}
.cc-level{font-size:11px;color:var(--muted);margin-top:3px}
.cc-badges{display:flex;gap:6px;margin-top:8px;flex-wrap:wrap}

.badge{display:inline-flex;align-items:center;gap:4px;font-size:9px;letter-spacing:1px;text-transform:uppercase;padding:4px 10px;border-radius:20px;font-weight:600}
.badge::before{content:'';width:4px;height:4px;border-radius:50%;background:currentColor;flex-shrink:0}
.badge-active{color:var(--blue);background:rgba(27,79,168,0.1);border:1px solid rgba(27,79,168,0.2)}
.badge-upcoming{color:var(--blue-2);background:rgba(45,111,219,0.08);border:1px solid rgba(45,111,219,0.2)}
.badge-completed{color:var(--muted);background:rgba(122,138,154,0.1);border:1px solid rgba(122,138,154,0.2)}
.tag{display:inline-block;font-size:9px;letter-spacing:1px;padding:2px 8px;border-radius:6px;text-transform:uppercase;font-weight:600}
.tag-group{background:rgba(27,79,168,0.05);border:1px solid rgba(27,79,168,0.12);color:var(--blue-2)}
.tag-private{background:rgba(245,145,30,0.05);border:1px solid rgba(245,145,30,0.15);color:var(--orange-dk)}

.cc-body{padding:14px 20px}
.cc-meta-grid{display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:12px}
.cc-meta-label{font-size:8px;letter-spacing:2px;text-transform:uppercase;color:var(--faint);margin-bottom:3px}
.cc-meta-val{font-size:12px;color:var(--text);font-weight:500}

.prog-bar{background:rgba(27,79,168,0.1);border-radius:3px;height:4px;overflow:hidden;margin:10px 0 4px}
.prog-fill{height:4px;border-radius:3px;background:linear-gradient(90deg,var(--blue),var(--blue-2))}
.prog-meta{display:flex;justify-content:space-between;font-size:10px;color:var(--faint)}

.cc-footer{padding:12px 20px;border-top:1px solid rgba(27,79,168,0.06);display:flex;align-items:center;justify-content:space-between}
.view-btn{display:inline-flex;align-items:center;gap:6px;font-size:9px;letter-spacing:2px;text-transform:uppercase;color:var(--blue);font-weight:600}
.student-count{font-family:'Bebas Neue',sans-serif;font-size:18px;color:var(--text);letter-spacing:1px}

.tbl-card{background:var(--card);-webkit-backdrop-filter:blur(22px) saturate(165%);backdrop-filter:blur(22px) saturate(165%);border:1px solid var(--border);border-radius:20px;overflow:hidden;box-shadow:var(--glass-sh)}
.tbl{width:100%;border-collapse:collapse}
.tbl thead th{padding:13px 16px;font-size:9px;letter-spacing:2px;text-transform:uppercase;color:var(--muted);text-align:left;font-weight:600;background:rgba(255,255,255,0.4);border-bottom:1px solid var(--border);white-space:nowrap}
.tbl tbody tr{border-bottom:1px solid rgba(27,79,168,0.06);transition:background 0.2s}
.tbl tbody tr:last-child{border-bottom:none}
.tbl tbody tr:hover{background:rgba(27,79,168,0.04)}
.tbl td{padding:13px 16px;font-size:13px;color:var(--muted);vertical-align:middle}

.empty-state{text-align:center;padding:48px;color:var(--faint)}
.empty-title{font-family:'Bebas Neue',sans-serif;font-size:18px;letter-spacing:3px;margin-bottom:6px}

@media(max-width:768px){.crs-page{padding:18px 14px}.kpi-grid{grid-template-columns:repeat(2,1fr)}.courses-grid{grid-template-columns:1fr}}
</style>

<div class="crs-page">
    <div class="orb orb-2"></div>
    <div class="orb orb-3"></div>

    <div class="page-header">
        <div class="page-eyebrow">Instructor</div>
        <h1 class="page-title">My Courses</h1>
    </div>

    <div class="kpi-grid">
        <div class="kpi-card" style="--kc:#1B4FA8">
            <div class="kpi-label">Active</div>
            <div class="kpi-val">{{ $stats['active'] }}</div>
        </div>
        <div class="kpi-card" style="--kc:#1B4FA8">
            <div class="kpi-label">Upcoming</div>
            <div class="kpi-val">{{ $stats['upcoming'] }}</div>
        </div>
        <div class="kpi-card" style="--kc:#7A8A9A">
            <div class="kpi-label">Completed</div>
            <div class="kpi-val">{{ $stats['completed'] }}</div>
        </div>
        <div class="kpi-card" style="--kc:#1A2A4A">
            <div class="kpi-label">Total Students</div>
            <div class="kpi-val">{{ $stats['students'] }}</div>
        </div>
    </div>

    <div id="liveAlerts"></div>

    <span class="sec-label">Active & Upcoming Courses</span>

    @if($activeCourses->isEmpty())
    <div class="empty-state" style="background:#fff;border:1px solid rgba(27,79,168,0.08);border-radius:8px;margin-bottom:28px">
        <div class="empty-title">No Active Courses</div>
        <div style="font-size:12px">No courses assigned in the current batch</div>
    </div>
    @else
    <div class="courses-grid">
        @foreach($activeCourses as $instance)
        @php
            $sessions   = $instance->sessions;
            $total      = $sessions->count();
            $completed  = $sessions->where('status','Completed')->count();
            $remaining  = $total - $completed;
            $pct        = $total > 0 ? round($completed/$total*100) : 0;
            $enrolled   = $instance->enrollments->count();
            $schedule   = $instance->instanceSchedules->first();
            $pairLabels = ['sun_wed'=>'Sun & Wed','sat_tue'=>'Sat & Tue','mon_thu'=>'Mon & Thu'];
            $statusClass= strtolower($instance->status);
            $todaysSessions = [];
            foreach ($sessions as $s) {
                if ($s->status === 'Cancelled' || !$s->session_date || !\Carbon\Carbon::parse($s->session_date)->isToday()) continue;
                $d  = \Carbon\Carbon::parse($s->session_date)->format('Y-m-d');
                $todaysSessions[] = [
                    's'   => \Carbon\Carbon::parse($d . ' ' . \Carbon\Carbon::parse($s->start_time)->format('H:i:s'))->toIso8601String(),
                    'e'   => \Carbon\Carbon::parse($d . ' ' . \Carbon\Carbon::parse($s->end_time)->format('H:i:s'))->toIso8601String(),
                    'id'  => (int) $s->course_session_id,
                    'st'  => $s->status,
                    'att' => isset($attendanceTaken[(int) $s->course_session_id]),
                ];
            }
        @endphp
        <a href="{{ route('teacher.courses.show', $instance->course_instance_id) }}" class="course-card {{ $statusClass }}"
           data-live="1"
           data-instance="{{ $instance->course_instance_id }}"
           data-type="{{ $instance->type }}"
           data-course-name="{{ $instance->courseTemplate?->name ?? 'Course' }}{{ $instance->level ? ' · ' . $instance->level->name : '' }}"
           data-teacher-name=""
           data-room-name="{{ $instance->room?->name ?? '—' }}"
           data-time-label="{{ $schedule?->start_time ? \Carbon\Carbon::parse($schedule->start_time)->format('g:i A') : '' }}"
           data-sessions='@json($todaysSessions)'>
            <div class="cc-header">
                <div class="cc-name">{{ $instance->courseTemplate?->name ?? '—' }}</div>
                <div class="cc-level">
                    @if($instance->level) {{ $instance->level->name }} @endif
                    @if($instance->sublevel) · {{ $instance->sublevel->name }} @endif
                </div>
                <div class="cc-badges">
                    <span class="badge {{ $statusClass === 'active' ? 'badge-active' : 'badge-upcoming' }}">
                        {{ $instance->status }}
                    </span>
                    <span class="tag {{ $instance->type === 'Group' ? 'tag-group' : 'tag-private' }}">
                        {{ $instance->type }}
                    </span>
                    <span class="ci-live-badge"></span>
                    @if($instance->patch)
                    <span style="font-size:9px;color:#AAB8C8;letter-spacing:1px">{{ $instance->patch->name }}</span>
                    @endif
                </div>
            </div>

            <div class="cc-body">
                <div class="cc-meta-grid">
                    <div>
                        <div class="cc-meta-label">Day Pair</div>
                        <div class="cc-meta-val">{{ $pairLabels[$schedule?->day_of_week] ?? '—' }}</div>
                    </div>
                    <div>
                        <div class="cc-meta-label">Time</div>
                        <div class="cc-meta-val">
                            @if($schedule?->start_time)
                                {{ \Carbon\Carbon::parse($schedule->start_time)->format('g:i A') }}
                            @else —
                            @endif
                        </div>
                    </div>
                    <div>
                        <div class="cc-meta-label">Start</div>
                        <div class="cc-meta-val">{{ \Carbon\Carbon::parse($instance->start_date)->format('d M Y') }}</div>
                    </div>
                    <div>
                        <div class="cc-meta-label">End</div>
                        <div class="cc-meta-val">{{ \Carbon\Carbon::parse($instance->end_date)->format('d M Y') }}</div>
                    </div>
                </div>

                @if($total > 0)
                <div class="prog-meta">
                    <span>{{ $completed }}/{{ $total }} sessions</span>
                    <span>{{ $pct }}%</span>
                </div>
                <div class="prog-bar">
                    <div class="prog-fill" style="width:{{ $pct }}%"></div>
                </div>
                @endif
            </div>

            <div class="cc-footer">
                <div>
                    <span class="student-count">{{ $enrolled }}</span>
                    <span style="font-size:10px;color:#AAB8C8;margin-left:4px">students</span>
                </div>
                <span class="view-btn">
                    View Details
                    <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </span>
            </div>
        </a>
        @endforeach
    </div>
    @endif

    @if($completedCourses->isNotEmpty())
    <span class="sec-label">Completed Courses</span>
    <div class="tbl-card">
        <div style="overflow-x:auto">
            <table class="tbl">
                <thead>
                    <tr>
                        <th>Course</th>
                        <th>Type</th>
                        <th>Batch</th>
                        <th>Sessions</th>
                        <th>Ended</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($completedCourses as $instance)
                    <tr>
                        <td>
                            <div style="font-weight:500;color:#1A2A4A">{{ $instance->courseTemplate?->name ?? '—' }}</div>
                            @if($instance->level)
                            <div style="font-size:10px;color:#7A8A9A;margin-top:2px">{{ $instance->level->name }}</div>
                            @endif
                        </td>
                        <td>
                            <span class="tag {{ $instance->type === 'Group' ? 'tag-group' : 'tag-private' }}">
                                {{ $instance->type }}
                            </span>
                        </td>
                        <td style="font-size:12px;color:#7A8A9A">{{ $instance->patch?->name ?? '—' }}</td>
                        <td style="font-family:'Bebas Neue',sans-serif;font-size:18px;color:#7A8A9A;letter-spacing:1px">
                            {{ $instance->sessions->count() }}
                        </td>
                        <td style="font-size:12px;color:#AAB8C8">
                            {{ \Carbon\Carbon::parse($instance->end_date)->format('d M Y') }}
                        </td>
                        <td>
                            <a href="{{ route('teacher.courses.show', $instance->course_instance_id) }}"
                               style="display:inline-flex;align-items:center;gap:4px;padding:5px 12px;font-size:9px;letter-spacing:1.5px;text-transform:uppercase;border-radius:3px;border:1px solid rgba(27,79,168,0.2);color:#1B4FA8;text-decoration:none;transition:all 0.2s"
                               onmouseover="this.style.background='rgba(27,79,168,0.06)'"
                               onmouseout="this.style.background='transparent'">
                                View
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

</div>
@include('partials.live-attendance', ['liveConfig' => [
    'role'           => 'teacher',
    'cardSelector'   => '.course-card[data-live="1"]',
    'liveUrl'        => route('teacher.attendance.live'),
    'showBase'       => url('/teacher/courses'),
    'attendanceBase' => url('/teacher/attendance'),
    'alertAfter'     => \App\Support\AttendanceWindow::ALERT_AFTER_MINUTES,
]])
<script>document.addEventListener('DOMContentLoaded', () => LiveAttendance.start());</script>
@endsection