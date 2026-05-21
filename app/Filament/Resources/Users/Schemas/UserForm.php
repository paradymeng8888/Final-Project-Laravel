<?php

namespace App\Filament\Resources\Users\Schemas;

use App\Models\User;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Models\Role;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            self::profileSection(),
            self::roleLevelSection(),
            self::systemRoleSection(),
        ]);
    }

    private static function profileSection(): Section
    {
        /** @var User|null $viewer */
        $viewer = Auth::user();
        $isSuperAdmin = $viewer?->hasAnyRole(['administration', 'super_admin']);

        return Section::make('Profile')
            ->schema([
                FileUpload::make('avatar')
                    ->avatar()
                    ->disk('public')
                    ->directory('avatars')
                    ->maxSize(2048),
                TextInput::make('name')
                    ->required(),
                TextInput::make('email')
                    ->label('Email address')
                    ->email()
                    ->required(),
                TextInput::make('phone')
                    ->label('Phone number')
                    ->tel()
                    ->nullable(),
                DateTimePicker::make('email_verified_at')
                    ->visible($isSuperAdmin),
                TextInput::make('password')
                    ->password()
                    ->revealable()
                    ->required()
                    ->hiddenOn('edit'),
                Toggle::make('is_owner')
                    ->visible($isSuperAdmin)
                    ->default(false),
            ]);
    }

    private static function roleLevelSection(): Section
    {
        return Section::make('Role Level')
            ->description('Where this user sits in the system hierarchy.')
            ->hiddenOn('create')
            ->schema([
                TextEntry::make('role_hierarchy')
                    ->hiddenLabel()
                    ->html()
                    ->getStateUsing(function ($record): string {
                        if (! $record) {
                            return '';
                        }

                        return self::renderRoleHierarchy($record);
                    }),
            ]);
    }

    private static function systemRoleSection(): Section
    {
        /** @var User|null $viewer */
        $viewer = Auth::user();
        $isSuperAdmin = $viewer?->hasAnyRole(['administration', 'super_admin']);

        return Section::make('System Role')
            ->description('Assign a system-level role. Only visible to administrators.')
            ->visible($isSuperAdmin)
            ->schema([
                Select::make('roles')
                    ->label('System Role')
                    ->options(fn (): array => Role::query()->pluck('name', 'name')->all())
                    ->relationship('roles', 'name')
                    ->preload(),
            ]);
    }

    private static function renderRoleHierarchy(mixed $record): string
    {
        $tiers = [
            'administration' => ['label' => 'Administration', 'desc' => 'Full system access — developer level',     'color' => '#ef4444', 'bg' => '#fef2f2'],
            'super_admin' => ['label' => 'Super Admin',    'desc' => 'Manages all stores across the system',     'color' => '#f97316', 'bg' => '#fff7ed'],
            'owner' => ['label' => 'Owner',          'desc' => 'Manages their own stores and staff',       'color' => '#f59e0b', 'bg' => '#fffbeb'],
            'store_admin' => ['label' => 'Store Admin',    'desc' => 'Manages a single store end-to-end',        'color' => '#3b82f6', 'bg' => '#eff6ff'],
            'staff' => ['label' => 'Staff',          'desc' => 'Takes and manages orders at the counter',  'color' => '#10b981', 'bg' => '#f0fdf4'],
        ];

        $userRoles = $record->roles->pluck('name')->all();
        $html = '';

        foreach ($tiers as $role => $config) {
            $isActive = in_array($role, $userRoles);

            if ($isActive) {
                $html .= sprintf(
                    '<div style="display:flex;align-items:center;gap:12px;padding:11px 16px;border-radius:10px;border:2px solid %s;background:%s;margin-bottom:6px;">
                        <span style="width:10px;height:10px;border-radius:50%%;flex-shrink:0;background:%s;box-shadow:0 0 0 3px %s44;display:inline-block;"></span>
                        <span style="font-size:12px;font-weight:700;min-width:120px;color:%s;">%s</span>
                        <span style="font-size:11px;color:%s;opacity:.85;">%s</span>
                        <span style="margin-left:auto;font-size:10px;padding:3px 10px;border-radius:999px;background:%s;color:#fff;font-weight:800;letter-spacing:.04em;">ACTIVE</span>
                    </div>',
                    $config['color'],
                    $config['bg'],
                    $config['color'],
                    $config['color'],
                    $config['color'],
                    $config['label'],
                    $config['color'],
                    $config['desc'],
                    $config['color'],
                );
            } else {
                $html .= sprintf(
                    '<div style="display:flex;align-items:center;gap:12px;padding:9px 16px;border-radius:10px;background:rgba(248,250,252,.6);border:1px solid rgba(226,232,240,.8);margin-bottom:6px;opacity:.55;">
                        <span style="width:8px;height:8px;border-radius:50%%;background:#cbd5e1;flex-shrink:0;display:inline-block;"></span>
                        <span style="font-size:12px;font-weight:700;min-width:120px;">%s</span>
                        <span style="font-size:11px;opacity:.7;">%s</span>
                    </div>',
                    $config['label'],
                    $config['desc'],
                );
            }
        }

        return $html;
    }
}
