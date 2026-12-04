<?php

namespace App\Libraries;

/**
 * The section ("block") types the public Norsworthy design can draw.
 *
 * Each type declares its Studio fields, the design's own content as defaults,
 * an optional collection `source`, and is rendered by
 * app/Views/site/norsworthy/blocks/<type>.php.
 *
 * Field types: text, textarea, heading (supports *asterisks* and line breaks),
 * html, number, toggle, select, email, link {label,url}, image {src,alt,focus},
 * list (repeating items with their own fields).
 */
class BlockLibrary
{
    public const GROUP = 'Norsworthy design';
    public const DESIGN = 'norsworthy';

    public const IMAGE_FOCUS = [
        'center' => 'Centre', 'top' => 'Top', 'bottom' => 'Bottom', 'left' => 'Left', 'right' => 'Right',
        'top left' => 'Top left', 'top right' => 'Top right', 'bottom left' => 'Bottom left', 'bottom right' => 'Bottom right',
    ];

    public const COLLECTIONS = [
        'service' => ['label' => 'Services', 'tab' => 'services', 'path' => 'services'],
        'project' => ['label' => 'Projects', 'tab' => 'projects', 'path' => 'projects'],
        'post' => ['label' => 'News', 'tab' => 'news', 'path' => 'news'],
    ];

    private static ?array $types = null;

