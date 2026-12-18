<?php

use App\Models\Item;
use App\Repositories\Impl\ItemRepositoryImpl;
use App\Repositories\ItemRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Pagination\LengthAwarePaginator;



test('test service container not null', function(){
    $repo = app(ItemRepository::class);
    $this->assertNotNull($repo);
});


test('get items returns paginated items ordered by latest', function () {
    $repo = app(ItemRepository::class);

    $olderItem = Item::factory()->create([
        'code' => 'ATK-OLD-001',
        'name' => 'Buku Tulis Lama',
        'created_at' => now()->subDays(2),
    ]);

    $newerItem = Item::factory()->create([
        'code' => 'ATK-NEW-001',
        'name' => 'Pulpen Gel Baru',
        'created_at' => now(),
    ]);

    $result = $repo->getItems(1);

    $this->assertInstanceOf(LengthAwarePaginator::class, $result);
    $this->assertSame(2, $result->total());
    $this->assertSame(1, $result->perPage());
    $this->assertSame($newerItem->id, $result->first()->id);
    $this->assertNotSame($olderItem->id, $result->first()->id);
});

test('create stores new item in database', function () {
    $repo = app(ItemRepository::class);

    $payload = [
        'code' => 'ATK-PUL-001',
        'name' => 'Pulpen Gel Hitam 0.5mm',
        'unit' => 'pcs',
        'min_stock' => 10,
        'current_stock' => 0,
    ];

    $item = $repo->create($payload);

    $this->assertInstanceOf(Item::class, $item);
    $this->assertTrue($item->exists);
    $this->assertSame('ATK-PUL-001', $item->code);
    $this->assertSame('Pulpen Gel Hitam 0.5mm', $item->name);
    $this->assertSame('pcs', $item->unit);
    $this->assertSame(10, $item->min_stock);
    $this->assertSame(0, $item->current_stock);

    $this->assertDatabaseHas('items', [
        'code' => 'ATK-PUL-001',
        'name' => 'Pulpen Gel Hitam 0.5mm',
        'unit' => 'pcs',
        'min_stock' => 10,
        'current_stock' => 0,
    ]);
});

test('get item returns the given item', function () {
    $repo = app(ItemRepository::class);

    $item = Item::factory()->create([
        'code' => 'ATK-KRT-001',
        'name' => 'Kertas HVS A4 70gsm',
    ]);

    $found = $repo->getItem($item);

    $this->assertInstanceOf(Item::class, $found);
    $this->assertTrue($found->is($item));
    $this->assertSame('ATK-KRT-001', $found->code);
});

test('update modifies item and returns fresh model', function () {
    $repo = app(ItemRepository::class);

    $item = Item::factory()->create([
        'code' => 'ATK-PNS-001',
        'name' => 'Pensil 2B',
        'unit' => 'pcs',
        'min_stock' => 5,
        'current_stock' => 20,
    ]);

    $updated = $repo->update($item, [
        'name' => 'Pensil Kayu 2B',
        'unit' => 'pak',
        'min_stock' => 15,
    ]);

    $this->assertInstanceOf(Item::class, $updated);
    $this->assertSame($item->id, $updated->id);
    $this->assertSame('Pensil Kayu 2B', $updated->name);
    $this->assertSame('pak', $updated->unit);
    $this->assertSame(15, $updated->min_stock);
    $this->assertSame(20, $updated->current_stock);

    $this->assertDatabaseHas('items', [
        'id' => $item->id,
        'name' => 'Pensil Kayu 2B',
        'unit' => 'pak',
        'min_stock' => 15,
        'current_stock' => 20,
    ]);
});

test('getItemOrderedByName returns items ordered alphabetically by name', function () {
    $itemC = Item::factory()->create(['name' => 'Sarung Tangan']);
    $itemA = Item::factory()->create(['name' => 'Baut Baja']);
    $itemB = Item::factory()->create(['name' => 'Helm Safety']);

    /** @var ItemRepository $repository */
    $repository = app(ItemRepository::class);
    $items = $repository->getItemOrderedByName();

    $this->assertInstanceOf(Collection::class, $items);
    $this->assertCount(3, $items);
    $this->assertSame(
        [$itemA->id, $itemB->id, $itemC->id],
        $items->pluck('id')->all(),
    );
});

test('getItemOrderedByName returns empty collection when no items exist', function () {
    /** @var ItemRepository $repository */
    $repository = app(ItemRepository::class);
    $items = $repository->getItemOrderedByName();

    $this->assertInstanceOf(Collection::class, $items);
    $this->assertTrue($items->isEmpty());
    $this->assertCount(0, $items);
});