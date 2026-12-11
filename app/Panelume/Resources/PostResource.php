<?php

declare(strict_types=1);

namespace App\Panelume\Resources;

use App\Models\Post;
use Panelume\Actions\Action;
use Panelume\Forms\Fields\SelectInput;
use Panelume\Forms\Fields\TextInput;
use Panelume\Forms\Fields\TextareaInput;
use Panelume\Forms\Form;
use Panelume\Resources\Resource;
use Panelume\Tables\Columns\BadgeColumn;
use Panelume\Tables\Columns\TextColumn;
use Panelume\Tables\Columns\DateColumn;
use Panelume\Tables\Filters\SelectFilter;
use Panelume\Tables\Table;

class PostResource extends Resource
{
    protected string $model = Post::class;
    protected string $slug = 'posts';
    protected string $navigationLabel = 'Posts';
    protected ?string $navigationIcon = 'document';

    public function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('id')->sortable(),
            TextColumn::make('title')->sortable()->searchable(),
            TextColumn::make('user.name')->label('Author')->sortable(),
            BadgeColumn::make('status')
                ->colors(['published' => 'success', 'draft' => 'warning', 'archived' => 'danger']),
            DateColumn::make('created_at')->sortable(),
        ])->filters([
            SelectFilter::make('status')
                ->options(['draft' => 'Draft', 'published' => 'Published', 'archived' => 'Archived']),
        ])->actions([
            Action::make('publish')->label('Publish')->optimistic(),
            Action::make('archive')->label('Archive')->danger(),
            Action::make('delete')->danger()->requiresConfirmation(),
        ]);
    }

    public function form(Form $form): Form
    {
        return $form->schema([
            TextInput::make('title')->required(),
            TextareaInput::make('content')->required(),
            SelectInput::make('status')
                ->options(['draft' => 'Draft', 'published' => 'Published', 'archived' => 'Archived'])
                ->default('draft'),
        ]);
    }

    public function publishAction($record, array $data): \Panelume\Actions\ActionResult
    {
        $record->update(['status' => 'published']);

        return \Panelume\Actions\ActionResult::success('Post published.');
    }

    public function archiveAction($record, array $data): \Panelume\Actions\ActionResult
    {
        $record->update(['status' => 'archived']);

        return \Panelume\Actions\ActionResult::success('Post archived.');
    }
}
