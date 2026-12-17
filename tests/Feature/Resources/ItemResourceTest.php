<?php
use App\Models\Item;
use App\Models\User;

test('authenticated user can view items index page', function () {
    $user = User::factory()->create();

    $item = Item::factory()->create([
        'code' => 'ATK-PUL-001',
        'name' => 'Pulpen Gel Hitam 0.5mm',
    ]);

    $response = $this->actingAs($user)
        ->get(route('items.index'));

    $response->assertStatus(200)
        ->assertViewIs('staff.items.index')
        ->assertViewHas('items');

    $this->assertTrue($response->viewData('items')->contains('id', $item->id));
});

test('authenticated user can view create item page', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)
        ->get(route('items.create'));

    $response->assertStatus(200)
        ->assertViewIs('staff.items.create');
});

test('authenticated user can store a new item', function () {
    $user = User::factory()->create();

    $payload = [
        'code' => 'ATK-KRT-001',
        'name' => 'Kertas HVS A4 70gsm',
        'unit' => 'rim',
        'min_stock' => 5,
        'current_stock' => 0,
    ];

    $response = $this->actingAs($user)
        ->post(route('items.store'), $payload);

    $response->assertRedirect(route('items.index'))
        ->assertSessionHas('success', 'Items created successfully!');

    $this->assertDatabaseHas('items', [
        'code' => 'ATK-KRT-001',
        'name' => 'Kertas HVS A4 70gsm',
        'unit' => 'rim',
        'min_stock' => 5,
        'current_stock' => 0,
    ]);
});

test('authenticated user can view item detail page', function () {
    $user = User::factory()->create();

    $item = Item::factory()->create([
        'code' => 'ATK-PNS-001',
        'name' => 'Pensil 2B',
    ]);

    $response = $this->actingAs($user)
        ->get(route('items.show', $item));

    $response->assertStatus(200)
        ->assertViewIs('staff.items.show')
        ->assertViewHas('item');

    $this->assertTrue($response->viewData('item')->is($item));
});

test('authenticated user can view edit item page', function () {
    $user = User::factory()->create();

    $item = Item::factory()->create([
        'code' => 'ATK-PNS-002',
        'name' => 'Pensil Mekanik 0.5mm',
    ]);

    $response = $this->actingAs($user)
        ->get(route('items.edit', $item));

    $response->assertStatus(200)
        ->assertViewIs('staff.items.edit')
        ->assertViewHas('item');

    $this->assertTrue($response->viewData('item')->is($item));
});

test('authenticated user can update an existing item', function () {
    $user = User::factory()->create();

    $item = Item::factory()->create([
        'code' => 'ATK-PNS-001',
        'name' => 'Pensil 2B',
        'unit' => 'pcs',
        'min_stock' => 5,
        'current_stock' => 15,
    ]);

    $payload = [
        'code' => 'ATK-PNS-001',
        'name' => 'Pensil Kayu 2B',
        'unit' => 'pak',
        'min_stock' => 10,
    ];

    $response = $this->actingAs($user)
        ->put(route('items.update', $item), $payload);

    $response->assertRedirect(route('items.index'))
        ->assertSessionHas('success', 'Items updated successfully!');

    $this->assertDatabaseHas('items', [
        'id' => $item->id,
        'code' => 'ATK-PNS-001',
        'name' => 'Pensil Kayu 2B',
        'unit' => 'pak',
        'min_stock' => 10,
        'current_stock' => 15,
    ]);
});