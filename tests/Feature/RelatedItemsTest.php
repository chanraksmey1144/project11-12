<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\MenuItem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RelatedItemsTest extends TestCase
{
    use RefreshDatabase;

    public function test_menu_show_returns_related_items_with_fallback_and_only_available_items(): void
    {
        $mainCategory = Category::create([
            'name' => 'Main',
            'slug' => 'main',
            'is_active' => true,
        ]);

        $otherCategory = Category::create([
            'name' => 'Other',
            'slug' => 'other',
            'is_active' => true,
        ]);

        $current = MenuItem::create([
            'category_id' => $mainCategory->id,
            'name' => 'Current Dish',
            'slug' => 'current-dish',
            'price' => 9.50,
            'is_available' => true,
            'preparation_time' => 10,
        ]);

        $sameCategoryAvailable = MenuItem::create([
            'category_id' => $mainCategory->id,
            'name' => 'Same Category',
            'slug' => 'same-category',
            'price' => 10.00,
            'is_available' => true,
            'preparation_time' => 12,
        ]);

        MenuItem::create([
            'category_id' => $mainCategory->id,
            'name' => 'Unavailable Same',
            'slug' => 'unavailable-same',
            'price' => 11.00,
            'is_available' => false,
            'preparation_time' => 12,
        ]);

        $fallbackA = MenuItem::create([
            'category_id' => $otherCategory->id,
            'name' => 'Fallback A',
            'slug' => 'fallback-a',
            'price' => 12.00,
            'is_available' => true,
            'is_featured' => true,
            'preparation_time' => 8,
        ]);

        $fallbackB = MenuItem::create([
            'category_id' => $otherCategory->id,
            'name' => 'Fallback B',
            'slug' => 'fallback-b',
            'price' => 13.00,
            'is_available' => true,
            'preparation_time' => 9,
        ]);

        $fallbackC = MenuItem::create([
            'category_id' => $otherCategory->id,
            'name' => 'Fallback C',
            'slug' => 'fallback-c',
            'price' => 14.00,
            'is_available' => true,
            'preparation_time' => 11,
        ]);

        $this->get(route('menu.show', $current))
            ->assertOk()
            ->assertViewHas('relatedItems', function ($relatedItems) use ($current, $sameCategoryAvailable, $fallbackA, $fallbackB, $fallbackC) {
                if ($relatedItems->count() !== 4) {
                    return false;
                }

                $ids = $relatedItems->pluck('id');

                return $ids->contains($sameCategoryAvailable->id)
                    && $ids->contains($fallbackA->id)
                    && $ids->contains($fallbackB->id)
                    && $ids->contains($fallbackC->id)
                    && ! $ids->contains($current->id)
                    && $ids->unique()->count() === 4
                    && $relatedItems->every(fn ($item) => (bool) $item->is_available);
            });
    }

    public function test_catalog_show_menu_item_endpoint_returns_related_items_using_same_logic(): void
    {
        $category = Category::create([
            'name' => 'Seafood',
            'slug' => 'seafood',
            'is_active' => true,
        ]);

        $otherCategory = Category::create([
            'name' => 'Dessert',
            'slug' => 'dessert',
            'is_active' => true,
        ]);

        $current = MenuItem::create([
            'category_id' => $category->id,
            'name' => 'Grilled Fish',
            'slug' => 'grilled-fish',
            'price' => 18.00,
            'is_available' => true,
            'preparation_time' => 15,
        ]);

        MenuItem::create([
            'category_id' => $category->id,
            'name' => 'Seafood Soup',
            'slug' => 'seafood-soup',
            'price' => 9.00,
            'is_available' => true,
            'preparation_time' => 7,
        ]);

        MenuItem::create([
            'category_id' => $otherCategory->id,
            'name' => 'Fallback 1',
            'slug' => 'fallback-1',
            'price' => 4.00,
            'is_available' => true,
            'preparation_time' => 5,
        ]);
        MenuItem::create([
            'category_id' => $otherCategory->id,
            'name' => 'Fallback 2',
            'slug' => 'fallback-2',
            'price' => 5.00,
            'is_available' => true,
            'preparation_time' => 5,
        ]);
        MenuItem::create([
            'category_id' => $otherCategory->id,
            'name' => 'Fallback 3',
            'slug' => 'fallback-3',
            'price' => 6.00,
            'is_available' => true,
            'preparation_time' => 5,
        ]);

        $response = $this->getJson('/api/v1/menu-items/'.$current->slug)
            ->assertOk();

        $relatedItems = $response->json('related_items');

        $this->assertIsArray($relatedItems);
        $this->assertCount(4, $relatedItems);

        $relatedSlugs = collect($relatedItems)
            ->pluck('slug');

        $this->assertFalse($relatedSlugs->contains($current->slug));
    }

    public function test_related_items_prefer_same_category_when_enough_items_exist(): void
    {
        $mainCategory = Category::create([
            'name' => 'Pasta',
            'slug' => 'pasta',
            'is_active' => true,
        ]);

        $otherCategory = Category::create([
            'name' => 'Sides',
            'slug' => 'sides',
            'is_active' => true,
        ]);

        $current = MenuItem::create([
            'category_id' => $mainCategory->id,
            'name' => 'Current Pasta',
            'slug' => 'current-pasta',
            'price' => 14.00,
            'is_available' => true,
            'preparation_time' => 10,
        ]);

        $sameCategoryItems = collect();
        foreach (range(1, 5) as $index) {
            $sameCategoryItems->push(MenuItem::create([
                'category_id' => $mainCategory->id,
                'name' => 'Pasta '.$index,
                'slug' => 'pasta-'.$index,
                'price' => 10 + $index,
                'is_available' => true,
                'preparation_time' => 10,
            ]));
        }

        $otherCategoryItem = MenuItem::create([
            'category_id' => $otherCategory->id,
            'name' => 'Fries',
            'slug' => 'fries',
            'price' => 5.00,
            'is_available' => true,
            'preparation_time' => 6,
        ]);

        $this->get(route('menu.show', $current))
            ->assertOk()
            ->assertViewHas('relatedItems', function ($relatedItems) use ($mainCategory, $otherCategoryItem) {
                if ($relatedItems->count() !== 4) {
                    return false;
                }

                $ids = $relatedItems->pluck('id');

                return $relatedItems->every(fn ($item) => $item->category_id === $mainCategory->id)
                    && ! $ids->contains($otherCategoryItem->id)
                    && $ids->unique()->count() === 4;
            });
    }

    public function test_related_items_exclude_items_from_inactive_categories(): void
    {
        $mainCategory = Category::create([
            'name' => 'Grill',
            'slug' => 'grill',
            'is_active' => true,
        ]);

        $inactiveCategory = Category::create([
            'name' => 'Hidden',
            'slug' => 'hidden',
            'is_active' => false,
        ]);

        $fallbackCategory = Category::create([
            'name' => 'Sides',
            'slug' => 'sides',
            'is_active' => true,
        ]);

        $current = MenuItem::create([
            'category_id' => $mainCategory->id,
            'name' => 'Steak',
            'slug' => 'steak',
            'price' => 22.00,
            'is_available' => true,
            'preparation_time' => 18,
        ]);

        $sameCategory = MenuItem::create([
            'category_id' => $mainCategory->id,
            'name' => 'Chicken',
            'slug' => 'chicken',
            'price' => 18.00,
            'is_available' => true,
            'preparation_time' => 16,
        ]);

        $inactiveFallback = MenuItem::create([
            'category_id' => $inactiveCategory->id,
            'name' => 'Hidden Side',
            'slug' => 'hidden-side',
            'price' => 5.00,
            'is_available' => true,
            'preparation_time' => 6,
        ]);

        $fallbackItems = collect(range(1, 3))->map(function (int $index) use ($fallbackCategory) {
            return MenuItem::create([
                'category_id' => $fallbackCategory->id,
                'name' => 'Side '.$index,
                'slug' => 'side-'.$index,
                'price' => 4.00 + $index,
                'is_available' => true,
                'preparation_time' => 5,
            ]);
        });

        $this->get(route('menu.show', $current))
            ->assertOk()
            ->assertViewHas('relatedItems', function ($relatedItems) use ($sameCategory, $inactiveFallback, $fallbackItems) {
                if ($relatedItems->count() !== 4) {
                    return false;
                }

                $ids = $relatedItems->pluck('id');

                return $ids->contains($sameCategory->id)
                    && ! $ids->contains($inactiveFallback->id)
                    && $fallbackItems->pluck('id')->every(fn ($id) => $ids->contains($id));
            });
    }
}
