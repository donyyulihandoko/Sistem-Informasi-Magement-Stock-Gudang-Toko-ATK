<?php

namespace App\Repositories\Impl;

use App\Models\Item;
use App\Models\StockMovement;
use App\Repositories\StockMovementRepository;
use Illuminate\Pagination\LengthAwarePaginator;
use Override;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Collection as SupportCollection;

class StockMovementRepositoryImpl implements StockMovementRepository
{
   #[Override]
   public function getMovements(int $perPage = 15): LengthAwarePaginator
   {
        return StockMovement::query()
            ->with(['item', 'user'])
            ->latest('id')
            ->paginate($perPage);
   }

   #[Override]
   public function getMovementsByItem(Item $item, int $perPage = 15): LengthAwarePaginator
   {
        return StockMovement::query()
            ->where('item_id', $item->id)
            ->with(['user'])
            ->latest('id')
            ->paginate($perPage);
   }

   #[Override]
   public function findByIdempotencyKey(string $idempotencyKey): ?StockMovement
   {
        return StockMovement::query()
            ->where('idempotency_key', $idempotencyKey)
            ->first();
   }

   #[Override]
   public function create(array $data): StockMovement
   {
        return StockMovement::query()->create($data);
   }

   #[Override]
   public function getItem(int $itemId): Item
   {
      return Item::query()
          ->whereKey($itemId)
          ->lockForUpdate()
          ->firstOrFail();
   }

    public function getItemRecap(?string $from = null, ?string $to = null): SupportCollection
    {
        $aggregates = DB::table('stock_movements')
            ->select([
                'item_id',
                DB::raw("COALESCE(SUM(CASE WHEN type = 'in' THEN quantity ELSE 0 END), 0) AS total_in"),
                DB::raw("COALESCE(SUM(CASE WHEN type = 'out' THEN quantity ELSE 0 END), 0) AS total_out"),
                DB::raw("COALESCE(SUM(CASE WHEN type = 'adjustment' THEN quantity ELSE 0 END), 0) AS total_adjustment"),
                DB::raw('COUNT(*) AS movement_count'),
            ])
            ->when($from, fn ($q) => $q->whereDate('created_at', '>=', $from))
            ->when($to, fn ($q) => $q->whereDate('created_at', '<=', $to))
            ->groupBy('item_id');

        return DB::table('items as i')
            ->leftJoinSub($aggregates, 'm', fn ($join) => $join->on('i.id', '=', 'm.item_id'))
            ->select([
                'i.id',
                'i.code',
                'i.name',
                'i.current_stock',
                DB::raw('COALESCE(m.total_in, 0) AS total_in'),
                DB::raw('COALESCE(m.total_out, 0) AS total_out'),
                DB::raw('COALESCE(m.total_adjustment, 0) AS total_adjustment'),
                DB::raw('COALESCE(m.movement_count, 0) AS movement_count'),
            ])
            ->orderBy('i.name')
            ->get();
    }
}
