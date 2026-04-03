<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpsertServiceRequest;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class ServiceController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Admin/Services/Index', [
            'services' => Service::query()->orderBy('sort_order')->get(),
        ]);
    }

    public function store(UpsertServiceRequest $request): RedirectResponse
    {
        Service::query()->create([
            'name' => $request->validated('name'),
            'slug' => Str::slug($request->validated('name')),
            'description' => $request->validated('description'),
            'duration_minutes' => $request->integer('duration_minutes'),
            'buffer_minutes' => $request->integer('buffer_minutes', 0),
            'price' => $request->validated('price'),
            'is_active' => $request->boolean('is_active', true),
            'sort_order' => $request->integer('sort_order', 0),
        ]);

        return back()->with('success', 'Servicio creado.');
    }

    public function update(UpsertServiceRequest $request, Service $service): RedirectResponse
    {
        $service->update([
            'name' => $request->validated('name'),
            'slug' => Str::slug($request->validated('name')),
            'description' => $request->validated('description'),
            'duration_minutes' => $request->integer('duration_minutes'),
            'buffer_minutes' => $request->integer('buffer_minutes', 0),
            'price' => $request->validated('price'),
            'is_active' => $request->boolean('is_active'),
            'sort_order' => $request->integer('sort_order', 0),
        ]);

        return back()->with('success', 'Servicio actualizado.');
    }
}