    public static function types(): array
    {
        if (self::$types !== null) {
            return self::$types;
        }

        $img = static fn (string $file, string $alt, string $focus = 'center'): array => ['src' => 'assets/media/' . $file, 'alt' => $alt, 'focus' => $focus];
        $link = static fn (string $label, string $url): array => ['label' => $label, 'url' => $url];
        $heading = static fn (string $key = 'title', string $label = 'Heading'): array => ['key' => $key, 'type' => 'heading', 'label' => $label, 'help' => 'Wrap words in *asterisks* for the highlight colour. Press Enter for a new line.'];
        $eyebrow = static fn (string $label = 'Small label above the heading'): array => ['key' => 'eyebrow', 'type' => 'text', 'label' => $label];

        return self::$types = [
            'home_hero' => [
                'label' => 'Home hero slideshow',
                'description' => 'Full-screen photo slideshow with the opening headline, intro and two buttons.',
                'summary' => 'title',
                'fields' => [
                    ['key' => 'badge', 'type' => 'text', 'label' => 'Badge text'],
                    $heading('title', 'Headline') + ['help' => 'Each line animates in on its own. Wrap words in *asterisks* for the light-lime highlight.'],
                    ['key' => 'intro', 'type' => 'textarea', 'label' => 'Intro text'],
                    ['key' => 'primary', 'type' => 'link', 'label' => 'Main button (lime)'],
                    ['key' => 'secondary', 'type' => 'link', 'label' => 'Second button (outline)'],
                    ['key' => 'interval', 'type' => 'number', 'label' => 'Seconds per slide', 'min' => 2, 'max' => 30, 'step' => 0.5],
                    ['key' => 'slides', 'type' => 'list', 'label' => 'Slides', 'item' => 'Slide', 'summary' => 'label', 'fields' => [
                        ['key' => 'image', 'type' => 'image', 'label' => 'Photo'],
                        ['key' => 'label', 'type' => 'text', 'label' => 'Label under the progress bar'],
                    ]],
                ],
                'defaults' => [
                    'badge' => 'Nigerian oil palm · Nursery to mill',
                    'title' => "Rooted in care.\n*Built for growth.*",
                    'intro' => 'Responsible oil palm cultivation and processing — turning agricultural potential into dependable supply and lasting value.',
                    'primary' => $link('Buy palm oil', '/contact?type=Bulk palm oil'),
                    'secondary' => $link('Partner with us', '/partnerships'),
                    'interval' => 6.5,
                    'slides' => [
                        ['image' => $img('palm-plantation.jpg', 'Rows of mature oil palms on a Norsworthy estate'), 'label' => 'Estate'],
                        ['image' => $img('banner1.jpg', 'Processing equipment at the Norsworthy palm oil mill'), 'label' => 'Mill'],
                        ['image' => $img('farm.png', 'Young oil palm seedlings in the Norsworthy nursery'), 'label' => 'Nursery'],
                    ],
                ],
            ],

            'marquee' => [
                'label' => 'Scrolling word band',
                'description' => 'Tilted lime band with words scrolling across, alternating plain and italic.',
                'summary' => 'words',
                'fields' => [
                    ['key' => 'words', 'type' => 'list', 'label' => 'Words', 'item' => 'Word', 'summary' => 'text', 'fields' => [
                        ['key' => 'text', 'type' => 'text', 'label' => 'Word or phrase'],
                    ]],
                    ['key' => 'speed', 'type' => 'number', 'label' => 'Seconds for one full loop', 'min' => 10, 'max' => 120, 'step' => 1],
                    ['key' => 'overlap', 'type' => 'toggle', 'label' => 'Overlap the section above (use straight after the home hero)'],
                ],
                'defaults' => [
                    'words' => array_map(static fn ($w) => ['text' => $w], ['Crude palm oil', 'High-breed seedlings', 'Technical palm oil', 'Nursery', 'Estate', 'Mill', 'Market']),
                    'speed' => 38,
                    'overlap' => true,
                ],
            ],

            'journey' => [
                'label' => 'Seed-to-supply journey',
                'description' => 'Sticky section that scrolls a row of coloured stage panels sideways as visitors scroll down.',
                'summary' => 'title',
                'fields' => [
                    $eyebrow(), $heading(),
                    ['key' => 'intro', 'type' => 'textarea', 'label' => 'Intro text'],
                    ['key' => 'link', 'type' => 'link', 'label' => 'Link after the intro'],
                    ['key' => 'panels', 'type' => 'list', 'label' => 'Stage panels', 'item' => 'Panel', 'summary' => 'title', 'help' => 'Panels take the design colours in turn: dark green, sand, green, lime.', 'fields' => [
                        ['key' => 'title', 'type' => 'text', 'label' => 'Stage name'],
                        ['key' => 'text', 'type' => 'textarea', 'label' => 'Text'],
                        ['key' => 'image', 'type' => 'image', 'label' => 'Photo (hidden on phones)'],
                        ['key' => 'link', 'type' => 'link', 'label' => 'Link'],
                    ]],
                ],
                'defaults' => [
                    'eyebrow' => '01 — Who we are',
                    'title' => 'From seed *to supply.*',
                    'intro' => 'A Nigerian agribusiness that runs every stage itself — so we can stand behind what we supply.',
                    'link' => $link('Our story →', '/about'),
                    'panels' => [
                        ['title' => 'Nursery', 'text' => 'High-breed seedlings raised for yield, disease resistance and early maturity.', 'image' => $img('farm.png', 'Oil palm seedlings growing in nursery bags'), 'link' => $link('Our seedlings', '/services/cultivation-of-high-breed-oil-palm-seedlings')],
                        ['title' => 'Estate', 'text' => 'Managed plantations, planted with our own seedlings and cared for with long-term stewardship.', 'image' => $img('palm-plantation.jpg', 'A managed oil palm plantation'), 'link' => $link('Our estates', '/projects/plantation-block')],
                        ['title' => 'Mill', 'text' => 'Sterilisation, threshing, extraction and quality checks under one roof.', 'image' => $img('banner1.jpg', 'Inside the Norsworthy palm oil mill'), 'link' => $link('The mill', '/projects/palm-oil-mill')],
                        ['title' => 'Market', 'text' => 'Crude and technical palm oil, supplied in bulk to refiners and industry.', 'image' => $img('palm_oil.jpg', 'Bottled red palm oil'), 'link' => $link('Our products', '/services/processing-of-crude-palm-oil')],
                    ],
                ],
            ],

            'services_showcase' => [
                'label' => 'Services showcase',
                'description' => 'Expanding photo panels, one per service. Panels come from the Services collection.',
                'summary' => 'title',
                'source' => 'service',
                'fields' => [
                    $eyebrow(), $heading(),
                    ['key' => 'button', 'type' => 'link', 'label' => 'Button beside the heading'],
                    ['key' => 'limit', 'type' => 'number', 'label' => 'How many services to show', 'min' => 1, 'max' => 6, 'step' => 1],
                ],
                'defaults' => [
                    'eyebrow' => '02 — What we do',
                    'title' => "Three ways to\n*work with us.*",
                    'button' => $link('All services ↗', '/services'),
                    'limit' => 3,
                ],
            ],

            'projects_rail' => [
                'label' => 'Projects carousel',
                'description' => 'Sideways-scrolling project cards with arrows. Cards come from the Projects collection.',
                'summary' => 'title',
                'source' => 'project',
                'fields' => [
                    $eyebrow(), $heading(),
                    ['key' => 'more', 'type' => 'link', 'label' => 'Last lime card', 'help' => 'Press Enter in the label to break it over two lines.'],
                    ['key' => 'prev_label', 'type' => 'text', 'label' => 'Screen-reader label for the left arrow'],
                    ['key' => 'next_label', 'type' => 'text', 'label' => 'Screen-reader label for the right arrow'],
                    ['key' => 'limit', 'type' => 'number', 'label' => 'How many projects to show', 'min' => 1, 'max' => 12, 'step' => 1],
                ],
                'defaults' => [
                    'eyebrow' => '03 — Projects',
                    'title' => "Milestones\n*in the field.*",
                    'more' => $link("See all\nprojects", '/projects'),
                    'prev_label' => 'Previous', 'next_label' => 'Next',
                    'limit' => 6,
                ],
            ],

            'page_header' => [
                'label' => 'Page header',
                'description' => 'Rounded photo header with breadcrumb, small label, page title and intro.',
                'summary' => 'title',
                'fields' => [
                    ['key' => 'crumb', 'type' => 'text', 'label' => 'Breadcrumb label', 'help' => 'Leave empty to use the page title.'],
                    $eyebrow(), $heading('title', 'Page title'),
                    ['key' => 'intro', 'type' => 'textarea', 'label' => 'Intro'],
                    ['key' => 'image', 'type' => 'image', 'label' => 'Background photo'],
                ],
                'defaults' => [
                    'crumb' => '', 'eyebrow' => 'About Norsworthy',
                    'title' => 'A focused agribusiness creating enduring value from oil palm.',
                    'intro' => 'Sustainable cultivation and processing, from high-breed seedlings to carefully processed palm oil.',
                    'image' => $img('about.jpg', 'Norsworthy Farms team on the estate'),
                ],
            ],

            'story' => [
                'label' => 'Story (heading + text)',
                'description' => 'Two columns: heading with the bar motif on the left, paragraphs on the right.',
                'summary' => 'title',
                'fields' => [
                    $eyebrow(), $heading(),
                    ['key' => 'body', 'type' => 'textarea', 'label' => 'Text', 'rows' => 8, 'help' => 'Leave an empty line between paragraphs.'],
                    ['key' => 'show_bars', 'type' => 'toggle', 'label' => 'Show the five-bar motif under the heading'],
                ],
                'defaults' => [
                    'eyebrow' => 'Our story',
                    'title' => 'Growing with *purpose.*',
                    'body' => "Norsworthy Farms is a Nigerian agribusiness focused on sustainable oil palm cultivation and processing. We combine practical field knowledge, responsible stewardship and efficient operations to supply dependable palm products.\n\nFrom high-breed seedlings to carefully processed crude palm oil, our work is centred on quality, traceability and long-term relationships — with the buyers who rely on our oil, the farmers who plant our seedlings and the communities we work alongside.\n\nBecause we manage every stage ourselves, we can stand behind what we supply.",
                    'show_bars' => true,
                ],
            ],

            'stage_cards' => [
                'label' => 'Photo cards on sand',
                'description' => 'Sand-coloured panel with a heading and a row of photo cards (the “Our approach” section).',
                'summary' => 'title',
                'fields' => [
                    $eyebrow(), $heading(),
                    ['key' => 'items', 'type' => 'list', 'label' => 'Cards', 'item' => 'Card', 'summary' => 'title', 'fields' => [
                        ['key' => 'image', 'type' => 'image', 'label' => 'Photo'],
                        ['key' => 'label', 'type' => 'text', 'label' => 'Small label'],
                        ['key' => 'title', 'type' => 'text', 'label' => 'Title'],
                        ['key' => 'text', 'type' => 'textarea', 'label' => 'Text'],
                    ]],
                ],
                'defaults' => [
                    'eyebrow' => 'Our approach',
                    'title' => 'Every stage, in our hands. *From seed to supply.*',
                    'items' => [
                        ['image' => $img('farm.png', 'Seedlings in the nursery'), 'label' => '01 · NURSERY', 'title' => 'Seedlings', 'text' => 'High-yield, disease-resistant, early-maturing stock.'],
                        ['image' => $img('palm-plantation.jpg', 'Managed plantation rows'), 'label' => '02 · ESTATE', 'title' => 'Cultivation', 'text' => 'Managed plantations with careful stewardship of land.'],
                        ['image' => $img('banner1.jpg', 'The palm oil mill'), 'label' => '03 · MILL', 'title' => 'Processing', 'text' => 'Sterilisation, threshing, extraction and quality assurance.'],
                        ['image' => $img('palm_oil.jpg', 'Finished palm oil'), 'label' => '04 · MARKET', 'title' => 'Supply', 'text' => 'Crude and technical palm oil for refiners and industry.'],
                    ],
                ],
            ],

            'values' => [
                'label' => 'Values / principles',
                'description' => 'Heading on the left, numbered principles with top rules on the right.',
                'summary' => 'title',
                'fields' => [
                    $eyebrow(), $heading(),
                    ['key' => 'items', 'type' => 'list', 'label' => 'Principles', 'item' => 'Principle', 'summary' => 'title', 'fields' => [
                        ['key' => 'number', 'type' => 'text', 'label' => 'Number'],
                        ['key' => 'title', 'type' => 'text', 'label' => 'Title'],
                        ['key' => 'text', 'type' => 'textarea', 'label' => 'Text'],
                    ]],
                ],
                'defaults' => [
                    'eyebrow' => 'What we stand for',
                    'title' => 'Built for long-term relationships.',
                    'items' => [
                        ['number' => '01', 'title' => 'Quality', 'text' => 'Careful handling and checks at every stage, from nursery to dispatch.'],
                        ['number' => '02', 'title' => 'Traceability', 'text' => 'We know where our fruit comes from and how our oil was made.'],
                        ['number' => '03', 'title' => 'Stewardship', 'text' => 'Responsible use of land, water and by-products.'],
                        ['number' => '04', 'title' => 'Partnership', 'text' => 'Long-term relationships with buyers, farmers and communities.'],
                    ],
                ],
            ],

            'image_quote' => [
                'label' => 'Photo with statement',
                'description' => 'Wide rounded photo with a short statement over the darkened bottom edge.',
                'summary' => 'quote',
                'fields' => [
                    ['key' => 'image', 'type' => 'image', 'label' => 'Photo'],
                    ['key' => 'quote', 'type' => 'textarea', 'label' => 'Statement'],
                ],
                'defaults' => [
                    'image' => $img('banner2.jpg', 'Harvested fresh fruit bunches'),
                    'quote' => 'From seedling to finished product, quality guides every decision.',
                ],
            ],

            'services_list' => [
                'label' => 'Services list',
                'description' => 'Alternating photo-and-text rows, one per service, with their key points. Rows come from the Services collection.',
                'summary' => 'learn_more',
                'source' => 'service',
                'fields' => [
                    ['key' => 'learn_more', 'type' => 'text', 'label' => 'First button label'],
                    ['key' => 'limit', 'type' => 'number', 'label' => 'How many services to show (0 = all)', 'min' => 0, 'max' => 50, 'step' => 1],
                ],
                'defaults' => ['learn_more' => 'Learn more →', 'limit' => 0],
            ],

            'projects_grid' => [
                'label' => 'Projects grid with filters',
                'description' => 'Category filter chips and project cards. Cards and categories come from the Projects collection.',
                'summary' => 'read_more',
                'source' => 'project',
                'fields' => [
                    ['key' => 'all_label', 'type' => 'text', 'label' => '“Show all” filter label'],
                    ['key' => 'show_filters', 'type' => 'toggle', 'label' => 'Show category filters'],
                    ['key' => 'read_more', 'type' => 'text', 'label' => 'Card link text'],
                ],
                'defaults' => ['all_label' => 'All', 'show_filters' => true, 'read_more' => 'Read the project →'],
            ],

            'partner_models' => [
                'label' => 'Ways to partner grid',
                'description' => 'Heading over a ruled grid of partnership models.',
                'summary' => 'title',
                'fields' => [
                    $eyebrow(), $heading(),
                    ['key' => 'items', 'type' => 'list', 'label' => 'Models', 'item' => 'Model', 'summary' => 'title', 'fields' => [
                        ['key' => 'number', 'type' => 'text', 'label' => 'Number'],
                        ['key' => 'title', 'type' => 'text', 'label' => 'Title'],
                        ['key' => 'text', 'type' => 'textarea', 'label' => 'Text'],
                        ['key' => 'who', 'type' => 'text', 'label' => 'Who it’s for'],
                    ]],
                ],
                'defaults' => [
                    'eyebrow' => 'Ways to partner',
                    'title' => 'Shared growth across the value chain.',
                    'items' => [
                        ['number' => '01', 'title' => 'Investment', 'text' => 'Capital for estate expansion and processing capacity, with transparent reporting on progress.', 'who' => 'For investors & funds'],
                        ['number' => '02', 'title' => 'Outgrower programmes', 'text' => 'Seedlings, agronomy support and a dependable mill outlet for growers in our area.', 'who' => 'For smallholders & cooperatives'],
                        ['number' => '03', 'title' => 'Offtake & supply', 'text' => 'Contracted supply of crude and technical palm oil on agreed volumes and schedules.', 'who' => 'For buyers & industry'],
                        ['number' => '04', 'title' => 'Public & development partnerships', 'text' => 'Programmes that build rural jobs, skills and agricultural infrastructure.', 'who' => 'For government & agencies'],
                    ],
                ],
            ],

            'process_steps' => [
                'label' => 'Steps on dark green',
                'description' => 'Dark green panel with a heading and numbered steps under lime rules.',
                'summary' => 'title',
                'fields' => [
                    $eyebrow(), $heading(),
                    ['key' => 'items', 'type' => 'list', 'label' => 'Steps', 'item' => 'Step', 'summary' => 'title', 'fields' => [
                        ['key' => 'number', 'type' => 'text', 'label' => 'Number'],
                        ['key' => 'title', 'type' => 'text', 'label' => 'Title'],
                        ['key' => 'text', 'type' => 'textarea', 'label' => 'Text'],
                    ]],
                ],
                'defaults' => [
                    'eyebrow' => 'How we work together',
                    'title' => 'From first conversation to shared results.',
                    'items' => [
                        ['number' => '01', 'title' => 'Introductory conversation', 'text' => 'Tell us about your organisation and goals.'],
                        ['number' => '02', 'title' => 'Site visit', 'text' => 'See our nursery, estates and mill first-hand.'],
                        ['number' => '03', 'title' => 'Proposal & due diligence', 'text' => 'We agree scope, terms and the information you need.'],
                        ['number' => '04', 'title' => 'Agreement & reporting', 'text' => 'Clear milestones and regular updates throughout.'],
                    ],
                ],
            ],

            'news_list' => [
                'label' => 'News list',
                'description' => 'Latest article as a large feature, then category filters and article cards. Articles come from the News collection.',
                'summary' => 'read_more',
                'source' => 'post',
                'fields' => [
                    ['key' => 'show_featured', 'type' => 'toggle', 'label' => 'Show the newest article as a large feature'],
                    ['key' => 'latest_label', 'type' => 'text', 'label' => 'Feature label'],
                    ['key' => 'read_more', 'type' => 'text', 'label' => 'Feature link text'],
                    ['key' => 'show_filters', 'type' => 'toggle', 'label' => 'Show category filters'],
                    ['key' => 'all_label', 'type' => 'text', 'label' => '“Show all” filter label'],
                ],
                'defaults' => ['show_featured' => true, 'latest_label' => 'Latest', 'read_more' => 'Read article →', 'show_filters' => true, 'all_label' => 'All'],
            ],

            'contact_form' => [
                'label' => 'Contact form',
                'description' => 'Contact details beside the enquiry form. Messages arrive in Enquiries and are emailed to the topic’s recipient.',
                'summary' => 'title',
                'fields' => [
                    $eyebrow(), $heading(),
                    ['key' => 'intro', 'type' => 'textarea', 'label' => 'Intro'],
                    ['key' => 'details', 'type' => 'list', 'label' => 'Contact details', 'item' => 'Detail', 'summary' => 'label', 'fields' => [
                        ['key' => 'label', 'type' => 'text', 'label' => 'Label'],
                        ['key' => 'value', 'type' => 'text', 'label' => 'Value'],
                        ['key' => 'url', 'type' => 'text', 'label' => 'Link (optional)', 'help' => 'e.g. mailto:info@example.com or tel:+234…'],
                    ]],
                    ['key' => 'topic_label', 'type' => 'text', 'label' => 'Topic question'],
                    ['key' => 'topics', 'type' => 'list', 'label' => 'Enquiry topics', 'item' => 'Topic', 'summary' => 'label', 'help' => 'Links such as /contact?type=Seedlings pre-select a topic.', 'fields' => [
                        ['key' => 'label', 'type' => 'text', 'label' => 'Topic'],
                        ['key' => 'placeholder', 'type' => 'textarea', 'label' => 'Hint shown in the message box', 'rows' => 2],
                        ['key' => 'route_to', 'type' => 'email', 'label' => 'Send to (email)', 'help' => 'Leave empty to use the default recipient in Settings → Enquiries.'],
                    ]],
                    ['key' => 'name_label', 'type' => 'text', 'label' => 'Name field label'],
                    ['key' => 'email_label', 'type' => 'text', 'label' => 'Email field label'],
                    ['key' => 'phone_label', 'type' => 'text', 'label' => 'Phone field label'],
                    ['key' => 'company_label', 'type' => 'text', 'label' => 'Company field label'],
                    ['key' => 'message_label', 'type' => 'text', 'label' => 'Message field label'],
                    ['key' => 'consent', 'type' => 'textarea', 'label' => 'Consent checkbox text', 'rows' => 2, 'help' => 'Leave empty to hide the checkbox. When filled in, visitors must tick it.'],
                    ['key' => 'button', 'type' => 'text', 'label' => 'Send button'],
                    ['key' => 'error', 'type' => 'textarea', 'label' => 'Message when required fields are missing', 'rows' => 2],
                    ['key' => 'wait', 'type' => 'textarea', 'label' => 'Message when someone sends twice within a minute', 'rows' => 2],
                    ['key' => 'thanks_title', 'type' => 'text', 'label' => 'Thank-you heading', 'help' => '{name} is replaced with the sender’s first name.'],
                    ['key' => 'thanks_text', 'type' => 'textarea', 'label' => 'Thank-you text', 'help' => '{topic} and {email} are replaced automatically.'],
                    ['key' => 'again', 'type' => 'text', 'label' => '“Send another” link'],
                ],
                'defaults' => [
                    'eyebrow' => 'Get in touch',
                    'title' => 'Tell us what you need.',
                    'intro' => 'Product enquiries, seedling orders, partnerships or farm visits — the right person on our team will reply within one business day.',
                    'details' => [
                        ['label' => 'Email', 'value' => 'info@norsworthy.com.ng', 'url' => 'mailto:info@norsworthy.com.ng'],
                        ['label' => 'Location', 'value' => 'Nigeria', 'url' => ''],
                        ['label' => 'Hours', 'value' => 'Monday – Friday, 8:00 – 17:00 WAT', 'url' => ''],
                    ],
                    'topic_label' => 'What’s your enquiry about?',
                    'topics' => [
                        ['label' => 'Bulk palm oil', 'placeholder' => 'Product, approximate volume, delivery location and timing…', 'route_to' => ''],
                        ['label' => 'Seedlings', 'placeholder' => 'Number of seedlings, planting location and when you plan to plant…', 'route_to' => ''],
                        ['label' => 'Partnership / investment', 'placeholder' => 'Your organisation and the kind of partnership you have in mind…', 'route_to' => ''],
                        ['label' => 'Media', 'placeholder' => 'Your publication and what you are working on…', 'route_to' => ''],
                        ['label' => 'Other', 'placeholder' => 'How can we help?', 'route_to' => ''],
                    ],
                    'name_label' => 'Name', 'email_label' => 'Email', 'phone_label' => 'Phone', 'company_label' => 'Company', 'message_label' => 'Message',
                    'consent' => '',
                    'button' => 'Send message',
                    'error' => 'Please add your name, a valid email and a short message (at least 10 characters).',
                    'wait' => 'Please wait a moment before sending another message.',
                    'thanks_title' => 'Thank you, {name}.',
                    'thanks_text' => 'Your {topic} enquiry has been received. The Norsworthy team will respond to {email} shortly.',
                    'again' => 'Send another message →',
                ],
            ],

            'text' => [
                'label' => 'Text',
                'description' => 'A readable column of text for longer content (policies, legacy pages).',
                'summary' => 'title',
                'fields' => [
                    $heading('title', 'Heading (optional)'),
                    ['key' => 'body', 'type' => 'html', 'label' => 'Text', 'rows' => 14, 'help' => 'Leave an empty line between paragraphs. Simple HTML (headings, lists, links, bold) is allowed.'],
                ],
                'defaults' => ['title' => '', 'body' => ''],
            ],
        ];
    }

