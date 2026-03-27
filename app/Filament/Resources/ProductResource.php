<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductResource\Pages;
use App\Filament\Resources\ProductResource\RelationManagers;
use App\Models\AttributeValue;
use App\Models\Product;
use Filament\Forms;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\ProductResource\Widgets\LowStockProductsOverview; // ADDED: Import your widget class

// The 'use function Laravel\Prompts\select;' is likely leftover and not used here.
// You can remove it if your editor highlights it as unused, but it won't break anything.
// use function Laravel\Prompts\select; 

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static ?string $navigationIcon = 'heroicon-o-queue-list';

    protected static ?int $navigationSort = 6;

    protected static ?string $navigationGroup = 'Product';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('name')
                    ->required()
                    ->maxLength(255)
                    ->columnSpanFull(),
                Select::make('category_id')
                    ->relationship('category', 'name')
                    ->required(),
                Select::make('brand_id')
                    ->relationship('brand', 'name')
                    ->required(),
                Select::make('unit_type_id')
                    ->relationship('unitType', 'name')
                    ->required(),

                TextInput::make('price')
                    ->required()
                    ->numeric()
                    ->prefix('₱'), // Changed '$' to '₱' for Philippine Peso, match dashboard
                Textarea::make('description')
                    ->autosize()
                    ->default(null)
                    ->columnSpanFull(),
                Repeater::make('attributeProducts')
                    ->label('Product Attribute')
                    ->relationship()
                    ->schema([
                        Select::make('attribute_id')
                            ->relationship('attribute', 'name')
                            ->live(),
                        Select::make('attribute_value_id')
                            ->label('Value')
                            ->options(function (Get $get) {
                                return AttributeValue::where('attribute_id', $get('attribute_id'))->pluck('value_name', 'id');
                            })
                    ])
                    ->columns(2)
                    ->columnSpanFull()
                    ->addActionLabel('Add Attribute'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->searchable(),
                // Removed ->numeric() from category.name as it's a string
                TextColumn::make('category.name')
                    ->sortable(),
                // Removed ->numeric() from brand.name as it's a string
                TextColumn::make('brand.name')
                    ->sortable(),
                TextColumn::make('quantity')
                    ->numeric()
                    ->sortable()
                    ->default(0)
                    ->color(function (int $state): string {
                        $lowStockThreshold = 10; // You can adjust this value as needed
            
                        if ($state <= 0) {
                            return 'danger'; // Red for out of stock
                        } elseif ($state <= $lowStockThreshold) {
                            return 'warning'; // Yellow/Orange for low stock
                        }
                        return 'success'; // Green for sufficient stock
                    })
                    ->badge(), // Display quantity as a colored badge
                TextColumn::make('unitType.name'),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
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

    // ADDED: getWidgets method to register your widget at the resource level
    public static function getWidgets(): array
    {
        return [
            LowStockProductsOverview::class, // Register your widget here
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProducts::route('/'),
            'create' => Pages\CreateProduct::route('/create'),
            'edit' => Pages\EditProduct::route('/{record}/edit'),
        ];
    }
}
