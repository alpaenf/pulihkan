<?php

namespace App\Filament\Resources;

use App\Filament\Resources\RecommendationResource\Pages;
use App\Models\Recommendation;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class RecommendationResource extends Resource
{
    protected static ?string $model = Recommendation::class;

    protected static ?string $navigationIcon = 'heroicon-o-light-bulb';

    protected static ?string $navigationLabel = 'Rekomendasi';

    protected static ?string $modelLabel = 'Rekomendasi';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('title')
                    ->label('Judul')
                    ->required()
                    ->maxLength(255),
                
                Forms\Components\Textarea::make('content')
                    ->label('Konten')
                    ->required()
                    ->rows(4),
                
                Forms\Components\Select::make('category')
                    ->label('Kategori')
                    ->options([
                        'breathing' => 'Pernapasan',
                        'movement' => 'Gerakan',
                        'social' => 'Sosial',
                        'academic' => 'Akademik',
                        'rest' => 'Istirahat',
                    ])
                    ->required(),
                
                Forms\Components\TextInput::make('min_burnout_score')
                    ->label('Skor Burnout Minimum')
                    ->numeric()
                    ->default(0)
                    ->minValue(0)
                    ->maxValue(100)
                    ->required(),
                
                Forms\Components\TextInput::make('max_burnout_score')
                    ->label('Skor Burnout Maximum')
                    ->numeric()
                    ->default(100)
                    ->minValue(0)
                    ->maxValue(100)
                    ->required(),
                
                Forms\Components\TextInput::make('icon')
                    ->label('Icon')
                    ->maxLength(255),
                
                Forms\Components\TextInput::make('priority')
                    ->label('Prioritas')
                    ->numeric()
                    ->default(0)
                    ->helperText('Semakin tinggi angka, semakin prioritas'),
                
                Forms\Components\Toggle::make('is_active')
                    ->label('Aktif')
                    ->default(true),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->label('Judul')
                    ->searchable(),
                
                Tables\Columns\TextColumn::make('category')
                    ->label('Kategori')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'breathing' => 'info',
                        'movement' => 'success',
                        'social' => 'warning',
                        'academic' => 'primary',
                        'rest' => 'gray',
                        default => 'gray',
                    }),
                
                Tables\Columns\TextColumn::make('min_burnout_score')
                    ->label('Min Score'),
                
                Tables\Columns\TextColumn::make('max_burnout_score')
                    ->label('Max Score'),
                
                Tables\Columns\TextColumn::make('priority')
                    ->label('Prioritas')
                    ->sortable(),
                
                Tables\Columns\IconColumn::make('is_active')
                    ->label('Aktif')
                    ->boolean(),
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
            'index' => Pages\ListRecommendations::route('/'),
            'create' => Pages\CreateRecommendation::route('/create'),
            'edit' => Pages\EditRecommendation::route('/{record}/edit'),
        ];
    }
}
