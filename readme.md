# Filament Page Builder

A Filament v4 form component that enables users to build pages using a drag-and-drop canvas with predefined section templates.

## Features

- **Section Library** - Prebuilt & user-saved sections grouped into categories (Hero, Features, Team, Pricing, etc.)
- **Drag-and-Drop Canvas** - Visual builder UI using SortableJS
- **Section Editor** - Visual form fields for content (text, image upload, color picker, etc.)
- **Code Toggle** - Switch between visual editor ↔ raw editable HTML code
- **Section Persistence** - Save custom sections as templates for reuse
- **Database Templates** - Store custom templates in the database with user ownership
- **Frontend Rendering** - Eloquent cast for automatic HTML rendering
- **Tailwind Integration** - All sections use Tailwind classes

## Installation

### 1. Install via Composer

```bash
composer require a6e6s/filament-page-builder
```

### 2. Register the Plugin

Add the plugin to your Filament panel provider:

```php
use A6e6s\FilamentPageBuilder\FilamentPageBuilderPlugin;

public function panel(Panel $panel): Panel
{
    return $panel
        // ... other configuration
        ->plugins([
            FilamentPageBuilderPlugin::make(),
        ]);
}
```

### 3. Publish Assets

```bash
php artisan vendor:publish --tag=filament-page-builder-assets --force
```

### 4. Run Migrations (Optional - for custom templates)

If you want to enable the "Save as Template" feature:

```bash
php artisan vendor:publish --tag=filament-page-builder-migrations
php artisan migrate
```

### 5. Seed Default Templates (Optional)

```bash
php artisan db:seed --class="A6e6s\FilamentPageBuilder\Database\Seeders\DefaultTemplatesSeeder"
```

## Usage

### Model Setup

Before using the PageBuilder component, configure your model with the appropriate cast:

```php
use A6e6s\FilamentPageBuilder\Casts\AsPageBuilderData;

class Page extends Model
{
    protected $fillable = ['title', 'slug', 'content'];

    protected $casts = [
        'content' => AsPageBuilderData::class,
    ];
}
```

