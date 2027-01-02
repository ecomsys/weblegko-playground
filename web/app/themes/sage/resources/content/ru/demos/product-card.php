<?php

return [
    'prose' => [
        'p1' => 'Product Card — торговая карточка из категории <strong>«Дополнительные компоненты»</strong>. Она собирается из уже существующих Gallery, Price Display, Product Badge, Star Rating, Stock Indicator, Wishlist Button и Add to Cart Button. Зависимость от WooCommerce не нужна: данные товара передаются параметрами.',
    ],
    'examples' => [
        'basic' => [
            'title' => 'Составная карточка товара',
            'description' => 'Карточка показывает галерею с лайтбоксом, бейджи поверх изображения, кнопку списка желаний, название, описание, рейтинг, цену и наличие. Дочерние компоненты сохраняют свои события: <code>ui-add-to-cart</code>, <code>ui-wishlist-change</code> и <code>ui-gallery-change</code> всплывают от карточки.',
            'note' => 'Кнопка добавления получает <code>productId</code>, чтобы обработчик корзины обновил нужную карточку.',
        ],
        'grid' => [
            'title' => 'Сетка товаров',
            'description' => 'Разместите карточки в адаптивной сетке. Для товара с <code>stock="out-of-stock"</code> кнопка добавления в корзину отключается автоматически.',
            'note' => 'Карточки в одном ряду растягиваются до одинаковой высоты.',
        ],
        'minimal' => [
            'title' => 'Минимальная карточка',
            'description' => 'Отключите необязательные части через <code>show-stock</code>, <code>show-wishlist</code> и <code>show-quick-add</code>. Без изображений показывается заглушка.',
            'note' => 'Price Display, бейджи и ссылка заголовка не зависят от блока быстрого добавления.',
        ],
    ],
    'api' => [
        'x-ui::product-card' => [
            'description' => 'показывает карточку товара на базе Gallery, Price Display, Product Badge, Star Rating, Stock Indicator, Wishlist Button и Add to Cart Button.',
            'props' => [
                'class' => 'Пользовательские классы Tailwind, объединённые с корневыми.',
                'productId' => 'Идентификатор товара для дочерних событий и элементов.',
                'title' => 'Название товара.',
                'url' => 'Необязательная ссылка для названия.',
                'description' => 'Необязательное краткое описание, обрезается до двух строк.',
                'images' => 'Изображения галереи: строки URL или массивы с src, alt и caption.',
                'price' => 'Текущая цена. Если null, цена и быстрый заказ скрыты.',
                'original' => 'Необязательная старая цена для скидки.',
                'currency' => 'Код валюты ISO 4217.',
                'locale' => 'Локаль форматирования цены.',
                'suffix' => 'Необязательный суффикс цены, например «/ month».',
                'tax' => 'Необязательная заметка о налоге.',
                'badges' => 'Бейджи: статусы или массивы со status, label, variant, icon и size.',
                'rating' => 'Значение рейтинга.',
                'reviewCount' => 'Количество отзывов рядом со звёздами.',
                'stock' => 'Статус наличия для Stock Indicator; пустая строка скрывает индикатор.',
                'stockQuantity' => 'Количество для Stock Indicator.',
                'showStock' => 'Показывает индикатор наличия, если статус не пустой.',
                'showWishlist' => 'Показывает кнопку списка желаний поверх изображения.',
                'showQuickAdd' => 'Показывает Add to Cart Button, если задана цена.',
                'wishlist' => 'Начальное состояние списка желаний.',
                'addToCartLabel' => 'Основная подпись Add to Cart Button.',
                'addedLabel' => 'Подпись успеха Add to Cart Button.',
                'wishlistLabel' => 'Подпись неактивной кнопки желаний.',
                'wishlistActiveLabel' => 'Подпись активной кнопки желаний.',
                'imagesLabel' => 'Доступная подпись галереи.',
            ],
            'events' => [
                'ui-add-to-cart' => 'Всплывает от Add to Cart Button. Detail: { productId, quantity }.',
                'ui-wishlist-change' => 'Всплывает от Wishlist Button. Detail: { active, productId }.',
                'ui-gallery-change' => 'Всплывает от Gallery. Detail: { index }.',
            ],
            'slots' => [
                '—' => 'Слотов нет. Данные товара передаются параметрами.',
            ],
            'notes' => '<p>Адаптивная раскладка задаётся классами сетки Tailwind у родителя. У самой Product Card нет JS-модуля: интерактивность обеспечивают переиспользуемые дочерние компоненты.</p>',
        ],
    ],
];
