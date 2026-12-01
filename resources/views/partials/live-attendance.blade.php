<style>
    .live-alert.is-late { background:linear-gradient(90deg,rgba(220,38,38,0.14),rgba(255,255,255,0.5)); border-color:rgba(220,38,38,0.45); }
    .live-alert.is-late .la-dot { background:#DC2626; animation:laPulseRed 1.2s infinite; }
    .la-title .la-when-late { color:#DC2626; font-weight:700; }
    .live-alert.is-late .la-go { background:#DC2626; border-color:#DC2626; color:#fff; }
    .ci-card.ci-late, .course-card.ci-late { border-color:rgba(220,38,38,0.6) !important; box-shadow:0 0 0 2px rgba(220,38,38,0.35),0 8px 22px rgba(220,38,38,0.14) !important; }
    .ci-card.ci-late::before { background:#DC2626; height:3px; }
    .ci-live-badge.is-late { color:#DC2626; background:rgba(220,38,38,0.12); border:1px solid rgba(220,38,38,0.35); }
    .now-item-when.is-late { background:rgba(248,113,113,0.25); color:#FECACA; }
    @keyframes laPulseRed { 0%{box-shadow:0 0 0 0 rgba(220,38,38,0.55);} 70%{box-shadow:0 0 0 8px rgba(220,38,38,0);} 100%{box-shadow:0 0 0 0 rgba(220,38,38,0);} }
</style>
<script>
window.LiveAttendance = (function () {
    const cfg = @json($liveConfig);
    const taken = new Set();
    const rank = { late: 0, live: 1, soon: 2 };

    const esc = s => (s == null ? '' : String(s)).replace(/[&<>"]/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;'}[c]));
    const tSvg = () => '<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>';
    const rSvg = () => '<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 21h18"/><path d="M5 21V7l8-4v18"/><path d="M19 21V11l-6-4"/></svg>';

    function cards() { return document.querySelectorAll(cfg.cardSelector); }
    function sessionsOf(card) { try { return JSON.parse(card.dataset.sessions || '[]'); } catch (e) { return []; } }

    function seed() {
        cards().forEach(card => sessionsOf(card).forEach(s => { if (s.att) taken.add(s.id); }));
    }

    function poll() {
        const ids = [];
        cards().forEach(card => sessionsOf(card).forEach(s => { if (s.id && !taken.has(s.id)) ids.push(s.id); }));
        if (!ids.length || !cfg.liveUrl) return Promise.resolve();
        return fetch(cfg.liveUrl + '?ids=' + ids.join(','), { headers: { 'Accept': 'application/json' } })
            .then(r => r.ok ? r.json() : [])
            .then(list => (list || []).forEach(id => taken.add(Number(id))))
            .catch(() => {});
    }

    function lateApplies(isPrivate) {
        if (cfg.role === 'teacher') return !isPrivate;
        return true;
    }

    function refresh() {
        const now = new Date();
        const soonEdge = new Date(now.getTime() + 30 * 60000);
        const items = [];

        cards().forEach(card => {
            const isPrivate = card.dataset.type === 'Private';
            let state = null, mins = 0, since = 0, sessionId = null;
            for (const sess of sessionsOf(card)) {
                const s = new Date(sess.s), e = new Date(sess.e);
                if (now >= s && now <= e) {
                    mins = Math.max(0, Math.round((e - now) / 60000));
                    since = Math.floor((now - s) / 60000);
                    sessionId = sess.id;
                    const late = sess.st === 'Scheduled' && !taken.has(sess.id) && since >= cfg.alertAfter && lateApplies(isPrivate);
                    state = late ? 'late' : 'live';
                    break;
                }
                if (now < s && s <= soonEdge) { state = 'soon'; mins = Math.max(0, Math.round((s - now) / 60000)); }
            }
            card.classList.toggle('ci-live', state === 'live');
            card.classList.toggle('ci-late', state === 'late');
            card.classList.toggle('ci-soon', state === 'soon');

            const badge = card.querySelector('.ci-live-badge');
            if (badge) {
                if (state) {
                    badge.style.display = 'inline-flex';
                    badge.className = 'ci-live-badge is-' + state;
                    badge.textContent = state === 'late' ? 'No attendance' : (state === 'live' ? ('Ends in ' + mins + 'm') : ('Starts in ' + mins + 'm'));
                } else {
                    badge.style.display = 'none';
                }
            }
            if (state) {
                items.push({
                    state, mins, since, sessionId, isPrivate,
                    taken: sessionId ? taken.has(sessionId) : false,
                    course:  card.dataset.courseName,
                    teacher: card.dataset.teacherName,
                    room:    card.dataset.roomName,
                    time:    card.dataset.timeLabel,
                    id:      card.dataset.instance,
                });
            }
        });

        items.sort((a, b) => (a.state === b.state) ? a.mins - b.mins : rank[a.state] - rank[b.state]);
        renderNow(items);
        renderAlerts(items);
    }

    function lateText(it) {
        if (cfg.role === 'teacher') return "you haven't taken attendance yet (" + it.since + ' min since start)';
        const who = it.isPrivate ? 'Student Care' : 'the teacher';
        return 'ALERT — ' + who + " hasn't taken attendance (" + it.since + ' min since start)';
    }

    function goFor(it) {
        if (it.state === 'late' && it.sessionId) return { href: cfg.attendanceBase + '/' + encodeURIComponent(it.sessionId), label: cfg.role === 'admin' ? 'Take Action' : 'Take Attendance' };
        if (cfg.role === 'teacher' && it.state === 'live' && it.sessionId && !it.isPrivate && !it.taken) return { href: cfg.attendanceBase + '/' + encodeURIComponent(it.sessionId), label: 'Take Attendance' };
        return { href: cfg.showBase + '/' + encodeURIComponent(it.id), label: 'Open' };
    }

    function renderNow(items) {
        const box = document.getElementById('nowPanel');
        if (!box) return;
        if (!items.length) {
            box.innerHTML = '<div class="now-empty"><svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg><div>No sessions in the next 30 minutes.</div></div>';
            return;
        }
        box.innerHTML = items.map(it => {
            const when = it.state === 'late' ? ('No attendance · ' + it.since + ' min since start') : (it.state === 'live' ? ('In progress · ends in ' + it.mins + ' min') : ('Starts in ' + it.mins + ' min'));
            return '<div class="now-item">'
                + '<span class="now-item-when is-' + it.state + '">' + when + '</span>'
                + '<div class="now-item-course">' + esc(it.course) + '</div>'
                + '<div class="now-item-meta">' + tSvg() + esc(it.teacher) + '<br>' + rSvg() + 'Room ' + esc(it.room) + (it.time ? ' · ' + esc(it.time) : '') + '</div>'
                + '</div>';
        }).join('');
    }

    function renderAlerts(items) {
        const box = document.getElementById('liveAlerts');
        if (!box) return;
        box.innerHTML = items.map(it => {
            let whenHtml;
            if (it.state === 'late') whenHtml = '<span class="la-when-late">' + lateText(it) + '</span>';
            else if (it.state === 'live') whenHtml = '<span class="la-when-live">in progress — ends in ' + it.mins + ' min</span>';
            else whenHtml = '<span class="la-when-soon">starts in ' + it.mins + ' min</span>';
            const go = goFor(it);
            return '<div class="live-alert is-' + it.state + '">'
                + '<span class="la-dot"></span>'
                + '<div class="la-body">'
                +   '<div class="la-title">' + esc(it.course) + ' — ' + whenHtml + '</div>'
                +   '<div class="la-meta">'
                +       (cfg.role !== 'teacher' ? '<span>' + tSvg() + ' <b>' + esc(it.teacher) + '</b></span>' : '')
                +       '<span>' + rSvg() + ' Room <b>' + esc(it.room) + '</b></span>'
                +       (it.time ? '<span>🕒 ' + esc(it.time) + '</span>' : '')
                +   '</div>'
                + '</div>'
                + '<a class="la-go" href="' + go.href + '">' + go.label + '</a>'
                + '</div>';
        }).join('');
    }

    function start() {
        seed();
        refresh();
        poll().then(refresh);
        setInterval(() => { poll().then(refresh); }, 30000);
    }

    return { start, refresh };
})();
</script>
