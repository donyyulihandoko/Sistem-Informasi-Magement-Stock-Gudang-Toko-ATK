<?php

namespace App\Repositories;

use App\Models\Item;
use App\Models\StockMovement;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection as SupportCollection;

interface StockMovementRepository
{
    public function getMovements(int $perPage = 15): LengthAwarePaginator;

    public function getMovementsByItem(Item $item, int $perPage = 15): LengthAwarePaginator;

    public function findByIdempotencyKey(string $idempotencyKey): ?StockMovement;

    public function create(array $data): StockMovement;

    public function getItem(int $itemId): Item;

    public function getItemRecap(?string $from = null, ?string $to = null): SupportCollection;
}
