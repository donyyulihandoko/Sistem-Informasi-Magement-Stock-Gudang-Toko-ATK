<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreItemRequest;
use App\Http\Requests\UpdateItemRequest;
use App\Models\Item;
use App\Services\ItemService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ItemController extends Controller
{
    public function __construct(private ItemService $itemService)
    {
        //
    }

    public function index(): Response
    {
        return response()->view('staff.items.index', [
            'items' => $this->itemService->getAllItems(9)
        ]);
    }

   
    public function create(): Response
    {
        return response()->view('staff.items.create');
    }

   
    public function store(StoreItemRequest $request): RedirectResponse
    {
        $this->itemService->createItem($request->validated());
        return response()->redirectToRoute('items.index')
            ->with('success', 'Items created successfully!');
    }

    
    public function show(Item $item): Response
    {
        return response()->view('staff.items.show', [
            'item' => $item
        ]);
    }

   
    public function edit(Item $item): Response
    {
         return response()->view('staff.items.edit', [
            'item' => $item
        ]);
    }

   
    public function update(Item $item, UpdateItemRequest $request): RedirectResponse
    {
        $this->itemService->updateItem($item, $request->validated());
        return response()->redirectToRoute('items.index')
            ->with('success', 'Items updated successfully!');
    }

    
}