> **Note:** This cast returns an array for editing in Filament. For frontend rendering, see the [Frontend Rendering](#frontend-rendering) section.

### Basic Usage

```php
use A6e6s\FilamentPageBuilder\Components\PageBuilder;

public static function form(Form $form): Form
{
    return $form
        ->schema([
            PageBuilder::make('content')
                ->label('Page Content')
                ->columnSpanFull(),
        ]);
}
```

### With Options

```php
PageBuilder::make('content')
    ->label('Page Content')
    ->groups(['hero', 'features', 'cta'])  // Filter available template groups
    ->allowCustomSections()                  // Enable "Save as Template" button
    ->withCodeEditor()                       // Enable HTML code editing
    ->previewMode(true)                      // Enable preview mode toggle
    ->columnSpanFull()
```

### Enable "Save as Template" Feature

To allow users to save sections as custom templates, add the `HasPageBuilderActions` trait to your Filament page:

```php
use A6e6s\FilamentPageBuilder\Concerns\HasPageBuilderActions;

class CreatePage extends CreateRecord
{
    use HasPageBuilderActions;
    
    // ... rest of your page
}
```

## Available Template Groups

| Group | Description |
|-------|-------------|
| `hero` | Hero sections with headlines and CTAs |
| `features` | Feature grids and alternating layouts |
| `team` | Team member displays |
| `pricing` | Pricing tables and cards |
| `testimonials` | Customer testimonials |
| `cta` | Call-to-action sections |
| `content` | Text blocks and image+text layouts |
| `footer` | Footer sections |
| `custom` | User-created custom sections |

## Frontend Rendering

### Using the Eloquent Cast

The easiest way to render PageBuilder content is using the `RenderedPageBuilderBlocks` cast:

```php
use A6e6s\FilamentPageBuilder\Casts\RenderedPageBuilderBlocks;

class Page extends Model
{
    protected $casts = [
        'content' => RenderedPageBuilderBlocks::class,
    ];
}
```

Then in your Blade view:

```blade
{{-- The cast returns an HtmlString, so it's not escaped --}}
<main>
    {{ $page->content }}
</main>
```

### Manual Rendering

You can also render blocks manually using the renderer service:

```php
use A6e6s\FilamentPageBuilder\Rendering\PageBuilderRenderer;

$renderer = app(PageBuilderRenderer::class);
$html = $renderer->render($jsonData);

// $html is an HtmlString
```

### Customizing Section Templates

Publish the section views to customize them:

```bash
php artisan vendor:publish --tag=filament-page-builder-views
```

This copies the section templates to `resources/views/vendor/filament-page-builder/sections/`.

Available section templates:
- `hero-centered.blade.php`
- `hero-split.blade.php`
- `features-grid.blade.php`
- `team-grid.blade.php`
- `pricing-cards.blade.php`
- `testimonials-carousel.blade.php`
- `cta-simple.blade.php`
- `content-text.blade.php`
- `content-image-text.blade.php`
- `footer-simple.blade.php`

Each template receives the following variables:
- `$data` - The section's data array
- `$section` - The full section object
- `$visibility` - Visibility settings (desktop, tablet, mobile)
- `$customClasses` - Custom CSS classes

### Caching

Enable render caching in your config:

```php
// config/filament-page-builder.php
'render_cache' => [
    'enabled' => true,
    'ttl' => 3600, // 1 hour
],
```

Clear the cache when content is updated:

```php
// In your model or observer
cache()->forget("page-builder:pages:{$page->id}:content");
```

## Database Schema

The package includes a migration for storing custom templates:

```php
Schema::create('page_builder_templates', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->nullable()->constrained()->cascadeOnDelete();
    $table->string('name');
    $table->string('slug')->unique();
    $table->text('description')->nullable();
    $table->string('group')->default('custom');
    $table->string('icon')->nullable();
    $table->json('fields')->nullable();
    $table->json('default_data')->nullable();
    $table->boolean('is_global')->default(false);
    $table->boolean('is_active')->default(true);
    $table->integer('sort_order')->default(0);
    $table->timestamps();
});
```

## JSON Data Structure

The PageBuilder stores data in the following JSON format:

```json
{
    "sections": [
        {
            "id": "uuid",
            "template_id": "hero-centered",
            "template_group": "hero",
            "order": 0,
            "data": {
                "heading": "Welcome to Our Site",
                "subheading": "Building the future together",
                "cta_text": "Get Started",
                "cta_url": "#"
            },
            "html_override": null,
            "visibility": {
                "desktop": true,
                "tablet": true,
                "mobile": true
            },
            "custom_classes": "",
            "created_at": "2024-01-01T00:00:00.000Z",
            "updated_at": "2024-01-01T00:00:00.000Z"
        }
    ],
    "meta": {
        "version": "1.0",
        "updated_at": "2024-01-01T00:00:00.000Z"
    }
}
```

## Configuration

Publish the config file:

```bash
php artisan vendor:publish --tag=filament-page-builder-config
```

## 🔐 Security & Best Practices

- **Admin-only input?** → You can safely use `HtmlString`.
- **Public submissions?** → Sanitize output:

    ```php
    use Illuminate\Support\HtmlString;
    use Mews\Purifier\Facades\Purifier;

    $clean = Purifier::clean($html);
    return new HtmlString($clean);
    ```

- **Custom Blade views** → The renderer uses real Blade views (not `renderString()`) for security and maintainability.
- **Fallback rendering** → Missing templates show an HTML comment in debug mode or render using the default HTML generator.

## Complete Example

### Model

```php
use A6e6s\FilamentPageBuilder\Casts\RenderedPageBuilderBlocks;

class Page extends Model
{
    protected $fillable = ['title', 'slug', 'content'];

    protected $casts = [
        'content' => RenderedPageBuilderBlocks::class,
    ];
}
```

### Filament Resource Form

```php
use A6e6s\FilamentPageBuilder\Components\PageBuilder;

public static function form(Form $form): Form
{
    return $form
        ->schema([
            Forms\Components\TextInput::make('title')->required(),
            Forms\Components\TextInput::make('slug')->required(),
            PageBuilder::make('content')
                ->allowCustomSections()
                ->withCodeEditor()
                ->columnSpanFull(),
        ]);
}
```

### Frontend View

```blade
<!DOCTYPE html>
<html>
<head>
    <title>{{ $page->title }}</title>
    @vite(['resources/css/app.css'])
</head>
<body>
    {{ $page->content }}
</body>
</html>
```

## License

MIT License
