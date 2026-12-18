<?php

use App\Models\Item;
use App\Models\StockMovement;
use App\Models\User;
use App\Repositories\StockMovementRepository;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

test('test service container not null', function(){
    $repo = app(StockMovementRepository::class);
    $this->assertNotNull($repo);
});


test('getMovements returns paginated stock movements ordered by latest id with relations', function () {
    $user = User::factory()->create();
    $item = Item::factory()->create();

    $first = StockMovement::factory()->create([
        'item_id' => $item->id,
        'user_id' => $user->id,
        'type' => 'in',
        'quantity' => 10,
        'before_stock' => 0,
        'after_stock' => 10,
    ]);

    $second = StockMovement::factory()->create([
        'item_id' => $item->id,
        'user_id' => $user->id,
        'type' => 'out',
        'quantity' => 3,
        'before_stock' => 10,
        'after_stock' => 7,
    ]);

    /** @var StockMovementRepository $repository */
    $repository = app(StockMovementRepository::class);
    $result = $repository->getMovements(1);

    $this->assertInstanceOf(LengthAwarePaginator::class, $result);
    $this->assertSame(2, $result->total());
    $this->assertCount(1, $result->items());
    $this->assertSame($second->id, $result->items()[0]->id);
    $this->assertTrue($result->items()[0]->relationLoaded('item'));
    $this->assertTrue($result->items()[0]->relationLoaded('user'));
    $this->assertNotSame($first->id, $result->items()[0]->id);
});

test('getMovementsByItem returns only movements for the given item', function () {
    $user = User::factory()->create();
    $targetItem = Item::factory()->create();
    $otherItem = Item::factory()->create();

    $targetMovement = StockMovement::factory()->create([
        'item_id' => $targetItem->id,
        'user_id' => $user->id,
    ]);

    StockMovement::factory()->create([
        'item_id' => $otherItem->id,
        'user_id' => $user->id,
    ]);

    /** @var StockMovementRepository $repository */
    $repository = app(StockMovementRepository::class);
    $result = $repository->getMovementsByItem($targetItem, 15);

    $this->assertSame(1, $result->total());
    $this->assertSame($targetMovement->id, $result->items()[0]->id);
    $this->assertTrue($result->items()[0]->relationLoaded('user'));
});

test('findByIdempotencyKey returns matching movement or null when not found', function () {
    $user = User::factory()->create();
    $item = Item::factory()->create();

    $movement = StockMovement::factory()->create([
        'item_id' => $item->id,
        'user_id' => $user->id,
        'idempotency_key' => 'idem-key-123',
    ]);

    /** @var StockMovementRepository $repository */
    $repository = app(StockMovementRepository::class);

    $found = $repository->findByIdempotencyKey('idem-key-123');
    $missing = $repository->findByIdempotencyKey('non-existent-key');

    $this->assertNotNull($found);
    $this->assertSame($movement->id, $found->id);
    $this->assertNull($missing);
});

test('create persists a new stock movement record', function () {
    $user = User::factory()->create();
    $item = Item::factory()->create(['current_stock' => 20]);

    /** @var StockMovementRepository $repository */
    $repository = app(StockMovementRepository::class);

    $movement = $repository->create([
        'item_id' => $item->id,
        'user_id' => $user->id,
        'type' => 'in',
        'quantity' => 5,
        'before_stock' => 20,
        'after_stock' => 25,
        'note' => 'Restock test',
        'idempotency_key' => 'idem-create-001',
    ]);

    $this->assertInstanceOf(StockMovement::class, $movement);
    $this->assertDatabaseHas('stock_movements', [
        'id' => $movement->id,
        'item_id' => $item->id,
        'user_id' => $user->id,
        'type' => 'in',
        'quantity' => 5,
        'before_stock' => 20,
        'after_stock' => 25,
        'idempotency_key' => 'idem-create-001',
    ]);
});

test('getItem returns locked item inside transaction', function () {
    $item = Item::factory()->create(['current_stock' => 50]);

    /** @var StockMovementRepository $repository */
    $repository = app(StockMovementRepository::class);

    $lockedItem = DB::transaction(function () use ($repository, $item): Item {
        return $repository->getItem($item->id);
    });

    $this->assertInstanceOf(Item::class, $lockedItem);
    $this->assertSame($item->id, $lockedItem->id);
    $this->assertSame(50, (int) $lockedItem->current_stock);
});

test('getItem throws ModelNotFoundException when item does not exist', function () {
    /** @var StockMovementRepository $repository */
    $repository = app(StockMovementRepository::class);

    $this->expectException(ModelNotFoundException::class);

    DB::transaction(function () use ($repository): void {
        $repository->getItem(999999);
    });
});