    public static function has(string $type): bool
    {
        return isset(self::types()[$type]);
    }

    public static function type(string $type): ?array
    {
        return self::types()[$type] ?? null;
    }

    public static function defaults(string $type): array
    {
        return self::types()[$type]['defaults'] ?? [];
    }

    /** Merge saved block data over the type's defaults (lists are replaced, not merged). */
    public static function withDefaults(string $type, array $data): array
    {
        $out = self::defaults($type);
        foreach ($data as $key => $value) {
            if (is_array($value) && isset($out[$key]) && is_array($out[$key]) && ! array_is_list($out[$key]) && ! array_is_list($value)) {
                $out[$key] = $value + $out[$key];
            } else {
                $out[$key] = $value;
            }
        }
        return $out;
    }

    /** A block record ready to store: stable id, type, hidden flag and data merged with defaults. */
    public static function make(string $id, string $type, array $data = []): array
    {
        return ['id' => $id, 'type' => $type, 'hidden' => false, 'data' => self::withDefaults($type, $data)];
    }

    /**
     * The design's block sequence for each core page.
     * Used by the seeding migration and by Studio's “Reset to design” option.
     */
    public static function blueprints(): array
    {
        $img = static fn (string $file, string $alt): array => ['src' => 'assets/media/' . $file, 'alt' => $alt, 'focus' => 'center'];
        $header = static fn (string $page, string $crumb, string $eyebrow, string $title, string $intro, array $image): array => self::make($page . '-header', 'page_header', compact('crumb', 'eyebrow', 'title', 'intro', 'image'));

        return [
            'home' => ['title' => 'Home', 'blocks' => [
                self::make('home-hero', 'home_hero'),
                self::make('home-marquee', 'marquee'),
                self::make('home-journey', 'journey'),
                self::make('home-services', 'services_showcase'),
                self::make('home-projects', 'projects_rail'),
            ]],
            'about' => ['title' => 'About', 'blocks' => [
                $header('about', 'About', 'About Norsworthy', 'A focused agribusiness creating enduring value from oil palm.', 'Sustainable cultivation and processing, from high-breed seedlings to carefully processed palm oil.', $img('about.jpg', 'Norsworthy Farms team on the estate')),
                self::make('about-story', 'story'),
                self::make('about-approach', 'stage_cards'),
                self::make('about-values', 'values'),
                self::make('about-photo', 'image_quote'),
            ]],
            'services' => ['title' => 'What we do', 'blocks' => [
                $header('services', 'What we do', 'What we do', 'From seedlings to processing.', 'Practical expertise that delivers value across the palm supply chain — for buyers, farmers and industry.', $img('BRZ_2919.jpg', 'Fresh palm fruit ready for processing')),
                self::make('services-list', 'services_list'),
            ]],
            'projects' => ['title' => 'Projects', 'blocks' => [
                $header('projects', 'Projects', 'Projects', 'Milestones in the field.', 'The investments and developments behind our nursery, estates and mill.', $img('banner1.jpg', 'The Norsworthy palm oil mill')),
                self::make('projects-grid', 'projects_grid'),
            ]],
            'partnerships' => ['title' => 'Partnerships', 'blocks' => [
                $header('partnerships', 'Partnerships', 'Investors, agencies & partners', 'Let’s cultivate what’s next, together.', 'We work with investors, government and development agencies on estate expansion, outgrower programmes and value-chain infrastructure.', $img('about.jpg', 'Partners visiting a Norsworthy estate')),
                self::make('partnerships-models', 'partner_models'),
                self::make('partnerships-steps', 'process_steps'),
            ]],
            'news' => ['title' => 'News', 'blocks' => [
                $header('news', 'News', 'News & insights', 'Updates from the field.', 'News from Norsworthy Farms and the wider agricultural value chain.', $img('palm-plantation.jpg', 'Oil palm plantation at dawn')),
                self::make('news-list', 'news_list'),
            ]],
            'contact' => ['title' => 'Contact', 'blocks' => [
                $header('contact', 'Contact', 'Contact us', 'Start a conversation.', 'For product enquiries, seedling orders, partnerships or farm visits.', $img('palm-plantation.jpg', 'Oil palm plantation')),
                self::make('contact-form', 'contact_form'),
            ]],
        ];
    }

    /** Turn a legacy page (title/excerpt/body/hero image) into design blocks. */
    public static function fromLegacyPage(array $page): array
    {
        $blocks = [self::make('legacy-header', 'page_header', [
            'crumb' => '', 'eyebrow' => '', 'title' => (string) ($page['title'] ?? ''), 'intro' => (string) ($page['excerpt'] ?? ''),
            'image' => ['src' => $page['hero_image'] ?: 'assets/media/banner1.jpg', 'alt' => '', 'focus' => 'center'],
        ])];
        if (trim(strip_tags((string) ($page['body'] ?? ''))) !== '') {
            $blocks[] = self::make('legacy-text', 'text', ['title' => '', 'body' => (string) $page['body']]);
        }
        return $blocks;
    }
}
