<?php

namespace App\Filament\Resources\SchoolProfileResource\Pages;

use App\Filament\Resources\SchoolProfileResource;
use App\Models\SchoolProfile;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListSchoolProfiles extends ListRecords
{
    protected static string $resource = SchoolProfileResource::class;

    public function mount(): void
    {
        parent::mount();

        $profile = SchoolProfile::first();

        if (!$profile) {
            $profile = SchoolProfile::create([]);
        }

        $this->redirect(SchoolProfileResource::getUrl('edit', ['record' => $profile->id]));
    }

    protected function getHeaderActions(): array
    {
        return [];
    }
}
