<?php

return [
    'prose' => [
        'p1' => 'Product Card is a commerce card from the <strong>Addons</strong> category. It composes the existing Gallery, Price Display, Product Badge, Star Rating, Stock Indicator, Wishlist Button and Add to Cart Button components. No WooCommerce dependency is required; pass product data as props.',
    ],
    'examples' => [
        'basic' => [
            'title' => 'Composed product card',
            'description' => 'The card shows a gallery with lightbox, badges over the image, a wishlist button, title, description, rating, price and stock. Child components keep their own events: <code>ui-add-to-cart</code>, <code>ui-wishlist-change</code> and <code>ui-gallery-change</code> bubble from the card.',
            'note' => 'The add-to-cart button receives <code>productId</code>, so a cart handler can update the matching card.',
        ],
        'grid' => [
            'title' => 'Product grid',
            'description' => 'Place cards in a responsive grid. A product with <code>stock="out-of-stock"</code> disables the add-to-cart button automatically.',
            'note' => 'Cards stretch to the same height in a grid row.',
        ],
        'minimal' => [
            'title' => 'Minimal card',
            'description' => 'Disable optional parts with <code>show-stock</code>, <code>show-wishlist</code> and <code>show-quick-add</code>. Without images, a placeholder is shown.',
            'note' => 'Price Display, badges and the title link are independent of the quick-add block.',
        ],
    ],
    'api' => [
        'x-ui::product-card' => [
            'description' => 'renders a product card built on Gallery, Price Display, Product Badge, Star Rating, Stock Indicator, Wishlist Button and Add to Cart Button.',
            'props' => [
                'class' => 'Custom Tailwind classes merged with the root classes.',
                'productId' => 'Product identifier passed to child events and controls.',
                'title' => 'Product title.',
                'url' => 'Optional link for the product title.',
                'description' => 'Optional short description, clamped to two lines.',
                'images' => 'Gallery images: URL strings or arrays with src, alt and caption.',
                'price' => 'Current price. When null, price and quick add are hidden.',
                'original' => 'Optional original price for a discount.',
                'currency' => 'ISO 4217 currency code.',
                'locale' => 'Locale for price formatting.',
                'suffix' => 'Optional price suffix, for example “/ month”.',
                'tax' => 'Optional tax note.',
                'badges' => 'Badges: status strings or arrays with status, label, variant, icon and size.',
                'rating' => 'Star rating value.',
                'reviewCount' => 'Review count shown next to the stars.',
                'stock' => 'Stock status passed to Stock Indicator; an empty string hides it.',
                'stockQuantity' => 'Quantity passed to Stock Indicator.',
                'showStock' => 'Shows the stock indicator when stock is not empty.',
                'showWishlist' => 'Shows the wishlist button over the image.',
                'showQuickAdd' => 'Shows the Add to Cart Button when price is set.',
                'wishlist' => 'Initial wishlist state.',
                'addToCartLabel' => 'Label for Add to Cart Button.',
                'addedLabel' => 'Success label for Add to Cart Button.',
                'wishlistLabel' => 'Inactive wishlist label.',
                'wishlistActiveLabel' => 'Active wishlist label.',
                'imagesLabel' => 'Accessible label for the gallery.',
            ],
            'events' => [
                'ui-add-to-cart' => 'Bubbles from Add to Cart Button. Detail: { productId, quantity }.',
                'ui-wishlist-change' => 'Bubbles from Wishlist Button. Detail: { active, productId }.',
                'ui-gallery-change' => 'Bubbles from Gallery. Detail: { index }.',
            ],
            'slots' => [
                '—' => 'No slots. Pass product data through props.',
            ],
            'notes' => '<p>The sm to large viewport layout comes from Tailwind grid utilities on the parent. Product Card itself has no JavaScript module; interactivity comes from the reused child components.</p>',
        ],
    ],
];
