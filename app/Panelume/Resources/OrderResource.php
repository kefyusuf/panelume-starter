<?php

declare(strict_types=1);

namespace App\Panelume\Resources;

use App\Models\Order;
use Panelume\Actions\Action;
use Panelume\Actions\Results\ActionResult;
use Panelume\Forms\Fields\TextInput;
use Panelume\Forms\Form;
use Panelume\Resources\Resource;
use Panelume\Tables\Columns\BadgeColumn;
use Panelume\Tables\Columns\DateColumn;
use Panelume\Tables\Columns\TextColumn;
use Panelume\Tables\Filters\SelectFilter;
use Panelume\Tables\Table;

/**
 * Representative resource: state machine + confirmation actions.
 * Shows why Panelume is useful without Livewire — schema-driven REST.
 */
class OrderResource extends Resource
{
    protected string $model = Order::class;
    protected string $slug = 'orders';
    protected string $navigationLabel = 'Orders';
    protected ?string $navigationIcon = 'shopping-cart';

    public function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('id')->sortable(),
            TextColumn::make('customer_name')->sortable()->searchable(),
            TextColumn::make('customer_email')->searchable(),
            TextColumn::make('amount')->sortable(),
            BadgeColumn::make('status')->colors([
                'draft' => 'warning',
                'paid' => 'info',
                'shipped' => 'success',
                'cancelled' => 'danger',
            ]),
            DateColumn::make('created_at')->sortable(),
        ])->filters([
            SelectFilter::make('status')->options([
                'draft' => 'Draft',
                'paid' => 'Paid',
                'shipped' => 'Shipped',
                'cancelled' => 'Cancelled',
            ]),
        ]);
    }

    public function form(Form $form): Form
    {
        return $form->schema([
            TextInput::make('customer_name')->required(),
            TextInput::make('customer_email')->email()->required(),
            TextInput::make('amount')->required(),
        ]);
    }

    /** @return array<string, mixed> */
    public function transitions(): array
    {
        return [
            'status' => [
                'initial' => 'draft',
                'transitions' => [
                    ['from' => 'draft', 'to' => 'paid', 'action' => 'mark-as-paid'],
                    ['from' => 'paid', 'to' => 'shipped', 'action' => 'ship'],
                    ['from' => 'draft', 'to' => 'cancelled', 'action' => 'cancel'],
                    ['from' => 'paid', 'to' => 'cancelled', 'action' => 'cancel'],
                ],
                // Amount is locked after payment — portable lockAfter contract.
                'lockAfter' => [
                    'paid' => ['amount'],
                ],
            ],
        ];
    }

    public function actions(): array
    {
        return [
            (new class('mark-as-paid') extends Action
            {
                public function handle($record, array $data = [])
                {
                    $record->update(['status' => 'paid']);

                    return ActionResult::success('Order marked as paid.');
                }
            })
                ->label('Mark as paid')
                ->requiresConfirmation()
                ->confirm('Mark this order as paid? The amount can no longer be edited afterwards.'),
            (new class('ship') extends Action
            {
                public function handle($record, array $data = [])
                {
                    $record->update(['status' => 'shipped']);

                    return ActionResult::success('Order shipped.');
                }
            })
                ->label('Ship')
                ->requiresConfirmation(),
            (new class('cancel') extends Action
            {
                public function handle($record, array $data = [])
                {
                    $record->update(['status' => 'cancelled']);

                    return ActionResult::success('Order cancelled.');
                }
            })
                ->label('Cancel')
                ->danger()
                ->requiresConfirmation(),
        ];
    }
}
