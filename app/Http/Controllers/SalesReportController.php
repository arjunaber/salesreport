<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SalesReport;
use App\Models\UploadHistory;
use App\Models\Channel;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log; // <-- TAMBAHKAN INI
use Illuminate\Support\Str;
use Exception;

class SalesReportController extends Controller
{
    /**
     * Import data dari file CSV
     */
    public function import(Request $request)
    {
        Log::info('=== START IMPORT ===');

        try {
            $request->validate([
                'file' => 'required|mimes:csv,txt',
                'channel_type' => 'required|in:shopee,tiktok',
            ]);

            $file = $request->file('file');
            $fileHash = md5_file($file->getRealPath());
            $fileName = $file->getClientOriginalName();
            $channelType = $request->channel_type;

            Log::info('File info:', ['name' => $fileName, 'hash' => $fileHash, 'channel' => $channelType]);

            // Cek apakah file sudah pernah diupload
            $existingUpload = UploadHistory::where('file_hash', $fileHash)
                ->whereIn('status', ['completed', 'partial'])
                ->first();

            if ($existingUpload) {
                Log::warning('File already uploaded:', ['file' => $fileName, 'date' => $existingUpload->created_at]);
                return redirect()
                    ->back()
                    ->with('warning', "⚠️ File '{$fileName}' sudah pernah diupload pada " . $existingUpload->created_at->format('d/m/Y H:i') . ". Data tidak perlu diimport ulang.");
            }

            $handle = fopen($file->getRealPath(), 'r');
            $header = fgetcsv($handle);
            $columnMap = $this->getColumnMapping($header, $channelType);

            DB::beginTransaction();

            try {
                $uploadHistory = UploadHistory::create([
                    'file_name' => $fileName,
                    'file_hash' => $fileHash,
                    'channel_type' => $channelType,
                    'total_rows' => 0,
                    'success_rows' => 0,
                    'failed_rows' => 0,
                    'status' => 'processing',
                    'uploaded_by' => auth()->id() ?? null,
                ]);

                $rowNumber = 1;
                $successCount = 0;
                $failedCount = 0;
                $errors = [];
                $processedOrderIds = [];

                while (($row = fgetcsv($handle, 1000, ',')) !== false) {
                    $rowNumber++;

                    if (empty($row[0]) && empty($row[1])) {
                        continue;
                    }

                    try {
                        $orderId = trim($row[$columnMap['order_id']] ?? '');

                        // Cek duplicate di dalam file yang sama
                        if (in_array($orderId, $processedOrderIds)) {
                            throw new Exception("Order ID '{$orderId}' duplicate dalam file ini.");
                        }
                        $processedOrderIds[] = $orderId;

                        $this->processRow($row, $columnMap, $channelType, $uploadHistory->id);
                        $successCount++;
                    } catch (Exception $e) {
                        $failedCount++;
                        $errors[] = "Baris {$rowNumber}: " . $e->getMessage();
                        Log::error('Row processing failed:', ['row' => $rowNumber, 'error' => $e->getMessage()]);
                    }
                }

                $uploadHistory->update([
                    'total_rows' => $rowNumber - 1,
                    'success_rows' => $successCount,
                    'failed_rows' => $failedCount,
                    'errors' => json_encode($errors),
                    'status' => $failedCount > 0 && $successCount > 0 ? 'partial' : ($failedCount > 0 ? 'failed' : 'completed'),
                ]);

                DB::commit();

                Log::info('Import completed:', ['total' => $rowNumber - 1, 'success' => $successCount, 'failed' => $failedCount]);

                $message = "Data berhasil diimport!";
                $messageType = 'success';

                if ($successCount > 0 && $failedCount > 0) {
                    $message = "Import sebagian: {$successCount} berhasil, {$failedCount} gagal.";
                    $messageType = 'warning';
                } elseif ($failedCount > 0 && $successCount === 0) {
                    $message = "Import gagal! Semua {$failedCount} data gagal diimport.";
                    $messageType = 'error';
                }

                return redirect()
                    ->back()
                    ->with($messageType, $message)
                    ->with('import_details', [
                        'total' => $rowNumber - 1,
                        'success' => $successCount,
                        'failed' => $failedCount,
                        'errors' => $errors,
                    ]);
            } catch (Exception $e) {
                DB::rollBack();
                Log::error('Import transaction failed:', ['error' => $e->getMessage()]);
                return redirect()->back()->with('error', 'Terjadi kesalahan saat import: ' . $e->getMessage());
            } finally {
                fclose($handle);
            }
        } catch (Exception $e) {
            Log::error('Import validation failed:', ['error' => $e->getMessage()]);
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    private function processRow(array $row, array $columnMap, string $channelType, $uploadHistoryId)
    {
        $orderId = trim($row[$columnMap['order_id']] ?? '');

        if (empty($orderId)) {
            throw new Exception("Order ID tidak ditemukan");
        }

        // HAPUS CEK DUPLICATE DI DATABASE - Biarkan UUID yang handle unique
        // Cek duplicate di database berdasarkan order_id
        $existing = SalesReport::where('order_id', $orderId)->first();
        if ($existing) {
            throw new Exception("Order ID '{$orderId}' sudah ada di database. Data diabaikan.");
        }

        $uuid = (string) Str::uuid();
        $channelId = $this->detectChannel($channelType);

        $productName = trim($row[$columnMap['product_name']] ?? 'Unknown Product');
        $qty = (int) ($row[$columnMap['quantity']] ?? 0);
        $price = (float) ($row[$columnMap['price_per_item']] ?? 0);
        $cogs = (float) ($row[$columnMap['cogs_per_item']] ?? 0);
        $discount = (float) ($row[$columnMap['discount']] ?? 0);

        if ($qty <= 0) {
            throw new Exception("Quantity harus lebih dari 0");
        }

        if ($price < 0) {
            throw new Exception("Harga tidak boleh negatif");
        }

        try {
            $orderDate = Carbon::parse($row[$columnMap['order_date']] ?? now())->format('Y-m-d');
        } catch (Exception $e) {
            $orderDate = now()->format('Y-m-d');
        }

        $grossRevenue = ($price * $qty) - $discount;
        $totalCogs = $cogs * $qty;
        $profit = $grossRevenue - $totalCogs;

        SalesReport::create([
            'uuid' => $uuid,
            'order_id' => $orderId,
            'channel_id' => $channelId,
            'product_name' => $productName,
            'quantity' => $qty,
            'price_per_item' => $price,
            'cogs_per_item' => $cogs,
            'discount' => $discount,
            'gross_revenue' => $grossRevenue,
            'total_cogs' => $totalCogs,
            'profit' => $profit,
            'profit_margin' => $grossRevenue > 0 ? round(($profit / $grossRevenue) * 100, 2) : 0,
            'order_date' => $orderDate,
            'upload_history_id' => $uploadHistoryId,
        ]);
    }

    /**
     * Get column mapping berdasarkan channel
     */
    private function getColumnMapping(array $header, string $channelType): array
    {
        $headerLower = array_map('strtolower', $header);

        // Inisialisasi mapping dengan null
        $mapping = [
            'order_id' => null,
            'product_name' => null,
            'quantity' => null,
            'price_per_item' => null,
            'cogs_per_item' => null,
            'discount' => null,
            'order_date' => null,
        ];

        // Looping setiap kolom untuk mencari index yang sesuai
        foreach ($headerLower as $index => $column) {
            $column = trim($column);

            // ============================================
            // 1. ORDER ID - cari kolom yang mengandung 'order' dan 'id'
            // ============================================
            if ((str_contains($column, 'order') && str_contains($column, 'id')) ||
                str_contains($column, 'order_id') ||
                str_contains($column, 'pesanan')
            ) {
                $mapping['order_id'] = $index;
                Log::debug("Order ID ditemukan di index: {$index} dengan nama: {$column}");
            }

            // ============================================
            // 2. PRODUCT NAME - cari kolom yang mengandung 'product' atau 'produk'
            // ============================================
            if (
                str_contains($column, 'product') ||
                str_contains($column, 'produk') ||
                str_contains($column, 'nama')
            ) {
                $mapping['product_name'] = $index;
                Log::debug("Product Name ditemukan di index: {$index} dengan nama: {$column}");
            }

            // ============================================
            // 3. QUANTITY - cari kolom yang mengandung 'qty' atau 'quantity'
            // ============================================
            if (
                str_contains($column, 'qty') ||
                str_contains($column, 'quantity') ||
                str_contains($column, 'jumlah')
            ) {
                $mapping['quantity'] = $index;
                Log::debug("Quantity ditemukan di index: {$index} dengan nama: {$column}");
            }

            // ============================================
            // 4. PRICE PER ITEM - cari kolom yang mengandung 'price' atau 'harga'
            //    TAPI bukan 'total', 'discount', atau 'diskon'
            // ============================================
            if ((str_contains($column, 'price') || str_contains($column, 'harga')) &&
                !str_contains($column, 'total') &&
                !str_contains($column, 'discount') &&
                !str_contains($column, 'diskon')
            ) {
                $mapping['price_per_item'] = $index;
                Log::debug("Price Per Item ditemukan di index: {$index} dengan nama: {$column}");
            }

            // ============================================
            // 5. COGS - cari kolom yang mengandung 'cogs', 'modal', atau 'hpp'
            // ============================================
            if (
                str_contains($column, 'cogs') ||
                str_contains($column, 'modal') ||
                str_contains($column, 'hpp')
            ) {
                $mapping['cogs_per_item'] = $index;
                Log::debug("COGS ditemukan di index: {$index} dengan nama: {$column}");
            }

            // ============================================
            // 6. DISCOUNT - cari kolom yang mengandung 'discount' atau 'diskon'
            // ============================================
            if (
                str_contains($column, 'discount') ||
                str_contains($column, 'diskon') ||
                str_contains($column, 'potongan')
            ) {
                $mapping['discount'] = $index;
                Log::debug("Discount ditemukan di index: {$index} dengan nama: {$column}");
            }

            // ============================================
            // 7. ORDER DATE - cari kolom yang mengandung 'date' atau 'tanggal'
            //    TAPI BUKAN 'order_id'
            // ============================================
            if ((str_contains($column, 'date') || str_contains($column, 'tanggal')) &&
                !str_contains($column, 'order_id')
            ) {
                $mapping['order_date'] = $index;
                Log::debug("Order Date ditemukan di index: {$index} dengan nama: {$column}");
            }
        }

        // Log hasil mapping untuk debugging
        Log::info('📊 Column Mapping Result:', $mapping);

        return $mapping;
    }
    /**
     * Detect channel based on type
     */
    private function detectChannel(string $channelType): int
    {
        static $shopeeId = null;
        static $tiktokId = null;

        $shopeeId ??= Channel::where('name', 'Shopee')->value('id');
        $tiktokId ??= Channel::where('name', 'TikTok')->value('id');

        if ($channelType === 'shopee') {
            return $shopeeId;
        } elseif ($channelType === 'tiktok') {
            return $tiktokId;
        }

        throw new Exception("Channel tidak valid: {$channelType}");
    }

    /**
     * Delete data berdasarkan file CSV
     */
    public function deleteByFile(Request $request)
    {
        Log::info('=== DELETE BY FILE ===');
        Log::info('Request data:', $request->all());

        try {
            $request->validate([
                'file_hash' => 'required|string',
                'file_name' => 'required|string',
            ]);

            DB::beginTransaction();

            $uploadHistory = UploadHistory::where('file_hash', $request->file_hash)
                ->whereIn('status', ['completed', 'partial'])
                ->first();

            if (!$uploadHistory) {
                Log::warning('File not found in history:', ['hash' => $request->file_hash]);
                return redirect()
                    ->back()
                    ->with('error', 'File tidak ditemukan dalam history.');
            }

            $deletedCount = SalesReport::where('upload_history_id', $uploadHistory->id)->delete();
            Log::info('Records deleted:', ['count' => $deletedCount]);

            $uploadHistory->update([
                'status' => 'deleted',
                'deleted_at' => now(),
            ]);

            DB::commit();

            return redirect()
                ->back()
                ->with('success', "Data dari file '{$request->file_name}' berhasil dihapus. ({$deletedCount} record)");
        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Delete by file failed:', ['error' => $e->getMessage()]);

            return redirect()
                ->back()
                ->with('error', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }

    /**
     * Destroy all data (reset)
     */
    public function destroy()
    {
        Log::info('=== DESTROY ALL DATA ===');

        try {
            DB::beginTransaction();

            $deletedCount = SalesReport::query()->delete();
            Log::info('All sales reports deleted:', ['count' => $deletedCount]);

            UploadHistory::whereIn('status', ['completed', 'partial'])
                ->update([
                    'status' => 'deleted',
                    'deleted_at' => now(),
                ]);

            DB::commit();

            return redirect()
                ->back()
                ->with('success', "Semua data berhasil direset. ({$deletedCount} record dihapus)");
        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Destroy all failed:', ['error' => $e->getMessage()]);

            return redirect()
                ->back()
                ->with('error', 'Gagal reset data: ' . $e->getMessage());
        }
    }

    /**
     * Get upload history
     */
    public function getUploadHistory()
    {
        try {
            $uploads = UploadHistory::orderBy('created_at', 'desc')
                ->paginate(20);

            return view('partials.upload-history', compact('uploads'));
        } catch (Exception $e) {
            Log::error('Get upload history failed:', ['error' => $e->getMessage()]);
            return back()->with('error', 'Gagal mengambil riwayat upload.');
        }
    }
}
