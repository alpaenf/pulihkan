<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AffirmationResource\Pages;
use App\Models\Affirmation;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class AffirmationResource extends Resource
{
    protected static ?string $model = Affirmation::class;

    protected static ?string $navigationIcon = 'heroicon-o-sparkles';

    protected static ?string $navigationLabel = 'Kutipan Afirmatif';

    protected static ?string $modelLabel = 'Kutipan';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Textarea::make('content')
                    ->label('Kutipan')
                    ->required()
                    ->rows(3)
                    ->maxLength(500),
                
                Forms\Components\TextInput::make('author')
                    ->label('Penulis')
                    ->maxLength(255),
                
                Forms\Components\Select::make('category')
                    ->label('Kategori')
                    ->options([
                        'general' => 'Umum',
                        'self-compassion' => 'Self-Compassion',
                        'rest' => 'Istirahat',
                        'progress' => 'Progress',
                        'strength' => 'Kekuatan',
                        'support' => 'Dukungan',
                        'mindfulness' => 'Mindfulness',
                        'hope' => 'Harapan',
                    ])
                    ->default('general')
                    ->required(),
                
                Forms\Components\Toggle::make('is_active')
                    ->label('Aktif')
                    ->default(true),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('content')
                    ->label('Kutipan')
                    ->limit(50)
                    ->searchable(),
                
                Tables\Columns\TextColumn::make('author')
                    ->label('Penulis')
                    ->searchable(),
                
                Tables\Columns\TextColumn::make('category')
                    ->label('Kategori')
                    ->badge(),
                
                Tables\Columns\IconColumn::make('is_active')
                    ->label('Aktif')
                    ->boolean(),
                
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Aktif'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAffirmations::route('/'),
            'create' => Pages\CreateAffirmation::route('/create'),
            'edit' => Pages\EditAffirmation::route('/{record}/edit'),
        ];
    }
}
