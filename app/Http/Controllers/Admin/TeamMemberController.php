<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TeamMember;
use App\Support\Media;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TeamMemberController extends Controller
{
    public function index(): View
    {
        return view('admin.team.index', [
            'members' => TeamMember::query()->orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function reorder(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'order' => ['required', 'array'],
            'order.*' => ['integer', 'distinct', 'exists:team_members,id'],
        ]);

        foreach ($validated['order'] as $position => $id) {
            TeamMember::query()->whereKey($id)->update(['sort_order' => $position]);
        }

        return response()->json(['status' => 'ok']);
    }

    public function create(): View
    {
        return view('admin.team.create', ['member' => new TeamMember]);
    }

    public function store(Request $request): RedirectResponse
    {
        $member = TeamMember::create($this->payloadFrom($request));

        $this->storeImage($request, $member);

        return redirect()
            ->route('admin.team.index')
            ->with('success', 'The team member has been created.');
    }

    public function edit(TeamMember $teamMember): View
    {
        return view('admin.team.edit', ['member' => $teamMember]);
    }

    public function update(Request $request, TeamMember $teamMember): RedirectResponse
    {
        $teamMember->update($this->payloadFrom($request));

        $this->storeImage($request, $teamMember);

        return redirect()
            ->route('admin.team.index')
            ->with('success', 'The team member has been updated.');
    }

    public function destroy(TeamMember $teamMember): RedirectResponse
    {
        $this->authorize('delete-content');

        Media::delete($teamMember->image);
        $teamMember->delete();

        return redirect()
            ->route('admin.team.index')
            ->with('success', 'The team member has been deleted.');
    }

    /**
     * @return array<string, mixed>
     */
    private function payloadFrom(Request $request): array
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'designation' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:2000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ]);

        return [
            'name' => $validated['name'],
            'designation' => $validated['designation'],
            'description' => $validated['description'] ?? null,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
        ];
    }

    private function storeImage(Request $request, TeamMember $member): void
    {
        if (! $request->hasFile('image')) {
            return;
        }

        Media::delete($member->image);
        $member->image = Media::store($request->file('image'), 'team');
        $member->save();
    }
}
