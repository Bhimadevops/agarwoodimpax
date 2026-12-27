<?php
/**
 * Describes every "list of things" the admin can manage.
 * admin/crud.php renders list / add / edit / delete / reorder from this.
 *
 * field = [column, label, type, options]
 * types: text | textarea | image | bool | select
 */
return [
    'team' => [
        'table' => 'team',
        'title' => 'Team Members',
        'singular' => 'team member',
        'intro' => 'People shown in the Team section, with the designation under each name.',
        'icon' => 'users',
        'order' => 'sort_order ASC, id ASC',
        'title_col' => 'name',
        'fields' => [
            ['name', 'Full name', 'text', ['required' => true, 'placeholder' => 'e.g. Dr. Jane Doe']],
            ['designation', 'Designation', 'text', ['required' => true, 'placeholder' => 'e.g. Global Business Marketing Head', 'help' => 'Shown under the name.']],
            ['bio', 'Short bio', 'textarea', ['rows' => 4, 'help' => 'One or two sentences. About 120 characters looks best.']],
            ['photo', 'Photo', 'image', ['dir' => 'team', 'width' => 900, 'help' => 'Portrait photo, face centred. JPG, PNG or WebP up to 8 MB. Shown in black & white and turns to colour on hover.']],
            ['active', 'Show on website', 'bool', []],
        ],
        'list' => [
            ['photo', '', 'thumb'],
            ['name', 'Name', 'title'],
            ['designation', 'Designation', 'text'],
            ['active', 'Visible', 'bool'],
        ],
    ],

    'products' => [
        'table' => 'products',
        'title' => 'Care Range Products',
        'singular' => 'product line',
        'intro' => 'The product tiles in the “OUDH care range” section.',
        'icon' => 'box',
        'order' => 'sort_order ASC, id ASC',
        'title_col' => 'title',
        'fields' => [
            ['title', 'Product name', 'text', ['required' => true]],
            ['description', 'Description', 'textarea', ['rows' => 3]],
            ['bullets', 'Variants (one per line)', 'textarea', ['rows' => 5, 'help' => 'Each line becomes a bullet point.']],
            ['note', 'Small note', 'text', ['placeholder' => 'e.g. 100 g · No parabens · No SLS']],
            ['image', 'Product image', 'image', ['dir' => 'products', 'width' => 1400, 'help' => 'Landscape image, about 1200 × 1000 px.']],
            ['active', 'Show on website', 'bool', []],
        ],
        'list' => [
            ['image', '', 'thumb'],
            ['title', 'Product', 'title'],
            ['note', 'Note', 'text'],
            ['active', 'Visible', 'bool'],
        ],
    ],

    'gallery' => [
        'table' => 'gallery',
        'title' => 'Gallery',
        'singular' => 'photo',
        'intro' => 'Photos on the Gallery page. Each one shows its title and explanation under the picture.',
        'icon' => 'image',
        'order' => 'sort_order ASC, id ASC',
        'title_col' => 'title',
        'fields' => [
            ['title', 'Title', 'text', ['required' => true, 'placeholder' => 'e.g. Forest at Panbang']],
            ['caption', 'What the photo shows', 'textarea', ['rows' => 3, 'help' => 'One or two sentences: the place, the people, and why it matters to a buyer.']],
            ['category', 'Category', 'select', ['choices' => ['Forest' => 'Forest', 'People' => 'People', 'Products' => 'Products', 'Events' => 'Events'], 'help' => 'Used by the filter buttons.']],
            ['image', 'Photo', 'image', ['dir' => 'gallery', 'width' => 1600, 'help' => 'JPG, PNG or WebP up to 8 MB. Ask people in the photo for permission before you publish it.']],
            ['active', 'Show on website', 'bool', []],
        ],
        'list' => [
            ['image', '', 'thumb'],
            ['title', 'Photo', 'title'],
            ['category', 'Category', 'text'],
            ['active', 'Visible', 'bool'],
        ],
    ],

    'origins' => [
        'table' => 'origins',
        'title' => 'Oudh Oil Origins',
        'singular' => 'origin',
        'intro' => 'The clickable origin tabs (Hindi, Cambodi, Assam, Borneo…) in the Pure Oudh Oil feature.',
        'icon' => 'drop',
        'order' => 'sort_order ASC, id ASC',
        'title_col' => 'name',
        'fields' => [
            ['name', 'Origin name', 'text', ['required' => true]],
            ['description', 'Aroma profile', 'text', ['placeholder' => 'e.g. Deep, smoky, leathery', 'help' => 'A few words describing the scent.']],
            ['active', 'Show on website', 'bool', []],
        ],
        'list' => [
            ['name', 'Origin', 'title'],
            ['description', 'Aroma profile', 'text'],
            ['active', 'Visible', 'bool'],
        ],
    ],

    'credentials' => [
        'table' => 'credentials',
        'title' => 'Credentials',
        'singular' => 'credential',
        'intro' => 'Government registrations and permits listed in the Certificates section.',
        'icon' => 'shield',
        'order' => 'sort_order ASC, id ASC',
        'title_col' => 'title',
        'fields' => [
            ['title', 'Credential name', 'text', ['required' => true, 'placeholder' => 'e.g. GST Registration']],
            ['issuer', 'Issuing authority (small line above)', 'text', ['required' => true, 'placeholder' => 'e.g. Government of India · GST']],
            ['grp', 'Country group', 'select', ['choices' => ['in' => 'India', 'bt' => 'Bhutan', 'ot' => 'Other / International'], 'help' => 'Used by the India / Bhutan filter buttons.']],
            ['details', 'Details (one per line: Label | Value)', 'textarea', ['rows' => 6, 'placeholder' => "GSTIN | 36AAYCA4993P1ZE\nType | Regular", 'help' => 'Use a vertical bar | between label and value. 3–4 lines look best.']],
            ['active', 'Show on website', 'bool', []],
        ],
        'list' => [
            ['title', 'Credential', 'title'],
            ['issuer', 'Authority', 'text'],
            ['grp', 'Group', 'group'],
            ['active', 'Visible', 'bool'],
        ],
    ],
];
