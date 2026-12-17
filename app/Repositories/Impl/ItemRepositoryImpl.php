<?php

namespace App\Repositories\Impl;

use App\Models\Item;
use App\Repositories\ItemRepository;
use Illuminate\Pagination\LengthAwarePaginator;
use Override;

class ItemRepositoryImpl implements ItemRepository
{
    #[Override]
    public function getItems(int $perPage = 9): LengthAwarePaginator
    {
        return Item::query()
            ->latest()
            ->paginate($perPage);
    }

    #[Override]
    public function create(array $data): Item
    {
        return Item::query()->create($data);
    }


    #[Override]
    public function getItem(Item $item): Item
    {
        return $item;
    }

    #[Override]
    public function update(Item $item, array $data): Item
    {
        $item->update($data);
        return $item->fresh();
    }
}
