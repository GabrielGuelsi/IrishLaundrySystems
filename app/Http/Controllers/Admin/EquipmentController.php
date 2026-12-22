<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Equipment;
use App\Support\EquipmentCards;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class EquipmentController extends Controller
{
    public function index()
    {
        $equipment = Equipment::orderBy('sort_order')->orderBy('name')->get();

        // Identical to the public category pages: one group per category, every card of the
        // page's product list in page order, the sizes listed inside a card nested under it,
        // then the products that have no card.
        $groups = [];
        $categories = Equipment::CATEGORIES + $equipment->pluck('category', 'category')->all();

        foreach ($categories as $category => $label) {
            $own = [];
            $sizes = [];
            $noCard = [];

            foreach ($equipment->where('category', $category) as $item) {
                $card = $item->site_card;
                if (! $card) {
                    $noCard[] = $item;
                } elseif ($card['own'] && ! isset($own[$card['slug']])) {
                    $own[$card['slug']] = $item;
                } else {
                    $sizes[$card['slug']][] = $item;
                }
            }

            $cards = [];
            $firstCardFor = [];
            foreach (EquipmentCards::cardsFor($category) as $card) {
                $first = ! isset($firstCardFor[$card['slug']]);
                $firstCardFor[$card['slug']] ??= $card['card'];
                $nested = $first ? ($sizes[$card['slug']] ?? []) : [];
                usort($nested, fn ($a, $b) => strnatcmp($a->slug, $b->slug));

                $cards[] = [
                    'card'   => $card,
                    'item'   => $first ? ($own[$card['slug']] ?? null) : null,
                    'sameAs' => $first ? null : $firstCardFor[$card['slug']],
                    'sizes'  => $nested,
                ];
            }

            if (! $cards && ! $noCard) {
                continue;
            }
            usort($noCard, fn ($a, $b) => strnatcmp($a->slug, $b->slug));

            $groups[] = ['label' => $label, 'cards' => $cards, 'noCard' => $noCard];
        }

        return view('admin.equipment.index', compact('equipment', 'groups'));
    }

    public function create()
    {
        return view('admin.equipment.create', ['equipment' => new Equipment(['is_active' => true, 'sort_order' => 0])]);
    }

    public function store(Request $request)
    {
        $this->save($request, new Equipment());

        return redirect()->route('admin.equipment.index')
            ->with('success', 'Equipment item created successfully.');
    }

    public function show(Equipment $equipment)
    {
        return redirect()->route('admin.equipment.edit', $equipment);
    }

    public function edit(Equipment $equipment)
    {
        return view('admin.equipment.edit', compact('equipment'));
    }

    public function update(Request $request, Equipment $equipment)
    {
        $this->save($request, $equipment);

        return redirect()->route('admin.equipment.index')
            ->with('success', 'Equipment item updated successfully.');
    }

    private function save(Request $request, Equipment $equipment): void
    {
        $validated = $request->validate([
            'name'       => ['required', 'string', 'max:255', function (string $attribute, string $value, \Closure $fail) use ($equipment) {
                // The page address comes from the name when the product is created, and stays.
                if (! $equipment->exists && (Str::slug($value) === '' || Equipment::where('slug', Str::slug($value))->exists())) {
                    $fail('Another product already uses the page URL made from this name. Please choose a different name.');
                }
            }],
            'category'   => ['required', Rule::in(array_keys(Equipment::CATEGORIES))],
            'capacity'   => 'nullable|string|max:100',
            'summary'    => 'nullable|string|max:5000',
            'sectors'    => 'nullable|array',
            'sectors.*'  => 'string',
            'specs'      => 'nullable|json',
            'image'      => 'nullable|image|max:2048|mimes:jpg,jpeg,png,webp',
            'is_active'  => 'nullable|boolean',
            'sort_order' => 'nullable|integer|min:0|max:9999',
        ]);

        $equipment->fill([
            'name'       => $validated['name'],
            'category'   => $validated['category'],
            'capacity'   => $validated['capacity'] ?? null,
            'summary'    => $validated['summary'] ?? null,
            'sectors'    => $validated['sectors'] ?? [],
            'specs'      => $this->specs($validated['specs'] ?? null),
            'is_active'  => $request->boolean('is_active'),
            'sort_order' => $validated['sort_order'] ?? 0,
        ]);

        if ($request->hasFile('image')) {
            $this->deleteUpload($equipment->image_path);
            $equipment->image_path = $request->file('image')->store('equipment', 'public');
        }

        $equipment->save();
    }

    /**
     * What the product page needs: [section => [label => value]]. The form sends [[section, [[label, value], …]], …].
     * Empty rows and sections are left out; anything that is not text stops the save instead of damaging the page.
     */
    private function specs(?string $json): array
    {
        $specs = [];
        foreach ((array) json_decode((string) $json, true) as $key => $entry) {
            [$title, $rows] = is_int($key) ? (array) $entry + ['', []] : [$key, $entry];
            if (! is_array($rows)) { // a plain "label: value" list, without sections
                [$title, $rows] = ['', [$title => $rows]];
            }
            foreach ($rows as $label => $value) {
                [$label, $value] = is_int($label) && is_array($value) ? $value + ['', ''] : [$label, $value];
                throw_unless(is_scalar($title) && is_scalar($label ?? '') && is_scalar($value ?? ''), ValidationException::withMessages(['specs' => 'The specifications could not be read. Nothing was changed.']));
                if (trim((string) $label) !== '' && trim((string) $value) !== '') {
                    $specs[trim((string) $title) ?: 'Main specification'][trim((string) $label)] = trim((string) $value);
                }
            }
        }

        return $specs;
    }

    public function destroy(Equipment $equipment)
    {
        $this->deleteUpload($equipment->image_path);
        $equipment->delete();

        return redirect()->route('admin.equipment.index')
            ->with('success', 'Equipment item deleted.');
    }

    public function toggleActive(Equipment $equipment)
    {
        $equipment->update(['is_active' => ! $equipment->is_active]);

        return redirect()->route('admin.equipment.index')
            ->with('success', '"'.$equipment->name.'" is now '.($equipment->is_active ? 'active.' : 'inactive (hidden from the site).'));
    }

    /** Only uploads are deleted; photos shipped with the site (images/…) are left alone. */
    private function deleteUpload(?string $path): void
    {
        if ($path && str_starts_with($path, 'equipment/')) {
            Storage::disk('public')->delete($path);
        }
    }
}
