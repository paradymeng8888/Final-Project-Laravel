<?php

namespace App\Filament\Resources\Stores\RelationManagers;

use App\Filament\Resources\Users\Pages\CreateUser;
use App\Models\StoreStaff;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Role;

class StaffRelationManager extends RelationManager
{
    protected static string $relationship = 'staff';

    protected function syncSystemRole(StoreStaff $record): void
    {
        $roleName = CreateUser::resolveSystemRole($record->user_id);
        $record->user->syncRoles(Role::firstOrCreate(['name' => $roleName, 'guard_name' => 'web']));
    }

    /** @return array<string, string> */
    public static function storeRoleOptions(): array
    {
        return [
            'manager'  => 'Manager',
            'cashier'  => 'Cashier',
            'kitchen'  => 'Kitchen',
            'runner'   => 'Runner',
        ];
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('email')
                    ->label('Email address')
                    ->email()
                    ->required()
                    ->rule(fn (?StoreStaff $record): \Illuminate\Validation\Rules\Unique => Rule::unique(User::class, 'email')
                        ->ignore($record?->user_id)),

                TextInput::make('password')
                    ->password()
                    ->revealable()
                    ->required()
                    ->minLength(8)
                    ->visibleOn('create'),

                Select::make('role')
                    ->options(function (): array {
                        $all = self::storeRoleOptions();

                        // store_admin cannot assign 'manager' (resolves to store_admin system role — same level)
                        if (auth()->user()?->hasRole('store_admin')) {
                            unset($all['manager']);
                        }

                        return $all;
                    })
                    ->required(),
                Toggle::make('is_active')
                    ->default(true),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('user.name')
            ->columns([
                ImageColumn::make('user.avatar')
                    ->label('')
                    ->circular()
                    ->disk('public')
                    ->defaultImageUrl(fn (StoreStaff $record): string => 'https://ui-avatars.com/api/?name=' . urlencode($record->user?->name ?? '?') . '&color=ffffff&background=6366f1'),
                TextColumn::make('user.name')
                    ->label('Name')
                    ->searchable(),
                TextColumn::make('user.email')
                    ->label('Email')
                    ->searchable()
                    ->copyable()
                    ->copyMessage('Email copied'),
                TextColumn::make('system_role')
                    ->label('System Role')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'administration' => 'danger',
                        'super_admin'    => 'warning',
                        'owner'          => 'warning',
                        'store_admin'    => 'info',
                        'staff'          => 'gray',
                        default          => 'gray',
                    })
                    ->getStateUsing(fn (StoreStaff $record): string => $record->user?->getRoleNames()->first() ?? '—'),
                TextColumn::make('role')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'manager'  => 'warning',
                        'cashier'  => 'success',
                        'kitchen'  => 'danger',
                        'runner'   => 'info',
                        default    => 'gray',
                    }),
                IconColumn::make('is_active')
                    ->boolean(),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                CreateAction::make()
                    ->using(function (array $data): StoreStaff {
                        $user = User::create([
                            'name'     => $data['name'],
                            'email'    => $data['email'],
                            'password' => Hash::make($data['password']),
                        ]);

                        return StoreStaff::create([
                            'user_id'   => $user->id,
                            'store_id'  => $this->getOwnerRecord()->id,
                            'role'      => $data['role'],
                            'is_active' => $data['is_active'] ?? true,
                        ]);
                    })
                    ->after(function (StoreStaff $record): void {
                        $this->syncSystemRole($record);
                    }),
            ])
            ->recordActions([
                EditAction::make()
                    ->mutateRecordDataUsing(function (array $data, StoreStaff $record): array {
                        $data['name']  = $record->user?->name;
                        $data['email'] = $record->user?->email;

                        return $data;
                    })
                    ->using(function (StoreStaff $record, array $data): StoreStaff {
                        $record->user?->update([
                            'name'  => $data['name'],
                            'email' => $data['email'],
                        ]);

                        $record->update([
                            'role'      => $data['role'],
                            'is_active' => $data['is_active'],
                        ]);

                        return $record;
                    })
                    ->after(function (StoreStaff $record): void {
                        $this->syncSystemRole($record);
                    }),

                Action::make('change_password')
                    ->label('Change Password')
                    ->icon('heroicon-o-key')
                    ->color('gray')
                    ->schema([
                        TextInput::make('new_password')
                            ->label('New password')
                            ->password()
                            ->revealable()
                            ->required()
                            ->minLength(8),
                        TextInput::make('new_password_confirmation')
                            ->label('Confirm new password')
                            ->password()
                            ->revealable()
                            ->required()
                            ->same('new_password'),
                    ])
                    ->action(function (StoreStaff $record, array $data): void {
                        $record->user?->update([
                            'password' => Hash::make($data['new_password']),
                        ]);

                        Notification::make()
                            ->title('Password updated')
                            ->success()
                            ->send();
                    }),

                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
