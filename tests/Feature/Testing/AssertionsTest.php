<?php

namespace Tests\Feature\Testing;

use Illuminate\Foundation\Testing\Concerns\InteractsWithViews;
use Livewire\Livewire;
use Orchestra\Testbench\Attributes\DefineEnvironment;
use PHPUnit\Framework\Attributes\Test;
use Tests\Fixtures\Models\User;
use Titantwentyone\FilamentContentComponents\Fields\ContentBuilder;
use function Pest\Livewire\livewire;
use Tests\Fixtures\Filament\Resources\PageResource\Pages\CreatePage;

class AssertionsTest extends \Tests\TestCase
{
    #[Test]
    public function it_will_assert_that_a_content_builder_field_exists2()
    {
        Livewire::test(CreatePage::class)
            ->assertContentBuilderFieldExists('content');
    }

    #[Test]
    public function it_will_assert_that_a_content_builder_field_does_not_exist()
    {
        $this->expectException('PHPUnit\Framework\ExpectationFailedException');
        $this->expectExceptionMessage("Failed asserting that a field with the name [content] exists on the form with the name [form] on the [Tests\Fixtures\Filament\Resources\PageResourceWithoutContentBuilder\Pages\CreatePage] component.");

        Livewire::test(\Tests\Fixtures\Filament\Resources\PageResourceWithoutContentBuilder\Pages\CreatePage::class)
            ->assertContentBuilderFieldExists('content');
    }
}