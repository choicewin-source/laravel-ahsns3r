<?php
// ✅ تم إصلاح UserResource لإدارة المستخدمين والصلاحيات

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\UserResource\Pages;
use App\Filament\Admin\Resources\UserResource\RelationManagers;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Hash;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';
    
    protected static ?string $navigationLabel = 'المستخدمين';
    
    protected static ?string $pluralModelLabel = 'المستخدمين';
    
    protected static ?string $modelLabel = 'مستخدم';
    
    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('المعلومات الشخصية')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->label('الاسم الكامل')
                            ->required()
                            ->maxLength(255),
                        
                        Forms\Components\TextInput::make('email')
                            ->label('البريد الإلكتروني')
                            ->email()
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true),
                        
                        Forms\Components\TextInput::make('phone')
                            ->label('رقم الهاتف')
                            ->tel()
                            ->maxLength(20),
                    ])->columns(2),
                
                Forms\Components\Section::make('الأمان والصلاحيات')
                    ->schema([
                        Forms\Components\Select::make('role')
                            ->label('نوع الحساب')
                            ->required()
                            ->options([
                                'admin' => 'مدير النظام',
                                'shop' => 'صاحب متجر',
                                'user' => 'مستخدم عادي',
                            ])
                            ->default('user')
                            ->live(),
                        
                        Forms\Components\TextInput::make('password')
                            ->label('كلمة المرور')
                            ->password()
                            ->dehydrateStateUsing(fn ($state) => Hash::make($state))
                            ->dehydrated(fn ($state) => filled($state))
                            ->required(fn (string $context): bool => $context === 'create')
                            ->minLength(8)
                            ->same('password_confirmation')
                            ->revealable(),
                        
                        Forms\Components\TextInput::make('password_confirmation')
                            ->label('تأكيد كلمة المرور')
                            ->password()
                            ->required(fn (string $context): bool => $context === 'create')
                            ->revealable(),
                    ])->columns(2),
                
                Forms\Components\Section::make('حالة الحساب')
                    ->schema([
                        Forms\Components\Toggle::make('email_verified_at')
                            ->label('مفعل البريد الإلكتروني')
                            ->afterStateHydrated(function ($component, $state) {
                                $component->state($state !== null);
                            })
                            ->dehydrated(false)
                            ->afterStateUpdated(function ($state, $record) {
                                if ($state) {
                                    $record->email_verified_at = now();
                                } else {
                                    $record->email_verified_at = null;
                                }
                                $record->save();
                            }),
                        
                        Forms\Components\Toggle::make('is_active')
                            ->label('الحساب مفعل')
                            ->default(true)
                            ->onColor('success')
                            ->offColor('danger'),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('avatar')
                    ->label('الصورة')
                    ->defaultImageUrl(fn ($record) => 'https://ui-avatars.com/api/?name=' . urlencode($record->name) . '&background=e11d48&color=fff')
                    ->circular(),
                
                Tables\Columns\TextColumn::make('name')
                    ->label('الاسم')
                    ->searchable()
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('email')
                    ->label('البريد الإلكتروني')
                    ->searchable()
                    ->sortable(),
                
                Tables\Columns\BadgeColumn::make('role')
                    ->label('النوع')
                    ->colors([
                        'danger' => 'admin',
                        'warning' => 'shop',
                        'success' => 'user',
                    ])
                    ->formatStateUsing(fn ($state) => match($state) {
                        'admin' => 'مدير',
                        'shop' => 'متجر',
                        'user' => 'مستخدم',
                        default => $state,
                    }),
                
                Tables\Columns\IconColumn::make('email_verified_at')
                    ->label('مفعل')
                    ->getStateUsing(fn ($record) => $record->email_verified_at !== null)
                    ->boolean()
                    ->sortable(),
                
                Tables\Columns\IconColumn::make('is_active')
                    ->label('نشط')
                    ->boolean()
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('shop.name')
                    ->label('المتجر')
                    ->default('بدون متجر'),
                
                Tables\Columns\TextColumn::make('created_at')
                    ->label('تاريخ التسجيل')
                    ->dateTime('d/m/Y')
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('role')
                    ->label('نوع الحساب')
                    ->options([
                        'admin' => 'مدير',
                        'shop' => 'متجر',
                        'user' => 'مستخدم',
                    ]),
                
                Tables\Filters\TernaryFilter::make('email_verified_at')
                    ->label('البريد مفعل')
                    ->nullable(),
                
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('الحساب نشط'),
                
                Tables\Filters\Filter::make('has_shop')
                    ->label('لديه متجر')
                    ->query(fn (Builder $query) => $query->has('shop')),
            ])
            ->actions([
                Tables\Actions\Action::make('impersonate')
                    ->label('الدخول كـ')
                    ->icon('heroicon-o-arrow-right-start-on-rectangle')
                    ->action(fn (User $record) => auth()->loginUsingId($record->id))
                    ->visible(fn () => auth()->user()->role === 'admin'),
                
                Tables\Actions\EditAction::make()
                    ->label('تعديل'),
                
                Tables\Actions\DeleteAction::make()
                    ->label('حذف'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    
                    Tables\Actions\BulkAction::make('verify_emails')
                        ->label('تفعيل البريد المحدد')
                        ->action(fn ($records) => $records->each->update(['email_verified_at' => now()]))
                        ->icon('heroicon-o-envelope'),
                    
                    Tables\Actions\BulkAction::make('activate')
                        ->label('تفعيل المحدد')
                        ->action(fn ($records) => $records->each->update(['is_active' => true]))
                        ->icon('heroicon-o-check-circle'),
                    
                    Tables\Actions\BulkAction::make('deactivate')
                        ->label('تعطيل المحدد')
                        ->action(fn ($records) => $records->each->update(['is_active' => false]))
                        ->icon('heroicon-o-x-circle'),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\ShopsRelationManager::class,
            RelationManagers\EntriesRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }
    
    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }
}