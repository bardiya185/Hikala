<?php

namespace App\Services\Product;

use App\Models\Product;
use App\Models\Category;
use App\Models\ProductVariant;
use App\Models\ProductVariantAttributeValue;
use App\Models\DiscountCampaign;
use App\Services\Discount\DiscountService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class ProductService
{
    /**
     * وقتی category_slug به دسته‌ای واقعی Resolve شد، اینجا نگه داشته می‌شود
     * تا از فیلتر متنی تکراری جلوگیری شود.
     */
    private ?Category $categorySlugMatch = null;
    /**
     * ✅ Default eager loading relations
     */
    private array $defaultRelations = [
        'brand.discounts.campaign',
        'categories.discounts.campaign',
        'images',
        'variants.discounts.campaign',
        'variants.attributeValues',
        'variants.shippingFeatures',
        'discounts.campaign',
        'approvedReviews.user',
    ];

    public function __construct(
        private DiscountService $discountService
    ) {}
    
    /**
     * Product list with all filters applied
     */
    public function list(Request $request): array
    {
        $query = $this->buildBaseQuery($request);

        $sortBy = $this->getSortField($request);
        $sortOrder = strtolower($request->get('sort_order', 'desc')) === 'asc' ? 'asc' : 'desc';
        $sortByPrice = in_array($sortBy, ['base_price', 'price', 'final_price']);

        if (!$sortByPrice) {
            $query->orderBy($sortBy, $sortOrder);
        }
        
        if ($request->filled('campaign')) {
            return $this->filterByCampaign($query, $request, $sortByPrice, $sortOrder);
        }

        if ($this->hasDiscountFilter($request)) {
            return $this->filterByDiscount($query, $request, $sortByPrice, $sortOrder);
        }

        if ($request->has('cursor')) {
            return $this->cursorPaginate($query, $request, $sortByPrice, $sortOrder);
        }

        return $this->standardPaginate($query, $request, $sortByPrice, $sortOrder);
    }

    /**
     * Product list of a specific campaign (for the dedicated campaign page)
     */
    public function listByCampaign(DiscountCampaign $campaign, Request $request): array
    {
        $query = $this->buildBaseQuery($request);
        $request->merge(['campaign' => $campaign->slug]);

        $sortBy = $this->getSortField($request);
        $sortOrder = strtolower($request->get('sort_order', 'desc')) === 'asc' ? 'asc' : 'desc';
        $sortByPrice = in_array($sortBy, ['base_price', 'price', 'final_price']);

        if (!$sortByPrice) {
            $query->orderBy($sortBy, $sortOrder);
        }

        return $this->filterByCampaign($query, $request, $sortByPrice, $sortOrder);
    }
    
    private function buildBaseQuery(Request $request): Builder
    {
        $query = Product::query()
            ->with($this->defaultRelations)
            ->where('is_active', 1);

        $this->applyCategoryFilter($query, $request);
        $this->applyBrandFilter($query, $request);
        $this->applyPriceFilter($query, $request);
        $this->applyInStockFilter($query, $request);
        $this->applyAttributesFilter($query, $request);
        $this->applySearchFilter($query, $request);

        return $query;
    }

    private function applyCategoryFilter(Builder $query, Request $request): void
    {
        if ($request->filled('category_ids')) {
            $raw = $request->category_ids;
            $ids = is_array($raw) ? $raw : explode(',', $raw);
            $ids = array_filter(array_map('intval', $ids));
            
            if (empty($ids)) return;
    
            $allCategoryIds = $this->getCategoryWithSubcategories($ids);
            if (empty($allCategoryIds)) {
                $query->whereRaw('1 = 0');
                return;
            }
            
            $query->whereHas('categories', function($q) use ($allCategoryIds) {
                $q->whereIn('category_id', $allCategoryIds);
            });
            return;
        }

        if ($request->filled('category_slug')) {
            $category = Category::where('slug', trim((string) $request->category_slug))->first();

            if ($category && $this->isChainActive((int) $category->id)) {
                $this->categorySlugMatch = $category;
                $allCategoryIds = $this->getCategoryWithSubcategories([(int) $category->id]);

                if (empty($allCategoryIds)) {
                    $query->whereRaw('1 = 0');
                    return;
                }

                $query->whereHas('categories', function($q) use ($allCategoryIds) {
                    $q->whereIn('category_id', $allCategoryIds);
                });
            }
            // اگر اسلاگ دسته‌بندی نبود، جستجوی متنی (که فرانت ارسال می‌کند) نتایج را می‌سازد.
            return;
        }

        if ($request->filled('category_id')) {
            $allCategoryIds = $this->getCategoryWithSubcategories([(int)$request->category_id]);
    
            if (empty($allCategoryIds)) {
                $query->whereRaw('1 = 0');
                return;
            }
    
            $query->whereHas('categories', function($q) use ($allCategoryIds) {
                $q->whereIn('category_id', $allCategoryIds);
            });
        }
    }
    
    /**
     * Get the category together with its active subcategories
     */
    private function getCategoryWithSubcategories(array $categoryIds): array
    {
        $validIds = [];
    
        foreach ($categoryIds as $id) {
            if ($this->isChainActive((int) $id)) {
                $validIds[] = (int) $id;
            }
        }
    
        if (empty($validIds)) return [];
        
        $allIds = $validIds;
        $currentIds = $validIds;
    
        while (!empty($currentIds)) {
            $subIds = Category::whereIn('parent_id', $currentIds)
                ->where('is_active', 1)
                ->pluck('id')
                ->toArray();
    
            if (empty($subIds)) break;
    
            $allIds = array_merge($allIds, $subIds);
            $currentIds = $subIds;
        }
    
        return array_unique($allIds);
    }
    
    /**
     * Check the chain of parents
     */
    private function isChainActive(int $categoryId): bool
    {
        $current = Category::find($categoryId);
    
        if (!$current || !$current->is_active) {
            return false;
        }
    
        while ($current->parent_id) {
            $parent = Category::find($current->parent_id);
            
            if (!$parent) break;
            if (!$parent->is_active) return false;
            
            $current = $parent;
        }
    
        return true;
    }

    private function applyBrandFilter(Builder $query, Request $request): void
    {
        if ($request->filled('brand_id')) {
            $raw = $request->brand_id;
            $brandIds = is_array($raw) ? $raw : explode(',', $raw);
            $brandIds = array_filter(array_map('intval', $brandIds));

            if (!empty($brandIds)) {
                $query->whereIn('brand_id', $brandIds);
            }
        }
    }

    private function applyPriceFilter(Builder $query, Request $request): void
    {
        $hasMin = $request->filled('min_price');
        $hasMax = $request->filled('max_price');
    
        if (!$hasMin && !$hasMax) return;
    
        $minPrice = $hasMin ? (float) $request->min_price : null;
        $maxPrice = $hasMax ? (float) $request->max_price : null;
    
        $query->whereHas('variants', function ($q) use ($minPrice, $maxPrice) {
            $q->where('is_active', 1);
            
            $q->where(function ($variantQuery) use ($minPrice, $maxPrice) {
                $variantQuery->where('is_default', 1);
    
                if ($minPrice !== null) {
                    $variantQuery->where('base_price', '>=', $minPrice);
                }
                if ($maxPrice !== null) {
                    $variantQuery->where('base_price', '<=', $maxPrice);
                }
            });
        });
    }

    /**
     * ✅ Filter products that are in stock (In Stock Only)
     */
    private function applyInStockFilter(Builder $query, Request $request): void
    {
        if ($request->boolean('in_stock_only') || $request->boolean('has_stock') || $request->boolean('in_stock')) {
            $query->whereHas('variants', function($q) {
                $q->where('stock', '>', 0)->where('is_active', 1);
            });
        }
    }

    private function applyAttributesFilter(Builder $query, Request $request): void
    {
        $rawIds = $request->get('attribute_value_ids') ?? $request->get('attributes_id');
    
        if (!$rawIds) {
            return;
        }
    
        $valueIds = is_array($rawIds) ? $rawIds : explode(',', $rawIds);
        $valueIds = array_filter(array_map('intval', $valueIds));
    
        if (empty($valueIds)) {
            return;
        }
    
        $groupedValues = DB::table('attribute_values')
            ->whereIn('id', $valueIds)
            ->select('id', 'attribute_id')
            ->get()
            ->groupBy('attribute_id');
    
        foreach ($groupedValues as $attributeId => $values) {
            $targetValueIds = $values->pluck('id')->toArray();
    
            $query->whereHas('variants.attributeValues', function (Builder $q) use ($targetValueIds) {
                $q->whereIn('attribute_value_id', $targetValueIds);
            });
        }
    }

    private function applySearchFilter(Builder $query, Request $request): void
    {
        if (!$request->filled('search')) return;

        $search = trim($request->search);

        // وقتی اسلاگ به یک دسته‌بندی واقعی تبدیل شده و عبارت جستجو همان اسلاگ است،
        // از فیلتر متنی تکراری صرف‌نظر می‌کنیم تا نتایج دسته حذف نشوند.
        if ($this->categorySlugMatch && $search === trim((string) $request->category_slug)) {
            return;
        }

        $query->where(function($q) use ($search) {
            $q->where('title', 'LIKE', "%{$search}%")
              ->orWhere('short_description', 'LIKE', "%{$search}%")
              ->orWhere('description', 'LIKE', "%{$search}%");
        });
    }
    
    /**
     * Filter products by campaign
     */
    private function filterByCampaign(Builder $query, Request $request, bool $sortByPrice, string $sortOrder): array
    {
        $campaignSlug = $request->get('campaign');

        $products = $query->get()
            ->map(function($product) {
                return $this->attachPricingData($product);
            })
            ->filter(function ($product) use ($campaignSlug) {
                return $product->_campaign_slug === $campaignSlug;
            });

        if ($sortByPrice) {
            $products = $products->sortBy('_final_price', SORT_REGULAR, $sortOrder === 'desc');
        } else {
            $products = $products->sortByDesc('_discount_percent');
        }

        return $this->paginateCollection($products->values(), $request, [
            'campaign' => $campaignSlug,
        ]);
    }
    
    private function filterByDiscount(Builder $query, Request $request, bool $sortByPrice, string $sortOrder): array
    {
        $products = $query->get()
            ->map(function($product) {
                return $this->attachPricingData($product);
            })
            ->filter(function ($product) use ($request) {
                if ($product->_discount_percent <= 0) return false;

                if ($request->filled('min_discount') 
                    && $product->_discount_percent < (int) $request->min_discount) {
                    return false;
                }

                if ($request->filled('max_discount') 
                    && $product->_discount_percent > (int) $request->max_discount) {
                    return false;
                }

                return true;
            });

        if ($sortByPrice) {
            $products = $products->sortBy('_final_price', SORT_REGULAR, $sortOrder === 'desc');
        }

        return $this->paginateCollection($products->values(), $request, [
            'filters_applied' => [
                'min_discount' => (int) $request->get('min_discount', 0),
                'max_discount' => $request->filled('max_discount') ? (int) $request->max_discount : null,
                'has_discount' => $request->boolean('has_discount'),
            ]
        ]);
    }
    
    private function standardPaginate(Builder $query, Request $request, bool $sortByPrice, string $sortOrder): array
    {
        if ($sortByPrice) {
            $sorted = $query->get()
                ->map(function($product) {
                    return $this->attachEffectivePrice($product);
                })
                ->sortBy('_effective_price', SORT_REGULAR, $sortOrder === 'desc')
                ->values();

            return $this->paginateCollection($sorted, $request, [
                'sort_note' => 'sorted_by_final_price',
            ]);
        }

        $perPage = min((int) $request->get('per_page', 20), 100);
        $products = $query->paginate($perPage);

        return [
            'data' => $products,
            'meta' => [
                'current_page' => $products->currentPage(),
                'last_page' => $products->lastPage(),
                'per_page' => $products->perPage(),
                'total' => $products->total(),
                'has_more' => $products->hasMorePages(),
                'next_cursor' => null,
            ],
        ];
    }

    private function cursorPaginate(Builder $query, Request $request, bool $sortByPrice, string $sortOrder): array
    {
        $limit = min((int) $request->get('limit', 20), 50);
        $cursor = $request->get('cursor');

        if ($sortByPrice) {
            return $this->cursorPaginateByPrice($query, $sortOrder, $limit, $cursor);
        }

        return $this->cursorPaginateById($query, $sortOrder, $limit, $cursor);
    }

    private function cursorPaginateById(Builder $query, string $sortOrder, int $limit, ?string $cursor): array
    {
        if ($cursor) {
            $decoded = json_decode(base64_decode($cursor), true);
            if ($decoded && isset($decoded['id'])) {
                $operator = $sortOrder === 'asc' ? '>' : '<';
                $query->where('id', $operator, $decoded['id']);
            }
        }

        $products = $query->limit($limit + 1)->get();
        $hasMore = $products->count() > $limit;
        $products = $products->take($limit);

        $nextCursor = null;
        if ($hasMore && $products->isNotEmpty()) {
            $nextCursor = base64_encode(json_encode(['id' => $products->last()->id]));
        }

        return [
            'data' => $products,
            'meta' => [
                'has_more' => $hasMore,
                'next_cursor' => $nextCursor,
                'limit' => $limit,
                'current_page' => null,
                'last_page' => null,
                'per_page' => $limit,
                'total' => null,
            ],
        ];
    }

    private function cursorPaginateByPrice(Builder $query, string $sortOrder, int $limit, ?string $cursor): array
    {
        $allProducts = $query->get()
            ->map(function($product) {
                return $this->attachEffectivePrice($product);
            })
            ->sortBy('_effective_price', SORT_REGULAR, $sortOrder === 'desc')
            ->values();

        $startIndex = 0;
        if ($cursor) {
            $decoded = json_decode(base64_decode($cursor), true);
            if ($decoded && isset($decoded['index'])) {
                $startIndex = $decoded['index'];
            }
        }

        $items = $allProducts->slice($startIndex, $limit + 1)->values();
        $hasMore = $items->count() > $limit;
        $items = $items->take($limit);

        $nextCursor = null;
        if ($hasMore) {
            $nextCursor = base64_encode(json_encode(['index' => $startIndex + $limit]));
        }

        return [
            'data' => $items,
            'meta' => [
                'has_more' => $hasMore,
                'next_cursor' => $nextCursor,
                'limit' => $limit,
                'current_page' => null,
                'last_page' => null,
                'per_page' => $limit,
                'total' => $allProducts->count(),
            ],
        ];
    }

    private function paginateCollection(Collection $products, Request $request, array $extraMeta = []): array
    {
        $perPage = min((int) $request->get('per_page', 20), 100);
        $page = max((int) $request->get('page', 1), 1);
        $total = $products->count();
        $items = $products->slice(($page - 1) * $perPage, $perPage)->values();
        $lastPage = (int) ceil($total / $perPage);

        return [
            'data' => $items,
            'meta' => array_merge([
                'current_page' => $page,
                'last_page' => $lastPage,
                'per_page' => $perPage,
                'total' => $total,
                'has_more' => $page < $lastPage,
                'next_cursor' => null,
            ], $extraMeta),
        ];
    }
    
    private function attachPricingData(Product $product): Product
    {
        $variant = $this->getDefaultVariant($product);

        if (!$variant) {
            $product->_campaign_slug = null;
            $product->_campaign_name = null;
            $product->_discount_percent = 0;
            $product->_final_price = 0;
            return $product;
        }

        $pricing = $this->discountService->calculate($variant);
        $campaign = $pricing->discount?->campaign;
        
        $product->_campaign_slug = $campaign?->slug;
        $product->_campaign_name = $campaign?->name;
        $product->_campaign_icon = $campaign?->icon;
        $product->_campaign_color = $campaign?->color;
        $product->_campaign_ends_at = $campaign?->ends_at;

        $product->_discount_percent = $pricing->basePrice > 0
            ? round(($pricing->discountAmount / $pricing->basePrice) * 100)
            : 0;

        $product->_final_price = $pricing->price;
        $product->_base_price = $pricing->basePrice;
        $product->_discount_amount = $pricing->discountAmount;

        return $product;
    }

    private function attachEffectivePrice(Product $product): Product
    {
        $variant = $this->getDefaultVariant($product);
        $product->_effective_price = $variant
            ? $this->discountService->calculate($variant)->price
            : 0;
        return $product;
    }

    private function getDefaultVariant(Product $product): ?ProductVariant
    {
        return $product->variants->firstWhere('is_default', true)
            ?? $product->variants->firstWhere('is_active', true)
            ?? $product->variants->first();
    }

    private function hasDiscountFilter(Request $request): bool
    {
        return $request->filled('min_discount') 
            || $request->filled('max_discount') 
            || $request->boolean('has_discount');
    }

    private function getSortField(Request $request): string
    {
        $sortBy = $request->get('sort_by', 'created_at');
        
        if (in_array($sortBy, ['price', 'final_price', 'cheapest', 'most_expensive'])) {
            return 'base_price';
        }

        $allowedSortFields = ['base_price', 'view_count', 'created_at', 'title', 'sort_order', 'rating'];

        return in_array($sortBy, $allowedSortFields) ? $sortBy : 'created_at';
    }

    public function getDefaultRelations(): array
    {
        return $this->defaultRelations;
    }
    
    public function create(array $data): Product
    {
        return DB::transaction(function () use ($data) {
            if (!isset($data['slug']) && isset($data['title'])) {
                $data['slug'] = Str::slug($data['title']);
            }

            $product = Product::create([
                'brand_id' => $data['brand_id'] ?? null,
                'title' => $data['title'] ?? null,
                'slug' => $data['slug'] ?? null,
                'short_description' => $data['short_description'] ?? null,
                'description' => $data['description'] ?? null,
                'status' => $data['status'] ?? 'active',
                'meta_title' => $data['meta_title'] ?? null,
                'meta_keywords' => $data['meta_keywords'] ?? null,
                'meta_description' => $data['meta_description'] ?? null,
                'is_active' => $data['is_active'] ?? 1,
                'sort_order' => $data['sort_order'] ?? 0,
            ]);

            if (isset($data['categories']) && is_array($data['categories'])) {
                $product->categories()->sync($data['categories']);
            }

            if (isset($data['variants']) && is_array($data['variants'])) {
                foreach ($data['variants'] as $variantData) {
                    $this->createVariant($product, $variantData);
                }
            }

            return $product->load(['brand', 'categories', 'variants.attributeValues.attribute']);
        });
    }

    public function update(Product $product, array $data): Product
    {
        return DB::transaction(function () use ($product, $data) {
            if (isset($data['title']) && !isset($data['slug'])) {
                $data['slug'] = Str::slug($data['title']);
            }

            $product->update([
                'brand_id' => $data['brand_id'] ?? $product->brand_id,
                'title' => $data['title'] ?? $product->title,
                'slug' => $data['slug'] ?? $product->slug,
                'short_description' => $data['short_description'] ?? $product->short_description,
                'description' => $data['description'] ?? $product->description,
                'status' => $data['status'] ?? $product->status,
                'meta_title' => $data['meta_title'] ?? $product->meta_title,
                'meta_keywords' => $data['meta_keywords'] ?? $product->meta_keywords,
                'meta_description' => $data['meta_description'] ?? $product->meta_description,
                'is_active' => $data['is_active'] ?? $product->is_active,
                'sort_order' => $data['sort_order'] ?? $product->sort_order,
            ]);

            if (isset($data['categories']) && is_array($data['categories'])) {
                $product->categories()->sync($data['categories']);
            }

            if (isset($data['variants']) && is_array($data['variants'])) {
                foreach ($data['variants'] as $variantData) {
                    if (isset($variantData['id'])) {
                        $this->updateVariant($product, $variantData);
                    } else {
                        $this->createVariant($product, $variantData);
                    }
                }
            }

            return $product->fresh()->load(['brand', 'categories', 'variants.attributeValues.attribute']);
        });
    }

    public function delete(Product $product): void
    {
        DB::transaction(function () use ($product) {
            foreach ($product->variants as $variant) {
                ProductVariantAttributeValue::where('product_variant_id', $variant->id)->delete();
                $variant->delete();
            }

            $product->categories()->detach();
            $product->delete();
        });
    }

    public function toggleActive(Product $product): Product
    {
        $product->is_active = !$product->is_active;
        $product->save();
        return $product;
    }
    
    private function createVariant(Product $product, array $variantData): ProductVariant
    {
        $variant = ProductVariant::create([
            'product_id' => $product->id,
            'sku' => $variantData['sku'] ?? 'SKU-' . Str::random(8),
            'barcode' => $variantData['barcode'] ?? null,
            'base_price' => $variantData['base_price'] ?? null,
            'stock' => $variantData['stock'] ?? 0,
            'max_order_quantity' => $variantData['max_order_quantity'] ?? 5, 
            'weight' => $variantData['weight'] ?? 0,
            'is_active' => $variantData['is_active'] ?? 1,
        ]);

        $this->syncVariantAttributes($variant, $variantData['attributes'] ?? []);
        return $variant;
    }

    private function updateVariant(Product $product, array $variantData): void
    {
        $variant = ProductVariant::find($variantData['id']);

        if (!$variant || $variant->product_id != $product->id) return;

        $variant->update([
            'sku' => $variantData['sku'] ?? $variant->sku,
            'barcode' => $variantData['barcode'] ?? $variant->barcode,
            'base_price' => $variantData['base_price'] ?? $variant->base_price,
            'stock' => $variantData['stock'] ?? $variant->stock,
            'max_order_quantity' => $variantData['max_order_quantity'] ?? $variant->max_order_quantity,
            'weight' => $variantData['weight'] ?? $variant->weight,
            'is_active' => $variantData['is_active'] ?? $variant->is_active,
        ]);

        if (isset($variantData['attributes'])) {
            ProductVariantAttributeValue::where('product_variant_id', $variant->id)->delete();
            $this->syncVariantAttributes($variant, $variantData['attributes']);
        }
    }

    private function syncVariantAttributes(ProductVariant $variant, array $attributes): void
    {
        if (empty($attributes)) return;

        foreach ($attributes as $attributeData) {
            if (isset($attributeData['attribute_value_id'])) {
                ProductVariantAttributeValue::create([
                    'product_variant_id' => $variant->id,
                    'attribute_value_id' => $attributeData['attribute_value_id'],
                ]);
            }
        }
    }
}