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
            if (!template.fields) return data;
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

        escapeHtml(text) {
            if (!text) return '';
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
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
            this.editingSection.html_override = this.generatePreviewHtml();
        },

        clearHtmlOverride() {
            if (confirm('Remove the HTML override and use the default template?')) {
                this.editingSection.html_override = null;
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
