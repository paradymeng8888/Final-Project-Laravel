<?php

namespace App\Filament\Resources\Orders\Pages;

use App\Filament\Resources\Orders\OrderResource;
use App\Models\Order;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Icons\Heroicon;

class ListOrders extends ListRecords
{
    protected static string $resource = OrderResource::class;

    public ?int $lastPendingOrderId = null;

    public function mount(): void
    {
        parent::mount();

        $this->lastPendingOrderId = $this->latestPendingId();
    }

    public function checkNewOrders(): void
    {
        $latestId = $this->latestPendingId();

        if ($latestId && $latestId !== $this->lastPendingOrderId) {
            $count = OrderResource::getEloquentQuery()
                ->where('status', 'pending')
                ->when($this->lastPendingOrderId, fn ($q) => $q->where('id', '>', $this->lastPendingOrderId))
                ->count();

            $this->lastPendingOrderId = $latestId;

            Notification::make()
                ->title('New ' . str('Order')->plural($count) . ' Received')
                ->body("{$count} new pending " . str('order')->plural($count) . ' waiting.')
                ->warning()
                ->persistent()
                ->send();
        }
    }

    private function latestPendingId(): ?int
    {
        return OrderResource::getEloquentQuery()
            ->where('status', 'pending')
            ->max('id');
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('refresh')
                ->label('Refresh')
                ->icon(Heroicon::OutlinedArrowPath)
                ->color('gray')
                ->action(function (): void {
                    $this->checkNewOrders();
                }),
            CreateAction::make(),
        ];
    }

    protected function getListeners(): array
    {
        return array_merge(parent::getListeners(), [
            'echo:orders,OrderPlaced' => 'checkNewOrders',
        ]);
    }

    public function getPollingInterval(): ?string
    {
        return '10s';
    }
}
