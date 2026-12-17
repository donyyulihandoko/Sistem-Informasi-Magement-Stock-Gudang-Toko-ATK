<?php

namespace App\Observers;

use App\Models\Item;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class ItemObserver
{
    public function creating(Item $item): void
    {
        $item->code = strtoupper(trim((string) $item->code));
        $item->name = trim((string) $item->name);
        $item->unit = trim((string) $item->unit);
    }

    public function created(Item $item): void
    {
        Log::info('Item created successfully', [
            'actor_id' => Auth::id(),
            'item' => [
                'id' => $item->id,
                'code' => $item->code,
                'name' => $item->name,
                'unit' => $item->unit,
                'min_stock' => (int) $item->min_stock,
                'current_stock' => (int) $item->current_stock,
            ],
        ]);
    }

    public function updating(Item $item): void
    {
        if ($item->isDirty('code')) {
            $item->code = strtoupper(trim((string) $item->code));
        }

        if ($item->isDirty('name')) {
            $item->name = trim((string) $item->name);
        }

        if ($item->isDirty('unit')) {
            $item->unit = trim((string) $item->unit);
        }
    }

    public function updated(Item $item): void
    {
        $changes = [];

        foreach ($item->getChanges() as $field => $newValue) {
            if ($field === 'updated_at') {
                continue;
            }

            $changes[$field] = [
                'before' => $item->getOriginal($field),
                'after' => $newValue,
            ];
        }

        Log::info('Item updated successfully', [
            'actor_id' => Auth::id(),
            'item' => [
                'id' => $item->id,
                'code' => $item->code,
                'name' => $item->name,
            ],
            'changes' => $changes,
        ]);
    }

    
}
