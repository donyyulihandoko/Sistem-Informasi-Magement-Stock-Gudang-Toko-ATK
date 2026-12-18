<?php

namespace App\Repositories;

use App\Models\Item;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

interface ItemRepository
{
    public function getItems(int $perPage = 9): LengthAwarePaginator;

    public function create(array $data): Item;

    public function getItem(Item $item): Item;

    public function update(Item $item, array $data): Item;

    public function getItemOrderedByName(): Collection;

   

}
