<?php

namespace App\Filament\Resources\Users\Tables;

use App\Models\StoreStaff;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UsersTable
{
    public static function configure(Table $table): Table
    {
        /** @var User|null $viewer */
        $viewer = Auth::user();
        $isStoreAdmin = $viewer?->hasRole('store_admin');
        $canManageStaff = $isStoreAdmin || $viewer?->hasRole('owner');

        return $table
            ->columns([
                ImageColumn::make('avatar')
                    ->label('')
                    ->circular()
                    ->disk('public')
                    ->defaultImageUrl(fn ($record): string => 'https://ui-avatars.com/api/?name='.urlencode($record->name ?? '?').'&color=ffffff&background=6366f1'),
                TextColumn::make('name')
                    ->searchable(),
                TextColumn::make('email')
                    ->label('Email address')
                    ->searchable(),
                TextColumn::make('phone')
                    ->label('Phone')
                    ->searchable()
                    ->default('—'),
                TextColumn::make('roles.name')
                    ->label('System Role')
                    ->badge()
                    ->separator(',')
                    ->color(fn (string $state): string => match ($state) {
                        'administration' => 'danger',
                        'super_admin' => 'warning',
                        'owner' => 'warning',
                        'store_admin' => 'info',
                        'staff' => 'gray',
                        default => 'gray',
                    }),
                TextColumn::make('store_role')
                    ->label('Store Role')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'manager' => 'warning',
                        'cashier' => 'success',
                        'kitchen' => 'danger',
                        'runner' => 'info',
                        default => 'gray',
                    })
                    ->getStateUsing(function ($record) use ($canManageStaff): string {
                        if (! $canManageStaff) {
                            return '—';
                        }

                        /** @var User $viewer */
                        $viewer = Auth::user();
                        $storeIds = $viewer->accessibleStoreIds();

                        return StoreStaff::where('user_id', $record->id)
                            ->whereIn('store_id', $storeIds)
                            ->value('role') ?? '—';
                    })
                    ->visible($canManageStaff),
                IconColumn::make('is_owner')
                    ->boolean()
                    ->visible(! $canManageStaff),
                TextColumn::make('email_verified_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                Action::make('changePassword')
                    ->label('Change Password')
                    ->icon('heroicon-o-key')
                    ->schema([
                        TextInput::make('password')
                            ->label('New Password')
                            ->password()
                            ->revealable()
                            ->required()
                            ->minLength(8)
                            ->confirmed(),
                        TextInput::make('password_confirmation')
                            ->label('Confirm Password')
                            ->password()
                            ->revealable()
                            ->required(),
                    ])
                    ->action(fn (array $data, $record) => $record->update([
                        'password' => Hash::make($data['password']),
                    ]))
                    ->modalHeading(fn ($record) => 'Change Password — '.$record->name)
                    ->modalWidth('md'),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
