<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Location;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class SecurityHardeningTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_security_headers_are_present(): void
    {
        $response = $this->get('/login');

        $response->assertOk()
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');

        $this->assertNotEmpty($response->headers->get('Content-Security-Policy'));
    }

    public function test_unauthenticated_users_cannot_access_protected_routes(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/items')->assertRedirect('/login');
        $this->get('/reports')->assertRedirect('/login');
        $this->postJson('/ai/analyze-image')->assertUnauthorized();
    }

    public function test_fake_php_file_disguised_as_jpg_is_rejected(): void
    {
        $petugas = User::where('role', 'petugas_rt')->firstOrFail();
        $category = Category::firstOrFail();
        $location = Location::firstOrFail();

        $fakeImage = UploadedFile::fake()->createWithContent(
            'shell.jpg',
            "<?php system(\$_GET['cmd']); ?>"
        );

        $this->actingAs($petugas)->post('/items', [
            'photo' => $fakeImage,
            'name' => 'Barang Berbahaya',
            'category_id' => $category->id,
            'location_id' => $location->id,
            'quantity' => 1,
            'unit' => 'Unit',
            'condition' => 'baik',
            'recorded_at' => now()->toDateString(),
        ])->assertSessionHasErrors('photo');
    }

    public function test_login_rate_limiting_blocks_brute_force(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', [
                'email' => 'petugas.rt@inventaris.local',
                'password' => 'salah-terus',
            ])->assertSessionHasErrors('email');
        }

        // 6th attempt should be throttled (429 Too Many Requests)
        $this->post('/login', [
            'email' => 'petugas.rt@inventaris.local',
            'password' => 'salah-terus',
        ])->assertStatus(429);
    }

    public function test_csv_formula_injection_is_neutralized(): void
    {
        $petugas = User::where('role', 'petugas_rt')->firstOrFail();
        $category = Category::firstOrFail();
        $location = Location::firstOrFail();

        $this->actingAs($petugas)->post('/items', [
            'photo' => UploadedFile::fake()->image('safe.jpg', 100, 100),
            'name' => '=CMD|"/C calc"!A0',
            'category_id' => $category->id,
            'location_id' => $location->id,
            'quantity' => 1,
            'unit' => 'Unit',
            'condition' => 'baik',
            'recorded_at' => now()->toDateString(),
        ]);

        $response = $this->actingAs($petugas)->get('/reports/export-csv');
        $content = $response->streamedContent();

        $this->assertStringContainsString("'=CMD|", $content);
    }

    public function test_ai_key_auto_detection_encrypts_key_and_restricts_petugas(): void
    {
        $petugas = User::where('role', 'petugas_rt')->firstOrFail();
        $admin = User::where('role', 'admin_rt')->firstOrFail();

        $this->actingAs($petugas)->get('/ai-settings')->assertForbidden();
        $this->actingAs($admin)->get('/ai-settings')->assertOk();

        $rawKey = 'AIzaSyFakeDemoKey1234567890ABCDEF';
        $this->actingAs($admin)->post('/ai-settings', [
            'api_key' => $rawKey,
        ])->assertRedirect('/ai-settings');

        $setting = \App\Models\AiSetting::active();
        $this->assertNotNull($setting);
        $this->assertSame('gemini', $setting->provider);
        $this->assertNotSame($rawKey, $setting->encrypted_api_key);
        $this->assertSame($rawKey, $setting->decryptKey());

        // Ensure raw key never appears in HTML response
        $html = $this->actingAs($admin)->get('/ai-settings')->getContent();
        $this->assertStringNotContainsString($rawKey, (string) $html);
        $this->assertStringContainsString('AIzaSy••••••••CDEF', (string) $html);
    }
}
