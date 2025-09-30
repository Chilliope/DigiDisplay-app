<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Nette\Utils\FileInfo;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('product')->required(),
                TextInput::make('stock')->required()->numeric(),
                TextInput::make('price')->required()->numeric(),
                Textarea::make('description')->nullable(),
                FileUpload::make('thumbnail')->required(),
                FileUpload::make('slide1')->nullable(),
                FileUpload::make('slide2')->nullable(),
                FileUpload::make('slide3')->nullable(),

                Select::make('category_id')
                ->label('Category')
                ->relationship('category', 'category') 
                ->required(),
            ]);
    }
}
