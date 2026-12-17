<?php

namespace GordeevPro\StarterKit\Filament\RichEditor;

use Filament\Forms\Components\RichEditor\Plugins\Contracts\RichContentPlugin;
use Filament\Forms\Components\RichEditor\RichEditorTool;
use Filament\Support\Icons\Heroicon;

class FullscreenPlugin implements RichContentPlugin
{
    public static function make(): static
    {
        return app(static::class);
    }

    public function getTipTapPhpExtensions(): array
    {
        return [];
    }

    public function getTipTapJsExtensions(): array
    {
        return [];
    }

    public function getEditorTools(): array
    {
        return [
            RichEditorTool::make('fullscreen')
                ->label(__('gsk-fullscreen::editor.fullscreen'))
                ->icon(Heroicon::OutlinedArrowsPointingOut)
                ->jsHandler("\$el.dispatchEvent(new CustomEvent('gp-fullscreen-toggle', { bubbles: true }))")
                ->extraAttributes(['data-editor-fullscreen-toggle' => true, 'aria-pressed' => 'false']),
        ];
    }

    public function getEditorActions(): array
    {
        return [];
    }
}
