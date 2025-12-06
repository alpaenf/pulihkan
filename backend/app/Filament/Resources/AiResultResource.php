<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AiResultResource\Pages;
use App\Filament\Resources\AiResultResource\RelationManagers;
use App\Models\AiResult;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class AiResultResource extends Resource
{
    protected static ?string $model = AiResult::class;

    protected static ?string $navigationIcon = 'heroicon-o-sparkles';
    
    protected static ?string $navigationLabel = 'Ai Result';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Jurnal')
                    ->schema([
                        Forms\Components\Select::make('user_id')
                            ->label('User')
                            ->relationship('user', 'name')
                            ->required()
                            ->disabled(),
                        Forms\Components\Select::make('journal_id')
                            ->label('Journal')
                            ->relationship('journal', 'journal_date')
                            ->required()
                            ->disabled(),
                    ])->columns(2),
                    
                Forms\Components\Section::make('Hasil Analisis')
                    ->schema([
                        Forms\Components\TextInput::make('burnout_score')
                            ->label('Burnout Score')
                            ->required()
                            ->numeric()
                            ->minValue(0)
                            ->maxValue(100)
                            ->suffix('%')
                            ->disabled(),
                        Forms\Components\TextInput::make('stress_level')
                            ->label('Stress Level')
                            ->required()
                            ->disabled(),
                        Forms\Components\TextInput::make('dominant_emotion')
                            ->label('Emosi Dominan')
                            ->disabled(),
                        Forms\Components\TextInput::make('sentiment_label')
                            ->label('Sentimen')
                            ->disabled(),
                    ])->columns(2),
                    
                Forms\Components\Section::make('Detail')
                    ->schema([
                        Forms\Components\Textarea::make('ai_summary')
                            ->label('Ringkasan AI')
                            ->rows(4)
                            ->disabled()
                            ->columnSpanFull(),
                        Forms\Components\Placeholder::make('emotion_scores_display')
                            ->label('Skor Emosi Detail')
                            ->content(function ($record) {
                                if (!$record || !$record->emotion_scores) {
                                    return 'Tidak ada data';
                                }
                                
                                $scores = is_array($record->emotion_scores) 
                                    ? $record->emotion_scores 
                                    : json_decode($record->emotion_scores, true);
                                    
                                $output = '';
                                foreach ($scores as $emotion => $score) {
                                    $percentage = is_numeric($score) ? round($score, 1) : 0;
                                    $output .= ucfirst($emotion) . ': ' . $percentage . '%' . "\n";
                                }
                                return nl2br($output);
                            })
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('user.name')
                    ->label('User')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('journal.journal_date')
                    ->label('Tanggal Jurnal')
                    ->date('d M Y')
                    ->sortable(),
                Tables\Columns\TextColumn::make('burnout_score')
                    ->label('Burnout Score')
                    ->numeric()
                    ->sortable()
                    ->badge()
                    ->color(fn (int $state): string => match (true) {
                        $state < 30 => 'success',
                        $state < 50 => 'warning',
                        $state < 70 => 'danger',
                        default => 'danger',
                    }),
                Tables\Columns\TextColumn::make('stress_level')
                    ->label('Stress Level')
                    ->searchable()
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'low' => 'success',
                        'moderate' => 'warning',
                        'high' => 'danger',
                        'severe' => 'danger',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('dominant_emotion')
                    ->label('Emosi Dominan')
                    ->searchable()
                    ->formatStateUsing(fn ($state) => $state ? ucfirst($state) : '-')
                    ->badge()
                    ->color('info'),
                Tables\Columns\TextColumn::make('sentiment_label')
                    ->label('Sentimen')
                    ->searchable()
                    ->formatStateUsing(fn ($state) => $state ? ucfirst($state) : '-')
                    ->badge()
                    ->color(fn (?string $state): string => match ($state) {
                        'positive' => 'success',
                        'negative' => 'danger',
                        'neutral' => 'warning',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: false),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAiResults::route('/'),
            'view' => Pages\ViewAiResult::route('/{record}'),
        ];
    }
}
