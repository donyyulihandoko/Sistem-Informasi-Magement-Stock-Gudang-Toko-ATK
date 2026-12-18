<?php

namespace App\Services;

use App\Models\Item;
use App\Models\StockMovement;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection as SupportCollection;

interface StockMovementService
{
    public function getAllMovements(int $perPage = 15): LengthAwarePaginator;

    public function getMovementsByItem(Item $item, int $perPage = 15): LengthAwarePaginator;

    public function recordMovement(array $data, int $userId): StockMovement;

    public function getItemRecap(?string $from = null, ?string $to = null): SupportCollection;

}
