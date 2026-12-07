<?php

namespace App\Services\Order;

use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Models\Address;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use App\Services\Cart\CartService;
use App\Services\Discount\DiscountUsageService;
use App\Services\Coupon\CouponUsageService;
use Illuminate\Support\Facades\DB;
use App\Enums\ShippingMethod;
use App\Services\Shipping\ShippingCalculator;
use App\Enums\DeliveryTimeSlot;

/**
 * 🛒 Converts Cart → Order
 * 
 * This is the heart of checkout process
 */
class OrderCreationService
{
    public function __construct(
        private OrderNumberGenerator $numberGenerator,
        private OrderStatusService $statusService,
        private CartService $cartService,
        private DiscountUsageService $discountUsageService,
        private CouponUsageService $couponUsageService,
        private ShippingCalculator $shippingCalculator, 
    ) {}

    /**
     * 🎯 Create order from cart
     */
    public function createFromCart(
        Cart $cart,
        User $user,
        Address $address,
        PaymentMethod $paymentMethod,
        ?string $customerNote = null,
        ShippingMethod $shippingMethod = ShippingMethod::STANDARD , 
        ?string $preferredDeliveryDate = null,     
        ?DeliveryTimeSlot $preferredTimeSlot = null 
    ): Order {
        
        $this->validateCart($cart);
        $this->validateAddress($address, $user);
        
        return DB::transaction(function () use (
            $cart, $user, $address, $paymentMethod, $customerNote, $shippingMethod, $preferredDeliveryDate, $preferredTimeSlot
        ) {
            $this->lockAndValidateStock($cart);
            $order = $this->createOrder(
                $cart, $user, $address, $paymentMethod, $customerNote, $shippingMethod,$preferredDeliveryDate, $preferredTimeSlot 
            );
            $this->createOrderItems($order, $cart);
            $this->reduceStock($cart);
            $this->consumeDiscounts($cart, $user);
            $this->statusService->logInitialStatus($order, $user);
            $this->cartService->clear($cart);
            
            return $order->fresh(['items', 'address', 'statusHistory']);
        });
    }

    private function validateCart(Cart $cart): void
    {
        if ($cart->items->isEmpty()) {
            throw new \Exception('سبد خرید خالی است');
        }
    }

    private function validateAddress(Address $address, User $user): void
    {
        if ($address->user_id !== $user->id) {
            throw new \Exception('این آدرس متعلق به شما نیست');
        }
    }

    private function validateStock(Cart $cart): void
    {
        foreach ($cart->items as $item) {
            if ($item->variant->stock < $item->quantity) {
                throw new \Exception(
                    "موجودی کافی برای «{$item->variant->product->title}» نیست. " .
                    "موجودی فعلی: {$item->variant->stock}"
                );
            }
        }
    }

    /**
     * 🛡️ جلوگیری از فروش نمدار (Race Condition): واریانت‌ها با قفل داخل تراکنش
     */
    private function lockAndValidateStock(Cart $cart): void
    {
        $variantIds = $cart->items->pluck('product_variant_id')->filter()->unique()->values()->all();
        $lockedVariants = \App\Models\ProductVariant::whereIn('id', $variantIds)
            ->lockForUpdate()
            ->get()
            ->keyBy('id');

        foreach ($cart->items as $item) {
            $lockedVariant = $lockedVariants->get($item->product_variant_id);
            if (!$lockedVariant || $lockedVariant->stock < $item->quantity) {
                $available = $lockedVariant?->stock ?? 0;
                $title = $item->variant?->product?->title ?? 'محصول';
                throw new \Exception(
                    "موجودی کافی برای «{$title}» نیست. " .
                    "موجودی فعلی: {$available}"
                );
            }
        }
    }

    private function createOrder(
        Cart $cart,
        User $user,
        Address $address,
        PaymentMethod $paymentMethod,
        ?string $customerNote,
        ShippingMethod $shippingMethod = ShippingMethod::STANDARD,
        ?string $preferredDeliveryDate = null,
        ?DeliveryTimeSlot $preferredTimeSlot = null
    ): Order {
        
        $subtotal = $cart->subtotal;
        $productsDiscount = $cart->products_discount;
        $couponDiscount = $cart->coupon_discount;
        $cartTotalAfterDiscount = $subtotal - $productsDiscount - $couponDiscount;
        $shippingCost = $this->shippingCalculator->calculate(
            $cartTotalAfterDiscount,
            $shippingMethod
        );
        
        $totalAmount = $cartTotalAfterDiscount + $shippingCost;
        
        return Order::create([
            'order_number' => $this->numberGenerator->generate(),
            'user_id' => $user->id,
            'address_id' => $address->id,
            'status' => OrderStatus::PENDING,
            'payment_status' => PaymentStatus::PENDING,
            'payment_method' => $paymentMethod,
            'subtotal' => $subtotal,
            'discount_amount' => $productsDiscount,
            'coupon_amount' => $couponDiscount,
            'shipping_cost' => $shippingCost,
            'total_amount' => max(0, $totalAmount),
            'coupon_id' => $cart->coupon_id,
            'customer_note' => $customerNote,
            'preferred_delivery_date' => $preferredDeliveryDate,
            'preferred_delivery_time_slot' => $preferredTimeSlot,
        ]);
    }

    private function createOrderItems(Order $order, Cart $cart): void
    {
        foreach ($cart->items as $cartItem) {
            $variant = $cartItem->variant;
            $product = $variant->product;
            $attributes = $variant->attributeValues->map(fn($av) => [
                'attribute' => $av->attribute?->name,
                'value' => $av->value,
            ])->toArray();
            $mainImage = $product?->images?->firstWhere('is_main', true)
                ?? $product?->images?->first();
            
            OrderItem::create([
                'order_id' => $order->id,
                'product_variant_id' => $variant->id,
                'product_title' => $product?->title ?? 'Unknown',
                'product_sku' => $variant->sku,
                'product_image' => $mainImage?->image_path,
                'variant_attributes' => $attributes,
                'quantity' => $cartItem->quantity,
                'base_price' => $cartItem->base_price,
                'final_price' => $cartItem->final_price,
                'discount_amount' => $cartItem->discount_amount,
                'total' => $cartItem->final_price * $cartItem->quantity,
                'discount_id' => $cartItem->discount_id,
            ]);
        }
    }

    private function reduceStock(Cart $cart): void
    {
        foreach ($cart->items as $item) {
            $item->variant->decrement('stock', $item->quantity);
        }
    }

    private function consumeDiscounts(Cart $cart, User $user): void
    {
        foreach ($cart->items as $item) {
            if ($item->discount_id) {
                try {
                    $this->discountUsageService->consume(
                        $item->discount,
                        $user,
                        $item->quantity
                    );
                } catch (\Exception $e) {
                    \Log::warning("Discount consume failed: " . $e->getMessage());
                }
            }
        }
        if ($cart->coupon) {
            try {
                $this->couponUsageService->consume(
                    $cart->coupon,
                    $user,
                    1
                );
            } catch (\Exception $e) {
                \Log::warning("Coupon consume failed: " . $e->getMessage());
            }
        }
    }
}