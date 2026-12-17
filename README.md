![Fullscreen Editor for Filament by Gordeev.Pro](docs/cover.jpg)

# Fullscreen Editor for Filament

Expand a Filament RichEditor without opening another page. Write in the same field, then press **Escape** to return to the rest of the form. Your edits stay in place until you save or discard them.

**Filament 5** · Laravel 13 · PHP 8.4+ · Apache-2.0 · [Русская инструкция](README.ru.md)

| Before · Article and newsletter | After · Article in fullscreen |
| --- | --- |
| [![Two editors in the form](docs/form.jpg)](docs/form.jpg) | [![Article editor in light mode](docs/light.jpg)](docs/light.jpg) |

## Installation

Install the package via Composer and publish the Filament assets:

~~~sh
composer require gordeevpro/filament-editor-fullscreen
php artisan filament:assets
~~~

Laravel discovers the service provider automatically. The package includes its own JavaScript and CSS. No custom theme, Node build, database migration or Starter Kit is required. Publish the assets again after updating the package.

## Add the toolbar button

If you already configure the toolbar, append **['fullscreen']** as one more group. The following example defines a complete toolbar.

~~~php
use Filament\Forms\Components\RichEditor;

RichEditor::make('body')
    ->toolbarButtons([
        ['bold', 'italic', 'underline', 'strike', 'link'],
        ['h2', 'h3', 'blockquote'],
        ['bulletList', 'orderedList'],
        ['undo', 'redo'],
        ['fullscreen'],
    ]);
~~~

The provider registers the tool. Each field chooses whether to show it. For the other available buttons, see the [Filament 5 toolbar documentation](https://filamentphp.com/docs/5.x/forms/rich-editor).

## Editing

1. Click the four arrows in the toolbar of the field you want to expand.
2. Keep writing. The toolbar stays at the top as you scroll through the article.
3. Press **Escape** or click the arrows again to return to the form.
4. Save the form as usual. Leaving fullscreen does not save to the database.

You can use the tool on several editors in one form. Each keeps its own content.

## Dark mode and mobile

[![Fullscreen article in dark mode](docs/dark.jpg)](docs/dark.jpg)

[Dark form with two editors](docs/form-dark.jpg) · [Mobile screenshot at 390 px](docs/phone.jpg)

## Troubleshooting

**Missing button?** Check that the field is a RichEditor and that its toolbar includes the lowercase key **fullscreen**.

**Button visible but inactive?** Run **php artisan filament:assets** again and reload the page. Verify that your deployment serves both published editor-fullscreen files.

## Compatibility

Tested with Filament 5.11.4, Laravel 13.43.0 and PHP 8.4.1 on a standalone panel. The toolbar label is translated into English, Russian and Simplified Chinese.

## Support

This package is open source and free to use under the Apache 2.0 license. If it saves your team time in production, you can support ongoing maintenance and compatibility releases on Boosty:

[![Support on Boosty](https://img.shields.io/badge/Support_on-Boosty-F15F2C?style=for-the-badge&logo=boosty&logoColor=white)](https://boosty.to/gordeevpro)

[Apache-2.0 license](LICENSE.md) · [Gordeev.Pro](https://gordeev.pro)
