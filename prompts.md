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
Sync final JSON to a hidden <textarea> tied to Filament’s form state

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

## 🔹 Prompt G: Frontend Rendering System
Create a Blade component <x-filament-page-builder :blocks="$blocks" /> that:

Loops through the saved JSON
For each block, renders its template using stored data
Supports both prebuilt and custom templates
Escapes safely or renders HTML where appropriate
Uses only Tailwind classes — no external CSS

## 🔹 Prompt H: Filament Resource Integration Example
Provide a sample Filament Resource (e.g., PageResource) that uses PageBuilder::make('content') in its form, and shows how to display a preview or rendered output in the view() or table().

