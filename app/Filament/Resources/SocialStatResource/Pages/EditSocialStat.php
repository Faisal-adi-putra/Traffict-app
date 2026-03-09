<?php

namespace App\Filament\Resources\SocialStatResource\Pages;

use App\Filament\Resources\SocialStatResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditSocialStat extends EditRecord
{
    protected static string $resource = SocialStatResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
