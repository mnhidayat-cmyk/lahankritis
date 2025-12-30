<?php

if (!function_exists('json_response')) {
    function json_response($status, $message, $data = null)
    {
        $response = array(
            'status' => $status,
            'message' => $message,
            'data' => $data
        );
        echo json_encode($response);
    }
}

// Generate Initials from Full Name
if (!function_exists('generate_initials')) {
    function generate_initials($full_name = '')
    {
        // Handle null or empty input
        if (empty($full_name)) {
            return 'U';
        }

        $initials = '';
        $name_parts = explode(' ', trim((string)$full_name));
        foreach ($name_parts as $part) {
            if (!empty($part)) {
                $initials .= strtoupper($part[0]);
            }
        }
        return !empty($initials) ? $initials : 'U';
    }
}

// Generate UUID
if (!function_exists('generate_uuid')) {
    function generate_uuid()
    {
        return sprintf(
            '%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
            mt_rand(0, 0xffff),
            mt_rand(0, 0xffff),
            mt_rand(0, 0xffff),
            (mt_rand(0, 0x0fff) | 0x4000),
            (mt_rand(0, 0x3fff) | 0x8000),
            mt_rand(0, 0xffff),
            mt_rand(0, 0xffff),
            mt_rand(0, 0xffff)
        );
    }
}

// LABELLING FORMAT
if (!function_exists('label_format')) {
    function label_format($type, $status)
    {
        if ($type == 'pre') {
            switch ($status) {
                case 'DRAFT':
                    return '<span class="badge badge-light-secondary">Draft</span>';
                    break;
                case 'SUBMITTED':
                    return '<span class="badge badge-light-primary">Menunggu Persetujuan</span>';
                    break;
                case 'REJECTED':
                    return '<span class="badge badge-light-danger">Ditolak</span>';
                    break;
                case 'APPROVED':
                    return '<span class="badge badge-light-success">Disetujui</span>';
                    break;
                case 'CANCELED':
                    return '<span class="badge badge-light-danger">Dibatalkan</span>';
                    break;
            }
        } else {
            switch ($status) {
                case 'PENDING':
                    return '<span class="badge badge-light-secondary">Pending</span>';
                    break;
                case 'IN_PROGRESS':
                    return '<span class="badge badge-light-info">Dalam Proses Input</span>';
                    break;
                case 'SUBMITTED':
                    return '<span class="badge badge-light-primary">Menunggu Persetujuan</span>';
                    break;
                case 'REVISION':
                    return '<span class="badge badge-light-danger">Dalam Pembetulan</span>';
                    break;
                case 'APPROVED':
                    return '<span class="badge badge-light-success">Menunggu Pembayaran</span>';
                    break;
                case 'PAID':
                    return '<span class="badge badge-light-success">Terbayar</span>';
                    break;
            }
        }
    }
}

// destination format
if (!function_exists('destination_format')) {
    function destination_format($city, $destination_count)
    {
        if ($destination_count == 1) {
            return '<span class="d-block">' . $city . '</span>';
        } else {
            return '<span class="d-block">' . $city . '</span>' .
                '<span class="text-gray-500 fs-7">dan ' . $destination_count - 1 . ' Destinasi lain</span>';
        }
    }
}

// travel request detail date format indonesia
// format awal YYYY/MM/DD
// format akhir DD M YYYY
if (!function_exists('format_date_indonesia')) {
    function format_date_indonesia($date)
    {
        $date = trim((string)$date);
        if ($date === '') {
            return '';
        }
        $date_part = explode(' ', $date)[0];
        $parts = preg_split('/[\/\-]/', $date_part);
        if (count($parts) < 3) {
            return $date_part;
        }
        $year = (int)$parts[0];
        $month = (int)$parts[1];
        $day = (int)$parts[2];
        $months = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
        ];
        if (!isset($months[$month]) || $day < 1 || $day > 31) {
            return $date_part;
        }
        return $day . ' ' . $months[$month] . ' ' . $year;
    }
}

// rupiah format
if (!function_exists('rupiah')) {
    function rupiah($amount)
    {
        return 'Rp ' . number_format($amount, 0, ',', '.');
    }
}
