<?php

namespace Tests\Fixtures\Filament\Resources\PageResourceWithoutContentBuilder\Pages;

use Filament\Resources\Pages\CreateRecord;
use Tests\Fixtures\Filament\Resources\PageResource;
use Tests\Fixtures\Filament\Resources\PageResourceWithoutContentBuilder;

class CreatePage extends CreateRecord
{
    protected static string $resource = PageResourceWithoutContentBuilder::class;
}
