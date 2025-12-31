<?php
// ✅ تم إصلاح SettingResource لإدارة إعدادات الموقع

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\SettingResource\Pages;
use App\Models\Setting;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class SettingResource extends Resource
{
    protected static ?string $model = Setting::class;

    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';
    
    protected static ?string $navigationLabel = 'الإعدادات';
    
    protected static ?string $pluralModelLabel = 'الإعدادات';
    
    protected static ?string $modelLabel = 'إعداد';
    
    protected static ?int $navigationSort = 100;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('معلومات الإعداد')
                    ->schema([
                        Forms\Components\TextInput::make('key')
                            ->label('المفتاح')
                            ->required()
                            ->maxLength(100)
                            ->unique(ignoreRecord: true)
                            ->helperText('يجب أن يكون فريداً ويحتوي على أحرف صغيرة وشرطات فقط')
                            ->regex('/^[a-z0-9_-]+$/'),
                        
                        Forms\Components\TextInput::make('name')
                            ->label('الاسم المعروض')
                            ->required()
                            ->maxLength(100),
                        
                        Forms\Components\Select::make('type')
                            ->label('نوع الحقل')
                            ->required()
                            ->options([
                                'text' => 'نص',
                                'textarea' => 'نص طويل',
                                'number' => 'رقم',
                                'boolean' => 'نعم/لا',
                                'image' => 'صورة',
                                'json' => 'JSON',
                            ])
                            ->live()
                            ->afterStateUpdated(fn ($state, callable $set) => $set('value', '')),
                        
                        Forms\Components\Textarea::make('description')
                            ->label('الوصف')
                            ->rows(2)
                            ->maxLength(255),
                    ])->columns(2),
                
                Forms\Components\Section::make('القيمة')
                    ->schema(function ($get) {
                        $type = $get('type') ?? 'text';
                        
                        $schema = match ($type) {
                            'textarea' => Forms\Components\Textarea::make('value')
                                ->label('القيمة')
                                ->rows(4),
                            
                            'number' => Forms\Components\TextInput::make('value')
                                ->label('القيمة')
                                ->numeric(),
                            
                            'boolean' => Forms\Components\Toggle::make('value')
                                ->label('القيمة')
                                ->onColor('success')
                                ->offColor('danger')
                                ->formatStateUsing(fn ($state) => $state === '1' || $state === true),
                            
                            'image' => Forms\Components\FileUpload::make('value')
                                ->label('الصورة')
                                ->image()
                                ->directory('settings')
                                ->maxSize(1024),
                            
                            'json' => Forms\Components\KeyValue::make('value')
                                ->label('القيم (مفتاح - قيمة)')
                                ->keyLabel('المفتاح')
                                ->valueLabel('القيمة'),
                            
                            default => Forms\Components\TextInput::make('value')
                                ->label('القيمة')
                                ->maxLength(500),
                        };
                        
                        return [$schema];
                    }),
                
                Forms\Components\Section::make('إعدادات إضافية')
                    ->schema([
                        Forms\Components\Toggle::make('is_public')
                            ->label('ظاهر في الواجهة')
                            ->default(true),
                        
                        Forms\Components\TextInput::make('group')
                            ->label('المجموعة')
                            ->maxLength(50)
                            ->default('general'),
                        
                        Forms\Components\TextInput::make('sort_order')
                            ->label('ترتيب العرض')
                            ->numeric()
                            ->default(0),
                    ])->columns(3),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('key')
                    ->label('المفتاح')
                    ->searchable()
                    ->sortable()
                    ->copyable(),
                
                Tables\Columns\TextColumn::make('name')
                    ->label('الاسم')
                    ->searchable()
                    ->sortable(),
                
                Tables\Columns\BadgeColumn::make('type')
                    ->label('النوع')
                    ->colors([
                        'gray' => 'text',
                        'blue' => 'textarea',
                        'green' => 'number',
                        'orange' => 'boolean',
                        'purple' => 'image',
                        'red' => 'json',
                    ]),
                
                Tables\Columns\TextColumn::make('value')
                    ->label('القيمة')
                    ->limit(30)
                    ->tooltip(fn ($record) => $record->value),
                
                Tables\Columns\TextColumn::make('group')
                    ->label('المجموعة')
                    ->badge()
                    ->sortable(),
                
                Tables\Columns\IconColumn::make('is_public')
                    ->label('ظاهر')
                    ->boolean()
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('آخر تعديل')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
            ])
            ->defaultSort('group', 'asc')
            ->groups([
                Tables\Grouping\Group::make('group')
                    ->label('المجموعة')
                    ->collapsible(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('type')
                    ->label('نوع الحقل')
                    ->options([
                        'text' => 'نص',
                        'textarea' => 'نص طويل',
                        'number' => 'رقم',
                        'boolean' => 'نعم/لا',
                        'image' => 'صورة',
                        'json' => 'JSON',
                    ]),
                
                Tables\Filters\SelectFilter::make('group')
                    ->label('المجموعة')
                    ->options(fn () => Setting::distinct()->pluck('group', 'group')->toArray()),
                
                Tables\Filters\TernaryFilter::make('is_public')
                    ->label('ظاهر في الواجهة'),
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->label('تعديل'),
                
                Tables\Actions\DeleteAction::make()
                    ->label('حذف'),
                
                Tables\Actions\Action::make('reset')
                    ->label('إعادة تعيين')
                    ->icon('heroicon-o-arrow-path')
                    ->color('warning')
                    ->action(fn (Setting $record) => $record->update(['value' => '']))
                    ->requiresConfirmation(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    
                    Tables\Actions\BulkAction::make('export')
                        ->label('تصدير كـ JSON')
                        ->icon('heroicon-o-arrow-down-tray')
                        ->action(fn ($records) => response()->streamDownload(
                            function () use ($records) {
                                echo json_encode($records->pluck('value', 'key')->toArray(), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
                            },
                            'settings-export-' . date('Y-m-d') . '.json'
                        )),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSettings::route('/'),
            'create' => Pages\CreateSetting::route('/create'),
            'edit' => Pages\EditSetting::route('/{record}/edit'),
        ];
    }
    
    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }
}