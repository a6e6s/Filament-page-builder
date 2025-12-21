<x-dynamic-component :component="$getFieldWrapperView()" :field="$field"><div x-data="pageBuilder({
            state: $wire.$entangle('{{ $getStatePath() }}'),
            templates: {{ Js::from($getTemplates()) }},
            groupLabels: {{ Js::from($getGroupLabels()) }},
            allowCustomSections: {{ Js::from($getAllowCustomSections()) }},
            withCodeEditor: {{ Js::from($getWithCodeEditor()) }},
            previewMode: {{ Js::from($getPreviewMode()) }},
        })" x-init="init()" class="fi-page-builder">
        <div class="fi-page-builder-container">
            {{-- Sidebar: Template Library --}}
            <div class="fi-page-builder-sidebar">
                <div class="fi-page-builder-sidebar-inner">
                    {{-- Sidebar Header --}}
                    <div class="fi-page-builder-sidebar-header">
                        <h3 class="fi-page-builder-sidebar-title">Section Templates</h3>
                        <p class="fi-page-builder-sidebar-subtitle">Drag sections to the canvas</p>
                    </div>

                    {{-- Search --}}
                    <div class="fi-page-builder-search">
                        <div class="fi-page-builder-search-wrapper">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="fi-page-builder-search-icon">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                            </svg>
                            <input
                                type="text"
                                x-model="searchQuery"
                                placeholder="Search templates..."
                                class="fi-page-builder-search-input"
                            />
                        </div>
                    </div>

                    {{-- Template Groups --}}
                    <div class="fi-page-builder-groups">
                        <template x-for="(groupTemplates, groupKey) in filteredTemplates" :key="groupKey">
                            <div class="fi-page-builder-group">
                                {{-- Group Header --}}
                                <button
                                    type="button"
                                    x-on:click="toggleGroup(groupKey)"
                                    class="fi-page-builder-group-header"
                                >
                                    <span class="fi-page-builder-group-name" x-text="groupLabels[groupKey] || groupKey"></span>
                                    <div class="fi-page-builder-group-meta">
                                        <span class="fi-page-builder-group-count" x-text="groupTemplates.length"></span>
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="fi-page-builder-group-chevron" x-bind:class="{ 'expanded': expandedGroups.includes(groupKey) }">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                                        </svg>
                                    </div>
                                </button>

                                {{-- Group Templates --}}
                                <div x-show="expandedGroups.includes(groupKey)" x-transition class="fi-page-builder-group-content">
                                    <template x-for="template in groupTemplates" :key="template.id">
                                        <div
                                            class="fi-page-builder-template"
                                            x-bind:data-template-id="template.id"
                                            x-bind:data-template-group="groupKey"
                                            draggable="true"
                                            x-on:dragstart="handleDragStart($event, template, groupKey)"
                                            x-on:dragend="handleDragEnd($event)"
                                        >
                                            <div class="fi-page-builder-template-inner">
                                                <div class="fi-page-builder-template-icon">
                                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.429 9.75 2.25 12l4.179 2.25m0-4.5 5.571 3 5.571-3m-11.142 0L2.25 7.5 12 2.25l9.75 5.25-4.179 2.25m0 0L12 12.75l-5.571-3m11.142 0-4.179 2.25L12 12.75l-5.571-3m5.571-3V2.25" />
                                                    </svg>
                                                </div>
                                                <div class="fi-page-builder-template-info">
                                                    <p class="fi-page-builder-template-name" x-text="template.name"></p>
                                                    <p class="fi-page-builder-template-desc" x-text="template.description"></p>
                                                </div>
                                            </div>
                                            <button
                                                type="button"
                                                x-on:click.stop="addSection(template, groupKey)"
                                                class="fi-page-builder-template-add"
                                            >
                                                + Add Section
                                            </button>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </template>

                        {{-- Empty State --}}
                        <div x-show="Object.keys(filteredTemplates).length === 0" class="fi-page-builder-empty" style="padding: 2rem;">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width: 2rem; height: 2rem; opacity: 0.5; margin-bottom: 0.5rem;">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                            </svg>
                            <p style="font-size: 0.875rem; margin: 0;">No templates found</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Main: Canvas / Drop Zone --}}
            <div class="fi-page-builder-canvas">
                <div
                    class="fi-page-builder-canvas-inner"
                    x-bind:class="{ 'dragging-over': isDraggingOver }"
                    x-on:dragover.prevent="isDraggingOver = true"
                    x-on:dragleave.prevent="isDraggingOver = false"
                    x-on:drop.prevent="handleDrop($event)"
                    x-ref="dropZone"
                >
                    {{-- Canvas Header --}}
                    <div class="fi-page-builder-canvas-header">
                        <div class="fi-page-builder-canvas-header-left">
                            <h3 class="fi-page-builder-canvas-title">Page Canvas</h3>
                            <span class="fi-page-builder-canvas-count">
                                <span x-text="sections.length"></span> section(s)
                            </span>
                        </div>
                        <div class="fi-page-builder-canvas-actions">
                            <button
                                type="button"
                                x-on:click="clearAllSections()"
                                x-show="sections.length > 0"
                                class="fi-page-builder-icon-btn danger"
                                title="Clear all sections"
                            >
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width: 1.25rem; height: 1.25rem;">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    {{-- Sections List --}}
                    <div class="fi-page-builder-sections" x-ref="sectionsContainer">
                        {{-- Empty State --}}
                        <div x-show="sections.length === 0" class="fi-page-builder-empty">
                            <div class="fi-page-builder-empty-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 16.875h3.375m0 0h3.375m-3.375 0V13.5m0 3.375v3.375M6 10.5h2.25a2.25 2.25 0 0 0 2.25-2.25V6a2.25 2.25 0 0 0-2.25-2.25H6A2.25 2.25 0 0 0 3.75 6v2.25A2.25 2.25 0 0 0 6 10.5Zm0 9.75h2.25A2.25 2.25 0 0 0 10.5 18v-2.25a2.25 2.25 0 0 0-2.25-2.25H6a2.25 2.25 0 0 0-2.25 2.25V18A2.25 2.25 0 0 0 6 20.25Zm9.75-9.75H18a2.25 2.25 0 0 0 2.25-2.25V6A2.25 2.25 0 0 0 18 3.75h-2.25A2.25 2.25 0 0 0 13.5 6v2.25a2.25 2.25 0 0 0 2.25 2.25Z" />
                                </svg>
                            </div>
                            <h4 class="fi-page-builder-empty-title">Start Building Your Page</h4>
                            <p class="fi-page-builder-empty-text">Drag sections from the sidebar or click "Add Section" to start building your page.</p>
                        </div>

                        {{-- Section Items --}}
                        <template x-for="(section, index) in sections" :key="section.id">
                            <div
                                class="fi-page-builder-section"
                                x-bind:data-section-id="section.id"
                                x-bind:data-section-order="section.order"
                            >
                                {{-- Section Header --}}
                                <div class="fi-page-builder-section-header">
                                    <div class="fi-page-builder-section-handle drag-handle">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width: 1rem; height: 1rem;">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                                        </svg>
                                    </div>

                                    <div class="fi-page-builder-section-info">
                                        <span class="fi-page-builder-section-name" x-text="getTemplateName(section.template_id)"></span>
                                        <span class="fi-page-builder-section-tag" x-text="section.template_group"></span>
                                    </div>

                                    <div class="fi-page-builder-section-actions">
                                        <button type="button" x-on:click="duplicateSection(section.id)" class="fi-page-builder-section-action" title="Duplicate">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width: 1rem; height: 1rem;">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 17.25v3.375c0 .621-.504 1.125-1.125 1.125h-9.75a1.125 1.125 0 0 1-1.125-1.125V7.875c0-.621.504-1.125 1.125-1.125H6.75a9.06 9.06 0 0 1 1.5.124m7.5 10.376h3.375c.621 0 1.125-.504 1.125-1.125V11.25c0-4.46-3.243-8.161-7.5-8.876a9.06 9.06 0 0 0-1.5-.124H9.375c-.621 0-1.125.504-1.125 1.125v3.5m7.5 10.375H9.375a1.125 1.125 0 0 1-1.125-1.125v-9.25m12 6.625v-1.875a3.375 3.375 0 0 0-3.375-3.375h-1.5a1.125 1.125 0 0 1-1.125-1.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H9.75" />
                                            </svg>
                                        </button>
                                        <template x-if="allowCustomSections">
                                            <button type="button" x-on:click="openSaveAsTemplateModal(section)" class="fi-page-builder-section-action" title="Save as Template">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width: 1rem; height: 1rem;">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.593 3.322c1.1.128 1.907 1.077 1.907 2.185V21L12 17.25 4.5 21V5.507c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 0 1 11.186 0Z" />
                                                </svg>
                                            </button>
                                        </template>
                                        <button type="button" x-on:click="openEditor(section)" class="fi-page-builder-section-action edit" title="Edit">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width: 1rem; height: 1rem;">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                                            </svg>
                                        </button>
                                        <button type="button" x-on:click="removeSection(section.id)" class="fi-page-builder-section-action delete" title="Delete">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width: 1rem; height: 1rem;">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                            </svg>
                                        </button>
                                    </div>
                                </div>

                                {{-- Section Preview --}}
                                <div class="fi-page-builder-section-content">
                                    <div class="fi-page-builder-section-preview">
                                        <template x-if="section.data.heading">
                                            <p class="fi-page-builder-section-preview-title" x-text="section.data.heading"></p>
                                        </template>
                                        <template x-if="section.data.title && !section.data.heading">
                                            <p class="fi-page-builder-section-preview-title" x-text="section.data.title"></p>
                                        </template>
                                        <template x-if="section.data.subheading || section.data.subtitle || section.data.description">
                                            <p class="fi-page-builder-section-preview-subtitle" x-text="section.data.subheading || section.data.subtitle || section.data.description"></p>
                                        </template>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </div>
        </div>

        {{-- Section Editor Modal --}}
        <template x-if="editingSection && editorTemplate">
            <div class="fi-page-builder-modal-backdrop" x-on:click.self="closeEditor()" x-transition>
                <div class="fi-page-builder-modal fi-page-builder-editor-modal" x-on:click.stop>
                    {{-- Modal Header --}}
                    <div class="fi-page-builder-modal-header">
                        <div class="fi-page-builder-modal-header-info">
                            <h3 class="fi-page-builder-modal-title" x-text="'Edit: ' + editorTemplate.name"></h3>
                            <p class="fi-page-builder-modal-subtitle" x-text="editorTemplate.description"></p>
                        </div>
                        <button type="button" x-on:click="closeEditor()" class="fi-page-builder-icon-btn">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width: 1.25rem; height: 1.25rem;">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    {{-- Modal Tabs --}}
                    <div class="fi-page-builder-modal-tabs">
                        <button type="button" x-on:click="editorTab = 'content'" class="fi-page-builder-modal-tab" x-bind:class="{ 'active': editorTab === 'content' }">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width: 1rem; height: 1rem;">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                            </svg>
                            Content
                        </button>
                        <button type="button" x-on:click="editorTab = 'settings'" class="fi-page-builder-modal-tab" x-bind:class="{ 'active': editorTab === 'settings' }">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width: 1rem; height: 1rem;">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.325.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 0 1 1.37.49l1.296 2.247a1.125 1.125 0 0 1-.26 1.431l-1.003.827c-.293.241-.438.613-.43.992a7.723 7.723 0 0 1 0 .255c-.008.378.137.75.43.991l1.004.827c.424.35.534.955.26 1.43l-1.298 2.247a1.125 1.125 0 0 1-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.47 6.47 0 0 1-.22.128c-.331.183-.581.495-.644.869l-.213 1.281c-.09.543-.56.94-1.11.94h-2.594c-.55 0-1.019-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 0 1-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 0 1-1.369-.49l-1.297-2.247a1.125 1.125 0 0 1 .26-1.431l1.004-.827c.292-.24.437-.613.43-.991a6.932 6.932 0 0 1 0-.255c.007-.38-.138-.751-.43-.992l-1.004-.827a1.125 1.125 0 0 1-.26-1.43l1.297-2.247a1.125 1.125 0 0 1 1.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.086.22-.128.332-.183.582-.495.644-.869l.214-1.28Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            </svg>
                            Settings
                        </button>
                        <button type="button" x-on:click="editorTab = 'code'" class="fi-page-builder-modal-tab" x-bind:class="{ 'active': editorTab === 'code' }">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width: 1rem; height: 1rem;">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17.25 6.75 22.5 12l-5.25 5.25m-10.5 0L1.5 12l5.25-5.25m7.5-3-4.5 16.5" />
                            </svg>
                            Code
                        </button>
                    </div>

                    {{-- Modal Body --}}
                    <div class="fi-page-builder-modal-body">
                        {{-- Content Tab --}}
                        <div x-show="editorTab === 'content'" class="fi-page-builder-editor-fields">
                            <template x-for="field in editorTemplate.fields" :key="field.name">
                                <div class="fi-page-builder-field">
                                    <label class="fi-page-builder-field-label">
                                        <span x-text="field.label || field.name"></span>
                                    </label>

                                    {{-- Text Input --}}
                                    <template x-if="field.type === 'text'">
                                        <input type="text" class="fi-page-builder-input" x-model="editingSection.data[field.name]" />
                                    </template>

                                    {{-- Textarea --}}
                                    <template x-if="field.type === 'textarea'">
                                        <textarea class="fi-page-builder-textarea" x-model="editingSection.data[field.name]" rows="3"></textarea>
                                    </template>

                                    {{-- Color Picker --}}
                                    <template x-if="field.type === 'color'">
                                        <div class="fi-page-builder-color-field">
                                            <input type="color" class="fi-page-builder-color-input" x-model="editingSection.data[field.name]" />
                                            <input type="text" class="fi-page-builder-color-text" x-model="editingSection.data[field.name]" />
                                        </div>
                                    </template>

                                    {{-- Toggle --}}
                                    <template x-if="field.type === 'toggle'">
                                        <label class="fi-page-builder-toggle">
                                            <input type="checkbox" x-model="editingSection.data[field.name]" />
                                            <span class="fi-page-builder-toggle-switch"></span>
                                            <span class="fi-page-builder-toggle-label" x-text="editingSection.data[field.name] ? 'Enabled' : 'Disabled'"></span>
                                        </label>
                                    </template>

                                    {{-- Image --}}
                                    <template x-if="field.type === 'image'">
                                        <input type="text" class="fi-page-builder-input" x-model="editingSection.data[field.name]" placeholder="Enter image URL..." />
                                    </template>
                                </div>
                            </template>
                        </div>

                        {{-- Settings Tab --}}
                        <div x-show="editorTab === 'settings'" class="fi-page-builder-editor-settings">
                            <div class="fi-page-builder-field">
                                <label class="fi-page-builder-field-label">Custom CSS Classes</label>
                                <input type="text" class="fi-page-builder-input" x-model="editingSection.custom_classes" placeholder="e.g., my-custom-class" />
                            </div>

                            <div class="fi-page-builder-field">
                                <label class="fi-page-builder-field-label">Visibility</label>
                                <div class="fi-page-builder-visibility-options">
                                    <label class="fi-page-builder-checkbox-label">
                                        <input type="checkbox" x-model="editingSection.visibility.desktop" />
                                        Desktop
                                    </label>
                                    <label class="fi-page-builder-checkbox-label">
                                        <input type="checkbox" x-model="editingSection.visibility.tablet" />
                                        Tablet
                                    </label>
                                    <label class="fi-page-builder-checkbox-label">
                                        <input type="checkbox" x-model="editingSection.visibility.mobile" />
                                        Mobile
                                    </label>
                                </div>
                            </div>
                        </div>

                        {{-- Code Tab --}}
                        <div x-show="editorTab === 'code'" class="fi-page-builder-editor-code">
                            {{-- Mode Toggle --}}
                            <div class="fi-page-builder-code-mode-toggle">
                                <button type="button" x-on:click="codeMode = 'preview'" class="fi-page-builder-code-mode-btn" x-bind:class="{ 'active': codeMode === 'preview' }">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width: 1rem; height: 1rem;">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                    </svg>
                                    Preview
                                </button>
                                <template x-if="withCodeEditor">
                                    <button type="button" x-on:click="codeMode = 'edit'" class="fi-page-builder-code-mode-btn" x-bind:class="{ 'active': codeMode === 'edit' }">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width: 1rem; height: 1rem;">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                                        </svg>
                                        Edit HTML
                                    </button>
                                </template>
                            </div>

                            {{-- Preview Mode --}}
                            <div x-show="codeMode === 'preview'" class="fi-page-builder-code-preview-wrapper">
                                <div class="fi-page-builder-code-preview-label">
                                    <span>Generated HTML Preview</span>
                                    <button type="button" x-on:click="copyPreviewHtml()" class="fi-page-builder-copy-btn" title="Copy HTML">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width: 1rem; height: 1rem;">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 17.25v3.375c0 .621-.504 1.125-1.125 1.125h-9.75a1.125 1.125 0 0 1-1.125-1.125V7.875c0-.621.504-1.125 1.125-1.125H6.75a9.06 9.06 0 0 1 1.5.124m7.5 10.376h3.375c.621 0 1.125-.504 1.125-1.125V11.25c0-4.46-3.243-8.161-7.5-8.876a9.06 9.06 0 0 0-1.5-.124H9.375c-.621 0-1.125.504-1.125 1.125v3.5m7.5 10.375H9.375a1.125 1.125 0 0 1-1.125-1.125v-9.25m12 6.625v-1.875a3.375 3.375 0 0 0-3.375-3.375h-1.5a1.125 1.125 0 0 1-1.125-1.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H9.75" />
                                        </svg>
                                    </button>
                                </div>
                                <pre class="fi-page-builder-code-preview" x-text="generatePreviewHtml()"></pre>
                                <template x-if="editingSection.html_override">
                                    <div class="fi-page-builder-override-notice">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width: 1rem; height: 1rem;">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
                                        </svg>
                                        <span>This section has a custom HTML override. Switch to Edit mode to modify it.</span>
                                    </div>
                                </template>
                            </div>

                            {{-- Edit Mode --}}
                            <template x-if="withCodeEditor">
                                <div x-show="codeMode === 'edit'" class="fi-page-builder-code-edit-wrapper">
                                    <div class="fi-page-builder-field">
                                        <div class="fi-page-builder-code-edit-header">
                                            <label class="fi-page-builder-field-label">
                                                HTML Override
                                                <span class="fi-page-builder-badge">Advanced</span>
                                            </label>
                                            <div class="fi-page-builder-code-actions">
                                                <button type="button" x-on:click="loadDefaultHtml()" class="fi-page-builder-code-action-btn" title="Load default HTML template">
                                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width: 1rem; height: 1rem;">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99" />
                                                    </svg>
                                                    Load Template
                                                </button>
                                                <button type="button" x-on:click="clearHtmlOverride()" class="fi-page-builder-code-action-btn danger" x-bind:disabled="!editingSection.html_override" title="Clear override">
                                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width: 1rem; height: 1rem;">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                                    </svg>
                                                    Clear
                                                </button>
                                            </div>
                                        </div>
                                        <textarea 
                                            class="fi-page-builder-code-editor"
                                            x-model="editingSection.html_override"
                                            placeholder="<!-- Enter custom HTML to override the default template rendering -->

