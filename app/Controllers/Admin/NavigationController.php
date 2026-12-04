<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Libraries\Fields;
use App\Libraries\SettingsSchema;
use App\Libraries\SiteData;

/** Header menu, header button and footer columns. */
class NavigationController extends BaseController
{
    protected $helpers = ['site', 'form', 'url'];

    public function index(): string
    {
        $schema = SettingsSchema::navigation();
        $schema['intro'] = 'The links in the header, the lime header button and the footer columns. Logos and footer copy are in Settings → Header & footer.';
        return view('admin/settings', [
            'title' => 'Navigation',
            'tabs' => null,
            'tab' => 'navigation',
            'schema' => $schema,
            'values' => SiteData::navigation(),
            'action' => site_url('admin/navigation'),
        ]);
    }

    public function save()
    {
        SettingsController::store('navigation', Fields::normalize(SettingsSchema::navigation()['fields'], $this->request->getPost('data')));
        return redirect()->to(site_url('admin/navigation'))->with('success', 'Navigation saved.');
    }
}
