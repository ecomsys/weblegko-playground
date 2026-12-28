<?php

return [
    'prose' => [
        'p1' => 'Item is a composable row for structured records, settings, navigation targets and metadata. It is a building block, not a business entity: assemble Item Media, Item Content, Item Title, Item Description, Item Actions, Item Header and Item Footer to describe one record, then group records with Item Group and Item Separator. Item can render as a div or an anchor, so the same structure works for static rows and links.',
        'h21' => 'What is Item',
        'p2' => 'Item represents one row in a list of records. Each row has a consistent layout: optional media on the left, the main content in the middle, optional actions on the right, and optional full-width header or footer rows above or below them. The component handles alignment, spacing, focus rings and hover backgrounds, so you do not have to rebuild that layout for every screen.',
        'p3' => 'Use Item when the interface shows a collection of similar records that share a structure: account settings, projects, users, files, notifications, menu entries or task rows. It keeps rows aligned, readable and keyboard accessible, and it gives every row the same interactive behaviour.',
        'p4' => 'Item is a building block for structured rows and list items, not a finished business object. It does not know what a project, a user or a file is; it only provides the layout and states. The meaning comes from the content you place inside it.',
        'h22' => 'Composition and structure',
        'p5' => 'The default composition is:',
        'p6' => 'The extended composition adds full-width rows:',
        'p7' => 'ItemHeader and ItemFooter use full width, so they wrap to their own line even when media, content and actions sit on one row. Put metadata that belongs to the whole record there, such as status, timestamps or secondary links.',
        'h23' => 'When to use Item',
        'li1' => 'Lists of records that share a structure, such as projects, users, files or notifications.',
        'li2' => 'Settings rows with a label, a short explanation and a control.',
        'li3' => 'Navigation rows such as menu entries or search results.',
        'li4' => 'Compact metadata rows inside a larger surface such as a dialog or a card.',
        'p8' => 'When not to use Item',
        'li5' => 'When the content is a single self-contained surface with its own header, body and footer. Use Card instead.',
        'li6' => 'When you only need a short label or status. Use Badge or a plain span.',
        'li7' => 'When the row needs complex two-dimensional layout or many columns. Use Table instead.',
        'li8' => 'When the row must be a button with a single click target and no nested actions. A plain Button or a link is simpler.',
        'h24' => 'Item and related components',
        'p9' => 'Item differs from Card, Badge and Table. Card is a self-contained surface with its own padding and sections. Item is a row inside a list and relies on Item Group for spacing and list semantics. Badge is a small status label and can live inside Item Actions or Item Header. Table is for dense, aligned columns of data; Item is for looser rows of records with mixed media and actions.',
        'h25' => 'A. Basic Item',
        'p10' => 'The smallest useful Item combines Item Media, Item Content with Item Title, and Item Actions. Variants change the border and background; size xs reduces padding for dense menus. The icon variant of Item Media sizes icons automatically.',
        'h26' => 'B. Project List',
        'p11' => 'A realistic list of projects with name, description, status, extra information and an action. Different statuses use different Badge variants. The row stays readable even when the description is long.',
        'h27' => 'C. User List',
        'p12' => 'A list of users with avatars, name, email or role, extra metadata and actions. Avatars use fallback initials, so the example works without network images. Item Media variant image crops a real image when one is available.',
        'h28' => 'D. File List',
        'p13' => 'A list of files with type icons, name, size, modification date and actions. Different icons hint at the file type. The size and date sit in Item Content as a secondary line, or in Item Actions when the row is narrow.',
        'h29' => 'E. Settings List',
        'p14' => 'A list of settings with an icon, a parameter name, an explanation and a control on the right. Switch and Checkbox from the library work inside Item Actions. Keep the control outside the link target when the row is clickable.',
        'h210' => 'F. Item Group',
        'p15' => 'Item Group gives a list role and consistent gaps. Item Separator draws a horizontal line between records. Use separators to divide sections, not every row, to avoid visual noise.',
        'h211' => 'G. Rich Item',
        'p16' => 'The extended composition uses ItemHeader and ItemFooter for full-width metadata, while ItemMedia, ItemContent and ItemActions stay on the main row. This suits task cards, activity entries or records with a status and a timestamp.',
        'h212' => 'H. Item without an icon and different media',
        'p17' => 'Item does not require media. Omit Item Media entirely when a row has no icon or avatar. When media is present, it can hold an icon, an avatar or a cropped image. The media variant controls sizing and cropping.',
        'h213' => 'I. Interactive Item',
        'p18' => 'Item can render as an anchor by passing href or as=&quot;a&quot;. The whole row becomes the link, with a hover background and a focus ring. For rows with nested buttons, keep Item as a div and put the buttons in Item Actions. Do not nest a button inside an anchor.',
        'h214' => 'Choosing the right structure',
        'p19' => 'Start with the smallest composition that fits the record:',
        'li9' => '<code>Item + ItemContent + ItemTitle</code> is enough for a short navigation entry or a simple label.',
        'li10' => 'Add <code>ItemMedia</code> when the row needs an icon, an avatar or an image.',
        'li11' => 'Add <code>ItemDescription</code> when the row needs a short explanation.',
        'li12' => 'Add <code>ItemActions</code> when the row needs buttons, badges or a trailing icon.',
        'li13' => 'Add <code>ItemHeader</code> and <code>ItemFooter</code> only when the record has metadata that spans the whole row, such as a status badge or a timestamp.',
        'p20' => 'Avoid putting everything into one row. If a record needs many columns of data, use Table. If it needs its own sections and padding, use Card.',
        'h215' => 'Creating your own variants',
        'p21' => 'You do not need to change the library to create new kinds of rows. Combine the available subcomponents and props. For example, a compact notification row can use size xs, a muted variant, an icon media and a badge in actions. A rich task row can use ItemHeader and ItemFooter. Keep the composition consistent across one list so rows align.',
        'p22' => 'Variants default, outline and muted change the border and background. Sizes default, sm and xs change spacing; default and sm use the same spacing, xs reduces it. Use xs only for dense menus or dropdowns.',
        'h216' => 'Using Item in a real application',
        'p23' => 'Render a list from application data with a Blade loop. Keep the data mapping in the controller or a view composer, then loop in the template. The example below uses a small array defined in the template for clarity.',
        'h217' => 'Common mistakes',
        'li14' => 'Nesting Item inside anything other than Item Group breaks list semantics. Put Item directly inside Item Group.',
        'li15' => 'Putting too much content in one row makes it unreadable. Split long records into several lines or use a Card.',
        'li16' => 'Using Item Actions for the main click target of a row. Item Actions is for secondary actions; make the whole row a link with href instead.',
        'li17' => 'Nesting a Button inside an Item that is rendered as an anchor. This produces invalid HTML. Keep Item as a div when it contains buttons.',
        'li18' => 'Using Item instead of Card for a self-contained surface with its own header, body and footer.',
        'li19' => 'Forgetting that Item Description clamps to two lines. Put long text in a separate block if it must all be visible.',
    ],
    'examples' => [
        'basic-items' => [
            'title' => 'Basic items',
            'description' => 'Combine Item Media, Item Content, Item Title, Item Description and Item Actions. Variants default, outline and muted change the border and background; size xs reduces padding for dense menus.',
            'note' => 'Item Group has role=&quot;list&quot;, so put Item elements directly inside it. Item Media variant icon sizes icons automatically; image variant crops images.',
        ],
        'projects-with-statuses' => [
            'title' => 'Projects with statuses',
            'description' => 'Each project is one Item. Status lives in Item Actions as a Badge; the meta line sits in Item Content. Use Item Group to keep spacing and list semantics consistent.',
            'note' => 'Long descriptions clamp to two lines because Item Description uses line-clamp-2. Add a max width to the group when the list lives in a narrow column.',
        ],
        'users-with-avatars-and-actions' => [
            'title' => 'Users with avatars and actions',
            'description' => 'Use Avatar inside Item Media for user rows. Put the name in Item Title and the email or role in Item Description. Secondary metadata such as a join date fits in Item Actions or a second line.',
            'note' => 'Item Media variant image assumes an img child and crops it to a square. For avatars, use the default media variant and place an Avatar inside it.',
        ],
        'files-with-type-icons-and-actions' => [
            'title' => 'Files with type icons and actions',
            'description' => 'Use Item Media variant icon for file type icons. Keep the file name in Item Title and size and date in Item Description or a separate span. Put download and more actions in Item Actions.',
            'note' => 'Item Media variant icon sets the icon size to size-4. Add a colour class to the icon when the file type needs emphasis.',
        ],
        'settings-with-switches' => [
            'title' => 'Settings with switches',
            'description' => 'Place the setting name in Item Title and the explanation in Item Description. Put the Switch in Item Actions and give it an id so it can be labelled by the title.',
            'note' => 'Switch is a real component with checked, disabled and size props. For a read-only row, replace the switch with a Badge or a chevron.',
        ],
        'grouped-items-with-separators' => [
            'title' => 'Grouped items with separators',
            'description' => 'Wrap several Item elements in Item Group. Insert Item Separator between logical sections. The group reduces the gap for sm and xs sized items automatically.',
            'note' => 'Item Group has role=&quot;list&quot;. Put Item elements directly inside it so the list semantics stay correct. Nested containers inside the group break that semantics.',
        ],
        'task-row-with-header-and-footer' => [
            'title' => 'Task row with header and footer',
            'description' => 'ItemHeader holds the title and a status badge. ItemFooter holds timestamps and secondary links. The main row carries the avatar, description and primary action.',
            'note' => 'ItemHeader and ItemFooter span the full width, so they always start a new line. Use them for metadata that belongs to the whole record, not to one column.',
        ],
        'no-media-and-media-variants' => [
            'title' => 'No media and media variants',
            'description' => 'The first row has no media. The other rows show Item Media variant icon, a default media wrapper with an Avatar, and variant image with a cropped img.',
            'note' => 'Item Media variant default is transparent and only provides alignment. Use it to wrap an avatar or a custom element without extra background.',
        ],
        'linked-rows-and-action-rows' => [
            'title' => 'Linked rows and action rows',
            'description' => 'The first two rows are anchors with a chevron. The third row is a div with a button in Item Actions. Tab to focus a linked row; the focus ring comes from Item itself.',
            'note' => 'Disabled state is not built in. Use aria-disabled and muted classes, or render the row as a div and disable the inner button.',
        ],
        'data-driven-list' => [
            'title' => 'Data-driven list',
            'description' => 'Define an array of records, then render one Item per record inside Item Group. Map each field to the right subcomponent.',
            'note' => 'For a large list, paginate the data and render the loop inside a scroll area. Item itself has no virtualisation.',
        ],
    ],
    'api' => [
        'x-ui::item' => [
            'description' => 'flexible row for records, settings or navigation targets.',
            'props' => [
                'variant' => 'default (transparent border), outline (border-border) or muted (transparent border, muted background).',
                'size' => 'default, sm or xs. default and sm use the same spacing; xs reduces padding and gap.',
                'href' => 'When set, renders an anchor instead of a div.',
                'as' => 'Set to &quot;a&quot; to force anchor rendering even without href. href is required for the link target.',
                'class' => 'Merged with the root classes.',
                'any attributes' => 'Passed to the root element.',
            ],
            'slots' => [
                'default' => 'Item Media, Item Content, Item Actions, Item Header and Item Footer.',
            ],
            'notes' => '<p class=&quot;font-medium text-foreground&quot;>Subcomponents</p>
      <ul class=&quot;mt-2 list-disc list-inside space-y-1&quot;>
        <li><code>x-ui::item-media</code> — prop <code>variant</code>: <code>default</code>, <code>icon</code> (icons default to size-4) or <code>image</code> (size-10, size-8 in sm, size-6 in xs, with object-cover).</li>
        <li><code>x-ui::item-content</code> — flex column; multiple content siblings become non-flexing after the first.</li>
        <li><code>x-ui::item-title</code> — single-line title with gap support for icons. <code>x-ui::item-description</code> — two-line muted description with link styling.</li>
        <li><code>x-ui::item-actions</code> — right-aligned action cluster. <code>x-ui::item-header</code> and <code>x-ui::item-footer</code> — full-width rows for metadata.</li>
        <li><code>x-ui::item-group</code> — wrapper with <code>role=&quot;list&quot;</code> and gaps (smaller for sm/xs data). <code>x-ui::item-separator</code> — prop <code>orientation</code> horizontal (default) or vertical.</li>
      </ul>
      <p class=&quot;mt-2&quot;>A11y: Item has no fixed role; Item Group provides <code>role=&quot;list&quot;</code>. Linked items are real anchors with focus ring and hover. Item itself is not a button: for clickable rows that are not navigation, add a button inside Item Actions or wrap the content in a button rather than putting click handlers on a div. Disabled state is not built in; use <code>aria-disabled</code> and muted classes.</p>
      <p class=&quot;mt-2&quot;>Limitations: there is no selected state, checkbox integration or expandable content. The hover background for anchors relies on the <code>[a]:hover:bg-muted</code> selector. Item is inline layout, not a floating panel, and is not portaled. Item Media image variant assumes an img child. Item size sm uses the same spacing as default.</p>',
        ],
        'x-ui::item-group' => [
            'description' => 'container for a list of Item elements.',
            'props' => [
                'class' => 'Merged with the root classes.',
                'any attributes' => 'Passed to the root element.',
            ],
            'slots' => [
                'default' => 'Item elements (and Item Separator between sections).',
            ],
            'notes' => '<p>Item Group renders a div with <code>role=&quot;list&quot;</code> and vertical gaps. The gap is smaller when items carry <code>data-size=&quot;sm&quot;</code> or <code>data-size=&quot;xs&quot;</code>. Put Item elements directly inside it to keep list semantics correct.</p>',
        ],
        'x-ui::item-separator' => [
            'description' => 'separator between Item elements or sections.',
            'props' => [
                'orientation' => 'horizontal or vertical.',
                'class' => 'Merged with the root classes.',
                'any attributes' => 'Passed to the root element.',
            ],
            'notes' => '<p>Item Separator renders a div with <code>role=&quot;separator&quot;</code>. Horizontal separators span the full width; vertical separators stretch to the height of their flex parent. Styling matches Separator.</p>',
        ],
        'x-ui::item-media' => [
            'description' => 'icon, avatar or image on the left of an Item.',
            'props' => [
                'variant' => 'default (transparent), icon (icons default to size-4) or image (size-10, size-8 in sm, size-6 in xs, with object-cover).',
                'class' => 'Merged with the root classes.',
                'any attributes' => 'Passed to the root element.',
            ],
            'slots' => [
                'default' => 'An icon, an avatar or an img element.',
            ],
            'notes' => '<p>Item Media aligns and shrinks correctly inside the row. With an Item Description present, it shifts down to align with the first line of text. Variant image assumes an img child and crops it to a square.</p>',
        ],
        'x-ui::item-content' => [
            'description' => 'main content column of an Item.',
            'props' => [
                'class' => 'Merged with the root classes.',
                'any attributes' => 'Passed to the root element.',
            ],
            'slots' => [
                'default' => 'Item Title and Item Description (and other content).',
            ],
            'notes' => '<p>Item Content is a flex column that grows to fill available space. When several Item Content siblings exist, only the first grows; the rest stay at their content width. The gap shrinks for xs sized items.</p>',
        ],
        'x-ui::item-title' => [
            'description' => 'title line of an Item.',
            'props' => [
                'class' => 'Merged with the root classes.',
                'any attributes' => 'Passed to the root element.',
            ],
            'slots' => [
                'default' => 'Text or inline elements.',
            ],
            'notes' => '<p>Item Title is a single-line element with line-clamp-1 and a small gap for inline icons. It is a styled div, not a heading; add your own heading structure when the row is a main page section.</p>',
        ],
        'x-ui::item-description' => [
            'description' => 'description line of an Item.',
            'props' => [
                'class' => 'Merged with the root classes.',
                'any attributes' => 'Passed to the root element.',
            ],
            'slots' => [
                'default' => 'Text, with links styled automatically.',
            ],
            'notes' => '<p>Item Description is a paragraph with line-clamp-2 and muted colour. Links inside it get an underline and a primary hover colour. The font size shrinks for xs sized items.</p>',
        ],
        'x-ui::item-actions' => [
            'description' => 'right-aligned action cluster of an Item.',
            'props' => [
                'class' => 'Merged with the root classes.',
                'any attributes' => 'Passed to the root element.',
            ],
            'slots' => [
                'default' => 'Buttons, badges, icons or metadata.',
            ],
            'notes' => '<p>Item Actions is a flex row aligned to the right. Place secondary actions there, such as buttons, badges or a trailing chevron. Keep the main navigation target on the Item itself, not inside this cluster.</p>',
        ],
        'x-ui::item-header' => [
            'description' => 'full-width header row of an Item.',
            'props' => [
                'class' => 'Merged with the root classes.',
                'any attributes' => 'Passed to the root element.',
            ],
            'slots' => [
                'default' => 'Title, badge or metadata spanning the whole row.',
            ],
            'notes' => '<p>Item Header spans the full width and wraps to its own line. Use it for a title and status that belong to the whole record. It is a flex row with space between its children.</p>',
        ],
        'x-ui::item-footer' => [
            'description' => 'full-width footer row of an Item.',
            'props' => [
                'class' => 'Merged with the root classes.',
                'any attributes' => 'Passed to the root element.',
            ],
            'slots' => [
                'default' => 'Timestamps, links or metadata spanning the whole row.',
            ],
            'notes' => '<p>Item Footer spans the full width and wraps to its own line. Use it for timestamps and secondary links that belong to the whole record.</p>',
        ],
    ],
];
