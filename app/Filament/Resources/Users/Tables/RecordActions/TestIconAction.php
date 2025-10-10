<?php

namespace App\Filament\Resources\Users\Tables\RecordActions;

use Filament\Actions\Action;
use Filament\Infolists\Components\TextEntry;
use Filament\Support\Enums\Width;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\HtmlString;

class TestIconAction extends Action
{
    public static function getDefaultName(): ?string
    {
        return 'test_icon_action';
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->label('Test Icons');
        $this->icon('heroicon-o-beaker');
        $this->color('warning');
        $this->tooltip('Test icon rendering');
        $this->modalWidth(Width::Large);

        $this->schema([
            TextEntry::make('icon_test')
                ->label('')
                ->hiddenLabel()
                ->html()
                ->state(fn (?Model $record) => new HtmlString(
                    view('filament.components.test-icons')->render()
                )),
        ]);

        $this->modalSubmitAction(false);
        $this->modalCancelActionLabel('Close');
        $this->modalHeading('Icon Test');
    }
}
