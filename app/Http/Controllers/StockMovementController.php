<?php

namespace App\Http\Controllers;

use App\Http\Requests\StockMovementRecapRequest;
use App\Http\Requests\StoreStockMovementRequest;
use App\Services\ItemService;
use App\Services\StockMovementService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Str;

class StockMovementController extends Controller
{
    public function __construct(private StockMovementService $stockMovementService,
                                private ItemService $itemService)
    {
        // 
    }

    public function index(): Response
    {
        return response()->view('staff.stock-movements.index', [
            'movements' => $this->stockMovementService->getAllMovements(9)
        ]);
    }

    public function create(): Response
    {

        return response()->view('staff.stock-movements.create', [
            'items' => $this->itemService->getItemOrderedByName(),
            'idempotencyKey' => Str::uuid()
        ] );
    }

    public function store(StoreStockMovementRequest $request): RedirectResponse
    {
        $this->stockMovementService->recordMovement($request->validated(), $request->user()->id);

        return response()
            ->redirectToRoute('stock-movements.index')
            ->with('success', 'Stock movement recorded successfully!');
    }

    public function recap(StockMovementRecapRequest $request): Response
    {
        $validated = $request->validated();

        $from = $validated['from'] ?? null;
        $to = $validated['to'] ?? null;

        $recaps = $this->stockMovementService->getItemRecap($from, $to);

        return response()->view('staff.stock-movements.recap', [
            'recaps' => $recaps,
            'filters' => [
                'from' => $from,
                'to' => $to,
            ],
        ]);
    }
}
