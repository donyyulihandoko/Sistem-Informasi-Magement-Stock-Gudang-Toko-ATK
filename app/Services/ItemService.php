<?php

namespace App\Services;

use App\Models\Item;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

interface ItemService
{
    public function getAllItems(int $perPage = 9): LengthAwarePaginator;

    public function createItem(array $data): Item;

    public function showItem(Item $item): Item;

    public function updateItem(Item $item, array $data): Item;

    public function getItemOrderedByName(): Collection;
}
