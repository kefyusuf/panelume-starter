<?php

declare(strict_types=1);

namespace App\Panelume\Resources;

use App\Models\User;
use Panelume\Actions\Action;
use Panelume\Forms\Fields\PasswordInput;
use Panelume\Forms\Fields\TextInput;
use Panelume\Forms\Form;
use Panelume\Infolists\Entries\TextEntry;
use Panelume\Infolists\Infolist;
use Panelume\Resources\Resource;
use Panelume\Tables\Columns\DateColumn;
use Panelume\Tables\Columns\TextColumn;
use Panelume\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class UserResource extends Resource
{
    protected string $model = User::class;

    protected string $slug = 'users';

    protected string $navigationLabel = 'Users';

    protected ?string $navigationGroup = 'User Management';

    protected ?string $navigationIcon = 'users';

    public function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('id')->sortable(),
            TextColumn::make('name')->sortable()->searchable(),
            TextColumn::make('email')->searchable(),
            DateColumn::make('created_at')->sortable()->label('Registered'),
        ])->actions([
            Action::make('edit'),
            Action::make('delete')->danger()->requiresConfirmation(),
        ]);
    }

    public function form(Form $form): Form
    {
        return $form->schema([
            TextInput::make('name')->required(),
            TextInput::make('email')->required()->email(),
            PasswordInput::make('password')
                ->hint('Required for new users; leave blank to keep an existing password.'),
        ]);
    }

    public function infolist(Infolist $infolist): Infolist
    {
        return $infolist->schema([
            TextEntry::make('name'),
            TextEntry::make('email'),
            TextEntry::make('created_at')->label('Registered'),
        ])->columns(2);
    }

    public function validationRules(?Model $record, ?Form $form): array
    {
        return ['password' => $record === null ? 'required|string|min:8' : 'nullable|string|min:8'];
    }

    public function beforeUpdate(Model $record, array $data, ?Form $form): array
    {
        if (! isset($data['password']) || $data['password'] === '') {
            unset($data['password']);
        }

        return $data;
    }
}
