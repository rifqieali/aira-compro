<?php

namespace App\Http\Controllers;

use App\Models\IspPackage;
use App\Models\IspPackageSetting;
use Illuminate\Database\QueryException;
use Illuminate\View\View;

class IspPartnershipController extends Controller
{
    public function __invoke(): View
    {
        try {
            $packages = IspPackage::active()->get();
            $settings = IspPackageSetting::current();
        } catch (QueryException $exception) {
            report($exception);
            $packages = null;
            $settings = null;
        }

        return view('pages.kerja-sama-isp', ['packages' => $packages, 'settings' => $settings]);
    }
}
