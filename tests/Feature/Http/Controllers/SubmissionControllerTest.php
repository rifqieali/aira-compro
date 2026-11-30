<?php

use App\Enums\SubmissionType;
use App\Models\IspPackage;
use App\Models\Submission;
use App\Notifications\SubmissionReceived;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Exceptions;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Notification;

function partnerPayload(array $overrides = []): array
{
    return array_merge([
        'jenis' => 'mitra',
        'full_name' => 'Siti Rahmawati',
        'phone' => '081284502210',
        'email' => 'siti@example.test',
        'company_name' => 'CV Nusa Jaringan',
        'role_title' => 'Direktur',
        'target_area' => 'Kecamatan Cimanggu, Kabupaten Pandeglang',
        'message' => 'Ingin membahas kemitraan.',
    ], $overrides);
}

function residentPayload(array $overrides = []): array
{
    return array_merge([
        'jenis' => 'warga',
        'full_name' => 'Ahmad Fauzi',
        'phone' => '+6281355667788',
        'install_address' => 'Kp. Cibuntu RT 03 RW 01',
        'district' => 'Banjarsari',
        'village' => 'Cibuntu',
        'notes' => 'Rumah dekat balai desa.',
    ], $overrides);
}

describe('form page', function () {
    it('selects the partner tab by default', function () {
        $this->get('/pengajuan')->assertOk()->assertSeeInOrder(['id="tab-mitra"', 'aria-selected="true"']);
    });

    it('selects the resident tab for ?jenis=warga and hides the partner panel', function () {
        $html = $this->get('/pengajuan?jenis=warga')->assertOk()->getContent();

        expect($html)->toMatch('/id="tab-warga"[^>]*aria-selected="true"/')
            ->and($html)->toMatch('/id="panel-mitra"[^>]*hidden/');
    });

    it('offers only active packages in the resident dropdown', function () {
        IspPackage::factory()->create(['name' => 'Paket Aktif']);
        IspPackage::factory()->inactive()->create(['name' => 'Paket Mati']);

        $this->get('/pengajuan?jenis=warga')->assertSee('Paket Aktif')->assertDontSee('Paket Mati');
    });
});

describe('store', function () {
    it('saves a partner submission, drops resident fields and shows the reference code', function () {
        $this->freezeTime();

        $this->post('/pengajuan', partnerPayload(['install_address' => 'harus dibuang']))
            ->assertRedirect(route('pengajuan.create', ['jenis' => 'mitra']))
            ->assertSessionHas('reference_code', '#ASA-'.now()->year.'-001');

        $submission = Submission::sole();
        expect($submission->type)->toBe(SubmissionType::IspPartnership)
            ->and($submission->company_name)->toBe('CV Nusa Jaringan')
            ->and($submission->install_address)->toBeNull()
            ->and($submission->ip_address)->not->toBeNull();

        $this->get(route('pengajuan.create', ['jenis' => 'mitra']))
            ->assertSee('Pengajuan Terkirim');
    });

    it('saves a resident submission with an active package and drops partner fields', function () {
        IspPackage::factory()->create(['name' => 'Dukodu Basic']);

        $this->post('/pengajuan', residentPayload(['selected_package_name' => 'Dukodu Basic', 'company_name' => 'harus dibuang']))
            ->assertRedirect(route('pengajuan.create', ['jenis' => 'warga']));

        expect(Submission::sole())
            ->type->toBe(SubmissionType::WifiRegistration)
            ->district->toBe('Banjarsari')
            ->selected_package_name->toBe('Dukodu Basic')
            ->company_name->toBeNull();
    });

    it('rejects a package that is inactive or unknown', function () {
        IspPackage::factory()->inactive()->create(['name' => 'Paket Mati']);

        $this->post('/pengajuan', residentPayload(['selected_package_name' => 'Paket Mati']))
            ->assertSessionHasErrors(['selected_package_name' => 'Paket yang dipilih tidak tersedia.']);

        expect(Submission::count())->toBe(0);
    });

    it('reports every missing required field with an Indonesian message', function (array $payload, array $expected) {
        $this->post('/pengajuan', $payload)->assertSessionHasErrors($expected);

        expect(Submission::count())->toBe(0);
    })->with([
        'partner' => [['jenis' => 'mitra'], [
            'full_name' => 'Nama Lengkap wajib diisi.',
            'phone' => 'Nomor WhatsApp / Telepon wajib diisi.',
            'company_name' => 'Nama Perusahaan / Organisasi wajib diisi.',
            'role_title' => 'Jabatan wajib diisi.',
            'target_area' => 'Wilayah yang Diminati wajib diisi.',
        ]],
        'resident' => [['jenis' => 'warga'], [
            'full_name' => 'Nama Lengkap wajib diisi.',
            'phone' => 'Nomor WhatsApp / Telepon wajib diisi.',
            'install_address' => 'Alamat Pemasangan Lengkap wajib diisi.',
            'district' => 'Kecamatan wajib diisi.',
            'village' => 'Desa / Kelurahan wajib diisi.',
        ]],
    ]);

    it('rejects an invalid email address', function () {
        $this->post('/pengajuan', partnerPayload(['email' => 'bukan-email']))
            ->assertSessionHasErrors(['email' => 'Alamat Email harus berupa alamat email yang valid.']);
    });

    it('rejects invalid phone numbers', function (string $phone) {
        $this->post('/pengajuan', partnerPayload(['phone' => $phone]))->assertSessionHasErrors('phone');

        expect(Submission::count())->toBe(0);
    })->with([
        'letters' => 'abcdefghijk',
        'digits mixed with letters' => '0812abc4567',
        'nine digits' => '081234567',
        'fifteen digits' => '081234567890123',
        '+62 without enough digits' => '+62812',
    ]);

    it('accepts valid phone numbers and stores them without separators', function (string $input, string $stored) {
        $this->post('/pengajuan', partnerPayload(['phone' => $input]))->assertSessionHasNoErrors();

        expect(Submission::sole()->phone)->toBe($stored);
    })->with([
        'international prefix' => ['+6281234567890', '+6281234567890'],
        'local prefix' => ['081234567890', '081234567890'],
        'with dashes and spaces' => ['0812-8450 2210', '081284502210'],
        'ten digits' => ['0812345678', '0812345678'],
        'fourteen digits' => ['08123456789012', '08123456789012'],
    ]);

    it('pretends to succeed without saving when the honeypot is filled', function () {
        $this->post('/pengajuan', partnerPayload(['website' => 'https://spam.example']))
            ->assertRedirect(route('pengajuan.create', ['jenis' => 'mitra']))
            ->assertSessionHas('reference_code');

        expect(Submission::count())->toBe(0);
    });
});

