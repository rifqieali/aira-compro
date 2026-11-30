<?php

namespace App\Http\Controllers;

use App\Enums\SubmissionType;
use App\Http\Requests\StoreSubmissionRequest;
use App\Models\IspPackage;
use App\Models\Submission;
use App\Notifications\SubmissionReceived;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Notification;
use Illuminate\View\View;
use Throwable;

class SubmissionController extends Controller
{
    public function create(): View
    {
        return view('pages.pengajuan', [
            'mode' => old('jenis', request('jenis')) === 'warga' ? 'warga' : 'mitra',
            'packages' => IspPackage::active()->get(),
            'referenceCode' => session('reference_code'),
        ]);
    }

    public function store(StoreSubmissionRequest $request): RedirectResponse
    {
        if (filled($request->input('website'))) {
            return $this->confirmed($request->mode(), Submission::generateReferenceCode());
        }

        $submission = Submission::createWithReference([
            ...Arr::except($request->validated(), ['jenis', 'cf-turnstile-response']),
            'type' => $request->mode() === 'warga' ? SubmissionType::WifiRegistration : SubmissionType::IspPartnership,
            'ip_address' => $request->ip(),
        ]);

        $this->notifyAdmin($submission);

        return $this->confirmed($request->mode(), $submission->reference_code);
    }

    private function confirmed(string $mode, string $referenceCode): RedirectResponse
    {
        return redirect()->route('pengajuan.create', ['jenis' => $mode])->with('reference_code', $referenceCode);
    }

    /**
     * The submission is already saved, so a notification failure is only logged.
     */
    private function notifyAdmin(Submission $submission): void
    {
        if (blank(config('asa.notify_email')) && blank(config('asa.wa_webhook_url'))) {
            return;
        }

        try {
            Notification::route('mail', config('asa.notify_email'))->notify(new SubmissionReceived($submission));
        } catch (Throwable $exception) {
            report($exception);
        }
    }
}
