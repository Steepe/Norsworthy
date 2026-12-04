<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Libraries\Fields;
use App\Libraries\SettingsSchema;
use App\Libraries\SiteData;
use App\Models\SettingModel;

/** Site-wide settings, one tab per stored row. */
class SettingsController extends BaseController
{
    protected $helpers = ['site', 'form', 'url'];

    public function index(?string $tab = null): string
    {
        $tabs = SettingsSchema::tabs();
        $tab = isset($tabs[$tab]) ? $tab : array_key_first($tabs);
        return view('admin/settings', [
            'title' => 'Settings · ' . $tabs[$tab]['label'],
            'tabs' => $tabs,
            'tab' => $tab,
            'schema' => $tabs[$tab],
            'values' => SiteData::settings($tab),
            'action' => site_url('admin/settings/' . $tab),
        ]);
    }

    public function save(string $tab)
    {
        $tabs = SettingsSchema::tabs();
        if (! isset($tabs[$tab])) {
            return redirect()->to(site_url('admin/settings'))->with('error', 'Unknown settings tab.');
        }
        self::store($tab, Fields::normalize($tabs[$tab]['fields'], $this->request->getPost('data')));
        return redirect()->to(site_url('admin/settings/' . $tab))->with('success', $tabs[$tab]['label'] . ' saved.');
    }

    public static function store(string $key, array $value): void
    {
        $model = new SettingModel();
        $json = json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        $row = $model->where('key', $key)->first();
        $row ? $model->update($row['id'], ['value' => $json]) : $model->insert(['key' => $key, 'value' => $json]);
        SiteData::reset();
    }
}
