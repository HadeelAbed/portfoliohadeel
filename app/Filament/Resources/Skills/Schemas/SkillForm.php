<?php

namespace App\Filament\Resources\Skills\Schemas;

use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Grid;
use Filament\Forms\Components\TextInput;

class SkillForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('المهارة والتقنيات')
                    ->description('أضف المهارات التي تتقنها لتظهر في شريط المهارات.')
                    ->schema([
                        Grid::make(3)
                            ->schema([
                                TextInput::make('name')
                                    ->label('اسم المهارة')
                                    ->required()
                                    ->placeholder('مثال: Laravel'),
                                TextInput::make('icon')
                                    ->label('أيقونة (FontAwesome)')
                                    ->helperText('أدخل كلاس الأيقونة مثل fab fa-php')
                                    ->placeholder('fab fa-php'),
                                TextInput::make('delay')
                                    ->label('تأخير الحركة (Delay)')
                                    ->helperText('للأنسيابية في الظهور (AOS Delay)')
                                    ->numeric()
                                    ->default(0),
                            ]),
                    ])
            ]);
    }
}
