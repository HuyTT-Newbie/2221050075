<?php
include 'ketnoi.php';
yeu_cau_quyen(['Admin', 'Nhan vien']);
dau_trang('Hỗ trợ khách');
menu('admin_chat');
?>
<main class="main">
<header class="topbar"><b>Hỗ trợ người chơi (Chat)</b><div class="admin">● <?php echo e($_SESSION['nguoi_dung']['ho_ten']); ?></div></header>
<section class="content">
    <div style="display:grid;grid-template-columns:280px 1fr;background:#fff;border-radius:12px;overflow:hidden;height:540px;box-shadow:0 2px 10px rgba(0,0,0,0.08);">
        <div style="border-right:1px solid #eee;display:flex;flex-direction:column;overflow:hidden;">
            <div style="padding:14px 16px;font-weight:700;border-bottom:1px solid #eee;background:#f8f9fa;">Danh sách người chơi</div>
            <div id="user_list" style="flex:1;overflow-y:auto;"></div>
        </div>
        <div style="display:flex;flex-direction:column;overflow:hidden;">
            <div id="chat_header" style="padding:14px 16px;border-bottom:1px solid #eee;font-weight:700;background:#f8f9fa;">Chọn người chơi để trò chuyện</div>
            <div id="chat_body" style="flex:1;padding:16px;overflow-y:auto;background:#f0f2f5;display:flex;flex-direction:column;gap:10px;">
                <div style="text-align:center;color:#65676b;margin-top:40px;">Chưa chọn hội thoại nào.</div>
            </div>
            <form id="admin_chat_form" style="display:flex;gap:10px;padding:12px 16px;border-top:1px solid #eee;background:#fff;">
                <input type="text" id="admin_noi_dung" placeholder="Nhập phản hồi cho người chơi..." autocomplete="off" disabled required style="flex:1;padding:10px 14px;border:1px solid #ccd0d5;border-radius:20px;">
                <button type="submit" id="admin_send_btn" class="btn btn-blue" disabled>Gửi</button>
            </form>
        </div>
    </div>
</section>
</main></div>

<script>
let selectedId = null, lastCount = -1;
function esc(t) { const d = document.createElement('div'); d.textContent = t; return d.innerHTML; }

async function loadPlayers() {
    const res = await fetch('api_chat.php?action=players');
    const data = await res.json();
    if (!data.ok) return;
    document.getElementById('user_list').innerHTML = data.players.map(p => {
        const badge = Number(p.chua_doc) > 0
            ? `<span style="background:#d93025;color:#fff;font-size:11px;font-weight:700;padding:2px 7px;border-radius:10px;">${p.chua_doc}</span>`
            : '';
        const bg = Number(p.ma_tai_khoan) === Number(selectedId) ? 'background:#e7f3ff;' : '';
        return `<div onclick="selectPlayer(${p.ma_tai_khoan}, '${esc(p.ho_ten)} (${esc(p.ten_dang_nhap)})')" style="padding:12px 14px;border-bottom:1px solid #f2f2f2;cursor:pointer;display:flex;justify-content:space-between;align-items:center;${bg}">
            <div><b>${esc(p.ho_ten)}</b><br><small style="color:#65676b;">${esc(p.ten_dang_nhap)}</small></div>
            ${badge}
        </div>`;
    }).join('');
}

function selectPlayer(id, label) {
    selectedId = id;
    lastCount = -1;
    document.getElementById('chat_header').textContent = 'Đang chat với: ' + label;
    document.getElementById('admin_noi_dung').disabled = false;
    document.getElementById('admin_send_btn').disabled = false;
    loadPlayers();
    loadMessages(true);
}

async function loadMessages(force = false) {
    if (!selectedId) return;
    const res = await fetch(`api_chat.php?action=load&ma_tai_khoan=${selectedId}`);
    const data = await res.json();
    if (!data.ok) return;

    const body = document.getElementById('chat_body');
    const scroll = force || data.messages.length !== lastCount;
    lastCount = data.messages.length;

    body.innerHTML = data.messages.length ? data.messages.map(m => {
        const me = m.nguoi_gui === 'Nhan vien';
        return `<div style="align-self:${me ? 'flex-end' : 'flex-start'};max-width:72%;">
            <div style="padding:10px 14px;border-radius:14px;background:${me ? '#1e8e3e' : '#fff'};color:${me ? '#fff' : '#1c1e21'};box-shadow:0 1px 2px rgba(0,0,0,0.08);">${esc(m.noi_dung)}</div>
            <div style="font-size:11px;color:#65676b;margin-top:3px;text-align:${me ? 'right' : 'left'};">${me ? 'Bạn (Admin)' : 'Người chơi'} • ${m.thoi_gian_gui}</div>
        </div>`;
    }).join('') : '<div style="text-align:center;color:#65676b;margin-top:24px;">Chưa có tin nhắn nào với người chơi này.</div>';

    if (scroll) body.scrollTop = body.scrollHeight;
}

document.getElementById('admin_chat_form').addEventListener('submit', async (e) => {
    e.preventDefault();
    if (!selectedId) return;
    const input = document.getElementById('admin_noi_dung');
    const text = input.value.trim();
    if (!text) return;

    const fd = new FormData();
    fd.append('action', 'send');
    fd.append('ma_tai_khoan', selectedId);
    fd.append('noi_dung', text);

    const res = await fetch('api_chat.php', { method: 'POST', body: fd });
    const data = await res.json();
    if (data.ok) {
        input.value = '';
        await loadMessages(true);
        await loadPlayers();
    } else {
        alert(data.msg || 'Không gửi được tin nhắn');
    }
});

loadPlayers();
setInterval(() => {
    loadPlayers();
    loadMessages(false);
}, 2000);
</script>
</body>
</html>