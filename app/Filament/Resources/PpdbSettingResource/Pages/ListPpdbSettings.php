<?php

namespace App\Filament\Resources\PpdbSettingResource\Pages;

use App\Filament\Resources\PpdbSettingResource;
use App\Models\PpdbSetting;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPpdbSettings extends ListRecords
{
    protected static string $resource = PpdbSettingResource::class;

    public function mount(): void
    {
        parent::mount();

        $setting = PpdbSetting::first();

        if (!$setting) {
            $setting = PpdbSetting::create(['ppdb_title' => 'PPDB Settings']);
        }

        $this->redirect(PpdbSettingResource::getUrl('edit', ['record' => $setting->id]));
    }

    protected function getHeaderActions(): array
    {
        return [];
    }
}
