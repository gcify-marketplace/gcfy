<?php

// Fixed page options for the vendor pages (labels and pictures the frontend designed).
// The vendors and products themselves come from the database (App\Support\VendorPresenter).

return [

    // Picture tiles on /vendors/products. "matches" = product main tags or categories in that group.
    'vendor_category_tiles' => [
        ['label' => 'Print and Document Shops', 'slug' => 'printing', 'subtitle' => 'Orders print and binding documents', 'image' => 'images/vendor/categories/print.jpg', 'matches' => ['Printing & Document', 'Digital Services']],
        ['label' => 'Uniform and Tailoring', 'slug' => 'uniform', 'subtitle' => 'Custom school uniforms and sewing', 'image' => 'images/vendor/categories/uniform.jpg', 'matches' => ['Uniform', 'School Uniform']],
        ['label' => 'Tech and Repair Services', 'slug' => 'tech', 'subtitle' => 'Gadget repair and computer parts', 'image' => 'images/vendor/categories/tech.jpg', 'matches' => ['Tech Repair', 'Tech Gear', 'Tech Items']],
    ],

    // Quick-tag chips on /vendors. A vendor gets the tag when one of its products has one of these
    // main tags or categories.
    'directory_tags' => [
        'Printing' => ['Printing & Document'],
        'Clothes' => ['Uniform', 'School Uniform'],
    ],

];
