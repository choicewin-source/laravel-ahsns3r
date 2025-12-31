<?php
// ✅ Relation Manager لعروض المنتج

namespace App\Filament\Admin\Resources\ProductResource\RelationManagers;

use App\Models\ProductEntry;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class EntriesRelationManager extends RelationManager
{
    protected static string $relationship = 'entries';

    protected static ?string $title = 'عروض الأسعار';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('معلومات العرض')
                    ->schema([
                        Forms\Components\Select::make('user_id')
                            ->label('المستخدم')
                            ->relationship('user', 'name')
                            ->searchable()
                            ->preload()
                            ->required(),
                        
                        Forms\Components\Select::make('shop_id')
                            ->label('المتجر')
                            ->relationship('shop', 'name')
                            ->searchable()
                            ->preload()
                            ->nullable(),
                        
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
                            ->maxSize(1024),
                        
                        Forms\Components\Textarea::make('notes')
                            ->label('ملاحظات')
                            ->rows(2)
                            ->maxLength(500),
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
                    ])->columns(2),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('id')
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('رقم العرض')
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('user.name')
                    ->label('المستخدم')
                    ->searchable()
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('shop_name')
                    ->label('المحل')
                    ->getStateUsing(fn ($record) => $record->shop ? $record->shop->name : ($record->manual_shop_name ?? 'غير محدد')),
                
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
                
                Tables\Filters\SelectFilter::make('city_id')
                    ->label('المدينة')
                    ->relationship('city', 'name'),
                
                Tables\Filters\TernaryFilter::make('is_featured')
                    ->label('العروض المميزة فقط'),
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make()
                    ->label('إضافة عرض جديد'),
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
                ]),
            ]);
    }
}