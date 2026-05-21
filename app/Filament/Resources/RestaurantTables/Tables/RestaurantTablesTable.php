<?php

namespace App\Filament\Resources\RestaurantTables\Tables;

use App\Models\RestaurantTable;
use chillerlan\QRCode\Common\EccLevel;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Select;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\HtmlString;

class RestaurantTablesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('number')
                    ->label('Table Number')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('store.name')
                    ->label('Store')
                    ->sortable(),
                TextColumn::make('zone.name')
                    ->label('Zone'),
                TextColumn::make('qr_token')
                    ->label('QR Token')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                IconColumn::make('is_active')
                    ->boolean()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                Action::make('qrCode')
                    ->label('QR Code')
                    ->icon('heroicon-o-qr-code')
                    ->modalHeading(fn (RestaurantTable $record): string => "Print QR — Table {$record->number}")
                    ->modalSubmitActionLabel('Open Print Preview')
                    ->modalContent(function (RestaurantTable $record): HtmlString {
                        $record->load('store');

                        $menuUrl = request()->getSchemeAndHttpHost().'/menu/'.$record->qr_token;

                        $qrDataUri = (new QRCode(new QROptions([
                            'eccLevel' => EccLevel::M,
                            'outputType' => 'svg',
                            'addQuietzone' => true,
                            'imageBase64' => true,
                        ])))->render($menuUrl);
                        $storeName = e($record->store->name);
                        $tableNum = $record->number;

                        return new HtmlString(<<<HTML
                            <div style="text-align:center;padding:24px 0 20px;border-bottom:1px solid rgba(0,0,0,.07);margin-bottom:2px;overflow:hidden;">
                                <p style="font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.08em;color:#94a3b8;margin-bottom:14px;">QR Preview</p>
                                <div style="display:inline-block;padding:20px;border-radius:20px;background:#fff;box-shadow:0 4px 24px rgba(0,0,0,.10);border:1.5px solid #e2e8f0;">
                                    <div style="width:180px;height:180px;overflow:hidden;border-radius:8px;">
                                        <img src="{$qrDataUri}" style="width:180px;height:180px;display:block;" alt="QR Code for Table {$tableNum}">
                                    </div>
                                    <div style="margin-top:12px;font-size:13px;font-weight:900;color:#0f172a;letter-spacing:.02em;">Table {$tableNum}</div>
                                    <div style="font-size:11px;color:#64748b;margin-top:2px;">{$storeName}</div>
                                </div>
                                <div style="margin-top:12px;display:flex;align-items:center;justify-content:center;gap:8px;flex-wrap:wrap;">
                                    <span id="qr-menu-url" style="font-size:10px;color:#94a3b8;font-family:monospace;background:#f8fafc;padding:4px 10px;border-radius:6px;border:1px solid #e2e8f0;word-break:break-all;display:inline-block;max-width:260px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{$menuUrl}</span>
                                    <!-- <button type="button" onclick="(function(btn){var url=btn.dataset.url;function done(){btn.textContent='Copied!';btn.style.background='#22c55e';btn.style.color='#fff';setTimeout(function(){btn.textContent='Copy Link';btn.style.background='';btn.style.color=''},2000)}if(navigator.clipboard&&window.isSecureContext){navigator.clipboard.writeText(url).then(done)}else{var sp=document.getElementById('qr-menu-url');var r=document.createRange();r.selectNodeContents(sp);var s=window.getSelection();s.removeAllRanges();s.addRange(r);done()}})(this)" data-url="{$menuUrl}" style="font-size:11px;font-weight:600;padding:4px 12px;border-radius:6px;border:1px solid #e2e8f0;background:#f8fafc;color:#475569;cursor:pointer;white-space:nowrap;transition:all .15s;">Copy Link</button> -->
                                </div>
                            </div>
                        HTML);
                    })
                    ->schema([
                        Radio::make('size')
                            ->label('Paper Size')
                            ->options(['A4' => 'A4 (210 × 297 mm)', 'A5' => 'A5 (148 × 210 mm)'])
                            ->default('A4')
                            ->inline()
                            ->required(),
                        Select::make('bg_type')
                            ->label('Background')
                            ->options([
                                'color' => 'Solid Color',
                                'image' => 'Upload Image',
                                'template' => 'Pre-designed Template',
                            ])
                            ->default('color')
                            ->live()
                            ->required(),
                        ColorPicker::make('bg_color')
                            ->label('Background Color')
                            ->default('#ffffff')
                            ->visible(fn ($get) => $get('bg_type') === 'color'),
                        FileUpload::make('bg_image')
                            ->label('Background Image')
                            ->image()
                            ->disk('public')
                            ->directory('qr-temp')
                            ->visible(fn ($get) => $get('bg_type') === 'image'),
                        Select::make('bg_template')
                            ->label('Template')
                            ->options([
                                'minimal' => 'Minimal (white + accent border)',
                                'dark' => 'Dark (navy gradient)',
                                'restaurant' => 'Restaurant (warm gold)',
                            ])
                            ->default('minimal')
                            ->visible(fn ($get) => $get('bg_type') === 'template'),
                    ])
                    ->action(function (array $data, array $arguments, RestaurantTable $record, $livewire) {
                        if ($arguments['download'] ?? false) {
                            $url = route('qr.download-png', $record).'?'.http_build_query([
                                'size' => $data['size'],
                            ]);
                        } else {
                            $params = [
                                'size' => $data['size'],
                                'bg_type' => $data['bg_type'],
                                'bg_color' => $data['bg_color'] ?? '#ffffff',
                                'bg_image' => $data['bg_image'] ?? null,
                                'bg_template' => $data['bg_template'] ?? 'minimal',
                            ];

                            $url = route('qr.preview', $record).'?'.http_build_query(array_filter($params));
                        }

                        $livewire->dispatch('open-new-tab', url: $url);
                    })
                    ->extraModalFooterActions(fn (Action $action): array => [
                        $action->makeModalSubmitAction('downloadPng', arguments: ['download' => true])
                            ->label('Download PNG')
                            ->icon('heroicon-o-arrow-down-tray')
                            ->color('gray'),
                    ]),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
