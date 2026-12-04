<?php

namespace App\Libraries;

/**
 * Site-wide settings, grouped into Studio tabs. Each tab is stored as one row in `settings`
 * (key = tab key, value = JSON). Navigation is its own screen but is stored the same way.
 */
class SettingsSchema
{
    public static function tabs(): array
    {
        $link = static fn (string $label, string $url): array => ['label' => $label, 'url' => $url];

        return [
            'layout' => [
                'label' => 'Header & footer',
                'intro' => 'The logo, brand name, closing call-to-action band and footer copy shown on every page. Menu links live in Navigation.',
                'fields' => [
                    ['key' => 'logo', 'type' => 'image', 'label' => 'Logo', 'help' => 'Square logo shown at 34 × 34 px in the header.', 'nofocus' => true],
                    ['key' => 'brand_name', 'type' => 'text', 'label' => 'Brand name (bold part)'],
                    ['key' => 'brand_suffix', 'type' => 'text', 'label' => 'Brand name (light part)'],
                    ['key' => 'email', 'type' => 'email', 'label' => 'Public email address', 'help' => 'Shown in the mobile menu, the footer button and the service “Talk to our team” box.'],
                    ['key' => 'menu_label', 'type' => 'text', 'label' => 'Mobile menu button'],
                    ['key' => 'close_label', 'type' => 'text', 'label' => 'Mobile menu close button'],
                    ['key' => 'skip_label', 'type' => 'text', 'label' => '“Skip to content” link (keyboard users)'],
                    ['key' => 'cta_show', 'type' => 'toggle', 'label' => 'Show the lime call-to-action band above the footer', 'help' => 'It never shows on pages that contain a Contact form section, or on the “page not found” screen.'],
                    ['key' => 'cta_eyebrow', 'type' => 'text', 'label' => 'Call-to-action small label'],
                    ['key' => 'cta_title', 'type' => 'heading', 'label' => 'Call-to-action heading', 'help' => 'Wrap words in *asterisks* for the highlight colour. Press Enter for a new line.'],
                    ['key' => 'cta_links', 'type' => 'list', 'label' => 'Call-to-action buttons', 'item' => 'Button', 'summary' => 'label', 'fields' => [
                        ['key' => 'label', 'type' => 'text', 'label' => 'Label'],
                        ['key' => 'url', 'type' => 'text', 'label' => 'Link'],
                    ]],
                    ['key' => 'footer_title', 'type' => 'heading', 'label' => 'Footer heading', 'help' => 'Wrap words in *asterisks* for the lime highlight. Press Enter for a new line.'],
                    ['key' => 'footer_email_show', 'type' => 'toggle', 'label' => 'Show the email button under the footer heading'],
                    ['key' => 'copyright', 'type' => 'text', 'label' => 'Copyright line', 'help' => '{year} is replaced with the current year.'],
                    ['key' => 'staff_link', 'type' => 'link', 'label' => 'Staff login link (leave the label empty to hide it)'],
                    ['key' => 'wordmark', 'type' => 'text', 'label' => 'Large wordmark at the very bottom'],
                ],
                'defaults' => [
                    'logo' => ['src' => 'assets/media/Norsworthy-Logo-1.png', 'alt' => 'Norsworthy Farms', 'focus' => 'center'],
                    'brand_name' => 'Norsworthy', 'brand_suffix' => ' Farms',
                    'email' => 'info@norsworthy.com.ng',
                    'menu_label' => 'Menu', 'close_label' => 'Close', 'skip_label' => 'Skip to content',
                    'cta_show' => true,
                    'cta_eyebrow' => 'Get in touch',
                    'cta_title' => "Let’s grow\n*something lasting.*",
                    'cta_links' => [
                        $link('Buy palm oil', '/contact?type=Bulk palm oil'),
                        $link('Order seedlings', '/contact?type=Seedlings'),
                        $link('Partner or invest', '/contact?type=Partnership / investment'),
                    ],
                    'footer_title' => "Growing quality.\n*Creating value.*",
                    'footer_email_show' => true,
                    'copyright' => '© {year} Norsworthy Farms. All rights reserved.',
                    'staff_link' => $link('Staff login', '/admin/login'),
                    'wordmark' => 'Norsworthy',
                ],
            ],
            'detail' => [
                'label' => 'Detail pages',
                'intro' => 'Wording used on the individual service, project and news pages. The content itself comes from each item in Pages & posts.',
                'fields' => [
                    ['key' => 'crumb_home', 'type' => 'text', 'label' => 'First breadcrumb (all inner pages)'],
                    ['key' => 'services_crumb', 'type' => 'link', 'label' => 'Services breadcrumb'],
                    ['key' => 'offer_title', 'type' => 'text', 'label' => 'Service: “What we offer” heading'],
                    ['key' => 'for_title', 'type' => 'text', 'label' => 'Service: “Who it’s for” heading'],
                    ['key' => 'aside_title', 'type' => 'text', 'label' => 'Service: side box heading', 'help' => '{service} is replaced with the service name in lower case.'],
                    ['key' => 'aside_text', 'type' => 'textarea', 'label' => 'Service: side box text'],
                    ['key' => 'aside_email', 'type' => 'text', 'label' => 'Service: words before the email address'],
                    ['key' => 'other_title', 'type' => 'text', 'label' => 'Service: “Other services” heading'],
                    ['key' => 'projects_crumb', 'type' => 'link', 'label' => 'Projects breadcrumb'],
                    ['key' => 'project_eyebrow', 'type' => 'text', 'label' => 'Project: small label', 'help' => '{category} is replaced with the project category.'],
                    ['key' => 'fact_category', 'type' => 'text', 'label' => 'Project: “Category” fact label'],
                    ['key' => 'fact_status', 'type' => 'text', 'label' => 'Project: “Status” fact label'],
                    ['key' => 'fact_location', 'type' => 'text', 'label' => 'Project: “Location” fact label'],
                    ['key' => 'highlights_title', 'type' => 'text', 'label' => 'Project: highlights heading'],
                    ['key' => 'next_label', 'type' => 'text', 'label' => 'Project: “Next project” label'],
                    ['key' => 'news_crumb', 'type' => 'link', 'label' => 'News breadcrumb'],
                    ['key' => 'read_time', 'type' => 'text', 'label' => 'Article: reading time', 'help' => '{minutes} is replaced automatically.'],
                    ['key' => 'share_label', 'type' => 'text', 'label' => 'Article: share label'],
                    ['key' => 'copy_label', 'type' => 'text', 'label' => 'Article: copy link button'],
                    ['key' => 'copied_label', 'type' => 'text', 'label' => 'Article: after copying'],
                    ['key' => 'share_links', 'type' => 'list', 'label' => 'Article: share buttons', 'item' => 'Button', 'summary' => 'label', 'help' => '{url} and {title} are replaced with the article address and title.', 'fields' => [
                        ['key' => 'label', 'type' => 'text', 'label' => 'Label'],
                        ['key' => 'url', 'type' => 'text', 'label' => 'Link'],
                    ]],
                    ['key' => 'more_title', 'type' => 'text', 'label' => 'Article: “More news” heading'],
                    ['key' => 'all_news', 'type' => 'link', 'label' => 'Article: link to all news'],
                ],
                'defaults' => [
                    'crumb_home' => 'Home',
                    'services_crumb' => $link('What we do', '/services'),
                    'offer_title' => 'What we offer', 'for_title' => 'Who it’s for',
                    'aside_title' => 'Talk to our team about {service}',
                    'aside_text' => 'Tell us what you need and when. We reply within one business day.',
                    'aside_email' => 'Or email', 'other_title' => 'Other services',
                    'projects_crumb' => $link('Projects', '/projects'),
                    'project_eyebrow' => '{category} project',
                    'fact_category' => 'Category', 'fact_status' => 'Status', 'fact_location' => 'Location',
                    'highlights_title' => 'Highlights', 'next_label' => 'Next project',
                    'news_crumb' => $link('News', '/news'),
                    'read_time' => '{minutes} min read',
                    'share_label' => 'Share', 'copy_label' => 'Copy link', 'copied_label' => 'Link copied ✓',
                    'share_links' => [
                        $link('LinkedIn', 'https://www.linkedin.com/sharing/share-offsite/?url={url}'),
                        $link('WhatsApp', 'https://wa.me/?text={title}%20{url}'),
                    ],
                    'more_title' => 'More news', 'all_news' => $link('All news →', '/news'),
                ],
            ],
            'enquiries' => [
                'label' => 'Enquiries',
                'intro' => 'Where contact-form messages are emailed. Every message is also saved in Enquiries.',
                'fields' => [
                    ['key' => 'recipient', 'type' => 'email', 'label' => 'Default recipient', 'help' => 'Used when a topic in the Contact form section has no “Send to” address. Emails are only sent when the server’s mail settings are configured.'],
                ],
                'defaults' => ['recipient' => 'info@norsworthy.com.ng'],
            ],
            'errors' => [
                'label' => 'Page not found',
                'intro' => 'Shown when a visitor opens an address that does not exist.',
                'fields' => [
                    ['key' => 'code', 'type' => 'text', 'label' => 'Small label'],
                    ['key' => 'title', 'type' => 'heading', 'label' => 'Heading', 'help' => 'Wrap words in *asterisks* for the highlight colour.'],
                    ['key' => 'button', 'type' => 'link', 'label' => 'Button'],
                    ['key' => 'page_title', 'type' => 'text', 'label' => 'Browser tab title'],
                ],
                'defaults' => ['code' => '404', 'title' => 'This page has moved on.', 'button' => $link('Back to home', '/'), 'page_title' => 'Page not found'],
            ],
            'seo' => [
                'label' => 'Search & sharing',
                'intro' => 'Defaults used when a page or item has no SEO title or description of its own.',
                'fields' => [
                    ['key' => 'site_name', 'type' => 'text', 'label' => 'Site name', 'help' => 'Added after each page title in the browser tab, e.g. “About — Norsworthy Farms”.'],
                    ['key' => 'separator', 'type' => 'text', 'label' => 'Title separator'],
                    ['key' => 'description', 'type' => 'textarea', 'label' => 'Default search description', 'rows' => 3],
                    ['key' => 'share_image', 'type' => 'image', 'label' => 'Default sharing image', 'nofocus' => true],
                ],
                'defaults' => [
                    'site_name' => 'Norsworthy Farms', 'separator' => ' — ',
                    'description' => 'Norsworthy Farms — responsible oil palm cultivation, processing and quality products.',
                    'share_image' => ['src' => 'assets/media/palm-plantation.jpg', 'alt' => 'Oil palm plantation', 'focus' => 'center'],
                ],
            ],
        ];
    }

