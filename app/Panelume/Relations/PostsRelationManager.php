<?php

declare(strict_types=1);

namespace App\Panelume\Relations;

use App\Models\Post;
use Panelume\Forms\Fields\SelectInput;
use Panelume\Forms\Fields\TextInput;
use Panelume\Forms\Fields\TextareaInput;
use Panelume\Forms\Form;
use Panelume\Relations\RelationManager;
use Panelume\Tables\Columns\BadgeColumn;
use Panelume\Tables\Columns\TextColumn;
use Panelume\Tables\Columns\DateColumn;
use Panelume\Tables\Table;

class PostsRelationManager extends RelationManager
{
    public string $slug = 'posts';
    public string $relationship = 'posts';

    public function table(): Table
    {
        return Table::make()->columns([
            TextColumn::make('title'),
            BadgeColumn::make('status')
                ->colors(['published' => 'success', 'draft' => 'warning', 'archived' => 'danger']),
            DateColumn::make('created_at'),
        ]);
    }

    public function form(): Form
    {
        return Form::make()->schema([
            TextInput::make('title')->required(),
            TextareaInput::make('content'),
            SelectInput::make('status')
                ->options(['draft' => 'Draft', 'published' => 'Published'])
                ->default('draft'),
        ]);
    }

    public function label(): string
    {
        return 'Posts';
    }
}
