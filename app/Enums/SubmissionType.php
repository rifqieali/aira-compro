<?php

namespace App\Enums;

enum SubmissionType: string
{
    case IspPartnership = 'isp_partnership';
    case WifiRegistration = 'wifi_registration';

    public function label(): string
    {
        return match ($this) {
            self::IspPartnership => 'Kerja Sama ISP',
            self::WifiRegistration => 'Pendaftaran Warga',
        };
    }
}
