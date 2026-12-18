<?php

namespace App\Services\Impl;

use App\Models\Item;
use App\Models\StockMovement;
use App\Repositories\StockMovementRepository;
use App\Services\StockMovementService;
use DomainException;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Override;

class StockMovementServiceImpl implements StockMovementService
{
    public function __construct(private StockMovementRepository $stockMovementRepository)
    {
        //
    }

    #[Override]
    public function getAllMovements(int $perPage = 15): LengthAwarePaginator
    {
       return $this->stockMovementRepository->getMovements($perPage);
    }

    #[Override]
    public function getMovementsByItem(Item $item, int $perPage = 15): LengthAwarePaginator
    {
        return $this->stockMovementRepository->getMovementsByItem($item, $perPage);
    }

    #[Override]
    public function recordMovement(array $data, int $userId): StockMovement
    {
        $idempotencyKey = $data['idempotency_key'] ?? null;

        // check apakah ada idempotency_key yang exist
        if($existing = $this->findExistingByIdempotencyKey($idempotencyKey)){
            return $existing;
        }

        return DB::transaction(function() use($data, $userId, $idempotencyKey){

            // double check apakah ada idempotency_key yang exist
            // menghindari dobel aksi
            if ($existingInsideTx = $this->findExistingByIdempotencyKey($idempotencyKey))
            {
                return $existingInsideTx;
            }

            // get item
            $item = $this->getItem((int) $data['item_id']);

            // get stock before action
            $beforeStock = (int) $item->current_stock;
            $type = (string) $data['type'];

            [$afterStock, $recordedQuantity] = $this->calculateAfterStok($beforeStock, $type, $data);

            if ($afterStock < 0) {
                throw new DomainException(
                    "Stok barang [{$item->code}] tidak mencukupi. Stok saat ini: {$beforeStock}, perubahan: {$recordedQuantity}."
                );
            }

            $movement = $this->stockMovementRepository->create([
                'item_id' => $item->id,
                'user_id' => $userId,
                'type' => $type,
                'quantity' => $recordedQuantity,
                'before_stock' => $beforeStock,
                'after_stock' => $afterStock,
                'note' => isset($data['note']) ? trim((string) $data['note']) : null,
                'idempotency_key' => $idempotencyKey,
            ]);

            $item->update([
                'current_stock' => $afterStock,
            ]);

            return $movement->fresh(['item', 'user']);


        });
    }

    // check apakah ada idempotency yang sama untuk menghindari dobel aksi
    private function findExistingByIdempotencyKey(mixed $idempotencyKey): ?StockMovement
    {
        if(! is_string($idempotencyKey) || $idempotencyKey == ''){
            return null;
        }

        return $this->stockMovementRepository->findByIdempotencyKey($idempotencyKey);
    }
    
    // get item by id
    private function getItem(int $itemId): Item
    {
        return $this->stockMovementRepository->getItem($itemId);
    }

    // calculate after stock
    private function calculateAfterStok(int $beforeStock, string $type, array $data): array
    {
        return match ($type) {
            'in' => (function () use ($beforeStock, $data): array {
                $qty = (int) ($data['quantity'] ?? 0);

                if ($qty <= 0) {
                    throw new DomainException('Jumlah stok masuk harus lebih dari 0.');
                }

                return [$beforeStock + $qty, $qty];
            })(),

            'out' => (function () use ($beforeStock, $data): array {
                $qty = (int) ($data['quantity'] ?? 0);

                if ($qty <= 0) {
                    throw new DomainException('Jumlah stok keluar harus lebih dari 0.');
                }

                return [$beforeStock - $qty, $qty];
            })(),

            'adjustment' => (function () use ($beforeStock, $data): array {
                if (array_key_exists('target_stock', $data) && $data['target_stock'] !== null && $data['target_stock'] !== '') {
                    $targetStock = (int) $data['target_stock'];

                    if ($targetStock < 0) {
                        throw new DomainException('Stok hasil koreksi tidak boleh kurang dari 0.');
                    }

                    $delta = $targetStock - $beforeStock;

                    return [$targetStock, $delta];
                }

                $delta = (int) ($data['quantity'] ?? 0);

                if ($delta === 0) {
                    throw new DomainException('Selisih koreksi stok tidak boleh 0.');
                }

                return [$beforeStock + $delta, $delta];
            })(),

            default => throw new DomainException("Tipe mutasi stok [{$type}] tidak dikenali."),
        };
        
    }

    #[Override]
    public function getItemRecap(?string $from = null, ?string $to = null): Collection
    {
        return $this->stockMovementRepository->getItemRecap($from, $to);
    }

}
