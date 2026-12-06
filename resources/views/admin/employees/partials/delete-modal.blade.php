<style>
.btn-delete{color:#fff;background:var(--red);border-color:var(--red)}
.btn-delete:hover{background:#B91C1C;border-color:#B91C1C}
.emp-del-bg{position:fixed;inset:0;background:rgba(22,35,63,0.35);-webkit-backdrop-filter:blur(4px);backdrop-filter:blur(4px);display:none;align-items:center;justify-content:center;z-index:1000;padding:16px}
.emp-del-bg.open{display:flex}
.emp-del{width:100%;max-width:520px;max-height:calc(100vh - 32px);display:flex;flex-direction:column;background:#fff;border-radius:16px;box-shadow:0 24px 60px rgba(23,45,90,0.22);overflow:hidden}
.emp-del-head{padding:20px 24px 14px;border-bottom:1px solid rgba(27,79,168,0.08)}
.emp-del-eyebrow{font-size:10px;letter-spacing:2px;text-transform:uppercase;color:var(--red);font-weight:600}
.emp-del-title{font-size:19px;color:var(--text);margin-top:4px;font-weight:600}
.emp-del-sub{font-size:12px;color:var(--muted);margin-top:2px}
.emp-del-body{padding:16px 24px;overflow-y:auto;display:flex;flex-direction:column;gap:12px}
.emp-del-loading{font-size:13px;color:var(--muted);padding:8px 0}
.emp-del-box{border-radius:12px;padding:12px 14px;font-size:13px;line-height:1.5}
.emp-del-box.block{background:rgba(220,38,38,0.06);border:1px solid rgba(220,38,38,0.2);color:#991B1B}
.emp-del-box.note{background:rgba(27,79,168,0.04);border:1px solid rgba(27,79,168,0.1);color:var(--text)}
.emp-del-box.confirm{background:rgba(245,145,30,0.08);border:1px solid rgba(245,145,30,0.3);color:#92400E;font-weight:500}
.emp-del-label{font-size:10px;letter-spacing:1.5px;text-transform:uppercase;font-weight:600;margin-bottom:6px;color:var(--muted)}
.emp-del-box.block .emp-del-label{color:var(--red)}
.emp-del-box p{margin:0}
.emp-del-box p + p{margin-top:8px}
.emp-del-box ul{margin:6px 0 0;padding-left:18px}
.emp-del-box li{margin:2px 0;font-size:12px}
.emp-del-box a{color:var(--blue);text-decoration:none;font-weight:500}
.emp-del-box a:hover{text-decoration:underline}
.emp-del-foot{display:flex;justify-content:flex-end;gap:10px;padding:14px 24px;border-top:1px solid rgba(27,79,168,0.08)}
.emp-del-btn{padding:9px 18px;border-radius:10px;font-size:13px;font-weight:600;cursor:pointer;border:1px solid rgba(27,79,168,0.15);background:#fff;color:var(--text);font-family:inherit}
.emp-del-btn.danger{background:var(--red);border-color:var(--red);color:#fff}
.emp-del-btn.danger:hover{background:#B91C1C}
.emp-del-btn[disabled]{opacity:0.6;cursor:wait}
</style>

<div class="emp-del-bg" id="empDelModal"
     data-check-url="{{ route('admin.employees.delete-check', '__ID__') }}"
     data-destroy-url="{{ route('admin.employees.destroy', '__ID__') }}">
    <div class="emp-del" role="dialog" aria-modal="true" aria-labelledby="empDelTitle">
        <div class="emp-del-head">
            <div class="emp-del-eyebrow">Delete Employee</div>
            <div class="emp-del-title" id="empDelTitle">Delete employee?</div>
            <div class="emp-del-sub" id="empDelSub"></div>
        </div>
        <div class="emp-del-body" id="empDelBody"></div>
        <form method="POST" id="empDelForm" class="emp-del-foot">
            @csrf
            @method('DELETE')
            <button type="button" class="emp-del-btn" data-emp-del-close>Cancel</button>
            <button type="submit" class="emp-del-btn danger" id="empDelConfirm" hidden>Yes, delete</button>
        </form>
    </div>
</div>

<script>
(function () {
    const modal   = document.getElementById('empDelModal');
    const body    = document.getElementById('empDelBody');
    const title   = document.getElementById('empDelTitle');
    const sub     = document.getElementById('empDelSub');
    const form    = document.getElementById('empDelForm');
    const confirm = document.getElementById('empDelConfirm');

    function el(tag, cls, text) {
        const node = document.createElement(tag);
        if (cls) node.className = cls;
        if (text) node.textContent = text;
        return node;
    }

    function box(kind, label, entries) {
        const wrap = el('div', 'emp-del-box ' + kind);
        if (label) wrap.appendChild(el('div', 'emp-del-label', label));
        entries.forEach(entry => {
            wrap.appendChild(el('p', '', entry.text));
            if (entry.items && entry.items.length) {
                const ul = el('ul');
                entry.items.forEach(item => {
                    const li = el('li');
                    if (item.url) {
                        const a = el('a', '', item.label);
                        a.href = item.url;
                        a.target = '_blank';
                        a.rel = 'noopener';
                        li.appendChild(a);
                    } else {
                        li.textContent = item.label;
                    }
                    ul.appendChild(li);
                });
                wrap.appendChild(ul);
            }
        });
        return wrap;
    }

    function render(data) {
        title.textContent = 'Delete ' + data.name + '?';
        sub.textContent = [data.role, data.branch].filter(Boolean).join(' · ');
        body.replaceChildren();
        if (data.blockers.length) {
            body.appendChild(box('block', "Can't delete yet", data.blockers));
        }
        if (data.notes.length) {
            body.appendChild(box('note', 'What happens after the delete', data.notes));
        }
        if (data.can_delete) {
            body.appendChild(box('confirm', '', [{ text: 'Are you sure you want to delete ' + data.name + '? This cannot be undone from the system.' }]));
            confirm.hidden = false;
        }
    }

    function close() {
        modal.classList.remove('open');
    }

    window.openEmployeeDelete = function (id) {
        form.action = modal.dataset.destroyUrl.replace('__ID__', id);
        confirm.hidden = true;
        confirm.disabled = false;
        title.textContent = 'Delete employee?';
        sub.textContent = '';
        body.replaceChildren(el('div', 'emp-del-loading', 'Checking what this delete affects…'));
        modal.classList.add('open');

        fetch(modal.dataset.checkUrl.replace('__ID__', id), {
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            credentials: 'same-origin',
        })
            .then(response => {
                if (!response.ok) throw new Error('check failed');
                return response.json();
            })
            .then(render)
            .catch(() => {
                body.replaceChildren(box('block', '', [{ text: 'Could not check this employee. Refresh the page and try again.' }]));
            });
    };

    form.addEventListener('submit', () => {
        confirm.disabled = true;
        confirm.textContent = 'Deleting…';
    });
    modal.addEventListener('click', event => {
        if (event.target === modal || event.target.closest('[data-emp-del-close]')) close();
    });
    document.addEventListener('keydown', event => {
        if (event.key === 'Escape' && modal.classList.contains('open')) close();
    });
})();
</script>
