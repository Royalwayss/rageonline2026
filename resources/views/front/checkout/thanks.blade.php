@extends('layouts.frontLayout.front-layout')
@section('content')
<?php
    use App\GiftOffer;

    $total_amount = 0;
    foreach ($orderdetails['order_products'] as $orderpro) {
        $total_amount = $orderpro['grand_total'];
    }
?>

<main class="inner-page">
    <section class="thankyou-page">
        <div class="container">

            <div class="thankyou-box">

                <div class="thankyou-icon">
                    <i class="fa-solid fa-check"></i>
                </div>

                <span class="thankyou-label">Order Confirmed</span>

                <h1>Thank You For Your Order</h1>

                <p class="thankyou-message">
                    Your order has been placed successfully.
                    We'll send your order confirmation and delivery updates to your registered email and mobile
                    number.
                </p>

                <div class="order-number">
                    <span>Order Number</span>
                    <strong>#{{ Session::get('orderid') }}</strong>
                </div>

                <div class="thankyou-summary">

                    <div class="thankyou-total">
                        <span>Total Paid</span>
                        <strong>INR {{ formatAmt($total_amount) }}</strong>
                    </div>

                </div>

                <div class="thankyou-info">

                    <div>
                        <i class="fa-regular fa-envelope"></i>
                        <span>Confirmation details have been sent to your email.</span>
                    </div>
                    <?php /*
                    <div>
                        <i class="fa-solid fa-mobile-screen-button"></i>
                        <span>You'll receive shipping updates on your mobile.</span>
                    </div> */ ?>

                </div>
                <?php /*
                <div class="thankyou-products">
                    <h4>Products</h4>

                    @foreach($orderdetails['order_products'] as $orderpro)
                    <div class="thankyou-product-row">
                        <a target="_blank" href="{{ url('/product/'.$orderpro['productdetail']['seo_url']) }}" class="thankyou-product-img">
                            @if(isset($orderpro['productdetail']['product_image']))
                                <img src="{{ asset('images/ProductImages/small/'.$orderpro['productdetail']['product_image']['image']) }}" alt="{{ $orderpro['product_name'] }}">
                            @else
                                <img src="{{ asset('images/no-image-found.jpg') }}" alt="{{ $orderpro['product_name'] }}">
                            @endif
                        </a>

                        <div class="thankyou-product-info">
                            <h5>
                                <a target="_blank" href="{{ url('/product/'.$orderpro['productdetail']['seo_url']) }}">
                                    {{ $orderpro['product_name'] }}
                                </a>
                            </h5>
                            <p>{{ $orderpro['product_size'] }}</p>
                            <p>INR {{ formatAmt($orderpro['subtotal']) }}</p>
                        </div>
                    </div>
                    @endforeach

                </div> */ ?>

                @if(Session::has('giftSession'))
                <?php $giftInfo = GiftOffer::giftinfo(Session::get('giftSession')); ?>
                <div class="thankyou-gift">
                    <h5>Free Gift Included</h5>
                    <img src="{{ asset('images/GiftImages/'.$giftInfo->gift_image) }}" alt="Free Gift" class="img-fluid">
                </div>
                @endif

                <div class="thankyou-actions">
                    <a href="{{ url('account/orders') }}" class="primary-btn">
                        View Order
                    </a>

                    <a href="{{ url('/') }}" class="continue-link">
                        Continue Shopping
                        <i class="fa-solid fa-arrow-right-long"></i>
                    </a>
                </div>

            </div>

        </div>
    </section>
</main>

<?php
    // GA4 purchase event data
    $ga_items = [];
    foreach ($orderdetails['order_products'] as $orderpro) {
        $ga_items[] = [
            'item_id'       => $orderpro['product_code'],
            'item_name'     => $orderpro['product_name'],
            'item_brand'    => 'Rageonline',
            'item_category' => $orderpro['category_name'],
            'item_variant'  => $orderpro['product_size'],
            'price'         => (float) $orderpro['product_price'],
            'quantity'      => (int) $orderpro['product_qty'],
        ];
    }
    $ga_purchase = [
        'transaction_id' => (string) $user_order_id,
        'affiliation'    => 'Rageonline.co.in',
        'value'          => (float) (!empty($orderdetails['grand_total']) ? $orderdetails['grand_total'] : $total_amount),
        'shipping'       => (float) ($orderdetails['shipping_charges'] ?? 0),
        'currency'       => 'INR',
        'items'          => $ga_items,
    ];
    if (!empty($orderdetails['coupon_code'])) {
        $ga_purchase['coupon'] = $orderdetails['coupon_code'];
    }
?>
<!-- GA4 Purchase Event -->
<script>
    (function () {
        if (typeof gtag !== 'function') { return; }
        var purchase = @json($ga_purchase);
        var key = 'ga_purchase_' + purchase.transaction_id;
        try {
            if (sessionStorage.getItem(key)) { return; } // do not fire twice on refresh
            sessionStorage.setItem(key, '1');
        } catch (e) {}
        gtag('event', 'purchase', purchase);
    })();
</script>

<?php
Session::forget('orderid');
Session::forget('giftSession');
?>
@stop