<?php

namespace GordeevPro\StarterKit\Filament\RichEditor;

use Filament\Forms\Components\RichEditor;
use Filament\Support\Assets\Css;
use Filament\Support\Assets\Js;
use Filament\Support\Facades\FilamentAsset;
use Illuminate\Support\ServiceProvider;

class FullscreenServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $root = dirname(__DIR__, 3);
        $this->loadTranslationsFrom($root.'/resources/lang', 'gsk-fullscreen');
        FilamentAsset::register([
            Css::make('editor-fullscreen', $root.'/resources/dist/editor-fullscreen.css'),
            Js::make('editor-fullscreen', $root.'/resources/dist/editor-fullscreen.js'),
        ], package: 'gordeevpro/filament-editor-fullscreen');

        RichEditor::configureUsing(fn (RichEditor $editor) => $editor->plugins([FullscreenPlugin::make()]));
    }
}