    public static function navigation(): array
    {
        $link = static fn (string $label, string $url): array => ['label' => $label, 'url' => $url];

        return [
            'label' => 'Navigation',
            'fields' => [
                ['key' => 'header', 'type' => 'list', 'label' => 'Header menu', 'item' => 'Menu link', 'summary' => 'label', 'help' => 'Shown in the header on wide screens and, numbered, in the mobile menu.', 'fields' => [
                    ['key' => 'label', 'type' => 'text', 'label' => 'Label'],
                    ['key' => 'url', 'type' => 'text', 'label' => 'Link', 'help' => 'A page address such as /about, or a full web address.'],
                ]],
                ['key' => 'button', 'type' => 'link', 'label' => 'Header button (lime)', 'help' => 'Also added as the last item of the mobile menu.'],
                ['key' => 'footer', 'type' => 'list', 'label' => 'Footer columns', 'item' => 'Column', 'summary' => 'title', 'fields' => [
                    ['key' => 'title', 'type' => 'text', 'label' => 'Column title'],
                    ['key' => 'source', 'type' => 'select', 'label' => 'Fill this column with', 'options' => ['' => 'The links below', 'service' => 'All published services (automatic)', 'project' => 'All published projects (automatic)']],
                    ['key' => 'links', 'type' => 'list', 'label' => 'Links', 'item' => 'Link', 'summary' => 'label', 'fields' => [
                        ['key' => 'label', 'type' => 'text', 'label' => 'Label'],
                        ['key' => 'url', 'type' => 'text', 'label' => 'Link'],
                    ]],
                ]],
            ],
            'defaults' => [
                'header' => [$link('About', '/about'), $link('What we do', '/services'), $link('Projects', '/projects'), $link('Partnerships', '/partnerships'), $link('News', '/news')],
                'button' => $link('Contact us', '/contact'),
                'footer' => [
                    ['title' => 'Company', 'source' => '', 'links' => [$link('About', '/about'), $link('Projects', '/projects'), $link('Partnerships', '/partnerships'), $link('News', '/news')]],
                    ['title' => 'Services', 'source' => 'service', 'links' => []],
                    ['title' => 'Contact', 'source' => '', 'links' => [$link('info@norsworthy.com.ng', 'mailto:info@norsworthy.com.ng'), $link('Send an enquiry', '/contact'), $link('Nigeria', '/contact')]],
                ],
            ],
        ];
    }

