<?php
// Cấu hình hệ thống. Với XAMPP mặc định: user root, mật khẩu rỗng.
return [
    'db' => [
        'host'    => '127.0.0.1',
        'name'    => 'kho_tai_lieu',
        'user'    => 'root',
        'pass'    => '',
        'charset' => 'utf8mb4',
    ],
    'app_name'    => 'Kho tài liệu giảng dạy - ĐH Trà Vinh',
    'per_page'    => 10,
    'upload' => [
        'dir'        => __DIR__ . '/../uploads',
        'max_bytes'  => 20 * 1024 * 1024,   // 20 MB
        // phần mở rộng => các kiểu MIME được chấp nhận
        'allowed'    => [
            'pdf'  => ['application/pdf'],
            'ppt'  => ['application/vnd.ms-powerpoint', 'application/octet-stream', 'application/cdfv2'],
            'pptx' => ['application/vnd.openxmlformats-officedocument.presentationml.presentation', 'application/zip', 'application/octet-stream'],
            'doc'  => ['application/msword', 'application/octet-stream', 'application/cdfv2'],
            'docx' => ['application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'application/zip', 'application/octet-stream'],
            'xls'  => ['application/vnd.ms-excel', 'application/octet-stream', 'application/cdfv2'],
            'xlsx' => ['application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'application/zip', 'application/octet-stream'],
            'txt'  => ['text/plain'],
            'zip'  => ['application/zip', 'application/x-zip-compressed', 'application/octet-stream'],
        ],
    ],
];
