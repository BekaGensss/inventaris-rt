<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Item;
use App\Models\Location;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class InventoryFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_demo_login_works_for_petugas_and_admin(): void
    {
        $this->post('/login/demo', ['role' => 'petugas_rt'])
            ->assertRedirect('/dashboard');
        $this->assertAuthenticated();

        $this->post('/logout')->assertRedirect('/login');

        $this->post('/login/demo', ['role' => 'admin_rt'])
            ->assertRedirect('/dashboard');
        $this->assertAuthenticated();
    }

    public function test_ai_analyze_endpoint_returns_structured_suggestion(): void
    {
        $petugas = User::where('role', 'petugas_rt')->firstOrFail();
        $file = UploadedFile::fake()->image('kursi_roda_igd.jpg', 400, 300);

        $response = $this->actingAs($petugas)->postJson('/ai/analyze-image', [
            'photo' => $file,
        ]);

        $response->assertOk()
            ->assertJsonPath('ok', true)
            ->assertJsonStructure([
                'ok',
                'data' => ['name', 'category_id', 'category_code', 'condition', 'description', 'mode'],
            ]);
    }

    public function test_petugas_can_create_item_update_log_and_export_csv(): void
    {
        Storage::fake('public');

        $petugas = User::where('role', 'petugas_rt')->firstOrFail();
        $category = Category::firstOrFail();
        $location = Location::firstOrFail();
        $newLocation = Location::where('id', '!=', $location->id)->firstOrFail();

        $response = $this->actingAs($petugas)->post('/items', [
            'photo' => UploadedFile::fake()->image('troli_baru.png', 500, 400),
            'name' => 'Troli Obat Ruangan',
            'category_id' => $category->id,
            'location_id' => $location->id,
            'quantity' => 2,
            'unit' => 'Unit',
            'condition' => 'baik',
            'recorded_at' => now()->toDateString(),
            'description' => 'Troli baru kondisi mulus.',
            'ai_detected' => 1,
        ]);

        $item = Item::where('name', 'Troli Obat Ruangan')->firstOrFail();
        $response->assertRedirect('/items/' . $item->id);
        $this->assertDatabaseHas('item_logs', [
            'item_id' => $item->id,
            'action_type' => 'created',
        ]);

        $this->actingAs($petugas)->post('/items/' . $item->id . '/logs', [
            'condition' => 'perlu_servis',
            'location_id' => $newLocation->id,
            'notes' => 'Dipindah ke ruangan baru dan roda perlu pelumasan.',
        ])->assertRedirect('/items/' . $item->id);

        $this->assertDatabaseHas('items', [
            'id' => $item->id,
            'condition' => 'perlu_servis',
            'location_id' => $newLocation->id,
        ]);

        $this->actingAs($petugas)->get('/reports/export-excel')
            ->assertOk()
            ->assertHeader('content-type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');

        $this->actingAs($petugas)->get('/reports/export-csv')
            ->assertOk()
            ->assertHeader('content-type', 'text/csv; charset=UTF-8');
    }

    public function test_admin_rt_routes_are_protected_from_petugas_rt(): void
    {
        $petugas = User::where('role', 'petugas_rt')->firstOrFail();
        $admin = User::where('role', 'admin_rt')->firstOrFail();

        $this->actingAs($petugas)->get('/categories')->assertForbidden();
        $this->actingAs($admin)->get('/categories')->assertOk();
        $this->actingAs($admin)->get('/locations')->assertOk();
    }

    public function test_all_crud_buttons_and_pages_work_without_errors(): void
    {
        Storage::fake('public');
        $admin = User::where('role', 'admin_rt')->firstOrFail();

        // 1. Dashboard, Items index, Create, Label, Batch Labels, Reports Print
        $item = Item::firstOrFail();
        $this->actingAs($admin)->get('/dashboard')->assertOk();
        $this->actingAs($admin)->get('/items')->assertOk();
        $this->actingAs($admin)->get('/items?view=table')->assertOk();
        $this->actingAs($admin)->get('/items/create')->assertOk();
        $this->actingAs($admin)->get('/items/' . $item->id)->assertOk();
        $this->actingAs($admin)->get('/items/' . $item->id . '/edit')->assertOk();
        $this->actingAs($admin)->get('/items/' . $item->id . '/label')->assertOk();
        $this->actingAs($admin)->get('/labels/print')->assertOk();
        $this->actingAs($admin)->get('/reports')->assertOk();
        $this->actingAs($admin)->get('/reports/print')->assertOk();

        // 2. Edit & Delete Item
        $this->actingAs($admin)->put('/items/' . $item->id, [
            'name' => 'Kursi Roda Diperbarui',
            'category_id' => $item->category_id,
            'location_id' => $item->location_id,
            'quantity' => 5,
            'unit' => 'Unit',
            'condition' => 'baik',
            'recorded_at' => now()->toDateString(),
            'description' => 'Update deskripsi',
        ])->assertRedirect('/items/' . $item->id);
        $this->actingAs($admin)->delete('/items/' . $item->id)->assertRedirect('/items');

        // 3. Category Create, Edit, Delete
        $this->actingAs($admin)->post('/categories', [
            'code' => 'MED',
            'name' => 'Medis Baru',
            'description' => 'Deskripsi medis',
        ])->assertRedirect('/categories');
        $cat = Category::where('code', 'MED')->firstOrFail();
        $this->actingAs($admin)->put('/categories/' . $cat->id, [
            'code' => 'MED2',
            'name' => 'Medis Updated',
        ])->assertRedirect('/categories');
        $this->actingAs($admin)->delete('/categories/' . $cat->id)->assertRedirect('/categories');

        // 4. Location Create, Edit, Delete
        $this->actingAs($admin)->post('/locations', [
            'code' => 'POLI-TEST',
            'name' => 'Poli Test',
            'floor' => 'Lt 2',
        ])->assertRedirect('/locations');
        $loc = Location::where('code', 'POLI-TEST')->firstOrFail();
        $this->actingAs($admin)->put('/locations/' . $loc->id, [
            'code' => 'POLI-TEST2',
            'name' => 'Poli Test Updated',
            'floor' => 'Lt 3',
        ])->assertRedirect('/locations');
        $this->actingAs($admin)->delete('/locations/' . $loc->id)->assertRedirect('/locations');

        // 5. User Create, Directory, Edit/Reset Password, Toggle ON/OFF, Delete
        $this->actingAs($admin)->get('/users')->assertOk();
        $this->actingAs($admin)->get('/users/directory')->assertOk();
        $this->actingAs($admin)->post('/users', [
            'name' => 'Petugas Uji',
            'email' => 'uji.rt@inventaris.local',
            'password' => 'rahasia123',
            'role' => 'petugas_rt',
        ])->assertRedirect('/users');
        $newUser = User::where('email', 'uji.rt@inventaris.local')->firstOrFail();
        $this->actingAs($admin)->patchJson('/users/' . $newUser->id . '/toggle', [
            'field' => 'can_delete',
            'value' => true,
        ])->assertOk()->assertJsonPath('permissions.can_delete', true);
        $this->actingAs($admin)->put('/users/' . $newUser->id, [
            'name' => 'Petugas Uji Edit',
            'email' => 'uji.rt@inventaris.local',
            'role' => 'petugas_rt',
            'password' => 'barupass123',
        ])->assertRedirect('/users');
        $this->actingAs($admin)->delete('/users/' . $newUser->id)->assertRedirect('/users');

        // 6. Profile Edit & Avatar Upload
        $this->actingAs($admin)->get('/profile')->assertOk();
        $this->actingAs($admin)->put('/profile', [
            'name' => $admin->name,
            'email' => $admin->email,
            'avatar' => UploadedFile::fake()->image('avatar.jpg', 200, 200),
        ])->assertRedirect('/profile');
    }
}
