<?php

namespace App\Filament\Resources\Links\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class LinkForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('subject_url')
                    ->label('Subject URL')
                    ->url()
                    ->rule('url:http,https')
                    ->required()
                    ->columnSpanFull(),

                TextInput::make('title')
                    ->afterStateUpdated(function (Get $get, Set $set, ?string $state, string $operation) {
                        // Editing a title must not change the address of a link that's already out there.
                        if ($operation === 'create' && ! $get('is_slug_changed_manually') && filled($state)) {
                            $set('slug', Str::slug($state));
                        }
                    })
                    ->live(onBlur: true)
                    ->required(),

                TextInput::make('slug')
                    ->afterStateUpdated(function (Set $set) {
                        $set('is_slug_changed_manually', true);
                    })
                    ->unique()
                    ->required(),

                Hidden::make('is_slug_changed_manually')
                    ->default(false)
                    ->dehydrated(false),

                MarkdownEditor::make('content')
                    ->required()
                    ->columnSpanFull()
                    ->toolbarButtons([
                        'bold',
                        'italic',
                        'link',
                        'heading',
                        'blockquote',
                        'codeBlock',
                        'bulletList',
                        'orderedList',
                    ]),

                DateTimePicker::make('published_at'),
            ]);
    }
}
