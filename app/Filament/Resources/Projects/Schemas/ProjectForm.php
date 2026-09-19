<?php

namespace App\Filament\Resources\Projects\Schemas;

use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Grid;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\FileUpload;

class ProjectForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('معلومات المشروع')
                    ->description('إدارة بيانات المشروع باللغتين العربية والإنجليزية')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('title_ar')
                                    ->label('العنوان (بالعربية)')
                                    ->required(),
                                TextInput::make('title_en')
                                    ->label('Title (English)')
                                    ->required(),
                            ]),

                        Grid::make(2)
                            ->schema([
                                Textarea::make('description_ar')
                                    ->label('الوصف (بالعربية)')
                                    ->required(),
                                Textarea::make('description_en')
                                    ->label('Description (English)')
                                    ->required(),
                            ]),

                        FileUpload::make('image')
                            ->label('صورة المشروع')
                            ->image()
                            ->directory('projects')
                            ->columnSpanFull(),

                        Grid::make(2)
                            ->schema([
                                TextInput::make('link')
                                    ->label('رابط المشروع')
                                    ->url(),
                                TextInput::make('github_link')
                                    ->label('رابط GitHub')
                                    ->url(),
                            ]),
                    ])
            ]);
    }
}