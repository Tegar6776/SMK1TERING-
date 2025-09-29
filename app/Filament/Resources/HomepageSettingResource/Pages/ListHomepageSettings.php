<?php

namespace App\Filament\Resources\HomepageSettingResource\Pages;

use App\Filament\Resources\HomepageSettingResource;
use App\Models\HomepageSetting;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListHomepageSettings extends ListRecords
{
    protected static string $resource = HomepageSettingResource::class;

    public function mount(): void
    {
        parent::mount();

        $setting = HomepageSetting::first();

        if (!$setting) {
            $setting = HomepageSetting::create([]);
        }

        $this->redirect(HomepageSettingResource::getUrl('edit', ['record' => $setting->id]));
    }

    protected function getHeaderActions(): array
    {
        return [];
    }
}
