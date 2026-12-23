<?php

namespace App\Filament\Resources\Projects;

use App\Models\Project;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use UnitEnum;

/**
 * The websites shown on the Home and Work pages.
 */
class ProjectResource extends Resource
{
    protected static ?string $model = Project::class;
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPhoto;
    protected static string|UnitEnum|null $navigationGroup = 'Website content';
    protected static ?string $navigationLabel = 'Our Work';
    protected static ?string $modelLabel = 'website';
    protected static ?string $pluralModelLabel = 'our work';
    protected static ?int $navigationSort = 19;
    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->label('Business name')->required()->maxLength(120),
            Toggle::make('is_active')->label('Show on the website')->default(true)->inline(false),
            TextInput::make('industry')->label('Industry')->helperText('For example: Healthcare staffing')->required()->maxLength(80),
            TextInput::make('location')->label('Location')->helperText('For example: Bath, UK')->maxLength(80),
            TextInput::make('url')->label('Website address')->helperText('Optional. Add it once the website is live; a Visit link appears.')->url()->maxLength(255)->columnSpanFull(),
            Textarea::make('summary')->label('Short description')->rows(3)->maxLength(400)->columnSpanFull(),
            FileUpload::make('image')
                ->label('Desktop screenshot')
                ->helperText('1600 x 1000 pixels (16:10), WebP or JPG.')
                ->image()
                ->disk('public')
                ->directory('projects')
                ->visibility('public'),
            FileUpload::make('image_phone')
                ->label('Phone screenshot')
                ->helperText('480 x 1040 pixels, WebP or JPG.')
                ->image()
                ->disk('public')
                ->directory('projects')
                ->visibility('public'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->weight('bold')->searchable(),
                TextColumn::make('industry'),
                TextColumn::make('location'),
                ToggleColumn::make('is_active')->label('Shown'),
            ])
            ->reorderable('sort_order')
            ->defaultSort('sort_order')
            ->recordActions([EditAction::make(), DeleteAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListProjects::route('/'),
            'create' => CreateProject::route('/create'),
            'edit' => EditProject::route('/{record}/edit'),
        ];
    }
}
