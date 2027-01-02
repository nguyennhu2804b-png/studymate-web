// assets/js/auth.js - dùng cho đăng ký, đăng nhập, B2B, đặt lịch
document.addEventListener('DOMContentLoaded', () => {
    // Nút con mắt: hiện/ẩn mật khẩu
    document.querySelectorAll('.pw-toggle').forEach(btn => btn.addEventListener('click', () => {
        const input = document.getElementById(btn.dataset.target);
        const show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        btn.querySelector('i')?.classList.toggle('fa-eye-slash', show);
    }));

    // B2B: nút "Thêm" đưa sản phẩm đã chọn vào danh sách
    document.getElementById('pickerAdd')?.addEventListener('click', () => {
        const name = document.getElementById('productPicker').value;
        const qty = parseInt(document.getElementById('pickerQty').value, 10);
        const list = document.getElementById('products');
        if (!qty || qty < 1) return;
        list.value += (list.value && !list.value.endsWith('\n') ? '\n' : '') + `${name} - SL: ${qty}\n`;
    });

    // Đặt lịch: khóa khung giờ đã có người đặt
    const date = document.getElementById('appt_date');
    const time = document.getElementById('appt_time');
    if (date && time) {
        // Thay ô chọn ngày bằng ô tự gõ số dd/mm/yyyy (ô gốc ẩn đi, vẫn gửi dạng yyyy-mm-dd)
        const box = document.createElement('input');
        box.type = 'text';
        box.inputMode = 'numeric';
        box.maxLength = 10;
        box.placeholder = 'Gõ ngày tháng năm, vd: 22012027';
        box.autocomplete = 'off';
        box.value = date.value ? date.value.split('-').reverse().join('/') : '';
        box.id = 'appt_date_text';
        date.type = 'hidden';
        date.after(box);
        document.querySelector('label[for="appt_date"]')?.setAttribute('for', box.id);
        box.addEventListener('input', () => {
            const n = box.value.replace(/\D/g, '').slice(0, 8);
            box.value = [n.slice(0, 2), n.slice(2, 4), n.slice(4)].filter(Boolean).join('/');
            let iso = '';
            if (n.length === 8) {
                const d = +n.slice(0, 2), m = +n.slice(2, 4), y = +n.slice(4);
                const t = new Date(y, m - 1, d);
                if (t.getDate() === d && t.getMonth() === m - 1) iso = n.slice(4) + '-' + n.slice(2, 4) + '-' + n.slice(0, 2);
            }
            if (iso !== date.value) {
                date.value = iso;
                date.dispatchEvent(new Event('change'));
            }
        });

        const load = async () => {
            if (!date.value) return;
            let taken = [];
            try {
                taken = await (await fetch('appointment.php?ajax=slots&date=' + encodeURIComponent(date.value))).json();
            } catch (e) { return; } // lỗi mạng: máy chủ vẫn kiểm tra khi gửi
            [...time.options].forEach(o => {
                o.disabled = taken.includes(o.value);
                o.textContent = o.value + (o.disabled ? ' (đã đặt)' : '');
            });
            if (time.selectedOptions[0]?.disabled) {
                time.value = [...time.options].find(o => !o.disabled)?.value ?? '';
            }
        };
        date.addEventListener('change', load);
        load();
    }
});
