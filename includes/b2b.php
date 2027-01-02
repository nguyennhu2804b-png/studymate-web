<?php
// Hằng số dùng chung cho form B2B và trang quản lý
const ORG_TYPES = ['school' => 'Trường học', 'library' => 'Thư viện', 'center' => 'Trung tâm đào tạo',
                   'company' => 'Doanh nghiệp', 'other' => 'Khác'];
const APPT_METHODS = ['phone' => 'Gọi điện thoại', 'online' => 'Họp trực tuyến', 'office' => 'Gặp tại StudyMate'];
const APPT_TIMES = ['08:00', '09:00', '10:00', '11:00', '14:00', '15:00', '16:00', '17:00'];
const B2B_STATUS = ['new' => 'Mới gửi', 'contacted' => 'Đã liên hệ', 'quoted' => 'Đã báo giá',
                    'done' => 'Hoàn tất', 'cancelled' => 'Đã hủy'];

function valid_date($s) {
    $d = DateTime::createFromFormat('!Y-m-d', $s);
    return $d && $d->format('Y-m-d') === $s;
}
function vn_date($s) { return $s ? date('d/m/Y', strtotime($s)) : '—'; }
