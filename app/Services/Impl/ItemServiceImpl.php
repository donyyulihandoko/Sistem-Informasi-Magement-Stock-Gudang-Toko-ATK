<?php

namespace App\Services\Impl;

use App\Models\Item;
use App\Repositories\ItemRepository;
use App\Services\ItemService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Override;

class ItemServiceImpl implements ItemService
{
    public function __construct(private ItemRepository $itemRepository)
    {
        //
    }

    #[Override]
    public function getAllItems(int $perPage = 9): LengthAwarePaginator
    {
        return $this->itemRepository->getItems($perPage);
    }

    #[Override]
    public function createItem(array $data): Item
    {
        return $this->itemRepository->create($data);
    }

    #[Override]
    public function showItem(Item $item): Item
    {
        return $this->itemRepository->getItem($item);
    }

    #[Override]
    public function updateItem(Item $item, array $data): Item
    {
        return $this->itemRepository->update($item, $data);
    }

    #[Override]
    public function getItemOrderedByName(): Collection
    {
        return $this->itemRepository->getItemOrderedByName();
    }
}