    /** Fields for the collection-specific part of a content item (stored in content_items.fields). */
    public static function collectionFields(): array
    {
        return [
            'service' => [
                ['key' => 'audience', 'type' => 'text', 'label' => 'Who it’s for (short label)', 'help' => 'e.g. “For refiners & food manufacturers”. Shown above the title.'],
                ['key' => 'lead', 'type' => 'textarea', 'label' => 'Lead sentence', 'help' => 'Large opening sentence on the service page and in the services list.'],
                ['key' => 'points', 'type' => 'list', 'label' => 'What we offer', 'item' => 'Point', 'summary' => 'text', 'fields' => [['key' => 'text', 'type' => 'text', 'label' => 'Point']]],
                ['key' => 'for_who', 'type' => 'list', 'label' => 'Who it’s for (tags)', 'item' => 'Tag', 'summary' => 'text', 'fields' => [['key' => 'text', 'type' => 'text', 'label' => 'Tag']]],
                ['key' => 'cta', 'type' => 'text', 'label' => 'Enquiry button label', 'help' => 'e.g. “Request a quote”.'],
                ['key' => 'topic', 'type' => 'text', 'label' => 'Enquiry topic to pre-select', 'help' => 'Must match a topic in the Contact form section, e.g. “Seedlings”.'],
            ],
            'project' => [
                ['key' => 'status', 'type' => 'text', 'label' => 'Status', 'help' => 'e.g. “Operational” or “In progress”.'],
                ['key' => 'location', 'type' => 'text', 'label' => 'Location'],
                ['key' => 'highlights', 'type' => 'list', 'label' => 'Highlights', 'item' => 'Highlight', 'summary' => 'text', 'fields' => [['key' => 'text', 'type' => 'text', 'label' => 'Highlight']]],
                ['key' => 'gallery', 'type' => 'list', 'label' => 'Gallery', 'item' => 'Photo', 'summary' => 'image', 'fields' => [['key' => 'image', 'type' => 'image', 'label' => 'Photo']]],
            ],
            'post' => [],
        ];
    }
}
