<?php

namespace App\Http\Controllers;

use App\Models\Equipment;

/** /equipment/{category} and /equipment/{category}/{product}. */
class EquipmentController extends Controller
{
    /** Pages under /equipment that are not product categories (each has its own view, like the categories). */
    private const OTHER_PAGES = ['remanufactured-laundry-equipment', 'one-connected'];

    public function category(string $category)
    {
        // Old slug: the washers category now lives at /equipment/commercial-washers
        if ($category === 'washers') {
            return redirect()->route('equipment.category', 'commercial-washers', 301);
        }

        abort_unless(isset(Equipment::CATEGORIES[$category]) || in_array($category, self::OTHER_PAGES, true), 404);

        return view("pages.$category");
    }

    public function product(string $category, string $product)
    {
        if ($category === 'washers') {
            return redirect()->route('equipment.product', ['category' => 'commercial-washers', 'product' => $product], 301);
        }

        $item = Equipment::where('category', $category)->where('slug', $product)->where('is_active', true)->first();

        if (! $item) {
            // A range or family card with no product of its own: show the category instead of a dead end.
            abort_unless(isset(Equipment::CATEGORIES[$category]), 404);

            return redirect()->route('equipment.category', $category, 301);
        }

        // "compact-washers-dryers" needs its ampersand; the other categories are named from the URL.
        $categoryName = $category === 'compact-washers-dryers'
            ? Equipment::CATEGORIES[$category]
            : ucwords(str_replace('-', ' ', $category));

        return view('pages.equipment-product', [
            'seoTitle' => "{$item->name} | {$categoryName} | ILS",
            'seoDescription' => "{$item->name} — commercial laundry equipment supplied, installed and supported by Irish Laundry Systems.",
            'category' => $categoryName,
            'categorySlug' => $category,
            'product' => $item->name,
            'productSlug' => $product,
            'item' => $item,
            'specs' => $item->specs ?? [],
            'summary' => $item->summary,
            'imagePath' => $item->image_url,
            'documents' => array_merge(
                config("equipment_documents.categories.{$category}", []),
                config("equipment_documents.products.{$product}", [])
            ),
        ]);
    }
}
