<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpsertPromotionRequest;
use App\Models\Promotion;
use App\Notifications\PromotionPublishedNotification;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class PromotionController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Admin/Promotions/Index', [
            'promotions' => Promotion::query()->orderBy('sort_order')->get(),
        ]);
    }

    public function store(UpsertPromotionRequest $request): RedirectResponse
    {
        $promotion = Promotion::query()->create([
            ...$request->validated(),
            'is_active' => $request->boolean('is_active', true),
            'sort_order' => $request->integer('sort_order', 0),
        ]);

        if ($promotion->is_active) {
            User::query()
                ->where('is_active', true)
                ->get()
                ->each(fn (User $user) => $user->notify(new PromotionPublishedNotification($promotion)));
        }

        return back()->with('success', 'Promocion creada.');
    }

    public function update(UpsertPromotionRequest $request, Promotion $promotion): RedirectResponse
    {
        $promotion->update([
            ...$request->validated(),
            'is_active' => $request->boolean('is_active'),
            'sort_order' => $request->integer('sort_order', 0),
        ]);

        return back()->with('success', 'Promocion actualizada.');
    }
}
