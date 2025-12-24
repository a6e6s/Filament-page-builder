<x-dynamic-component :component="$getFieldWrapperView()" :field="$field">
    <div x-data="pageBuilder({
            state: $wire.$entangle('{{ $getStatePath() }}').live,
            statePath: '{{ $getStatePath() }}',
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
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                stroke="currentColor" class="fi-page-builder-search-icon">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                            </svg>
                            <input type="text" x-model="searchQuery" placeholder="Search templates..."
                                class="fi-page-builder-search-input" />
                        </div>
                    </div>

                    {{-- Template Groups --}}
                    <div class="fi-page-builder-groups">
                        <template x-for="(groupTemplates, groupKey) in filteredTemplates" :key="groupKey">
                            <div class="fi-page-builder-group">
                                {{-- Group Header --}}
                                <button type="button" x-on:click="toggleGroup(groupKey)"
                                    class="fi-page-builder-group-header">
                                    <span class="fi-page-builder-group-name"
                                        x-text="groupLabels[groupKey] || groupKey"></span>
                                    <div class="fi-page-builder-group-meta">
                                        <span class="fi-page-builder-group-count" x-text="groupTemplates.length"></span>
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor"
                                            class="fi-page-builder-group-chevron"
                                            x-bind:class="{ 'expanded': expandedGroups.includes(groupKey) }">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                                        </svg>
                                    </div>
                                </button>

                                {{-- Group Templates --}}
                                <div x-show="expandedGroups.includes(groupKey)" x-transition
                                    class="fi-page-builder-group-content">
                                    <template x-for="template in groupTemplates" :key="template.id">
                                        <div class="fi-page-builder-template" x-bind:data-template-id="template.id"
                                            x-bind:data-template-group="groupKey" draggable="true"
                                            x-on:dragstart="handleDragStart($event, template, groupKey)"
                                            x-on:dragend="handleDragEnd($event)">
                                            <div class="fi-page-builder-template-inner">
                                                <div class="fi-page-builder-template-icon">
                                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                        viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            d="M6.429 9.75 2.25 12l4.179 2.25m0-4.5 5.571 3 5.571-3m-11.142 0L2.25 7.5 12 2.25l9.75 5.25-4.179 2.25m0 0L12 12.75l-5.571-3m11.142 0-4.179 2.25L12 12.75l-5.571-3m5.571-3V2.25" />
                                                    </svg>
                                                </div>
                                                <div class="fi-page-builder-template-info">
                                                    <p class="fi-page-builder-template-name" x-text="template.name"></p>
                                                    <p class="fi-page-builder-template-desc"
                                                        x-text="template.description"></p>
                                                </div>
                                            </div>
                                            <button type="button" x-on:click.stop="addSection(template, groupKey)"
                                                class="fi-page-builder-template-add">
                                                + Add Section
                                            </button>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </template>

                        {{-- Empty State --}}
                        <div x-show="Object.keys(filteredTemplates).length === 0" class="fi-page-builder-empty"
                            style="padding: 2rem;">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                stroke="currentColor"
                                style="width: 2rem; height: 2rem; opacity: 0.5; margin-bottom: 0.5rem;">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                            </svg>
                            <p style="font-size: 0.875rem; margin: 0;">No templates found</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Main: Canvas / Drop Zone --}}
            <div class="fi-page-builder-canvas">
                <div class="fi-page-builder-canvas-inner" x-bind:class="{ 'dragging-over': isDraggingOver }"
                    x-on:dragover.prevent="isDraggingOver = true" x-on:dragleave.prevent="isDraggingOver = false"
                    x-on:drop.prevent="handleDrop($event)" x-ref="dropZone">
                    {{-- Canvas Header --}}
                    <div class="fi-page-builder-canvas-header">
                        <div class="fi-page-builder-canvas-header-left">
                            <h3 class="fi-page-builder-canvas-title">Page Canvas</h3>
                            <span class="fi-page-builder-canvas-count">
                                <span x-text="sections.length"></span> section(s)
                            </span>
                        </div>
                        <div class="fi-page-builder-canvas-actions">
                            <button type="button" x-on:click="clearAllSections()" x-show="sections.length > 0"
                                class="fi-page-builder-icon-btn danger" title="Clear all sections">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor" style="width: 1.25rem; height: 1.25rem;">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    {{-- Sections List --}}
                    <div class="fi-page-builder-sections" x-ref="sectionsContainer">
                        {{-- Empty State --}}
                        <div x-show="sections.length === 0" class="fi-page-builder-empty">
                            <div class="fi-page-builder-empty-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M13.5 16.875h3.375m0 0h3.375m-3.375 0V13.5m0 3.375v3.375M6 10.5h2.25a2.25 2.25 0 0 0 2.25-2.25V6a2.25 2.25 0 0 0-2.25-2.25H6A2.25 2.25 0 0 0 3.75 6v2.25A2.25 2.25 0 0 0 6 10.5Zm0 9.75h2.25A2.25 2.25 0 0 0 10.5 18v-2.25a2.25 2.25 0 0 0-2.25-2.25H6a2.25 2.25 0 0 0-2.25 2.25V18A2.25 2.25 0 0 0 6 20.25Zm9.75-9.75H18a2.25 2.25 0 0 0 2.25-2.25V6A2.25 2.25 0 0 0 18 3.75h-2.25A2.25 2.25 0 0 0 13.5 6v2.25a2.25 2.25 0 0 0 2.25 2.25Z" />
                                </svg>
                            </div>
                            <h4 class="fi-page-builder-empty-title">Start Building Your Page</h4>
                            <p class="fi-page-builder-empty-text">Drag sections from the sidebar or click "Add Section"
                                to start building your page.</p>
                        </div>

                        {{-- Section Items --}}
                        <template x-for="(section, index) in sections" :key="section.id">
                            <div class="fi-page-builder-section" x-bind:data-section-id="section.id"
                                x-bind:data-section-order="section.order">
                                {{-- Section Header --}}
                                <div class="fi-page-builder-section-header">
                                    <div class="fi-page-builder-section-handle drag-handle">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" style="width: 1rem; height: 1rem;">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                                        </svg>
                                    </div>

                                    <div class="fi-page-builder-section-info">
                                        <span class="fi-page-builder-section-name"
                                            x-text="getTemplateName(section.template_id)"></span>
                                        <span class="fi-page-builder-section-tag"
                                            x-text="section.template_group"></span>
                                    </div>

                                    <div class="fi-page-builder-section-actions">
                                        <button type="button" x-on:click="duplicateSection(section.id)"
                                            class="fi-page-builder-section-action" title="Duplicate">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                                stroke-width="1.5" stroke="currentColor"
                                                style="width: 1rem; height: 1rem;">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M15.75 17.25v3.375c0 .621-.504 1.125-1.125 1.125h-9.75a1.125 1.125 0 0 1-1.125-1.125V7.875c0-.621.504-1.125 1.125-1.125H6.75a9.06 9.06 0 0 1 1.5.124m7.5 10.376h3.375c.621 0 1.125-.504 1.125-1.125V11.25c0-4.46-3.243-8.161-7.5-8.876a9.06 9.06 0 0 0-1.5-.124H9.375c-.621 0-1.125.504-1.125 1.125v3.5m7.5 10.375H9.375a1.125 1.125 0 0 1-1.125-1.125v-9.25m12 6.625v-1.875a3.375 3.375 0 0 0-3.375-3.375h-1.5a1.125 1.125 0 0 1-1.125-1.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H9.75" />
                                            </svg>
                                        </button>
                                        <template x-if="allowCustomSections">
                                            <button type="button" x-on:click="openSaveAsTemplateModal(section)"
                                                class="fi-page-builder-section-action" title="Save as Template">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                                    stroke-width="1.5" stroke="currentColor"
                                                    style="width: 1rem; height: 1rem;">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M17.593 3.322c1.1.128 1.907 1.077 1.907 2.185V21L12 17.25 4.5 21V5.507c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 0 1 11.186 0Z" />
                                                </svg>
                                            </button>
                                        </template>
                                        <button type="button" x-on:click="openEditor(section)"
                                            class="fi-page-builder-section-action edit" title="Edit">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                                stroke-width="1.5" stroke="currentColor"
                                                style="width: 1rem; height: 1rem;">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                                            </svg>
                                        </button>
                                        <button type="button" x-on:click="removeSection(section.id)"
                                            class="fi-page-builder-section-action delete" title="Delete">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                                stroke-width="1.5" stroke="currentColor"
                                                style="width: 1rem; height: 1rem;">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                            </svg>
                                        </button>
                                    </div>
                                </div>

                                {{-- Section Preview --}}
                                <div class="fi-page-builder-section-content">
                                    <div class="fi-page-builder-section-preview">
                                        <template x-if="section.data.heading">
                                            <p class="fi-page-builder-section-preview-title"
                                                x-text="section.data.heading"></p>
                                        </template>
                                        <template x-if="section.data.title && !section.data.heading">
                                            <p class="fi-page-builder-section-preview-title"
                                                x-text="section.data.title"></p>
                                        </template>
                                        <template
                                            x-if="section.data.subheading || section.data.subtitle || section.data.description">
                                            <p class="fi-page-builder-section-preview-subtitle"
                                                x-text="section.data.subheading || section.data.subtitle || section.data.description">
                                            </p>
                                        </template>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </div>
        </div>

        {{-- Flowbite-Style Section Editor Modal --}}
        <template x-if="editingSection && editorTemplate">
            <div class="fi-page-builder-modal-backdrop" x-on:click.self="closeEditor()" x-transition>
                <div class="fi-page-builder-modal fi-page-builder-editor-modal" x-on:click.stop
                    style="max-width: 95vw; width: 95vw; height: 95vh; display: flex; flex-direction: column; border-radius: 0.5rem; overflow: hidden; background: #111827;">

                    {{-- Flowbite-Style Toolbar --}}
                    <div
                        style="display: flex; align-items: center; justify-content: space-between; padding: 0.75rem 1rem; background: #1f2937; border-bottom: 1px solid #374151;">

                        {{-- Left: Show Code Button + Edit Settings --}}
                        <div style="display: flex; align-items: center; gap: 0.75rem;">

                            {{-- Edit Settings Button --}}
                            <button type="button" x-on:click="editorTab = editorTab === 'fields' ? 'preview' : 'fields'"
                                :style="'display: flex; align-items: center; gap: 0.5rem; padding: 0.625rem 1rem; font-size: 0.875rem; font-weight: 500; border-radius: 0.5rem; cursor: pointer; transition: all 0.2s; ' + (editorTab === 'fields' ? 'background: #3b82f6; color: white; border: none; box-shadow: 0 0 0 2px rgba(59,130,246,0.3);' : 'background: #374151; color: #e5e7eb; border: 1px solid #4b5563;')">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                </svg>
                                <span x-text="editorTab === 'fields' ? 'Hide Settings' : 'Edit Settings'"></span>
                            </button>
                        </div>

                        {{-- Center: Responsive Preview Icons --}}
                        <div
                            style="display: flex; align-items: center; gap: 0.25rem; padding: 0.375rem; background: #374151; border-radius: 0.5rem;">
                            {{-- Desktop --}}
                            <button type="button" x-on:click="previewDevice = 'desktop'"
                                :style="'padding: 0.625rem 0.75rem; border-radius: 0.375rem; border: none; cursor: pointer; transition: all 0.15s; display: flex; align-items: center; ' + (previewDevice === 'desktop' ? 'background: #4b5563; color: white;' : 'background: transparent; color: #9ca3af;')">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2">
                                    <rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect>
                                    <line x1="8" y1="21" x2="16" y2="21"></line>
                                    <line x1="12" y1="17" x2="12" y2="21"></line>
                                </svg>
                            </button>
                            {{-- Tablet --}}
                            <button type="button" x-on:click="previewDevice = 'tablet'"
                                :style="'padding: 0.625rem 0.75rem; border-radius: 0.375rem; border: none; cursor: pointer; transition: all 0.15s; display: flex; align-items: center; ' + (previewDevice === 'tablet' ? 'background: #4b5563; color: white;' : 'background: transparent; color: #9ca3af;')">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2">
                                    <rect x="4" y="2" width="16" height="20" rx="2" ry="2"></rect>
                                    <line x1="12" y1="18" x2="12.01" y2="18"></line>
                                </svg>
                            </button>
                            {{-- Mobile --}}
                            <button type="button" x-on:click="previewDevice = 'mobile'"
                                :style="'padding: 0.625rem 0.75rem; border-radius: 0.375rem; border: none; cursor: pointer; transition: all 0.15s; display: flex; align-items: center; ' + (previewDevice === 'mobile' ? 'background: #4b5563; color: white;' : 'background: transparent; color: #9ca3af;')">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2">
                                    <rect x="5" y="2" width="14" height="20" rx="2" ry="2"></rect>
                                    <line x1="12" y1="18" x2="12.01" y2="18"></line>
                                </svg>
                            </button>

                        </div>
                        {{-- Dark/Light Mode Toggle - Larger and More Visible --}}
                        <div
                            style="display: flex; align-items: center; gap: 0.25rem; background: #374151; border-radius: 0.5rem; padding: 0.375rem; border: 1px solid #4b5563;">
                            {{-- Light Mode Button --}}
                            <button type="button" x-on:click="darkMode = false"
                                :style="'display: flex; align-items: center; gap: 0.375rem; padding: 0.5rem 0.75rem; border-radius: 0.375rem; border: none; cursor: pointer; transition: all 0.15s; font-size: 0.8125rem; font-weight: 500; ' + (!darkMode ? 'background: #fbbf24; color: #1f2937;' : 'background: transparent; color: #9ca3af;')">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2">
                                    <circle cx="12" cy="12" r="5"></circle>
                                    <line x1="12" y1="1" x2="12" y2="3"></line>
                                    <line x1="12" y1="21" x2="12" y2="23"></line>
                                    <line x1="4.22" y1="4.22" x2="5.64" y2="5.64"></line>
                                    <line x1="18.36" y1="18.36" x2="19.78" y2="19.78"></line>
                                    <line x1="1" y1="12" x2="3" y2="12"></line>
                                    <line x1="21" y1="12" x2="23" y2="12"></line>
                                    <line x1="4.22" y1="19.78" x2="5.64" y2="18.36"></line>
                                    <line x1="18.36" y1="5.64" x2="19.78" y2="4.22"></line>
                                </svg>
                                <span>Light</span>
                            </button>
                            {{-- Dark Mode Button --}}
                            <button type="button" x-on:click="darkMode = true"
                                :style="'display: flex; align-items: center; gap: 0.375rem; padding: 0.5rem 0.75rem; border-radius: 0.375rem; border: none; cursor: pointer; transition: all 0.15s; font-size: 0.8125rem; font-weight: 500; ' + (darkMode ? 'background: #6366f1; color: white;' : 'background: transparent; color: #9ca3af;')">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path>
                                </svg>
                                <span>Dark</span>
                            </button>
                        </div>

                        {{-- Right: Font Selector + Dark Mode Toggle + Close --}}
                        <div style="display: flex; align-items: center; gap: 0.75rem;">
                            {{-- Font Selector --}}
                            <select x-model="selectedFont"
                                style="padding: 0.625rem 2.5rem 0.625rem 0.875rem; font-size: 0.875rem; font-weight: 500; background: #374151; color: #e5e7eb; border: 1px solid #4b5563; border-radius: 0.5rem; cursor: pointer; appearance: none; background-image: url('data:image/svg+xml;charset=UTF-8,%3csvg xmlns=%27http://www.w3.org/2000/svg%27 viewBox=%270 0 24 24%27 fill=%27none%27 stroke=%27%23e5e7eb%27 stroke-width=%272%27%3e%3cpath d=%27M6 9l6 6 6-6%27/%3e%3c/svg%3e'); background-repeat: no-repeat; background-position: right 0.75rem center; background-size: 1rem;">
                                <option value="Inter">Inter</option>
                                <option value="Roboto">Roboto</option>
                                <option value="Open Sans">Open Sans</option>
                                <option value="Poppins">Poppins</option>
                                <option value="Lato">Lato</option>
                                <option value="Montserrat">Montserrat</option>
                            </select>


                            {{-- Show Code Button --}}
                            <button type="button" x-on:click="showCode = !showCode"
                                :style="'display: flex; align-items: center; gap: 0.5rem; padding: 0.625rem 1rem; font-size: 0.875rem; font-weight: 500; border-radius: 0.5rem; cursor: pointer; transition: all 0.2s; ' + (showCode ? 'background: #3b82f6; color: white; border: none; box-shadow: 0 0 0 2px rgba(59,130,246,0.3);' : 'background: #374151; color: #e5e7eb; border: 1px solid #4b5563;')">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <polyline points="16 18 22 12 16 6"></polyline>
                                    <polyline points="8 6 2 12 8 18"></polyline>
                                </svg>
                                <span x-text="showCode ? 'Hide Code' : 'Show Code'"></span>
                            </button>

                            {{-- Close Button --}}
                            <button type="button" x-on:click="closeEditor()"
                                style="padding: 0.625rem; background: #374151; color: #e5e7eb; border: 1px solid #4b5563; cursor: pointer; border-radius: 0.5rem; display: flex; align-items: center; justify-content: center; transition: all 0.15s;"
                                onmouseover="this.style.background='#ef4444'; this.style.borderColor='#ef4444';"
                                onmouseout="this.style.background='#374151'; this.style.borderColor='#4b5563';">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2">
                                    <line x1="18" y1="6" x2="6" y2="18"></line>
                                    <line x1="6" y1="6" x2="18" y2="18"></line>
                                </svg>
                            </button>
                        </div>
                    </div>

                    {{-- Main Content Area --}}
                    <div style="flex: 1; display: flex; overflow: hidden;">

                        {{-- Fields Panel (Slide-in from left) --}}
                        <div x-show="editorTab === 'fields'" x-cloak x-transition
                            style="width: 380px; background: #1f2937; border-right: 1px solid #374151; overflow-y: auto; flex-shrink: 0;">
                            <div style="padding: 1.5rem;">
                                <h3 style="font-size: 1rem; font-weight: 600; color: white; margin-bottom: 1rem;"
                                    x-text="editorTemplate.name"></h3>
                                <p style="font-size: 0.875rem; color: #9ca3af; margin-bottom: 1.5rem;"
                                    x-text="editorTemplate.description"></p>

                                {{-- Field Inputs --}}
                                <div style="display: flex; flex-direction: column; gap: 1rem;">
                                    <template x-for="field in editorTemplate.fields" :key="field.name">
                                        <div>
                                            <label
                                                style="display: block; font-size: 0.875rem; font-weight: 500; color: #d1d5db; margin-bottom: 0.5rem;">
                                                <span x-text="field.label || field.name"></span>
                                            </label>

                                            {{-- Text Input --}}
                                            <template x-if="field.type === 'text'">
                                                <input type="text" x-model="editingSection.data[field.name]"
                                                    style="width: 100%; padding: 0.625rem; font-size: 0.875rem; background: #374151; color: white; border: 1px solid #4b5563; border-radius: 0.375rem;" />
                                            </template>

                                            {{-- Textarea --}}
                                            <template x-if="field.type === 'textarea'">
                                                <textarea x-model="editingSection.data[field.name]" rows="3"
                                                    style="width: 100%; padding: 0.625rem; font-size: 0.875rem; background: #374151; color: white; border: 1px solid #4b5563; border-radius: 0.375rem; resize: vertical;"></textarea>
                                            </template>

                                            {{-- Select --}}
                                            <template x-if="field.type === 'select'">
                                                <select x-model="editingSection.data[field.name]"
                                                    style="width: 100%; padding: 0.625rem; font-size: 0.875rem; background: #374151; color: white; border: 1px solid #4b5563; border-radius: 0.375rem;">
                                                    <template x-for="(label, value) in field.options" :key="value">
                                                        <option :value="value" x-text="label"></option>
                                                    </template>
                                                </select>
                                            </template>

                                            {{-- Toggle --}}
                                            <template x-if="field.type === 'toggle'">
                                                <label
                                                    style="display: flex; align-items: center; gap: 0.75rem; cursor: pointer;">
                                                    <input type="checkbox" x-model="editingSection.data[field.name]"
                                                        style="width: 2.5rem; height: 1.25rem; accent-color: #3b82f6;" />
                                                    <span style="font-size: 0.875rem; color: #9ca3af;"
                                                        x-text="editingSection.data[field.name] ? 'Enabled' : 'Disabled'"></span>
                                                </label>
                                            </template>

                                            {{-- Image --}}
                                            <template x-if="field.type === 'image'">
                                                <input type="text" x-model="editingSection.data[field.name]"
                                                    placeholder="Image URL"
                                                    style="width: 100%; padding: 0.625rem; font-size: 0.875rem; background: #374151; color: white; border: 1px solid #4b5563; border-radius: 0.375rem;" />
                                            </template>
                                        </div>
                                    </template>
                                </div>

                                {{-- Background Settings --}}
                                <div style="margin-top: 2rem; padding-top: 1.5rem; border-top: 1px solid #374151;">
                                    <h4
                                        style="font-size: 0.875rem; font-weight: 600; color: white; margin-bottom: 1rem;">
                                        Background</h4>

                                    {{-- Background Type Selector --}}
                                    <div style="margin-bottom: 1rem;">
                                        <label
                                            style="display: block; font-size: 0.75rem; color: #9ca3af; margin-bottom: 0.5rem;">
                                            Background Type
                                        </label>
                                        <select x-model="editingSection.background_type"
                                            style="width: 100%; padding: 0.625rem; font-size: 0.875rem; background: #374151; color: white; border: 1px solid #4b5563; border-radius: 0.375rem;">
                                            <option value="">None (Use Template Default)</option>
                                            <option value="color">Solid Color</option>
                                            <option value="gradient">Gradient</option>
                                            <option value="image">Image</option>
                                            <option value="video">Video</option>
                                        </select>
                                    </div>

                                    {{-- Color Picker (shown when type is color) --}}
                                    <template x-if="editingSection.background_type === 'color'">
                                        <div style="margin-bottom: 1rem;">
                                            <label
                                                style="display: block; font-size: 0.75rem; color: #9ca3af; margin-bottom: 0.5rem;">
                                                Background Color
                                            </label>
                                            <div style="display: flex; gap: 0.5rem; align-items: center;">
                                                <input type="color" x-model="editingSection.background_color"
                                                    style="width: 3rem; height: 2.5rem; padding: 0; border: 1px solid #4b5563; border-radius: 0.375rem; cursor: pointer;" />
                                                <input type="text" x-model="editingSection.background_color"
                                                    placeholder="#ffffff"
                                                    style="flex: 1; padding: 0.625rem; font-size: 0.875rem; background: #374151; color: white; border: 1px solid #4b5563; border-radius: 0.375rem;" />
                                            </div>
                                            {{-- Quick color presets --}}
                                            <div
                                                style="display: flex; flex-wrap: wrap; gap: 0.375rem; margin-top: 0.5rem;">
                                                <button type="button"
                                                    x-on:click="editingSection.background_color = '#ffffff'"
                                                    style="width: 1.5rem; height: 1.5rem; background: #ffffff; border: 1px solid #4b5563; border-radius: 0.25rem; cursor: pointer;"></button>
                                                <button type="button"
                                                    x-on:click="editingSection.background_color = '#f3f4f6'"
                                                    style="width: 1.5rem; height: 1.5rem; background: #f3f4f6; border: 1px solid #4b5563; border-radius: 0.25rem; cursor: pointer;"></button>
                                                <button type="button"
                                                    x-on:click="editingSection.background_color = '#1f2937'"
                                                    style="width: 1.5rem; height: 1.5rem; background: #1f2937; border: 1px solid #4b5563; border-radius: 0.25rem; cursor: pointer;"></button>
                                                <button type="button"
                                                    x-on:click="editingSection.background_color = '#111827'"
                                                    style="width: 1.5rem; height: 1.5rem; background: #111827; border: 1px solid #4b5563; border-radius: 0.25rem; cursor: pointer;"></button>
                                                <button type="button"
                                                    x-on:click="editingSection.background_color = '#3b82f6'"
                                                    style="width: 1.5rem; height: 1.5rem; background: #3b82f6; border: 1px solid #4b5563; border-radius: 0.25rem; cursor: pointer;"></button>
                                                <button type="button"
                                                    x-on:click="editingSection.background_color = '#10b981'"
                                                    style="width: 1.5rem; height: 1.5rem; background: #10b981; border: 1px solid #4b5563; border-radius: 0.25rem; cursor: pointer;"></button>
                                                <button type="button"
                                                    x-on:click="editingSection.background_color = '#f59e0b'"
                                                    style="width: 1.5rem; height: 1.5rem; background: #f59e0b; border: 1px solid #4b5563; border-radius: 0.25rem; cursor: pointer;"></button>
                                                <button type="button"
                                                    x-on:click="editingSection.background_color = '#ef4444'"
                                                    style="width: 1.5rem; height: 1.5rem; background: #ef4444; border: 1px solid #4b5563; border-radius: 0.25rem; cursor: pointer;"></button>
                                            </div>
                                        </div>
                                    </template>

                                    {{-- Gradient Options (shown when type is gradient) --}}
                                    <template x-if="editingSection.background_type === 'gradient'">
                                        <div style="margin-bottom: 1rem;">
                                            <label
                                                style="display: block; font-size: 0.75rem; color: #9ca3af; margin-bottom: 0.5rem;">
                                                Gradient
                                            </label>
                                            <input type="text" x-model="editingSection.background_gradient"
                                                placeholder="e.g., linear-gradient(to right, #3b82f6, #8b5cf6)"
                                                style="width: 100%; padding: 0.625rem; font-size: 0.875rem; background: #374151; color: white; border: 1px solid #4b5563; border-radius: 0.375rem;" />
                                            {{-- Gradient presets --}}
                                            <p
                                                style="font-size: 0.6875rem; color: #6b7280; margin-top: 0.5rem; margin-bottom: 0.375rem;">
                                                Presets:</p>
                                            <div style="display: flex; flex-wrap: wrap; gap: 0.375rem;">
                                                <button type="button"
                                                    x-on:click="editingSection.background_gradient = 'linear-gradient(to right, #3b82f6, #8b5cf6)'"
                                                    style="width: 2.5rem; height: 1.5rem; background: linear-gradient(to right, #3b82f6, #8b5cf6); border: 1px solid #4b5563; border-radius: 0.25rem; cursor: pointer;"></button>
                                                <button type="button"
                                                    x-on:click="editingSection.background_gradient = 'linear-gradient(to right, #10b981, #3b82f6)'"
                                                    style="width: 2.5rem; height: 1.5rem; background: linear-gradient(to right, #10b981, #3b82f6); border: 1px solid #4b5563; border-radius: 0.25rem; cursor: pointer;"></button>
                                                <button type="button"
                                                    x-on:click="editingSection.background_gradient = 'linear-gradient(to right, #f59e0b, #ef4444)'"
                                                    style="width: 2.5rem; height: 1.5rem; background: linear-gradient(to right, #f59e0b, #ef4444); border: 1px solid #4b5563; border-radius: 0.25rem; cursor: pointer;"></button>
                                                <button type="button"
                                                    x-on:click="editingSection.background_gradient = 'linear-gradient(135deg, #667eea 0%, #764ba2 100%)'"
                                                    style="width: 2.5rem; height: 1.5rem; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: 1px solid #4b5563; border-radius: 0.25rem; cursor: pointer;"></button>
                                                <button type="button"
                                                    x-on:click="editingSection.background_gradient = 'linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%)'"
                                                    style="width: 2.5rem; height: 1.5rem; background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%); border: 1px solid #4b5563; border-radius: 0.25rem; cursor: pointer;"></button>
                                                <button type="button"
                                                    x-on:click="editingSection.background_gradient = 'linear-gradient(to bottom, #0f172a, #1e293b)'"
                                                    style="width: 2.5rem; height: 1.5rem; background: linear-gradient(to bottom, #0f172a, #1e293b); border: 1px solid #4b5563; border-radius: 0.25rem; cursor: pointer;"></button>
                                            </div>
                                        </div>
                                    </template>

                                    {{-- Image URL (shown when type is image) --}}
                                    <template x-if="editingSection.background_type === 'image'">
                                        <div style="margin-bottom: 1rem;">
                                            <label
                                                style="display: block; font-size: 0.75rem; color: #9ca3af; margin-bottom: 0.5rem;">
                                                Background Image URL
                                            </label>
                                            <input type="text" x-model="editingSection.background_image"
                                                placeholder="https://example.com/image.jpg"
                                                style="width: 100%; padding: 0.625rem; font-size: 0.875rem; background: #374151; color: white; border: 1px solid #4b5563; border-radius: 0.375rem;" />

                                            {{-- Image options --}}
                                            <div style="margin-top: 0.75rem;">
                                                <label
                                                    style="display: block; font-size: 0.75rem; color: #9ca3af; margin-bottom: 0.5rem;">
                                                    Image Size
                                                </label>
                                                <select x-model="editingSection.background_size"
                                                    style="width: 100%; padding: 0.5rem; font-size: 0.8125rem; background: #374151; color: white; border: 1px solid #4b5563; border-radius: 0.375rem;">
                                                    <option value="cover">Cover (fill area)</option>
                                                    <option value="contain">Contain (show full image)</option>
                                                    <option value="auto">Auto</option>
                                                </select>
                                            </div>

                                            <div style="margin-top: 0.75rem;">
                                                <label
                                                    style="display: block; font-size: 0.75rem; color: #9ca3af; margin-bottom: 0.5rem;">
                                                    Image Position
                                                </label>
                                                <select x-model="editingSection.background_position"
                                                    style="width: 100%; padding: 0.5rem; font-size: 0.8125rem; background: #374151; color: white; border: 1px solid #4b5563; border-radius: 0.375rem;">
                                                    <option value="center">Center</option>
                                                    <option value="top">Top</option>
                                                    <option value="bottom">Bottom</option>
                                                    <option value="left">Left</option>
                                                    <option value="right">Right</option>
                                                </select>
                                            </div>

                                            {{-- Overlay --}}
                                            <div style="margin-top: 0.75rem;">
                                                <label
                                                    style="display: flex; align-items: center; gap: 0.5rem; font-size: 0.75rem; color: #9ca3af; cursor: pointer;">
                                                    <input type="checkbox" x-model="editingSection.background_overlay"
                                                        style="accent-color: #3b82f6;" />
                                                    Add dark overlay
                                                </label>
                                            </div>
                                        </div>
                                    </template>

                                    {{-- Video URL (shown when type is video) --}}
                                    <template x-if="editingSection.background_type === 'video'">
                                        <div style="margin-bottom: 1rem;">
                                            <label
                                                style="display: block; font-size: 0.75rem; color: #9ca3af; margin-bottom: 0.5rem;">
                                                Background Video URL
                                            </label>
                                            <input type="text" x-model="editingSection.background_video"
                                                placeholder="https://example.com/video.mp4"
                                                style="width: 100%; padding: 0.625rem; font-size: 0.875rem; background: #374151; color: white; border: 1px solid #4b5563; border-radius: 0.375rem;" />
                                            <p style="font-size: 0.6875rem; color: #6b7280; margin-top: 0.375rem;">
                                                Use a direct video URL (MP4, WebM). Video will autoplay, loop, and be
                                                muted.
                                            </p>

                                            {{-- Fallback Image --}}
                                            <div style="margin-top: 0.75rem;">
                                                <label
                                                    style="display: block; font-size: 0.75rem; color: #9ca3af; margin-bottom: 0.5rem;">
                                                    Fallback Image (for mobile/slow connections)
                                                </label>
                                                <input type="text" x-model="editingSection.background_video_fallback"
                                                    placeholder="https://example.com/fallback.jpg"
                                                    style="width: 100%; padding: 0.5rem; font-size: 0.8125rem; background: #374151; color: white; border: 1px solid #4b5563; border-radius: 0.375rem;" />
                                            </div>

                                            {{-- Overlay --}}
                                            <div style="margin-top: 0.75rem;">
                                                <label
                                                    style="display: flex; align-items: center; gap: 0.5rem; font-size: 0.75rem; color: #9ca3af; cursor: pointer;">
                                                    <input type="checkbox" x-model="editingSection.background_overlay"
                                                        style="accent-color: #3b82f6;" />
                                                    Add dark overlay
                                                </label>
                                            </div>
                                        </div>
                                    </template>
                                </div>

                                {{-- Visibility Settings --}}
                                <div style="margin-top: 2rem; padding-top: 1.5rem; border-top: 1px solid #374151;">
                                    <h4
                                        style="font-size: 0.875rem; font-weight: 600; color: white; margin-bottom: 1rem;">
                                        Visibility</h4>
                                    <div style="display: flex; gap: 0.75rem;">
                                        <label
                                            style="display: flex; align-items: center; gap: 0.75rem; color: #d1d5db; font-size: 0.875rem; cursor: pointer;">
                                            <input type="checkbox" x-model="editingSection.visibility.desktop"
                                                style="accent-color: #3b82f6;">
                                            Desktop
                                        </label>
                                        <label
                                            style="display: flex; align-items: center; gap: 0.75rem; color: #d1d5db; font-size: 0.875rem; cursor: pointer;">
                                            <input type="checkbox" x-model="editingSection.visibility.tablet"
                                                style="accent-color: #3b82f6;">
                                            Tablet
                                        </label>
                                        <label
                                            style="display: flex; align-items: center; gap: 0.75rem; color: #d1d5db; font-size: 0.875rem; cursor: pointer;">
                                            <input type="checkbox" x-model="editingSection.visibility.mobile"
                                                style="accent-color: #3b82f6;">
                                            Mobile
                                        </label>
                                    </div>
                                </div>

                                {{-- Custom Tailwind Classes --}}
                                <div style="margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid #374151;">
                                    <h4
                                        style="font-size: 0.875rem; font-weight: 600; color: white; margin-bottom: 0.5rem;">
                                        Custom Tailwind Classes</h4>
                                    <p style="font-size: 0.75rem; color: #9ca3af; margin-bottom: 0.75rem;">
                                        Add custom Tailwind CSS classes to this section
                                    </p>
                                    <input type="text" x-model="editingSection.custom_classes"
                                        placeholder="e.g., py-12 bg-gray-100 dark:bg-gray-900"
                                        style="width: 100%; padding: 0.625rem; font-size: 0.875rem; background: #374151; color: white; border: 1px solid #4b5563; border-radius: 0.375rem;" />
                                    <div style="margin-top: 0.75rem;">
                                        <p style="font-size: 0.6875rem; color: #6b7280; margin-bottom: 0.5rem;">Common
                                            classes:</p>
                                        <div style="display: flex; flex-wrap: wrap; gap: 0.375rem;">
                                            <button type="button"
                                                x-on:click="editingSection.custom_classes = (editingSection.custom_classes || '') + ' py-12'"
                                                style="padding: 0.25rem 0.5rem; font-size: 0.6875rem; background: #1f2937; color: #9ca3af; border: 1px solid #374151; border-radius: 0.25rem; cursor: pointer;">
                                                py-12
                                            </button>
                                            <button type="button"
                                                x-on:click="editingSection.custom_classes = (editingSection.custom_classes || '') + ' px-4'"
                                                style="padding: 0.25rem 0.5rem; font-size: 0.6875rem; background: #1f2937; color: #9ca3af; border: 1px solid #374151; border-radius: 0.25rem; cursor: pointer;">
                                                px-4
                                            </button>
                                            <button type="button"
                                                x-on:click="editingSection.custom_classes = (editingSection.custom_classes || '') + ' bg-gray-100'"
                                                style="padding: 0.25rem 0.5rem; font-size: 0.6875rem; background: #1f2937; color: #9ca3af; border: 1px solid #374151; border-radius: 0.25rem; cursor: pointer;">
                                                bg-gray-100
                                            </button>
                                            <button type="button"
                                                x-on:click="editingSection.custom_classes = (editingSection.custom_classes || '') + ' dark:bg-gray-900'"
                                                style="padding: 0.25rem 0.5rem; font-size: 0.6875rem; background: #1f2937; color: #9ca3af; border: 1px solid #374151; border-radius: 0.25rem; cursor: pointer;">
                                                dark:bg-gray-900
                                            </button>
                                            <button type="button"
                                                x-on:click="editingSection.custom_classes = (editingSection.custom_classes || '') + ' rounded-lg'"
                                                style="padding: 0.25rem 0.5rem; font-size: 0.6875rem; background: #1f2937; color: #9ca3af; border: 1px solid #374151; border-radius: 0.25rem; cursor: pointer;">
                                                rounded-lg
                                            </button>
                                            <button type="button"
                                                x-on:click="editingSection.custom_classes = (editingSection.custom_classes || '') + ' shadow-lg'"
                                                style="padding: 0.25rem 0.5rem; font-size: 0.6875rem; background: #1f2937; color: #9ca3af; border: 1px solid #374151; border-radius: 0.25rem; cursor: pointer;">
                                                shadow-lg
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Preview Area --}}
                        <div
                            :style="'flex: 1; display: flex; flex-direction: column; overflow: hidden; min-width: 0;' + showCode ? 'flex: 1;' : 'flex: 1;'">

                            {{-- Preview Container with Device Frame --}}
                            <div
                                style="flex: 1; display: flex; justify-content: center; align-items: center; overflow: auto;background: #9b9b9b;">

                                {{-- Device Frame - Allow horizontal scroll for full preview --}}
                                <div
                                    :style="'transition: all 0.3s ease; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.25); border-radius: 0.5rem; overflow: hidden; flex-shrink: 0;' + (darkMode ? 'background: #111827;' : 'background: white;') + (previewDevice === 'desktop' ? ' width: 100%;' : (previewDevice === 'tablet' ? ' width: 768px;' : ' width: 375px;'))">
                                    <iframe width="100%" x-ref="previewFrame"
                                        x-init="$watch('darkMode', () => { if ($refs.previewFrame) $refs.previewFrame.srcdoc = getPreviewHtml(); });
                                                $watch('selectedFont', () => { if ($refs.previewFrame) $refs.previewFrame.srcdoc = getPreviewHtml(); });
                                                $watch('editingSection', () => { if ($refs.previewFrame && editingSection) $refs.previewFrame.srcdoc = getPreviewHtml(); }, { deep: true });
                                                $nextTick(() => { if ($refs.previewFrame) $refs.previewFrame.srcdoc = getPreviewHtml(); })"
                                        :style="'width: 100%; border: none; min-height: 500px;' + (previewDevice === 'mobile' ? 'height: 667px;' : (previewDevice === 'tablet' ? 'height: 600px;' : 'height: calc(90vh - 140px);'))"
                                        sandbox="allow-scripts"></iframe>
                                </div>
                            </div>
                        </div>

                        {{-- Code Panel (Slide-in from right) --}}
                        <div x-show="showCode" x-cloak x-transition
                            style="width: 50%; background: #0d1117; border-left: 1px solid #374151; overflow: hidden; display: flex; flex-direction: column;">

                            {{-- Code Panel Header --}}
                            <div
                                style="display: flex; align-items: center; justify-content: space-between; padding: 0.75rem 1rem; background: #161b22; border-bottom: 1px solid #30363d;">
                                <span style="font-size: 0.875rem; font-weight: 500; color: #c9d1d9;">HTML Code</span>
                                <div style="display: flex; gap: 0.5rem;">
                                    <button type="button" x-on:click="loadDefaultHtml()"
                                        style="padding: 0.375rem 0.75rem; font-size: 0.75rem; background: #21262d; color: #c9d1d9; border: 1px solid #30363d; border-radius: 0.25rem; cursor: pointer;">
                                        Load Template
                                    </button>
                                    <button type="button"
                                        x-on:click="navigator.clipboard.writeText(editingSection.html_override || generatePreviewHtml())"
                                        style="padding: 0.375rem 0.75rem; font-size: 0.75rem; background: #21262d; color: #c9d1d9; border: 1px solid #30363d; border-radius: 0.25rem; cursor: pointer;">
                                        Copy
                                    </button>
                                </div>
                            </div>

                            {{-- Code Editor --}}
                            <div style="flex: 1; overflow: auto;height: -webkit-fill-available;">
                                <textarea x-model="editingSection.html_override"
                                    :placeholder="'<!-- Custom HTML -->\n' + generatePreviewHtml()"
                                    style="width: 100%; height: 100%; padding: 1rem; font-family: 'Monaco', 'Menlo', 'Ubuntu Mono', monospace; font-size: 0.8125rem; line-height: 1.5; background: #0d1117; color: #c9d1d9; border: none; resize: none; outline: none;"></textarea>
                            </div>
                        </div>
                    </div>

                    {{-- Footer --}}
                    <div
                        style="display: flex; align-items: center; justify-content: space-between; padding: 0.75rem 1rem; background: #1f2937; border-top: 1px solid #374151;">
                        <div style="display: flex; align-items: center; gap: 0.75rem;">
                            <span style="font-size: 0.75rem; color: #6b7280;">
                                <span style="color: #10b981;">●</span>
                                <span x-text="editorTemplate.name"></span>
                            </span>
                        </div>
                        <div style="display: flex; gap: 0.75rem;">
                            <button type="button" x-on:click="closeEditor()"
                                style="padding: 0.5rem 1rem; font-size: 0.875rem; font-weight: 500; background: #374151; color: #d1d5db; border: 1px solid #4b5563; border-radius: 0.375rem; cursor: pointer;">
                                Cancel
                            </button>
                            <button type="button" x-on:click="saveSection()"
                                style="padding: 0.5rem 1.5rem; font-size: 0.875rem; font-weight: 500; background: #3b82f6; color: white; border: none; border-radius: 0.375rem; cursor: pointer;">
                                Save Changes
                            </button>
                        </div>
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
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                stroke="currentColor" style="width: 1.25rem; height: 1.25rem;">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    {{-- Modal Body --}}
                    <div class="fi-page-builder-modal-body">
                        <div class="fi-page-builder-editor-fields">
                            <div class="fi-page-builder-field">
                                <label class="fi-page-builder-field-label">Template Name *</label>
                                <input type="text" class="fi-page-builder-input" x-model="saveTemplateModal.name"
                                    placeholder="My Custom Template" />
                            </div>

                            <div class="fi-page-builder-field">
                                <label class="fi-page-builder-field-label">Description</label>
                                <textarea class="fi-page-builder-textarea" x-model="saveTemplateModal.description"
                                    rows="2" placeholder="Optional description..."></textarea>
                            </div>

                            <div class="fi-page-builder-field">
                                <label class="fi-page-builder-field-label">Group</label>
                                <select class="fi-page-builder-input" x-model="saveTemplateModal.group">
                                    <option value="custom">Custom Sections</option>
                                    <option value="my-templates">My Templates</option>
                                    <template x-for="(label, key) in groupLabels" :key="key">
                                        <option x-bind:value="key" x-text="label"
                                            x-show="key !== 'custom' && key !== 'my-templates'"></option>
                                    </template>
                                </select>
                            </div>
                        </div>
                    </div>

                    {{-- Modal Footer --}}
                    <div class="fi-page-builder-modal-footer">
                        <button type="button" x-on:click="closeSaveAsTemplateModal()"
                            class="fi-page-builder-btn fi-page-builder-btn-secondary">
                            Cancel
                        </button>
                        <button type="button" x-on:click="saveAsTemplate()"
                            class="fi-page-builder-btn fi-page-builder-btn-primary"
                            x-bind:disabled="!saveTemplateModal.name.trim()">
                            Save Template
                        </button>
                    </div>
                </div>
            </div>
        </template>
    </div>
</x-dynamic-component>