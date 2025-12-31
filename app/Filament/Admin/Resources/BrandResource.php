<?php
// ✅ تم إنشاء BrandResource

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\BrandResource\Pages;
use App\Filament\Admin\Resources\BrandResource\RelationManagers;
use App\Models\Brand;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class BrandResource extends Resource
{
    protected static ?string $model = Brand::class;

    protected static ?string $navigationIcon = 'heroicon-o-tag';
    
    protected static ?string $navigationLabel = 'العلامات التجارية';
    
    protected static ?string $pluralModelLabel = 'العلامات التجارية';
    
    protected static ?string $modelLabel = 'علامة تجارية';
    
    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('المعلومات الأساسية')
                    ->schema([
                        Forms\Components\Select::make('sub_category_id')
                            ->label('القسم الفرعي')
                            ->relationship('subCategory', 'name')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->live()
                            ->afterStateUpdated(function ($state, callable $set) {
                                if ($state) {
                                    $subCategory = \App\Models\SubCategory::find($state);
                                    if ($subCategory) {
                                        $set('category_id', $subCategory->category_id);
                                    }
                                }
                            }),
                        
                        Forms\Components\Hidden::make('category_id'),
                        
                        Forms\Components\TextInput::make('name')
                            ->label('اسم العلامة التجارية')
                            ->required()
                            ->maxLength(100),
                        
                        Forms\Components\Textarea::make('description')
                            ->label('الوصف')
                            ->rows(2)
                            ->maxLength(500),
                    ])->columns(2),
                
                Forms\Components\Section::make('الصور')
                    ->schema([
                        Forms\Components\FileUpload::make('logo')
                            ->label('شعار العلامة التجارية')
                            ->image()
                            ->directory('brands/logos')
                            ->maxSize(1024)
                            ->imageResizeMode('contain')
                            ->imageResizeTargetWidth('200')
                            ->imageResizeTargetHeight('200'),
                    ]),
                
                Forms\Components\Section::make('الإعدادات')
                    ->schema([
                        Forms\Components\Toggle::make('is_active')
                            ->label('مفعلة')
                            ->default(true),
                        
                        Forms\Components\Toggle::make('is_popular')
                            ->label('شائعة')
                            ->default(false),
                        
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
                Tables\Columns\ImageColumn::make('logo')
                    ->label('الشعار')
                    ->defaultImageUrl(url('/images/default-brand.png')),
                
                Tables\Columns\TextColumn::make('name')
                    ->label('الاسم')
                    ->searchable()
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('subCategory.name')
                    ->label('القسم الفرعي')
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('subCategory.category.name')
                    ->label('التصنيف الرئيسي')
                    ->sortable(),
                
                Tables\Columns\IconColumn::make('is_active')
                    ->label('مفعلة')
                    ->boolean()
                    ->sortable(),
                
                Tables\Columns\IconColumn::make('is_popular')
                    ->label('شائعة')
                    ->boolean()
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('products_count')
                    ->label('عدد المنتجات')
                    ->counts('products'),
                
                Tables\Columns\TextColumn::make('sort_order')
                    ->label('الترتيب')
                    ->sortable(),
            ])
            ->defaultSort('sort_order', 'asc')
            ->filters([
                Tables\Filters\SelectFilter::make('sub_category_id')
                    ->label('القسم الفرعي')
                    ->relationship('subCategory', 'name'),
                
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('المفعلة فقط'),
                
                Tables\Filters\TernaryFilter::make('is_popular')
                    ->label('الشائعة فقط'),
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->label('تعديل'),
                
                Tables\Actions\DeleteAction::make()
                    ->label('حذف'),
                
                Tables\Actions\Action::make('manage_products')
                    ->label('إدارة المنتجات')
                    ->icon('heroicon-o-shopping-bag')
                    ->url(fn ($record) => \App\Filament\Admin\Resources\ProductResource::getUrl('index', ['tableFilters[brand_id][value]' => $record->id])),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    
                    Tables\Actions\BulkAction::make('activate')
                        ->label('تفعيل المحدد')
                        ->action(fn ($records) => $records->each->update(['is_active' => true])),
                    
                    Tables\Actions\BulkAction::make('deactivate')
                        ->label('تعطيل المحدد')
                        ->action(fn ($records) => $records->each->update(['is_active' => false])),
                    
                    Tables\Actions\BulkAction::make('mark_popular')
                        ->label('تحديد كشائعة')
                        ->action(fn ($records) => $records->each->update(['is_popular' => true])),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\ProductsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListBrands::route('/'),
            'create' => Pages\CreateBrand::route('/create'),
            'edit' => Pages\EditBrand::route('/{record}/edit'),
        ];
    }
    
    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }
}