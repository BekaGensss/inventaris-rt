<?php

namespace App\Http\Controllers;

use App\Models\AiSetting;
use App\Models\Category;
use App\Models\Item;
use App\Models\ItemLog;
use App\Models\Location;
use App\Services\AiVisionService;
use App\Services\SecureUploadService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ItemController extends Controller
{
    public function index(Request $request): View
    {
        $query = Item::with(['category', 'location', 'creator'])->latest('id');

        if ($search = trim((string) $request->input('q'))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($categoryId = $request->input('category_id')) {
            $query->where('category_id', $categoryId);
        }

        if ($locationId = $request->input('location_id')) {
            $query->where('location_id', $locationId);
        }

        if ($condition = $request->input('condition')) {
            $query->where('condition', $condition);
        }

        $items = $query->paginate(12)->withQueryString();
        $categories = Category::orderBy('name')->get();
        $locations = Location::orderBy('name')->get();
        $viewMode = $request->input('view', 'grid');

        return view('items.index', compact('items', 'categories', 'locations', 'viewMode'));
    }

    public function create(): View
    {
        $categories = Category::orderBy('name')->get();
        $locations = Location::orderBy('name')->get();
        $aiLiveMode = (bool) (AiSetting::active() || env('GEMINI_API_KEY') || env('OPENAI_API_KEY'));

        return view('items.create', compact('categories', 'locations', 'aiLiveMode'));
    }

    public function analyzeImage(Request $request, AiVisionService $ai, SecureUploadService $upload): JsonResponse
    {
        $request->validate([
            'photo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $upload->verifyImageBinary($request->file('photo'));
        $result = $ai->analyzeImage($request->file('photo'));

        return response()->json([
            'ok' => true,
            'data' => $result,
        ]);
    }

    public function store(Request $request, SecureUploadService $upload): RedirectResponse
    {
        $validated = $request->validate([
            'photo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'name' => ['required', 'string', 'max:150'],
            'category_id' => ['required', 'exists:categories,id'],
            'location_id' => ['required', 'exists:locations,id'],
            'quantity' => ['required', 'integer', 'min:1', 'max:9999'],
            'unit' => ['required', 'string', 'max:30'],
            'condition' => ['required', 'in:baik,perlu_servis,rusak_berat'],
            'recorded_at' => ['required', 'date'],
            'description' => ['nullable', 'string', 'max:1000'],
            'ai_detected' => ['nullable', 'boolean'],
            'ai_raw_response' => ['nullable', 'string'],
        ]);

        $category = Category::findOrFail($validated['category_id']);
        $code = Item::generateNextCode($category);
        $photoPath = $upload->storeSafeImage($request->file('photo'), 'items');

        $aiRaw = null;
        if (! empty($validated['ai_raw_response'])) {
            $decoded = json_decode($validated['ai_raw_response'], true);
            if (is_array($decoded)) {
                $aiRaw = $decoded;
            }
        }

        $item = Item::create([
            'code' => $code,
            'name' => $validated['name'],
            'category_id' => $validated['category_id'],
            'location_id' => $validated['location_id'],
            'quantity' => $validated['quantity'],
            'unit' => $validated['unit'],
            'condition' => $validated['condition'],
            'photo_path' => $photoPath,
            'description' => $validated['description'] ?? null,
            'ai_detected' => (bool) ($validated['ai_detected'] ?? false),
            'ai_raw_response' => $aiRaw,
            'recorded_at' => $validated['recorded_at'],
            'created_by' => Auth::id(),
        ]);

        ItemLog::create([
            'item_id' => $item->id,
            'user_id' => Auth::id(),
            'action_type' => 'created',
            'to_condition' => $item->condition,
            'to_location_id' => $item->location_id,
            'notes' => 'Pencatatan barang baru' . ($item->ai_detected ? ' dengan bantuan AI Smart Scan.' : '.'),
        ]);

        return redirect()
            ->route('items.show', $item)
            ->with('success', "Barang {$item->name} berhasil dicatat dengan kode {$item->code}!");
    }

    public function show(Item $item): View
    {
        $item->load(['category', 'location', 'creator', 'logs.user', 'logs.fromLocation', 'logs.toLocation']);
        $locations = Location::orderBy('name')->get();

        return view('items.show', compact('item', 'locations'));
    }

    public function edit(Item $item): View
    {
        $categories = Category::orderBy('name')->get();
        $locations = Location::orderBy('name')->get();

        return view('items.edit', compact('item', 'categories', 'locations'));
    }

    public function update(Request $request, Item $item, SecureUploadService $upload): RedirectResponse
    {
        $validated = $request->validate([
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'name' => ['required', 'string', 'max:150'],
            'category_id' => ['required', 'exists:categories,id'],
            'location_id' => ['required', 'exists:locations,id'],
            'quantity' => ['required', 'integer', 'min:1', 'max:9999'],
            'unit' => ['required', 'string', 'max:30'],
            'condition' => ['required', 'in:baik,perlu_servis,rusak_berat'],
            'recorded_at' => ['required', 'date'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        $oldCondition = $item->condition;
        $oldLocationId = $item->location_id;

        if ($request->hasFile('photo')) {
            $validated['photo_path'] = $upload->storeSafeImage($request->file('photo'), 'items');
        }
        unset($validated['photo']);

        $item->update($validated);

        ItemLog::create([
            'item_id' => $item->id,
            'user_id' => Auth::id(),
            'action_type' => 'updated',
            'from_condition' => $oldCondition,
            'to_condition' => $item->condition,
            'from_location_id' => $oldLocationId,
            'to_location_id' => $item->location_id,
            'notes' => 'Data barang diperbarui oleh ' . Auth::user()->name . '.',
        ]);

        return redirect()
            ->route('items.show', $item)
            ->with('success', "Data barang {$item->code} berhasil diperbarui.");
    }

    public function storeLog(Request $request, Item $item, SecureUploadService $upload): RedirectResponse
    {
        $validated = $request->validate([
            'condition' => ['required', 'in:baik,perlu_servis,rusak_berat'],
            'location_id' => ['required', 'exists:locations,id'],
            'notes' => ['required', 'string', 'max:500'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $oldCondition = $item->condition;
        $oldLocationId = $item->location_id;
        $actionType = ($oldLocationId !== (int) $validated['location_id']) ? 'moved' : 'condition_updated';

        $logPhotoPath = null;
        if ($request->hasFile('photo')) {
            $logPhotoPath = $upload->storeSafeImage($request->file('photo'), 'item_logs');
        }

        $item->update([
            'condition' => $validated['condition'],
            'location_id' => $validated['location_id'],
        ]);

        ItemLog::create([
            'item_id' => $item->id,
            'user_id' => Auth::id(),
            'action_type' => $actionType,
            'from_condition' => $oldCondition,
            'to_condition' => $validated['condition'],
            'from_location_id' => $oldLocationId,
            'to_location_id' => $validated['location_id'],
            'notes' => $validated['notes'],
            'photo_path' => $logPhotoPath,
        ]);

        return redirect()
            ->route('items.show', $item)
            ->with('success', 'Riwayat kondisi / perpindahan ruangan berhasil dicatat.');
    }

    public function destroy(Item $item): RedirectResponse
    {
        $code = $item->code;
        $item->delete();

        return redirect()
            ->route('items.index')
            ->with('success', "Barang {$code} berhasil dihapus.");
    }

    public function label(Item $item): View
    {
        $item->load(['category', 'location']);
        return view('items.label', ['items' => collect([$item])]);
    }

    public function batchLabels(Request $request): View
    {
        $query = Item::with(['category', 'location'])->latest('id');
        if ($request->filled('ids')) {
            $ids = array_filter(explode(',', (string) $request->input('ids')));
            $query->whereIn('id', $ids);
        }
        $items = $query->take(24)->get();

        return view('items.label', compact('items'));
    }
}
