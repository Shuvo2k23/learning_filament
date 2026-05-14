<?php

namespace App\Filament\Resources\Customers\Pages;

use App\Filament\Resources\Customers\CustomerResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListCustomers extends ListRecords
{
    protected static string $resource = CustomerResource::class;

    public function getTabs(): array
    {
        return [
            'all' => Tab::make('All customers')
                ->badge($this->getAllCustomersCount()),
            'active' => Tab::make('Active customers')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status', 'active'))
                ->badge($this->getActiveCustomersCount()),
            'inactive' => Tab::make('Inactive customers')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status', 'inactive'))
                ->badge($this->getInactiveCustomersCount()),
        ];
    }

    private function getAllCustomersCount(): int
    {
        return static::getModel()::count();
    }

    private function getActiveCustomersCount(): int
    {
        return static::getModel()::where('status', 'active')->count();
    }

    private function getInactiveCustomersCount(): int
    {
        return static::getModel()::where('status', 'inactive')->count();
    }
    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
