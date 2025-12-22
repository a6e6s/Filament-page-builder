// Filament Page Builder Alpine.js Component
document.addEventListener('alpine:init', () => {
    Alpine.data('pageBuilder', (config) => ({
        state: config.state,
        templates: config.templates,
        groupLabels: config.groupLabels,
        allowCustomSections: config.allowCustomSections,
        withCodeEditor: config.withCodeEditor,
        previewMode: config.previewMode,

        searchQuery: '',
        expandedGroups: Object.keys(config.templates),
        isDraggingOver: false,
        draggedTemplate: null,
        sortableInstance: null,
        editingSection: null,
        editorTemplate: null,
        editorTab: 'content',
        codeMode: 'preview',
        codemirrorLoaded: false,
        codemirrorEditor: null,

        // Save as Template Modal State
        saveTemplateModal: {
            open: false,
            section: null,
            name: '',
            description: '',
            group: 'custom',
        },

        get sections() {
            if (!this.state || !this.state.sections) return [];
            return [...this.state.sections].sort((a, b) => a.order - b.order);
        },

        get filteredTemplates() {
            if (!this.searchQuery.trim()) return this.templates;
            const query = this.searchQuery.toLowerCase();
            const filtered = {};
            Object.entries(this.templates).forEach(([group, templates]) => {
                const matching = templates.filter(t => t.name.toLowerCase().includes(query) || t.description.toLowerCase().includes(query));
                if (matching.length > 0) filtered[group] = matching;
            });
            return filtered;
        },

        init() {
            if (!this.state || typeof this.state !== 'object') {
                this.state = { sections: [], meta: { version: '1.0', updated_at: new Date().toISOString() } };
            }
            if (Array.isArray(this.state)) {
                this.state = { sections: this.state, meta: { version: '1.0', updated_at: new Date().toISOString() } };
            }
            if (!this.state.sections) this.state.sections = [];

            // Sanitize existing sections to prevent empty object issues
            this.state.sections = this.state.sections.map(section => {
                // Ensure data is never an empty object
                if (!section.data || Object.keys(section.data).length === 0) {
                    section.data = { _initialized: true };
                }
                // Ensure visibility exists
                if (!section.visibility) {
                    section.visibility = { desktop: true, tablet: true, mobile: true };
                }
                return section;
            });

            this.$nextTick(() => this.initSortable());
        },

        initSortable() {
            const container = this.$refs.sectionsContainer;
            if (!container) return;

            if (typeof Sortable === 'undefined') {
                const script = document.createElement('script');
                script.src = 'https://cdn.jsdelivr.net/npm/sortablejs@1.15.2/Sortable.min.js';
                script.onload = () => this.initSortable();
                document.head.appendChild(script);
                return;
            }

            this.sortableInstance = new Sortable(container, {
                animation: 150,
                handle: '.drag-handle',
                ghostClass: 'sortable-ghost',
                onEnd: (evt) => this.reorderSections(evt.oldIndex, evt.newIndex),
            });
        },

        toggleGroup(groupKey) {
            const idx = this.expandedGroups.indexOf(groupKey);
            if (idx > -1) this.expandedGroups.splice(idx, 1);
            else this.expandedGroups.push(groupKey);
        },

        getTemplateName(templateId) {
            for (const [g, t] of Object.entries(this.templates)) {
                const found = t.find(x => x.id === templateId);
                if (found) return found.name;
            }
            return templateId;
        },

        getTemplateById(templateId) {
            for (const [g, t] of Object.entries(this.templates)) {
                const found = t.find(x => x.id === templateId);
                if (found) return { ...found, group: g };
            }
            return null;
        },

        handleDragStart(event, template, groupKey) {
            this.draggedTemplate = { template, groupKey };
            event.dataTransfer.effectAllowed = 'copy';
        },

        handleDragEnd() {
            this.draggedTemplate = null;
            this.isDraggingOver = false;
        },

        handleDrop() {
            this.isDraggingOver = false;
            if (this.draggedTemplate) {
                this.addSection(this.draggedTemplate.template, this.draggedTemplate.groupKey);
                this.draggedTemplate = null;
            }
        },

        addSection(template, groupKey) {
            const newSection = {
                id: crypto.randomUUID ? crypto.randomUUID() : Date.now().toString(36) + Math.random().toString(36).substr(2),
                template_id: template.id,
                template_group: groupKey,
                order: this.state.sections.length,
                data: this.getDefaultData(template),
                html_override: null,
                visibility: { desktop: true, tablet: true, mobile: true },
                custom_classes: '',
                created_at: new Date().toISOString(),
                updated_at: new Date().toISOString(),
            };
            this.state.sections.push(newSection);
            this.touch();
        },

        removeSection(sectionId) {
            const idx = this.state.sections.findIndex(s => s.id === sectionId);
            if (idx > -1) {
                this.state.sections.splice(idx, 1);
                this.state.sections.forEach((s, i) => s.order = i);
                this.touch();
            }
        },

        duplicateSection(sectionId) {
            const section = this.state.sections.find(s => s.id === sectionId);
            if (section) {
                const dup = JSON.parse(JSON.stringify(section));
                dup.id = crypto.randomUUID ? crypto.randomUUID() : Date.now().toString(36) + Math.random().toString(36).substr(2);
                dup.order = this.state.sections.length;
                dup.created_at = new Date().toISOString();
                dup.updated_at = new Date().toISOString();
                this.state.sections.push(dup);
                this.touch();
            }
        },

        reorderSections(oldIdx, newIdx) {
            if (oldIdx === newIdx) return;
            const sections = [...this.state.sections].sort((a, b) => a.order - b.order);
            const [moved] = sections.splice(oldIdx, 1);
            sections.splice(newIdx, 0, moved);
            sections.forEach((s, i) => { s.order = i; s.updated_at = new Date().toISOString(); });
            this.state.sections = sections;
            this.touch();
        },

        clearAllSections() {
            if (confirm('Remove all sections?')) {
                this.state.sections = [];
                this.touch();
            }
        },

        openEditor(section) {
            this.editingSection = JSON.parse(JSON.stringify(section));
            this.editorTemplate = this.getTemplateById(section.template_id);
            this.editorTab = 'content';
            this.codeMode = 'preview';
            if (this.editorTemplate && this.editorTemplate.fields) {
                this.editorTemplate.fields.forEach(f => {
                    if (this.editingSection.data[f.name] === undefined) {
                        this.editingSection.data[f.name] = f.default !== undefined ? f.default : (f.type === 'toggle' ? false : '');
                    }
                });
            }
            if (!this.editingSection.visibility) {
                this.editingSection.visibility = { desktop: true, tablet: true, mobile: true };
            }
        },

        closeEditor() {
            // Clean up CodeMirror
            if (this.codemirrorEditor) {
                this.codemirrorEditor.toTextArea();
                this.codemirrorEditor = null;
            }
            this.codemirrorLoaded = false;
            this.editingSection = null;
            this.editorTemplate = null;
        },

        saveSection() {
            if (!this.editingSection) return;
            const idx = this.state.sections.findIndex(s => s.id === this.editingSection.id);
            if (idx > -1) {
                this.editingSection.updated_at = new Date().toISOString();
                this.state.sections[idx] = JSON.parse(JSON.stringify(this.editingSection));
                this.touch();
            }
            this.closeEditor();
        },

        getDefaultData(template) {
            const data = {};
            if (!template.fields || template.fields.length === 0) {
                // Always add at least a placeholder to prevent empty object serialization issues
                data._initialized = true;
                return data;
            }
            template.fields.forEach(f => {
                data[f.name] = f.default !== undefined ? f.default : (f.type === 'repeater' ? [] : (f.type === 'toggle' ? false : ''));
            });
            return data;
        },

        touch() {
            if (!this.state.meta) this.state.meta = { version: '1.0' };
            this.state.meta.updated_at = new Date().toISOString();
        },

        // Code Tab Methods
        generatePreviewHtml() {
            if (!this.editingSection || !this.editorTemplate) return '';

            // If there's an HTML override, show that
            if (this.editingSection.html_override) {
                return this.editingSection.html_override;
            }

            // Generate basic HTML from template and data
            const data = this.editingSection.data;
            const customClasses = this.editingSection.custom_classes || '';

            let html = '<section class="page-builder-section ' + customClasses + '">\n    <div class="container mx-auto px-4 py-16">\n';

            // Add content based on data fields
            if (data.heading) {
                html += '        <h2 class="text-3xl font-bold text-center">' + this.escapeHtml(data.heading) + '</h2>\n';
            }
            if (data.title && !data.heading) {
                html += '        <h2 class="text-3xl font-bold text-center">' + this.escapeHtml(data.title) + '</h2>\n';
            }
            if (data.subheading || data.subtitle) {
                html += '        <p class="text-gray-600 text-center mt-4">' + this.escapeHtml(data.subheading || data.subtitle) + '</p>\n';
            }
            if (data.description) {
                html += '        <p class="text-gray-600 text-center mt-4 max-w-2xl mx-auto">' + this.escapeHtml(data.description) + '</p>\n';
            }
            if (data.cta_text && data.cta_url) {
                html += '        <div class="text-center mt-8">\n            <a href="' + this.escapeHtml(data.cta_url) + '" class="inline-block px-6 py-3 bg-primary-600 text-white rounded-lg hover:bg-primary-700">' + this.escapeHtml(data.cta_text) + '</a>\n        </div>\n';
            }

            html += '    </div>\n</section>';

            return html;
        },

        // Get full HTML for iframe preview
        getPreviewHtml() {
            const sectionHtml = this.generatePreviewHtml();

            return `<!DOCTYPE html>
                    <html lang="en">
                    <head>
                        <meta charset="UTF-8">
                        <meta name="viewport" content="width=device-width, initial-scale=1.0">
                        <script src="https://cdn.tailwindcss.com"></script>
                        <style>
                            body { margin: 0; padding: 0; font-family: system-ui, -apple-system, sans-serif; }
                            .page-builder-section { min-height: 100px; }
                        </style>
                    </head>
                    <body class="bg-white">
                        ${sectionHtml}
                    </body>
                    </html>`;
        },

        escapeHtml(text) {
            if (!text) return '';
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        },

        // Visual Editor Methods
        getVisualEditorHtml() {
            if (!this.editingSection || !this.editorTemplate) return '';

            // If there's a custom HTML override, return that
            if (this.editingSection.html_override) {
                return this.editingSection.html_override;
            }

            // Otherwise generate HTML from the template and data
            return this.generatePreviewHtml();
        },

        syncVisualEditorContent(element) {
            if (!this.editingSection) return;

            // Get the innerHTML of the contenteditable element
            const html = element.innerHTML;

            // Store as html_override
            if (html && html.trim() !== '') {
                this.editingSection.html_override = html;
            }
        },

        copyPreviewHtml() {
            const html = this.generatePreviewHtml();
            navigator.clipboard.writeText(html).then(() => {
                alert('HTML copied to clipboard!');
            }).catch(err => {
                console.error('Failed to copy:', err);
            });
        },

        loadDefaultHtml() {
            const html = this.generatePreviewHtml();
            this.editingSection.html_override = html;
            if (this.codemirrorEditor) {
                this.codemirrorEditor.setValue(html);
            }
        },

        clearHtmlOverride() {
            if (confirm('Remove the HTML override and use the default template?')) {
                this.editingSection.html_override = null;
                if (this.codemirrorEditor) {
                    this.codemirrorEditor.setValue('');
                }
            }
        },

        // CodeMirror Integration
        initCodeMirror() {
            // Skip if already loaded
            if (this.codemirrorLoaded || typeof CodeMirror !== 'undefined') {
                this.setupCodeMirror();
                return;
            }

            // Load CodeMirror CSS
            const cssLink = document.createElement('link');
            cssLink.rel = 'stylesheet';
            cssLink.href = 'https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.16/codemirror.min.css';
            document.head.appendChild(cssLink);

            // Load dark theme
            const themeCss = document.createElement('link');
            themeCss.rel = 'stylesheet';
            themeCss.href = 'https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.16/theme/material-darker.min.css';
            document.head.appendChild(themeCss);

            // Load CodeMirror JS
            const script = document.createElement('script');
            script.src = 'https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.16/codemirror.min.js';
            script.onload = () => {
                // Load HTML mode
                const modeScript = document.createElement('script');
                modeScript.src = 'https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.16/mode/xml/xml.min.js';
                modeScript.onload = () => {
                    const htmlModeScript = document.createElement('script');
                    htmlModeScript.src = 'https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.16/mode/htmlmixed/htmlmixed.min.js';
                    htmlModeScript.onload = () => {
                        // Load CSS mode for mixed content
                        const cssModeScript = document.createElement('script');
                        cssModeScript.src = 'https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.16/mode/css/css.min.js';
                        cssModeScript.onload = () => {
                            // Load JS mode for mixed content
                            const jsModeScript = document.createElement('script');
                            jsModeScript.src = 'https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.16/mode/javascript/javascript.min.js';
                            jsModeScript.onload = () => {
                                this.setupCodeMirror();
                            };
                            document.head.appendChild(jsModeScript);
                        };
                        document.head.appendChild(cssModeScript);
                    };
                    document.head.appendChild(htmlModeScript);
                };
                document.head.appendChild(modeScript);
            };
            document.head.appendChild(script);
        },

        setupCodeMirror() {
            const container = this.$refs.codemirrorContainer;
            const textarea = this.$refs.codeEditorTextarea;

            if (!container || !textarea || typeof CodeMirror === 'undefined') {
                return;
            }

            // Create CodeMirror instance
            this.codemirrorEditor = CodeMirror(container, {
                value: this.editingSection?.html_override || '',
                mode: 'htmlmixed',
                theme: 'material-darker',
                lineNumbers: true,
                lineWrapping: true,
                indentUnit: 4,
                tabSize: 4,
                indentWithTabs: false,
                autoCloseTags: true,
                matchBrackets: true,
                autoCloseBrackets: true,
                styleActiveLine: true,
                extraKeys: {
                    'Ctrl-Space': 'autocomplete',
                    'Tab': (cm) => {
                        if (cm.somethingSelected()) {
                            cm.indentSelection('add');
                        } else {
                            cm.replaceSelection('    ', 'end');
                        }
                    }
                }
            });

            // Style the CodeMirror container
            const cmElement = container.querySelector('.CodeMirror');
            if (cmElement) {
                cmElement.style.height = '100%';
                cmElement.style.fontSize = '14px';
                cmElement.style.fontFamily = "'Fira Code', 'JetBrains Mono', ui-monospace, monospace";
            }

            // Two-way binding: CodeMirror -> Alpine
            this.codemirrorEditor.on('change', () => {
                this.editingSection.html_override = this.codemirrorEditor.getValue();
            });

            // Hide the textarea
            textarea.style.display = 'none';
            this.codemirrorLoaded = true;

            // Refresh after a short delay to ensure proper rendering
            setTimeout(() => {
                this.codemirrorEditor.refresh();
            }, 100);
        },

        // Update CodeMirror when loading template
        updateCodeMirrorContent(content) {
            if (this.codemirrorEditor) {
                this.codemirrorEditor.setValue(content || '');
            }
        },

        // Save as Template Methods
        openSaveAsTemplateModal(section) {
            this.saveTemplateModal.open = true;
            this.saveTemplateModal.section = JSON.parse(JSON.stringify(section));
            this.saveTemplateModal.name = '';
            this.saveTemplateModal.description = '';
            this.saveTemplateModal.group = 'custom';
        },

        closeSaveAsTemplateModal() {
            this.saveTemplateModal.open = false;
            this.saveTemplateModal.section = null;
            this.saveTemplateModal.name = '';
            this.saveTemplateModal.description = '';
            this.saveTemplateModal.group = 'custom';
        },

        async saveAsTemplate() {
            if (!this.saveTemplateModal.name.trim() || !this.saveTemplateModal.section) {
                return;
            }

            try {
                // Call Livewire action to save the template
                const result = await this.$wire.saveAsTemplate(
                    this.saveTemplateModal.section,
                    this.saveTemplateModal.name.trim(),
                    this.saveTemplateModal.group,
                    this.saveTemplateModal.description.trim()
                );

                if (result && result.success) {
                    // Add the new template to the local templates list
                    const group = this.saveTemplateModal.group;
                    if (!this.templates[group]) {
                        this.templates[group] = [];
                    }
                    this.templates[group].push(result.template);

                    // Show success message
                    alert('Template saved successfully!');
                    this.closeSaveAsTemplateModal();
                } else {
                    alert(result?.message || 'Failed to save template. Please try again.');
                }
            } catch (error) {
                console.error('Error saving template:', error);
                alert('An error occurred while saving the template.');
            }
        },
    }));
});
