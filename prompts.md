# prompts

## 🔹 Prompt A: Create a Filament Form Component Skeleton
Create a Filament v4 form component PageBuilder that extends Filament\Forms\Components\Component. It should:

Be instantiable via PageBuilder::make('column_name')
Support fluent methods like ->groups(['hero']), ->allowCustomSections()
Render a placeholder view initially
Store its state as JSON in the form’s data

## 🔹 Prompt B: Design the JSON Data Schema
Define the exact structure of the JSON this component will store. Include:

Template identifier (slug or ID)
Instance-specific data (text, image paths, colors)
Optional custom HTML override (for code mode)
Provide validation rules for this structure in PHP.

## 🔹 Prompt C: Build the Drag-and-Drop UI (Alpine + SortableJS)
Create a Blade view for the PageBuilder component that:

Shows a sidebar of available section templates (grouped)
Has a drop zone for added sections
Supports reordering via drag-and-drop (using SortableJS)
Each section shows a preview and “Edit” button
All interactivity handled via Alpine (no separate Livewire component)
⚠️ Must work inside Filament’s form — no full-page Livewire.


## 🔹 Prompt D: Implement the Section Editor Modal
When “Edit” is clicked on a section:

Open a modal (using Filament’s modal system or custom Alpine modal)
Dynamically generate form fields based on the section template’s editable fields (e.g., text, textarea, file, color)
On save, update the section’s data in the Alpine store
Sync final JSON to a hidden ```<textarea>``` tied to Filament’s form state

## 🔹 Prompt E: Add Code Mode Toggle
In the section editor modal, add a “Code” tab that shows:

A read-only preview of rendered HTML (with Tailwind)
OR an editable code editor (if ->withCodeEditor() is enabled)
Allow switching between Visual ↔ Code
When in code mode, save raw HTML as an override (stored alongside data)

## 🔹 Prompt F: Section Template Management
Provide a way to:

Seed default templates on plugin install (via migration/seeder)
Let users save any section as a new template (via “Save as Template” button)
Store custom templates in DB with user_id and group
Make them appear in the sidebar under “Custom” or user-defined groups

## 🔹 Prompt G: Frontend Rendering via Model Cast
Create a custom Eloquent cast named RenderedPageBuilderBlocks (or similar) that:
- Accepts a JSON column (e.g., content) containing an array of section blocks in the format:

```json
[
  {
    "template": "hero-01",
    "data": {
      "heading": "Welcome",
      "subheading": "Build pages visually",
      "bg_color": "bg-blue-500"
    }
  }
]
```
- Automatically renders the full HTML output by:
    - Fetching the corresponding SectionTemplate model (by template slug)
    - Rendering its Blade view (e.g., page-builder::sections.hero-01) or safely evaluating a stored Blade-compatible string
    - Passing the data as variables to the view
- Returns an HtmlString so the output is not escaped when used in Blade (e.g., {{ $page->rendered_content }} works correctly)
- Is stateless and cache-friendly (optionally support caching via config)
- Lives inside the plugin package (e.g., A6e6s\FilamentPageBuilder\Casts\RenderedPageBuilderBlocks)

Additionally:

* Provide clear documentation for users to apply the cast in their model:
* Ensure the renderer uses real Blade views (not renderString()) for security and maintainability:
* Default templates publishable to resources/views/vendor/page-builder/sections/
* Each section group maps to a view (e.g., hero-01.blade.php)
* Include graceful fallback for missing templates (e.g., HTML comment)


## 🔹 Prompt H: Filament Resource Integration Example
Provide a sample Filament Resource (e.g., PageResource) that uses PageBuilder::make('content') in its form, and shows how to display a preview or rendered output in the view() or table().





## 🔹 Prompt I: Refactor Default Templates to Use Flowbite
Refactor the filament-page-builder plugin to use Flowbite as the primary design and component system for all default section templates. Specifically:

1. Update Default Templates
Replace all built-in section templates (hero, pricing, team, etc.) with Flowbite’s official component markup (from flowbite.com/blocks)
Ensure templates use Flowbite’s semantic class structure and data attributes (e.g., data-carousel, data-accordion)
Group templates by Flowbite’s categories (Marketing, Application, E-commerce, etc.)



issues:
- ✅ when i click on Show Code i would like the section code to be loaded directly without the need to click load template
- ✅ the sort order of the sections inside the Page Canvas is not working, when i rearrange sections the order is not saved

feacher 
- when highlighting any html element in the priview tap i would like to add the option to add a custom its options
- i would like to add for any image on the  section the option to upload an image to the storage and get the path of the image
- ✅ i would like to add to the section settings the option to add a custom tailwind classes to the section
- i would like to add to the section settings the option to add a background color or gradient or image or video
