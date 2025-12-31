<?php
// ✅ تحسين ShopResource

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\ShopResource\Pages;
use App\Filament\Admin\Resources\ShopResource\RelationManagers;
use App\Models\Shop;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class ShopResource extends Resource
{
    protected static ?string $model = Shop::class;
    
    protected static ?string $navigationIcon = 'heroicon-o-building-storefront';
    
    protected static ?string $navigationLabel = 'المتاجر';
    
    protected static ?string $pluralModelLabel = 'المتاجر';
    
    protected static ?string $modelLabel = 'متجر';
    
    protected static ?int $navigationSort = 4;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('معلومات المتجر')
                    ->schema([
                        Forms\Components\Select::make('user_id')
                            ->label('صاحب المتجر')
                            ->relationship('user', 'name')
                            ->searchable()
                            ->preload()
                            ->required(),
                        
                        Forms\Components\TextInput::make('name')
                            ->label('اسم المتجر')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(function ($state, $set) {
                                $set('slug', Str::slug($state) . '-' . rand(100, 999));
                            }),
                        
                        Forms\Components\TextInput::make('slug')
                            ->label('الرابط')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true)
                            ->helperText('سيتم استخدامه في روابط المتجر'),
                        
                        Forms\Components\Select::make('city_id')
                            ->label('المدينة')
                            ->relationship('city', 'name')
                            ->searchable()
                            ->preload()
                            ->required(),
                    ])->columns(2),
                
                Forms\Components\Section::make('معلومات الاتصال')
                    ->schema([
                        Forms\Components\TextInput::make('phone')
                            ->label('رقم الهاتف')
                            ->tel()
                            ->maxLength(20)
                            ->required(),
                        
                        Forms\Components\TextInput::make('whatsapp')
                            ->label('رقم واتساب')
                            ->tel()
                            ->maxLength(20),
                        
                        Forms\Components\TextInput::make('address')
                            ->label('العنوان التفصيلي')
                            ->maxLength(500),
                        
                        Forms\Components\TextInput::make('location_link')
                            ->label('رابط الموقع على الخريطة')
                            ->url()
                            ->maxLength(500),
                    ])->columns(2),
                
                Forms\Components\Section::make('وصف المتجر')
                    ->schema([
                        Forms\Components\Textarea::make('description')
                            ->label('الوصف')
                            ->rows(4)
                            ->maxLength(2000),
                        
                        Forms\Components\Textarea::make('working_hours')
                            ->label('ساعات العمل')
                            ->rows(2)
                            ->maxLength(500),
                    ])->columns(1),
                
                Forms\Components\Section::make('الصور')
                    ->schema([
                        Forms\Components\FileUpload::make('logo')
                            ->label('شعار المتجر')
                            ->image()
                            ->directory('shops/logos')
                            ->maxSize(1024)
                            ->imageResizeMode('cover')
                            ->imageCropAspectRatio('1:1')
                            ->imageResizeTargetWidth('200')
                            ->imageResizeTargetHeight('200'),
                        
                        Forms\Components\FileUpload::make('cover')
                            ->label('صورة الغلاف')
                            ->image()
                            ->directory('shops/covers')
                            ->maxSize(2048),
                    ])->columns(2),
                
                Forms\Components\Section::make('حالة المتجر')
                    ->schema([
                        Forms\Components\Toggle::make('is_approved')
                            ->label('موافقة الإدارة')
                            ->default(false)
                            ->onColor('success')
                            ->offColor('danger'),
                        
                        Forms\Components\Toggle::make('is_verified')
                            ->label('متجر موثق')
                            ->default(false)
                            ->onColor('primary'),
                        
                        Forms\Components\Toggle::make('is_active')
                            ->label('نشط')
                            ->default(true),
                        
                        Forms\Components\Toggle::make('is_featured')
                            ->label('مميز')
                            ->default(false),
                    ])->columns(4),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('logo')
                    ->label('الشعار')
                    ->circular(),
                
                Tables\Columns\TextColumn::make('name')
                    ->label('اسم المتجر')
                    ->searchable()
                    ->sortable()
                    ->description(fn ($record) => $record->user->name),
                
                Tables\Columns\TextColumn::make('city.name')
                    ->label('المدينة')
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('phone')
                    ->label('الهاتف')
                    ->searchable(),
                
                Tables\Columns\IconColumn::make('is_approved')
                    ->label('موافق')
                    ->boolean()
                    ->sortable(),
                
                Tables\Columns\IconColumn::make('is_verified')
                    ->label('موثق')
                    ->boolean()
                    ->sortable(),
                
                Tables\Columns\IconColumn::make('is_active')
                    ->label('نشط')
                    ->boolean()
                    ->sortable(),
                
                Tables\Columns\IconColumn::make('is_featured')
                    ->label('مميز')
                    ->boolean()
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('entries_count')
                    ->label('عدد العروض')
                    ->counts('entries')
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('created_at')
                    ->label('تاريخ التسجيل')
                    ->dateTime('d/m/Y')
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('city_id')
                    ->label('المدينة')
                    ->relationship('city', 'name'),
                
                Tables\Filters\TernaryFilter::make('is_approved')
                    ->label('الموافق عليها فقط'),
                
                Tables\Filters\TernaryFilter::make('is_verified')
                    ->label('الموثقة فقط'),
                
                Tables\Filters\TernaryFilter::make('is_featured')
                    ->label('المميزة فقط'),
                
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('النشطة فقط'),
            ])
            ->actions([
                Tables\Actions\Action::make('view_shop')
                    ->label('عرض المتجر')
                    ->icon('heroicon-o-eye')
                    ->url(fn ($record) => route('shop.show', $record->slug))
                    ->openUrlInNewTab(),
                
                Tables\Actions\EditAction::make()
                    ->label('تعديل'),
                
                Tables\Actions\DeleteAction::make()
                    ->label('حذف'),
                
                Tables\Actions\Action::make('approve')
                    ->label('موافقة')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->action(fn ($record) => $record->update(['is_approved' => true]))
                    ->visible(fn ($record) => !$record->is_approved),
                
                Tables\Actions\Action::make('verify')
                    ->label('توثيق')
                    ->icon('heroicon-o-shield-check')
                    ->color('primary')
                    ->action(fn ($record) => $record->update(['is_verified' => true]))
                    ->visible(fn ($record) => !$record->is_verified),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    
                    Tables\Actions\BulkAction::make('approve_selected')
                        ->label('موافقة على المحدد')
                        ->icon('heroicon-o-check-circle')
                        ->action(fn ($records) => $records->each->update(['is_approved' => true])),
                    
                    Tables\Actions\BulkAction::make('verify_selected')
                        ->label('توثيق المحدد')
                        ->icon('heroicon-o-shield-check')
                        ->action(fn ($records) => $records->each->update(['is_verified' => true])),
                    
                    Tables\Actions\BulkAction::make('activate_selected')
                        ->label('تفعيل المحدد')
                        ->action(fn ($records) => $records->each->update(['is_active' => true])),
                    
                    Tables\Actions\BulkAction::make('deactivate_selected')
                        ->label('تعطيل المحدد')
                        ->action(fn ($records) => $records->each->update(['is_active' => false])),
                    
                    Tables\Actions\BulkAction::make('feature_selected')
                        ->label('تمييز المحدد')
                        ->action(fn ($records) => $records->each->update(['is_featured' => true])),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\EntriesRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListShops::route('/'),
            'create' => Pages\CreateShop::route('/create'),
            'edit' => Pages\EditShop::route('/{record}/edit'),
        ];
    }
    
    public static function getNavigationBadge(): ?string
    {
        $pendingCount = static::getModel()::where('is_approved', false)->count();
        return $pendingCount > 0 ? $pendingCount : null;
    }
    
    public static function getNavigationBadgeColor(): string|array|null
    {
        return 'warning';
    }
}