<?php

// Shared link data for overlays, sidebar, and footer.
// Each surface selects the group(s) it needs in its own order. Labels and
// hrefs match the previous hardcoded copies 1:1.
return [
    'quick' => [
        ['label' => 'Products', 'href' => 'products.index'],
        ['label' => 'About Us', 'href' => 'about'],
        ['label' => 'Academic Integrity', 'href' => 'academic-integrity'],
    ],
    'support' => [
        ['label' => 'Contact Support', 'href' => null],
        ['label' => 'Terms & Agreement', 'href' => 'about.terms'],
        ['label' => 'Privacy Policy', 'href' => 'about.privacy'],
        ['label' => 'Cookie Settings', 'href' => 'about.cookie-settings'],
    ],
    'help' => [
        ['label' => 'Help Center', 'href' => 'support.help-center'],
        ['label' => 'Customer Support', 'href' => 'support.customer-support'],
        ['label' => 'Contact Us', 'href' => 'support.contact'],
    ],
    'account' => [
        ['label' => 'My Profile', 'href' => 'profile.edit', 'auth' => true],
        ['label' => 'Dashboard', 'href' => 'dashboard', 'auth' => true],
        ['label' => 'Log In', 'href' => 'login', 'guest' => true],
        ['label' => 'Register', 'href' => 'register', 'guest' => true],
        ['label' => 'Cart', 'href' => 'cart.index'],
    ],
    'information' => [
        ['label' => 'About Us', 'href' => 'about'],
        ['label' => 'Academic Integrity', 'href' => 'academic-integrity'],
        ['label' => 'Blog', 'href' => 'blog'],
        ['label' => 'Legal', 'href' => 'about.legal'],
        ['label' => 'Terms', 'href' => 'about.terms'],
        ['label' => 'Privacy Policy', 'href' => 'about.privacy'],
        ['label' => 'Cookie Settings', 'href' => 'about.cookie-settings'],
        ['label' => 'Cookie Statement', 'href' => 'about.cookie-statement'],
        ['label' => 'Copyright & DSA', 'href' => 'about.copyright'],
    ],
    'support_rail' => [
        ['label' => 'Customer Support', 'href' => 'support.customer-support'],
        ['label' => 'Contact Us', 'href' => 'support.contact'],
        ['label' => 'Help Center', 'href' => 'support.help-center'],
    ],
];
