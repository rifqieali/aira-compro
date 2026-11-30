<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum SubmissionType: string implements HasColor, HasLabel
{
    case IspPartnership = 'isp_partnership';
    case WifiRegistration = 'wifi_registration';

    public function getLabel(): string
    {
        return match ($this) {
            self::IspPartnership => 'Kerja Sama ISP',
            self::WifiRegistration => 'Pendaftaran Warga',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::IspPartnership => 'primary',
            self::WifiRegistration => 'info',
        };
    }
}
