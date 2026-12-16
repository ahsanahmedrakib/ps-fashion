<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Support\Media;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(): View
    {
        return view('admin.services.index', [
            'services' => Service::query()->orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function reorder(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'order' => ['required', 'array'],
            'order.*' => ['integer', 'distinct', 'exists:services,id'],
        ]);

        foreach ($validated['order'] as $position => $id) {
            Service::query()->whereKey($id)->update(['sort_order' => $position]);
        }

        return response()->json(['status' => 'ok']);
    }

    public function create(): View
    {
        return view('admin.services.create', ['service' => new Service]);
    }

    public function store(Request $request): RedirectResponse
    {
        $service = Service::create($this->payloadFrom($request));

        $this->storeCover($request, $service);

        return redirect()
            ->route('admin.services.index')
            ->with('success', 'The service has been created.');
    }

    public function edit(Service $service): View
    {
        return view('admin.services.edit', ['service' => $service]);
    }

    public function update(Request $request, Service $service): RedirectResponse
    {
        $service->update($this->payloadFrom($request));

        $this->storeCover($request, $service);

        return redirect()
            ->route('admin.services.index')
            ->with('success', 'The service has been updated.');
    }

    public function destroy(Service $service): RedirectResponse
    {
        $this->authorize('delete-content');

        Media::delete($service->cover_image);
        $service->delete();

        return redirect()
            ->route('admin.services.index')
            ->with('success', 'The service has been deleted.');
    }

    /**
     * @return array<string, mixed>
     */
    private function payloadFrom(Request $request): array
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'description' => ['required', 'string', 'max:1000'],
            'cover' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ]);

        return [
            'title' => $validated['title'],
            'description' => $validated['description'],
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
        ];
    }

    private function storeCover(Request $request, Service $service): void
    {
        if (! $request->hasFile('cover')) {
            return;
        }

        Media::delete($service->cover_image);
        $service->cover_image = Media::store($request->file('cover'), 'services');
        $service->save();
    }
}