<section class=&quot;py-16 bg-gray-50&quot;>
    <div class=&quot;container mx-auto px-4&quot;>
        <h2 class=&quot;text-3xl font-bold text-center&quot;>Custom Section</h2>
        <p class=&quot;text-gray-600 text-center mt-4&quot;>Your custom HTML content here...</p>
    </div>
</section>"
                                            rows="15"
                                        ></textarea>
                                        <p class="fi-page-builder-field-hint">
                                            Custom HTML will completely replace the template's default rendering. Leave empty to use the template.
                                        </p>
                                    </div>
                                </div>
                            </template>

                            {{-- Read-only notice when code editor is disabled --}}
                            <template x-if="!withCodeEditor && codeMode === 'preview'">
                                <div class="fi-page-builder-readonly-notice">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width: 1.25rem; height: 1.25rem;">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
                                    </svg>
                                    <span>Code editing is disabled. Enable with <code>->withCodeEditor()</code> on the PageBuilder component.</span>
                                </div>
                            </template>
                        </div>
                    </div>

                    {{-- Modal Footer --}}
                    <div class="fi-page-builder-modal-footer">
                        <button type="button" x-on:click="closeEditor()" class="fi-page-builder-btn fi-page-builder-btn-secondary">
                            Cancel
                        </button>
                        <button type="button" x-on:click="saveSection()" class="fi-page-builder-btn fi-page-builder-btn-primary">
                            Save Changes
                        </button>
                    </div>
                </div>
            </div>
        </template>

        {{-- Save as Template Modal --}}
        <template x-if="saveTemplateModal.open">
            <div class="fi-page-builder-modal-backdrop" x-on:click.self="closeSaveAsTemplateModal()" x-transition>
                <div class="fi-page-builder-modal" style="max-width: 28rem;" x-on:click.stop>
                    {{-- Modal Header --}}
                    <div class="fi-page-builder-modal-header">
                        <div class="fi-page-builder-modal-header-info">
                            <h3 class="fi-page-builder-modal-title">Save as Template</h3>
                            <p class="fi-page-builder-modal-subtitle">Save this section as a reusable template</p>
                        </div>
                        <button type="button" x-on:click="closeSaveAsTemplateModal()" class="fi-page-builder-icon-btn">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width: 1.25rem; height: 1.25rem;">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    {{-- Modal Body --}}
                    <div class="fi-page-builder-modal-body">
                        <div class="fi-page-builder-editor-fields">
                            <div class="fi-page-builder-field">
                                <label class="fi-page-builder-field-label">Template Name *</label>
                                <input type="text" class="fi-page-builder-input" x-model="saveTemplateModal.name" placeholder="My Custom Template" />
                            </div>

                            <div class="fi-page-builder-field">
                                <label class="fi-page-builder-field-label">Description</label>
                                <textarea class="fi-page-builder-textarea" x-model="saveTemplateModal.description" rows="2" placeholder="Optional description..."></textarea>
                            </div>

                            <div class="fi-page-builder-field">
                                <label class="fi-page-builder-field-label">Group</label>
                                <select class="fi-page-builder-input" x-model="saveTemplateModal.group">
                                    <option value="custom">Custom Sections</option>
                                    <option value="my-templates">My Templates</option>
                                    <template x-for="(label, key) in groupLabels" :key="key">
                                        <option x-bind:value="key" x-text="label" x-show="key !== 'custom' && key !== 'my-templates'"></option>
                                    </template>
                                </select>
                            </div>
                        </div>
                    </div>

                    {{-- Modal Footer --}}
                    <div class="fi-page-builder-modal-footer">
                        <button type="button" x-on:click="closeSaveAsTemplateModal()" class="fi-page-builder-btn fi-page-builder-btn-secondary">
                            Cancel
                        </button>
                        <button type="button" x-on:click="saveAsTemplate()" class="fi-page-builder-btn fi-page-builder-btn-primary" x-bind:disabled="!saveTemplateModal.name.trim()">
                            Save Template
                        </button>
                    </div>
                </div>
            </div>
        </template></div></x-dynamic-component>
