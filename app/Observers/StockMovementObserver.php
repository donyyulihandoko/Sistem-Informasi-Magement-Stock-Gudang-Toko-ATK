<?php

namespace App\Observers;

use DomainException;
use Illuminate\Support\Facades\Log;
use App\Models\StockMovement;

class StockMovementObserver
{
    public function created(StockMovement $stockMovement): void
    {
        Log::info('Stock movement recorded.', [
            'movement_id' => $stockMovement->id,
            'item_id' => $stockMovement->item_id,
            'user_id' => $stockMovement->user_id,
            'type' => $stockMovement->type,
            'quantity' => $stockMovement->quantity,
            'before_stock' => $stockMovement->before_stock,
            'after_stock' => $stockMovement->after_stock,
            'idempotency_key' => $stockMovement->idempotency_key,
        ]);
    }

    public function updating(StockMovement $stockMovement): void
    {
        throw new DomainException('Stock movements are immutable and cannot be updated.');
    }

    public function deleting(StockMovement $stockMovement): void
    {
        throw new DomainException('Stock movements are immutable and cannot be deleted.');
    }
}
