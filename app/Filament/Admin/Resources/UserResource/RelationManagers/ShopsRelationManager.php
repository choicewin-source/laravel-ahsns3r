<?php
// ✅ Relation Manager لمتاجر المستخدم

namespace App\Filament\Admin\Resources\UserResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class ShopsRelationManager extends RelationManager
{
    protected static string $relationship = 'shop';

    protected static ?string $title = 'متجر المستخدم';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('معلومات المتجر')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->label('اسم المتجر')
                            ->required()
                            ->maxLength(255),
                        
                        Forms\Components\TextInput::make('slug')
                            ->label('الرابط')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true),
                        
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
                            ->maxLength(20),
                        
                        Forms\Components\TextInput::make('address')
                            ->label('العنوان')
                            ->maxLength(500),
                        
                        Forms\Components\Textarea::make('description')
                            ->label('الوصف')
                            ->rows(3)
                            ->maxLength(1000),
                    ])->columns(2),
                
                Forms\Components\Section::make('الصور')
                    ->schema([
                        Forms\Components\FileUpload::make('logo')
                            ->label('الشعار')
                            ->image()
                            ->directory('shops/logos')
                            ->maxSize(1024)
                            ->circleCropper(),
                    ]),
                
                Forms\Components\Section::make('حالة المتجر')
                    ->schema([
                        Forms\Components\Toggle::make('is_approved')
                            ->label('موافقة الإدارة')
                            ->default(false),
                        
                        Forms\Components\Toggle::make('is_verified')
                            ->label('توثيق المتجر')
                            ->default(false),
                    ])->columns(2),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('name')
            ->columns([
                Tables\Columns\ImageColumn::make('logo')
                    ->label('الشعار')
                    ->circular(),
                
                Tables\Columns\TextColumn::make('name')
                    ->label('اسم المتجر')
                    ->searchable()
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('city.name')
                    ->label('المدينة')
                    ->sortable(),
                
                Tables\Columns\IconColumn::make('is_approved')
                    ->label('موافق عليه')
                    ->boolean()
                    ->sortable(),
                
                Tables\Columns\IconColumn::make('is_verified')
                    ->label('موثق')
                    ->boolean()
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('entries_count')
                    ->label('عدد العروض')
                    ->counts('entries'),
                
                Tables\Columns\TextColumn::make('created_at')
                    ->label('تاريخ التسجيل')
                    ->dateTime('d/m/Y')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_approved')
                    ->label('الموافق عليها فقط'),
                
                Tables\Filters\TernaryFilter::make('is_verified')
                    ->label('الموثقة فقط'),
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make()
                    ->label('إنشاء متجر')
                    ->visible(fn () => !$this->ownerRecord->shop),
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
            ]);
    }
}