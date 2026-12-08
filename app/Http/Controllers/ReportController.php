<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use App\Models\Location;
use App\Services\SimpleXlsxExporter;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $items = $this->filteredQuery($request)->paginate(25)->withQueryString();
        $categories = Category::orderBy('name')->get();
        $locations = Location::orderBy('name')->get();

        return view('reports.index', compact('items', 'categories', 'locations'));
    }

    /**
     * Download a real OOXML .xlsx Excel report without any format warning popup.
     */
    public function exportExcel(Request $request, SimpleXlsxExporter $exporter): Response
    {
        $baseQuery = $this->filteredQuery($request);
        $totalCount = (clone $baseQuery)->count();
        $totalUnits = (int) (clone $baseQuery)->sum('quantity');
        $filename = 'Laporan-Inventaris-RT-' . now()->format('Y-m-d') . '.xlsx';
        $printedAt = now()->timezone('Asia/Jakarta')->format('d/m/Y H:i') . ' WIB';

        $binary = $exporter->build($baseQuery->lazy(500), $totalCount, $totalUnits, $printedAt);

        return response($binary, 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Cache-Control' => 'max-age=0',
        ]);
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $query = $this->filteredQuery($request);
        $filename = 'laporan-inventaris-rt-' . now()->format('Y-m-d-His') . '.csv';

        return response()->streamDownload(function () use ($query) {
            $handle = fopen('php://output', 'w');
            // UTF-8 BOM + sep=; so Indonesian Excel splits columns automatically
            fwrite($handle, "\xEF\xBB\xBF");
            fwrite($handle, "sep=;\r\n");

            fputcsv($handle, [
                'Kode Barang',
                'Nama Barang',
                'Kategori',
                'Lokasi Ruangan',
                'Jumlah',
                'Satuan',
                'Kondisi',
                'Tanggal Dicatat',
                'Dicatat Oleh',
                'Metode Input',
                'Catatan',
            ], ';');

            foreach ($query->lazy(500) as $item) {
                fputcsv($handle, [
                    $this->safeSpreadsheetCell($item->code),
                    $this->safeSpreadsheetCell($item->name),
                    $this->safeSpreadsheetCell($item->category?->name),
                    $this->safeSpreadsheetCell($item->location?->name),
                    $item->quantity,
                    $this->safeSpreadsheetCell($item->unit),
                    $this->safeSpreadsheetCell($item->conditionLabel()),
                    $item->recorded_at?->format('d/m/Y'),
                    $this->safeSpreadsheetCell($item->creator?->name),
                    $item->ai_detected ? 'Auto-Scan' : 'Manual',
                    $this->safeSpreadsheetCell($item->description),
                ], ';');
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function print(Request $request): View
    {
        $items = $this->filteredQuery($request)->get();
        return view('reports.print', compact('items'));
    }

    private function filteredQuery(Request $request): Builder
    {
        $query = Item::with(['category', 'location', 'creator'])->latest('recorded_at');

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

        return $query;
    }

    /**
     * Prevent CSV/Excel formula injection (=, +, -, @, tab, CR).
     */
    private function safeSpreadsheetCell(?string $value): string
    {
        $str = (string) $value;
        if ($str !== '' && preg_match('/^[=+\-@\t\r]/', $str)) {
            return "'" . $str;
        }

        return $str;
    }
}
