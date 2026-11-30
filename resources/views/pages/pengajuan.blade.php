@extends('layouts.app')

@section('title', 'Formulir Pengajuan')
@section('description', 'Ajukan kerja sama penyediaan ISP atau daftar pemasangan Wifi melalui formulir resmi PT Aira Sagara Abadi.')

@php
    $tabs = ['mitra' => '(a) Kerja Sama Penyediaan ISP', 'warga' => '(b) Pendaftaran / Pemasangan Warga'];
    $turnstileKey = config('services.turnstile.site_key');
@endphp

@section('content')
    <div class="container-site py-10 lg:py-16">
        <div class="mx-auto max-w-3xl rounded-card border border-border bg-surface p-5 shadow-elevated sm:p-8 lg:p-10">
            @if ($referenceCode)
                <div role="status" class="rounded-card border border-success bg-success-soft p-6">
                    <h1 class="type-h2 text-success">Pengajuan Terkirim</h1>
                    <p class="mt-3 text-ink">Pengajuan Anda telah tercatat dengan nomor referensi <strong class="type-mono-meta text-sm text-ink">{{ $referenceCode }}</strong>. Tim PT Aira Sagara Abadi akan menghubungi Anda melalui nomor telepon yang dicantumkan.</p>
                    <div class="mt-5 flex flex-col gap-3 sm:flex-row">
                        <x-button :href="route('home')">Kembali ke Beranda</x-button>
                        <x-button variant="outline" :href="route('pengajuan.create')">Buat Pengajuan Lain</x-button>
                    </div>
                </div>
            @else
                <h1 class="type-h1">Ajukan Kerja Sama ISP atau Pendaftaran Warga</h1>
                <p class="type-lead mt-2 text-ink-muted">Pilih jenis pengajuan di bawah ini. Kolom isian menyesuaikan kebutuhan permohonan Anda.</p>

                <div x-data="submissionForm('{{ $mode }}')" class="mt-6">
                    <div role="tablist" aria-label="Jenis pengajuan" class="grid grid-cols-1 gap-1 rounded-control border border-border bg-surface-muted p-1 sm:grid-cols-2">
                        @foreach ($tabs as $key => $label)
                            <a role="tab" id="tab-{{ $key }}" href="{{ route('pengajuan.create', ['jenis' => $key]) }}"
                               aria-selected="{{ $mode === $key ? 'true' : 'false' }}" :aria-selected="(mode === '{{ $key }}').toString()"
                               tabindex="{{ $mode === $key ? 0 : -1 }}" :tabindex="mode === '{{ $key }}' ? 0 : -1"
                               class="inline-flex min-h-11 items-center justify-center rounded-control px-4 text-center text-sm font-semibold text-ink aria-selected:bg-brand-blue aria-selected:text-white"
                               @click.prevent="select('{{ $key }}')"
                               @keydown.arrow-right="moveTab($event, 'warga')" @keydown.arrow-left="moveTab($event, 'mitra')">{{ $label }}</a>
                        @endforeach
                    </div>

                    <form method="POST" action="{{ route('pengajuan.store') }}" novalidate class="mt-6 flex flex-col gap-5"
                          @submit="validate($event)" @focusout="validateField($event.target)" @input="clearError($event.target)">
                        @csrf
                        <input type="hidden" name="jenis" value="{{ $mode }}" :value="mode">

                        <div class="grid gap-5 sm:grid-cols-2">
                            <x-input name="full_name" label="Nama Lengkap" placeholder="Masukkan nama lengkap Anda" autocomplete="name" required />
                            <x-input name="phone" type="tel" inputmode="tel" label="Nomor WhatsApp / Telepon" placeholder="0812-xxxx-xxxx" hint="Masukkan 10 s.d. 14 digit nomor aktif." autocomplete="tel" required />
                        </div>
                        <x-input name="email" type="email" label="Alamat Email (Opsional)" placeholder="nama@perusahaan.co.id" autocomplete="email" />

                        <div role="tabpanel" id="panel-mitra" aria-labelledby="tab-mitra" class="border-t border-border pt-5" @if ($mode !== 'mitra') hidden @endif :hidden="mode !== 'mitra'">
                            <fieldset class="flex min-w-0 flex-col gap-5 border-0 p-0" @if ($mode !== 'mitra') disabled @endif :disabled="mode !== 'mitra'">
                                <legend class="type-h3 mb-4 p-0">Detail Pengajuan Kerja Sama ISP</legend>
                                <div class="grid gap-5 sm:grid-cols-2">
                                    <x-input name="company_name" label="Nama Perusahaan / Organisasi" placeholder="Nama badan usaha atau lembaga" autocomplete="organization" required />
                                    <x-input name="role_title" label="Jabatan" placeholder="Direktur / Penanggung Jawab" autocomplete="organization-title" required />
                                </div>
                                <x-input name="target_area" label="Wilayah yang Diminati" placeholder="Nama kecamatan dan kabupaten di Banten" required />
                                <x-textarea name="message" label="Pesan / Ringkasan Rencana Kerja Sama (Opsional)" placeholder="Tuliskan kebutuhan atau pertanyaan kemitraan Anda" />
                            </fieldset>
                        </div>

                        <div role="tabpanel" id="panel-warga" aria-labelledby="tab-warga" class="border-t border-border pt-5" @if ($mode !== 'warga') hidden @endif :hidden="mode !== 'warga'">
                            <fieldset class="flex min-w-0 flex-col gap-5 border-0 p-0" @if ($mode !== 'warga') disabled @endif :disabled="mode !== 'warga'">
                                <legend class="type-h3 mb-4 p-0">Detail Pendaftaran Pemasangan</legend>
                                <x-textarea name="install_address" label="Alamat Pemasangan Lengkap" placeholder="Nama jalan, kampung, RT/RW" autocomplete="street-address" required />
                                <div class="grid gap-5 sm:grid-cols-2">
                                    <x-input name="district" label="Kecamatan" placeholder="Contoh: Banjarsari" required />
                                    <x-input name="village" label="Desa / Kelurahan" placeholder="Nama desa atau kelurahan" required />
                                </div>
                                <x-select name="selected_package_name" label="Paket Pilihan (Opsional)">
                                    <option value="">Belum memilih paket</option>
                                    @foreach ($packages as $package)
                                        <option value="{{ $package->name }}" @selected(old('selected_package_name') === $package->name)>{{ $package->name }} ({{ $package->formattedPrice() }}/{{ $package->billing_period }})</option>
                                    @endforeach
                                </x-select>
                                <x-textarea name="notes" label="Catatan Tambahan (Opsional)" />
                            </fieldset>
                        </div>

                        <div class="absolute -left-[9999px] h-0 w-0 overflow-hidden" aria-hidden="true">
                            <label for="website">Jangan diisi</label>
                            <input id="website" name="website" type="text" tabindex="-1" autocomplete="off">
                        </div>

                        @if ($turnstileKey)
                            <div>
                                <div class="cf-turnstile" data-sitekey="{{ $turnstileKey }}"></div>
                                <p class="mt-1.5 text-xs font-semibold text-danger" role="alert" @if (! $errors->has('cf-turnstile-response')) hidden @endif>{{ $errors->first('cf-turnstile-response') }}</p>
                            </div>
                            @push('scripts')
                                <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
                            @endpush
                        @endif

                        <p class="text-sm text-ink-muted">Pernyataan Privasi: data pengisi formulir hanya digunakan PT Aira Sagara Abadi untuk menindaklanjuti pengajuan layanan maupun kemitraan.</p>

                        <x-button type="submit" class="min-h-12 w-full" x-bind:disabled="submitting">
                            <span x-text="mode === 'mitra' ? 'Kirim Pengajuan Kerja Sama' : 'Kirim Pendaftaran Pemasangan'">{{ $mode === 'mitra' ? 'Kirim Pengajuan Kerja Sama' : 'Kirim Pendaftaran Pemasangan' }}</span>
                        </x-button>
                    </form>
                </div>
            @endif
        </div>
    </div>
@endsection
