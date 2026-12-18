<?php

use App\Models\Item;
use App\Models\StockMovement;
use App\Models\User;
use App\Services\StockMovementService;
use Illuminate\Pagination\LengthAwarePaginator;

test('test service container not null', function(){
    $service = app(StockMovementService::class);
    $this->assertNotNull($service);
});

test('getAllMovements returns paginated movements', function () {
    $user = User::factory()->create();
    $item = Item::factory()->create(['current_stock' => 20]);

    StockMovement::factory()->count(2)->create([
        'item_id' => $item->id,
        'user_id' => $user->id,
    ]);

    /** @var StockMovementService $service */
    $service = app(StockMovementService::class);
    $paginator = $service->getAllMovements(15);

    $this->assertInstanceOf(LengthAwarePaginator::class, $paginator);
    $this->assertSame(2, $paginator->total());
});

test('getMovementsByItem returns movements scoped to item', function () {
    $user = User::factory()->create();
    $itemA = Item::factory()->create();
    $itemB = Item::factory()->create();

    $movementA = StockMovement::factory()->create([
        'item_id' => $itemA->id,
        'user_id' => $user->id,
    ]);

    StockMovement::factory()->create([
        'item_id' => $itemB->id,
        'user_id' => $user->id,
    ]);

    /** @var StockMovementService $service */
    $service = app(StockMovementService::class);
    $paginator = $service->getMovementsByItem($itemA, 15);

    $this->assertSame(1, $paginator->total());
    $this->assertSame($movementA->id, $paginator->items()[0]->id);
});

test('recordMovement handles stock in and updates item current_stock', function () {
    $user = User::factory()->create();
    $item = Item::factory()->create(['current_stock' => 10]);

    /** @var StockMovementService $service */
    $service = app(StockMovementService::class);

    $movement = $service->recordMovement([
        'item_id' => $item->id,
        'type' => 'in',
        'quantity' => 15,
        'note' => '  Restock supplier  ',
        'idempotency_key' => 'idem-in-001',
    ], $user->id);

    $this->assertInstanceOf(StockMovement::class, $movement);
    $this->assertSame('in', $movement->type);
    $this->assertSame(15, (int) $movement->quantity);
    $this->assertSame(10, (int) $movement->before_stock);
    $this->assertSame(25, (int) $movement->after_stock);
    $this->assertSame('Restock supplier', $movement->note);
    $this->assertTrue($movement->relationLoaded('item'));
    $this->assertTrue($movement->relationLoaded('user'));

    $item->refresh();
    $this->assertSame(25, (int) $item->current_stock);
});

test('recordMovement handles stock out and updates item current_stock', function () {
    $user = User::factory()->create();
    $item = Item::factory()->create(['current_stock' => 30]);

    /** @var StockMovementService $service */
    $service = app(StockMovementService::class);

    $movement = $service->recordMovement([
        'item_id' => $item->id,
        'type' => 'out',
        'quantity' => 12,
        'idempotency_key' => 'idem-out-001',
    ], $user->id);

    $this->assertSame(12, (int) $movement->quantity);
    $this->assertSame(30, (int) $movement->before_stock);
    $this->assertSame(18, (int) $movement->after_stock);

    $this->assertDatabaseHas('items', [
        'id' => $item->id,
        'current_stock' => 18,
    ]);
});

test('recordMovement handles adjustment using target_stock', function () {
    $user = User::factory()->create();
    $item = Item::factory()->create(['current_stock' => 20]);

    /** @var StockMovementService $service */
    $service = app(StockMovementService::class);

    $movement = $service->recordMovement([
        'item_id' => $item->id,
        'type' => 'adjustment',
        'target_stock' => 14,
        'note' => 'Stock opname',
        'idempotency_key' => 'idem-adj-target-001',
    ], $user->id);

    $this->assertSame('adjustment', $movement->type);
    $this->assertSame(-6, (int) $movement->quantity);
    $this->assertSame(20, (int) $movement->before_stock);
    $this->assertSame(14, (int) $movement->after_stock);
    $this->assertSame(14, (int) $item->fresh()->current_stock);
});

test('recordMovement handles adjustment using signed quantity delta', function () {
    $user = User::factory()->create();
    $item = Item::factory()->create(['current_stock' => 20]);

    /** @var StockMovementService $service */
    $service = app(StockMovementService::class);

    $movement = $service->recordMovement([
        'item_id' => $item->id,
        'type' => 'adjustment',
        'quantity' => 5,
        'idempotency_key' => 'idem-adj-delta-001',
    ], $user->id);

    $this->assertSame(5, (int) $movement->quantity);
    $this->assertSame(20, (int) $movement->before_stock);
    $this->assertSame(25, (int) $movement->after_stock);
    $this->assertSame(25, (int) $item->fresh()->current_stock);
});

test('recordMovement throws DomainException when stock would become negative', function () {
    $user = User::factory()->create();
    $item = Item::factory()->create(['current_stock' => 4]);

    /** @var StockMovementService $service */
    $service = app(StockMovementService::class);

    $this->expectException(DomainException::class);

    try {
        $service->recordMovement([
            'item_id' => $item->id,
            'type' => 'out',
            'quantity' => 5,
            'idempotency_key' => 'idem-neg-001',
        ], $user->id);
    } finally {
        $this->assertSame(4, (int) $item->fresh()->current_stock);
        $this->assertDatabaseCount('stock_movements', 0);
    }
});

test('recordMovement returns existing movement on duplicate idempotency_key', function () {
    $user = User::factory()->create();
    $item = Item::factory()->create(['current_stock' => 10]);

    /** @var StockMovementService $service */
    $service = app(StockMovementService::class);

    $payload = [
        'item_id' => $item->id,
        'type' => 'in',
        'quantity' => 7,
        'idempotency_key' => 'idem-dup-001',
    ];

    $first = $service->recordMovement($payload, $user->id);
    $second = $service->recordMovement($payload, $user->id);

    $this->assertSame($first->id, $second->id);
    $this->assertDatabaseCount('stock_movements', 1);
    $this->assertSame(17, (int) $item->fresh()->current_stock);
});

test('recordMovement throws DomainException for invalid quantity or unknown type', function () {
    $user = User::factory()->create();
    $item = Item::factory()->create(['current_stock' => 10]);

    /** @var StockMovementService $service */
    $service = app(StockMovementService::class);

    $this->expectException(DomainException::class);

    $service->recordMovement([
        'item_id' => $item->id,
        'type' => 'in',
        'quantity' => 0,
    ], $user->id);
});
