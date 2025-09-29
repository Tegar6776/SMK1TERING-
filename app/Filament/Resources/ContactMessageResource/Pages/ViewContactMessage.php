<?php

namespace App\Filament\Resources\ContactMessageResource\Pages;

use App\Filament\Resources\ContactMessageResource;
use Filament\Resources\Pages\ViewRecord;

class ViewContactMessage extends ViewRecord
{
    protected static string $resource = ContactMessageResource::class;

    protected function afterMount(): void
    {
        // Update status setelah record berhasil dimuat
        if ($this->record && $this->record->status === 'new') {
            $this->record->update(['status' => 'read']);
        }
    }
}
