<?php
include 'ketnoi.php';
yeu_cau_quyen(['Nguoi choi']);
dau_trang('Hỗ trợ');
menu('tinnhan');
?>
<main class="main">
<header class="topbar"><b>Hỗ trợ / Nhắn tin với Admin</b><div class="admin">● <?php echo e($_SESSION['nguoi_dung']['ho_ten']); ?></div></header>
<section class="content">
    <div style="background:#fff;border-radius:12px;display:flex;flex-direction:column;height:520px;overflow:hidden;box-shadow:0 2px 8px rgba(0,0,0,0.06);">
        <div id="chat_body" style="flex:1;padding:16px;overflow-y:auto;background:#f0f2f5;display:flex;flex-direction:column;gap:10px;"></div>
        <form id="chat_form" style="display:flex;gap:10px;padding:12px 16px;border-top:1px solid #eee;background:#fff;">
            <input type="text" id="noi_dung" placeholder="Nhập tin nhắn gửi admin..." autocomplete="off" required style="flex:1;padding:10px 14px;border:1px solid #ccd0d5;border-radius:20px;">
            <button type="submit" class="btn btn-blue">Gửi</button>
        </form>
    </div>
</section>
</main></div>

<script>
let lastCount = -1;
function esc(t){ const d=document.createElement('div'); d.textContent=t; return d.innerHTML; }

async function loadMessages(force = false){
    const res = await fetch('api_chat.php?action=load');
    const data = await res.json();
    if(!data.ok) return;
    const body = document.getElementById('chat_body');
    const scroll = force || data.messages.length !== lastCount;
    lastCount = data.messages.length;
    body.innerHTML = data.messages.length ? data.messages.map(m => {
        const me = m.nguoi_gui === 'Nguoi choi';
        return `<div style="align-self:${me?'flex-end':'flex-start'};max-width:72%;">
            <div style="padding:10px 14px;border-radius:14px;background:${me?'#1877f2':'#fff'};color:${me?'#fff':'#1c1e21'};box-shadow:0 1px 2px rgba(0,0,0,0.08);">${esc(m.noi_dung)}</div>
            <div style="font-size:11px;color:#65676b;margin-top:3px;text-align:${me?'right':'left'};">${me?'Bạn':'Nhân viên'} • ${m.thoi_gian_gui}</div>
        </div>`;
    }).join('') : '<div style="text-align:center;color:#65676b;margin-top:24px;">Chưa có tin nhắn nào. Hãy gửi lời chào để được hỗ trợ!</div>';
    if(scroll) body.scrollTop = body.scrollHeight;
}

document.getElementById('chat_form').addEventListener('submit', async (e) => {
    e.preventDefault();
    const input = document.getElementById('noi_dung');
    const text = input.value.trim();
    if(!text) return;
    const fd = new FormData();
    fd.append('action', 'send');
    fd.append('noi_dung', text);
    const res = await fetch('api_chat.php', {method:'POST', body:fd});
    const data = await res.json();
    if(data.ok){
        input.value = '';
        loadMessages(true);
    } else {
        alert(data.msg || 'Không gửi được tin nhắn');
    }
});

loadMessages(true);
setInterval(() => loadMessages(false), 2000);
</script>
</body></html>