describe('Turnstile', function () {
    beforeEach(function () {
        config(['services.turnstile.secret_key' => 'rahasia']);
        Http::preventStrayRequests();
    });

    it('saves the submission when Cloudflare verifies the token', function () {
        Http::fake(['challenges.cloudflare.com/*' => Http::response(['success' => true])]);

        $this->post('/pengajuan', partnerPayload(['cf-turnstile-response' => 'token-sah']))->assertSessionHasNoErrors();

        expect(Submission::count())->toBe(1);
        Http::assertSent(fn ($request) => $request['secret'] === 'rahasia' && $request['response'] === 'token-sah');
    });

    it('rejects the submission when Cloudflare refuses the token', function () {
        Http::fake(['challenges.cloudflare.com/*' => Http::response(['success' => false])]);

        $this->post('/pengajuan', partnerPayload(['cf-turnstile-response' => 'token-palsu']))
            ->assertSessionHasErrors(['cf-turnstile-response' => 'Verifikasi keamanan gagal. Muat ulang halaman lalu coba lagi.']);

        expect(Submission::count())->toBe(0);
    });

    it('rejects the submission when the token is missing', function () {
        $this->post('/pengajuan', partnerPayload())->assertSessionHasErrors('cf-turnstile-response');

        Http::assertNothingSent();
    });
});

describe('rate limit', function () {
    it('returns 429 with a friendly message after five submissions in a minute', function () {
        foreach (range(1, 5) as $attempt) {
            $this->post('/pengajuan', partnerPayload())->assertRedirect();
        }

        $this->post('/pengajuan', partnerPayload())
            ->assertStatus(429)
            ->assertSee('Terlalu banyak percobaan');

        expect(Submission::count())->toBe(5);
    });
});

describe('admin notification', function () {
    it('queues an email notification to the configured admin address', function () {
        config(['asa.notify_email' => 'admin@example.test']);
        Notification::fake();

        $this->post('/pengajuan', partnerPayload());

        Notification::assertSentOnDemand(SubmissionReceived::class, fn ($notification, $channels, $notifiable) => $notifiable->routes['mail'] === 'admin@example.test'
            && $notification->submission->is(Submission::sole()));
    });

    it('sends nothing when no admin address or webhook is configured', function () {
        Notification::fake();

        $this->post('/pengajuan', partnerPayload());

        Notification::assertNothingSent();
    });

    it('posts to the WhatsApp webhook when configured', function () {
        config(['asa.wa_webhook_url' => 'https://wa.example.test/hook']);
        Http::preventStrayRequests();
        Http::fake(['wa.example.test/*' => Http::response('ok')]);

        $this->post('/pengajuan', partnerPayload());

        Http::assertSent(fn ($request) => $request->url() === 'https://wa.example.test/hook'
            && str_contains($request['text'], Submission::sole()->reference_code));
    });

    it('keeps the saved submission and hides the error when the notification fails', function () {
        config(['asa.wa_webhook_url' => 'https://wa.example.test/hook']);
        Http::preventStrayRequests();
        Http::fake(['wa.example.test/*' => Http::response('gagal', 500)]);
        Exceptions::fake();

        $this->post('/pengajuan', partnerPayload())
            ->assertRedirect(route('pengajuan.create', ['jenis' => 'mitra']))
            ->assertSessionHasNoErrors();

        expect(Submission::count())->toBe(1);
        Exceptions::assertReported(RequestException::class);
    });
});
