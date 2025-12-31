<?php
// ✅ تحسين ProductEntryResource

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\ProductEntryResource\Pages;
use App\Models\ProductEntry;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ProductEntryResource extends Resource
{
    protected static ?string $model = ProductEntry::class;
    
    protected static ?string $navigationIcon = 'heroicon-o-currency-dollar';
    
    protected static ?string $navigationLabel = 'عروض الأسعار';
    
    protected static ?string $pluralModelLabel = 'عروض الأسعار';
    
    protected static ?string $modelLabel = 'عرض سعر';
    
    protected static ?int $navigationSort = 5;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('معلومات المنتج')
                    ->schema([
                        Forms\Components\Select::make('product_id')
                            ->label('المنتج')
                            ->relationship('product', 'name')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->live()
                            ->afterStateUpdated(function ($state, callable $set) {
                                if ($state) {
                                    $product = \App\Models\Product::find($state);
                                    if ($product) {
                                        $set('category_id', $product->category_id);
                                        $set('sub_category_id', $product->sub_category_id);
                                        $set('brand_id', $product->brand_id);
                                    }
                                }
                            }),
                        
                        Forms\Components\Hidden::make('category_id'),
                        Forms\Components\Hidden::make('sub_category_id'),
                        Forms\Components\Hidden::make('brand_id'),
                    ]),
                
                Forms\Components\Section::make('معلومات البائع')
                    ->schema([
                        Forms\Components\Select::make('user_id')
                            ->label('المستخدم')
                            ->relationship('user', 'name')
                            ->searchable()
                            ->preload()
                            ->nullable(),
                        
                        Forms\Components\Select::make('shop_id')
                            ->label('المتجر')
                            ->relationship('shop', 'name')
                            ->searchable()
                            ->preload()
                            ->nullable()
                            ->live(),
                        
                        Forms\Components\TextInput::make('manual_shop_name')
                            ->label('اسم المحل (يدوي)')
                            ->maxLength(100)
                            ->nullable()
                            ->visible(fn ($get) => !$get('shop_id')),
                    ])->columns(2),
                
                Forms\Components\Section::make('تفاصيل السعر')
                    ->schema([
                        Forms\Components\TextInput::make('price')
                            ->label('السعر (شيكل)')
                            ->required()
                            ->numeric()
                            ->prefix('₪'),
                        
                        Forms\Components\Select::make('city_id')
                            ->label('المدينة')
                            ->relationship('city', 'name')
                            ->searchable()
                            ->preload()
                            ->required(),
                        
                        Forms\Components\Select::make('condition')
                            ->label('حالة المنتج')
                            ->options([
                                'new' => 'جديد',
                                'used' => 'مستعمل',
                            ])
                            ->default('new')
                            ->required(),
                    ])->columns(3),
                
                Forms\Components\Section::make('معلومات إضافية')
                    ->schema([
                        Forms\Components\TextInput::make('contact_phone')
                            ->label('رقم التواصل')
                            ->tel()
                            ->maxLength(20),
                        
                        Forms\Components\FileUpload::make('image')
                            ->label('صورة المنتج')
                            ->image()
                            ->directory('entries')
                            ->maxSize(2048),
                        
                        Forms\Components\Textarea::make('notes')
                            ->label('ملاحظات')
                            ->rows(3)
                            ->maxLength(1000),
                    ])->columns(2),
                
                Forms\Components\Section::make('حالة العرض')
                    ->schema([
                        Forms\Components\Select::make('status')
                            ->label('الحالة')
                            ->options([
                                'pending' => '⏳ قيد المراجعة',
                                'approved' => '✅ معتمد',
                                'rejected' => '❌ مرفوض',
                            ])
                            ->default('pending')
                            ->required(),
                        
                        Forms\Components\Toggle::make('is_featured')
                            ->label('عرض مميز')
                            ->default(false),
                        
                        Forms\Components\DateTimePicker::make('featured_until')
                            ->label('مميز حتى')
                            ->nullable()
                            ->visible(fn ($get) => $get('is_featured')),
                    ])->columns(3),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('#')
                    ->sortable()
                    ->searchable(),
                
                Tables\Columns\TextColumn::make('product.name')
                    ->label('المنتج')
                    ->searchable()
                    ->sortable()
                    ->limit(30),
                
                Tables\Columns\TextColumn::make('user.name')
                    ->label('المستخدم')
                    ->searchable()
                    ->sortable()
                    ->default('زائر'),
                
                Tables\Columns\TextColumn::make('shop_name_display')
                    ->label('المحل')
                    ->getStateUsing(fn (ProductEntry $record) => $record->shop ? $record->shop->name : ($record->manual_shop_name ?? 'غير محدد')),
                
                Tables\Columns\TextColumn::make('price')
                    ->label('السعر')
                    ->money('ILS')
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('city.name')
                    ->label('المدينة')
                    ->sortable(),
                
                Tables\Columns\BadgeColumn::make('status')
                    ->label('الحالة')
                    ->colors([
                        'warning' => 'pending',
                        'success' => 'approved',
                        'danger' => 'rejected',
                    ])
                    ->formatStateUsing(fn ($state) => match($state) {
                        'pending' => 'قيد المراجعة',
                        'approved' => 'معتمد',
                        'rejected' => 'مرفوض',
                        default => $state,
                    }),
                
                Tables\Columns\IconColumn::make('is_featured')
                    ->label('مميز')
                    ->boolean(),
                
                Tables\Columns\TextColumn::make('created_at')
                    ->label('تاريخ الإضافة')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('حالة العرض')
                    ->options([
                        'pending' => 'قيد المراجعة',
                        'approved' => 'معتمد',
                        'rejected' => 'مرفوض',
                    ]),
                
                Tables\Filters\SelectFilter::make('product_id')
                    ->label('المنتج')
                    ->relationship('product', 'name')
                    ->searchable()
                    ->preload(),
                
                Tables\Filters\SelectFilter::make('city_id')
                    ->label('المدينة')
                    ->relationship('city', 'name'),
                
                Tables\Filters\TernaryFilter::make('is_featured')
                    ->label('العروض المميزة فقط'),
                
                Tables\Filters\Filter::make('has_image')
                    ->label('لديه صورة')
                    ->query(fn ($query) => $query->whereNotNull('image')),
                
                Tables\Filters\Filter::make('price_range')
                    ->label('نطاق السعر')
                    ->form([
                        Forms\Components\TextInput::make('min_price')
                            ->label('الحد الأدنى')
                            ->numeric(),
                        Forms\Components\TextInput::make('max_price')
                            ->label('الحد الأقصى')
                            ->numeric(),
                    ])
                    ->query(function ($query, array $data) {
                        return $query
                            ->when($data['min_price'], fn ($q, $price) => $q->where('price', '>=', $price))
                            ->when($data['max_price'], fn ($q, $price) => $q->where('price', '<=', $price));
                    }),
            ])
            ->actions([
                Tables\Actions\Action::make('approve')
                    ->label('موافقة')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->action(fn (ProductEntry $record) => $record->update(['status' => 'approved']))
                    ->visible(fn (ProductEntry $record) => $record->status !== 'approved'),
                
                Tables\Actions\Action::make('reject')
                    ->label('رفض')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->action(fn (ProductEntry $record) => $record->update(['status' => 'rejected']))
                    ->visible(fn (ProductEntry $record) => $record->status !== 'rejected'),
                
                Tables\Actions\EditAction::make()
                    ->label('تعديل'),
                
                Tables\Actions\DeleteAction::make()
                    ->label('حذف'),
                
                Tables\Actions\Action::make('toggle_featured')
                    ->label('تبديل التميز')
                    ->icon('heroicon-o-star')
                    ->color('warning')
                    ->action(fn (ProductEntry $record) => $record->update(['is_featured' => !$record->is_featured])),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    
                    Tables\Actions\BulkAction::make('approve_selected')
                        ->label('موافقة على المحدد')
                        ->icon('heroicon-o-check-circle')
                        ->color('success')
                        ->action(fn ($records) => $records->each->update(['status' => 'approved'])),
                    
                    Tables\Actions\BulkAction::make('reject_selected')
                        ->label('رفض المحدد')
                        ->icon('heroicon-o-x-circle')
                        ->color('danger')
                        ->action(fn ($records) => $records->each->update(['status' => 'rejected'])),
                    
                    Tables\Actions\BulkAction::make('feature_selected')
                        ->label('تمييز المحدد')
                        ->icon('heroicon-o-star')
                        ->action(fn ($records) => $records->each->update(['is_featured' => true])),
                    
                    Tables\Actions\BulkAction::make('unfeature_selected')
                        ->label('إلغاء تمييز المحدد')
                        ->icon('heroicon-o-star')
                        ->action(fn ($records) => $records->each->update(['is_featured' => false])),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProductEntries::route('/'),
            'create' => Pages\CreateProductEntry::route('/create'),
            'edit' => Pages\EditProductEntry::route('/{record}/edit'),
        ];
    }
    
    public static function getNavigationBadge(): ?string
    {
        $pendingCount = static::getModel()::where('status', 'pending')->count();
        return $pendingCount > 0 ? $pendingCount : null;
    }
    
    public static function getNavigationBadgeColor(): string|array|null
    {
        return 'warning';
    }
}