<?php

use App\Models\User;
use Illuminate\Support\Facades\Route;

/**
 * GET URLs of the admin panel, except the login page.
 *
 * @return array<int, string>
 */
function adminUrls(): array
{
    return collect(Route::getRoutes()->getRoutes())
        ->filter(fn ($route) => in_array('GET', $route->methods()) && str_starts_with($route->uri(), 'admin') && $route->uri() !== 'admin/login')
        ->map(fn ($route) => preg_replace('/\{[^}]+\}/', '1', '/'.$route->uri()))
        ->unique()
        ->values()
        ->all();
}

it('sends guests to the login page from every admin URL', function () {
    expect(adminUrls())->toContain('/admin/berita', '/admin/paket', '/admin/pengajuan', '/admin/keterangan-paket');

    foreach (adminUrls() as $url) {
        $this->get($url)->assertRedirect('/admin/login');
    }
});

it('returns 403 on every admin URL for a signed-in user who is not an admin', function () {
    $this->actingAs(User::factory()->create());

    foreach (adminUrls() as $url) {
        $this->get($url)->assertForbidden();
    }
});

it('rejects a submission posted without a CSRF token with 419', function () {
    $property = new ReflectionProperty($this->app, 'isRunningInConsole');
    $property->setValue($this->app, false);

    try {
        $this->post('/pengajuan', ['jenis' => 'mitra'])->assertStatus(419);
    } finally {
        $property->setValue($this->app, true);
    }
});

it('ships hardened production session settings in .env.example', function () {
    $env = file_get_contents(base_path('.env.example'));

    expect($env)->toContain('SESSION_SECURE_COOKIE=true', 'SESSION_HTTP_ONLY=true', 'SESSION_SAME_SITE=lax', 'SESSION_ENCRYPT=true');
});
