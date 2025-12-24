// Filament Page Builder Alpine.js Component
document.addEventListener('alpine:init', () => {
    Alpine.data('pageBuilder', (config) => ({
        state: config.state,
        statePath: config.statePath || '',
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

        // Flowbite Preview Panel State
        showCode: false,
        previewDevice: 'desktop',
        darkMode: true,
        selectedFont: 'Inter',
        codeExpanded: false,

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

            // Auto-load template code when Show Code is clicked
            this.$watch('showCode', (newValue) => {
                if (newValue && this.editingSection) {
                    // Only populate if html_override is empty
                    if (!this.editingSection.html_override) {
                        this.loadDefaultHtml();
                    }
                }
            });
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

            // Destroy existing instance if any
            if (this.sortableInstance) {
                this.sortableInstance.destroy();
            }

            this.sortableInstance = new Sortable(container, {
                animation: 150,
                handle: '.drag-handle',
                ghostClass: 'sortable-ghost',
                onEnd: (evt) => {
                    // Get the section ID from the moved element
                    const movedElement = evt.item;
                    const sectionId = movedElement.getAttribute('data-section-id');

                    if (!sectionId) {
                        console.warn('No section ID found on moved element');
                        return;
                    }

                    // Get new order from DOM elements
                    const allElements = container.querySelectorAll('[data-section-id]');
                    const newOrder = Array.from(allElements).map(el => el.getAttribute('data-section-id'));

                    // Reorder sections based on new DOM order
                    this.reorderSectionsByIds(newOrder);
                },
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
                // Background properties
                background_type: '',
                background_color: '#ffffff',
                background_gradient: '',
                background_image: '',
                background_size: 'cover',
                background_position: 'center',
                background_overlay: false,
                background_video: '',
                background_video_fallback: '',
                created_at: new Date().toISOString(),
                updated_at: new Date().toISOString(),
            };
            // Use spread to create new array for proper reactivity
            this.state.sections = [...this.state.sections, newSection];
            this.touch();
        },

        removeSection(sectionId) {
            const idx = this.state.sections.findIndex(s => s.id === sectionId);
            if (idx > -1) {
                // Create new array without the removed section
                const updatedSections = this.state.sections
                    .filter(s => s.id !== sectionId)
                    .map((s, i) => ({ ...s, order: i }));
                this.state.sections = updatedSections;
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
                // Use spread to create new array for proper reactivity
                this.state.sections = [...this.state.sections, dup];
                this.touch();
            }
        },

        reorderSections(oldIdx, newIdx) {
            if (oldIdx === newIdx) return;

            try {
                // Deep clone all sections to avoid reference issues
                const allSections = JSON.parse(JSON.stringify(this.state.sections));

                // Sort by current order to get visual order
                allSections.sort((a, b) => (a.order || 0) - (b.order || 0));

                const sectionCount = allSections.length;
                if (sectionCount === 0) return;

                // Clamp indices to valid range instead of rejecting
                oldIdx = Math.max(0, Math.min(oldIdx, sectionCount - 1));
                newIdx = Math.max(0, Math.min(newIdx, sectionCount - 1));

                if (oldIdx === newIdx) return;

                // Move the section from oldIdx to newIdx
                const [movedSection] = allSections.splice(oldIdx, 1);
                if (!movedSection) {
                    console.warn('No section found at index:', oldIdx);
                    return;
                }
                allSections.splice(newIdx, 0, movedSection);

                // Update order property for all sections
                allSections.forEach((section, index) => {
                    section.order = index;
                    section.updated_at = new Date().toISOString();
                });

                // Replace the entire sections array
                this.state.sections = allSections;
                this.touch();
            } catch (error) {
                console.error('Error reordering sections:', error);
            }
        },

        // Reorder sections based on array of section IDs (from DOM order)
        reorderSectionsByIds(orderedIds) {
            try {
                if (!orderedIds || orderedIds.length === 0) return;

                // Create a map of sections by ID for quick lookup
                const sectionMap = new Map();
                this.state.sections.forEach(section => {
                    sectionMap.set(section.id, section);
                });

                // Build new sections array in the order specified by orderedIds
                const reorderedSections = [];
                orderedIds.forEach((id, index) => {
                    const section = sectionMap.get(id);
                    if (section) {
                        // Deep clone to avoid reference issues
                        const clonedSection = JSON.parse(JSON.stringify(section));
                        clonedSection.order = index;
                        clonedSection.updated_at = new Date().toISOString();
                        reorderedSections.push(clonedSection);
                    }
                });

                // Only update if we have sections
                if (reorderedSections.length > 0) {
                    this.state.sections = reorderedSections;
                    this.touch();
                }
            } catch (error) {
                console.error('Error reordering sections by IDs:', error);
            }
        },

        clearAllSections() {
            if (confirm('Remove all sections?')) {
                this.state.sections = [];
                this.touch();
            }
        },

        openEditor(section) {
            console.log('openEditor - Section received:', section);
            console.log('openEditor - background_type:', section.background_type);
            console.log('openEditor - background_gradient:', section.background_gradient);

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
            // Initialize background properties if not set
            if (this.editingSection.background_type === undefined) {
                this.editingSection.background_type = '';
            }
            if (this.editingSection.background_color === undefined) {
                this.editingSection.background_color = '#ffffff';
            }
            if (this.editingSection.background_gradient === undefined) {
                this.editingSection.background_gradient = '';
            }
            if (this.editingSection.background_image === undefined) {
                this.editingSection.background_image = '';
            }
            if (this.editingSection.background_size === undefined) {
                this.editingSection.background_size = 'cover';
            }
            if (this.editingSection.background_position === undefined) {
                this.editingSection.background_position = 'center';
            }
            if (this.editingSection.background_overlay === undefined) {
                this.editingSection.background_overlay = false;
            }
            if (this.editingSection.background_video === undefined) {
                this.editingSection.background_video = '';
            }
            if (this.editingSection.background_video_fallback === undefined) {
                this.editingSection.background_video_fallback = '';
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

            // Debug logging
            console.log('Saving section with background_type:', this.editingSection.background_type);
            console.log('Full editingSection:', JSON.stringify(this.editingSection, null, 2));

            const idx = this.state.sections.findIndex(s => s.id === this.editingSection.id);
            if (idx > -1) {
                this.editingSection.updated_at = new Date().toISOString();
                // Create new array to trigger reactivity
                const updatedSections = [...this.state.sections];
                updatedSections[idx] = JSON.parse(JSON.stringify(this.editingSection));
                this.state.sections = updatedSections;

                console.log('Updated state.sections:', JSON.stringify(this.state.sections, null, 2));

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
            // Force a complete state reassignment to trigger $entangle sync with Livewire
            // This is necessary because $entangle doesn't detect nested property changes
            const newState = {
                sections: JSON.parse(JSON.stringify(this.state.sections)),
                meta: {
                    ...(this.state.meta || {}),
                    version: '1.0',
                    updated_at: new Date().toISOString()
                }
            };

            console.log('touch() called');
            console.log('statePath:', this.statePath);
            console.log('$wire available:', !!this.$wire);

            // Update local state
            this.state = newState;

            // Explicitly sync with Livewire using $wire.set()
            // This ensures the server-side state is updated even if $entangle doesn't detect the change
            if (this.$wire && this.statePath) {
                try {
                    this.$wire.set(this.statePath, newState);
                    console.log('Successfully called $wire.set()');
                } catch (e) {
                    console.error('Error calling $wire.set():', e);
                }
            } else {
                console.warn('Cannot sync: $wire=' + !!this.$wire + ', statePath=' + this.statePath);
            }
        },

        // Generate background CSS styles based on section settings
        getBackgroundStyles() {
            if (!this.editingSection) return '';

            const bgType = this.editingSection.background_type;
            if (!bgType) return ''; // Use template default

            let styles = '';
            let wrapperStyles = 'position: relative;';

            switch (bgType) {
                case 'color':
                    const color = this.editingSection.background_color || '#ffffff';
                    styles = `background-color: ${color};`;
                    break;

                case 'gradient':
                    const gradient = this.editingSection.background_gradient || 'linear-gradient(to right, #3b82f6, #8b5cf6)';
                    styles = `background: ${gradient};`;
                    break;

                case 'image':
                    const image = this.editingSection.background_image;
                    if (image) {
                        const size = this.editingSection.background_size || 'cover';
                        const position = this.editingSection.background_position || 'center';
                        styles = `background-image: url('${image}'); background-size: ${size}; background-position: ${position}; background-repeat: no-repeat;`;
                    }
                    break;

                case 'video':
                    // Video backgrounds are handled separately with a wrapper element
                    wrapperStyles += ' overflow: hidden;';
                    break;
            }

            return { styles, wrapperStyles, bgType };
        },

        // Generate video background HTML
        getVideoBackgroundHtml() {
            if (!this.editingSection || this.editingSection.background_type !== 'video') return '';

            const video = this.editingSection.background_video;
            if (!video) return '';

            const fallback = this.editingSection.background_video_fallback || '';
            const overlay = this.editingSection.background_overlay;

            let html = `
                <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; overflow: hidden; z-index: 0;">
                    <video autoplay muted loop playsinline style="min-width: 100%; min-height: 100%; width: auto; height: auto; position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); object-fit: cover;"
                        ${fallback ? `poster="${this.escapeHtml(fallback)}"` : ''}>
                        <source src="${this.escapeHtml(video)}" type="video/mp4">
                    </video>
                </div>`;

            if (overlay) {
                html += `<div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1;"></div>`;
            }

            return html;
        },

        // Generate overlay HTML for image backgrounds
        getOverlayHtml() {
            if (!this.editingSection) return '';
            if (this.editingSection.background_type === 'image' && this.editingSection.background_overlay) {
                return `<div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1;"></div>`;
            }
            return '';
        },

        // Code Tab Methods
        generatePreviewHtml() {
            if (!this.editingSection || !this.editorTemplate) return '';

            // If there's an HTML override, show that
            if (this.editingSection.html_override) {
                return this.editingSection.html_override;
            }

            const data = this.editingSection.data;
            const templateId = this.editingSection.template_id || this.editorTemplate.id;
            const customClasses = this.editingSection.custom_classes || '';

            // Get the base rendered template
            let renderedHtml = this.renderTemplate(templateId, data, customClasses);

            // Apply custom background if set
            const bgSettings = this.getBackgroundStyles();
            if (bgSettings && bgSettings.bgType) {
                // Wrap the section content with background styles
                const videoHtml = this.getVideoBackgroundHtml();
                const overlayHtml = this.getOverlayHtml();

                // Extract and modify the section element
                if (bgSettings.styles || videoHtml) {
                    // Add background styles to the section element
                    renderedHtml = renderedHtml.replace(
                        /(<section[^>]*)(style="[^"]*")?([^>]*>)/,
                        (match, start, existingStyle, end) => {
                            const newStyle = existingStyle
                                ? existingStyle.replace('"', ` ${bgSettings.styles}; ${bgSettings.wrapperStyles}"`)
                                : ` style="${bgSettings.styles} ${bgSettings.wrapperStyles}"`;
                            return `${start}${newStyle}${end}${videoHtml}${overlayHtml}`;
                        }
                    );
                }
            }

            return renderedHtml;
        },

        // Template-specific renderers for proper Flowbite HTML
        renderTemplate(templateId, data, customClasses) {
            const renderers = {
                'flowbite-hero-default': () => this.renderHeroDefault(data, customClasses),
                'flowbite-hero-visual': () => this.renderHeroVisual(data, customClasses),
                'flowbite-hero-video': () => this.renderHeroDefault(data, customClasses),
                'flowbite-features-default': () => this.renderFeaturesDefault(data, customClasses),
                'flowbite-features-cards': () => this.renderFeaturesCards(data, customClasses),
                'flowbite-cta-default': () => this.renderCtaDefault(data, customClasses),
                'flowbite-cta-newsletter': () => this.renderCtaNewsletter(data, customClasses),
                'flowbite-pricing-cards': () => this.renderPricingCards(data, customClasses),
                'flowbite-testimonials-cards': () => this.renderTestimonialsCards(data, customClasses),
                'flowbite-team-grid': () => this.renderTeamGrid(data, customClasses),
                'flowbite-footer-default': () => this.renderFooterDefault(data, customClasses),
                'flowbite-faq-accordion': () => this.renderFaqAccordion(data, customClasses),
                'flowbite-content-stats': () => this.renderContentStats(data, customClasses),
                'flowbite-blog-cards': () => this.renderBlogCards(data, customClasses),
                'flowbite-products-grid': () => this.renderProductsGrid(data, customClasses),
            };

            const renderer = renderers[templateId];
            if (renderer) {
                return renderer();
            }

            // Fallback to generic renderer
            return this.renderGeneric(data, customClasses);
        },

        // Visual Hero with image on right side
        renderHeroVisual(data, customClasses) {
            const heading = this.escapeHtml(data.heading || 'Payments tool for software companies');
            const subheading = this.escapeHtml(data.subheading || '');
            const image = data.image || 'https://flowbite.s3.amazonaws.com/blocks/marketing-ui/hero/phone-mockup.png';
            const ctaText = this.escapeHtml(data.cta_text || 'Get started');
            const ctaUrl = data.cta_url || '#';
            const features = data.features || [];
            const darkMode = this.darkMode;

            let featuresHtml = '';
            if (features.length > 0) {
                featuresHtml = `
                <ul style="margin-bottom: 1.5rem;">
                    ${features.map(f => `
                        <li style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.5rem;">
                            <svg style="width: 1rem; height: 1rem; color: #22c55e;" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                            </svg>
                            <span style="color: ${darkMode ? '#9ca3af' : '#4b5563'};">${this.escapeHtml(f.text || '')}</span>
                        </li>
                    `).join('')}
                </ul>`;
            }

            return `
<section class="page-builder-section ${customClasses}" style="background: ${darkMode ? '#111827' : '#ffffff'}; padding: 2rem 1rem;">
    <div style="display: flex; gap: 2rem; max-width: 1280px; margin: 0 auto; align-items: center;">
        <div style="flex: 1; min-width: 0;">
            <h1 style="font-size: 2.5rem; font-weight: 800; line-height: 1.1; margin-bottom: 1rem; color: ${darkMode ? '#ffffff' : '#111827'};">
                ${heading}
            </h1>
            ${subheading ? `<p style="font-size: 1.125rem; color: ${darkMode ? '#9ca3af' : '#6b7280'}; margin-bottom: 1.5rem; line-height: 1.6;">${subheading}</p>` : ''}
            ${featuresHtml}
            ${ctaText ? `
                <a href="${ctaUrl}" style="display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.75rem 1.5rem; background: #2563eb; color: white; border-radius: 0.5rem; font-weight: 500; text-decoration: none;">
                    ${ctaText}
                    <svg style="width: 1.25rem; height: 1.25rem;" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd" />
                    </svg>
                </a>
            ` : ''}
        </div>
        <div style="flex: 1; display: flex; justify-content: center;">
            ${image ? `<img src="${image}" alt="hero image" style="max-width: 100%; height: auto;">` : ''}
        </div>
    </div>
</section>`;
        },

        // Default Hero with centered text
        renderHeroDefault(data, customClasses) {
            const heading = this.escapeHtml(data.heading || 'We invest in the world\'s potential');
            const subheading = this.escapeHtml(data.subheading || '');
            const ctaPrimaryText = this.escapeHtml(data.cta_primary_text || 'Get started');
            const ctaPrimaryUrl = data.cta_primary_url || '#';
            const ctaSecondaryText = this.escapeHtml(data.cta_secondary_text || 'Learn more');
            const ctaSecondaryUrl = data.cta_secondary_url || '#';
            const darkMode = this.darkMode;

            return `
<section class="page-builder-section ${customClasses} ${darkMode ? 'bg-gray-900' : 'bg-white'}">
    <div class="py-8 px-4 mx-auto max-w-screen-xl text-center lg:py-16">
        <h1 class="mb-4 text-4xl font-extrabold tracking-tight leading-none md:text-5xl lg:text-6xl ${darkMode ? 'text-white' : 'text-gray-900'}">
            ${heading}
        </h1>
        ${subheading ? `<p class="mb-8 text-lg font-normal ${darkMode ? 'text-gray-400' : 'text-gray-500'} lg:text-xl sm:px-16 lg:px-48">${subheading}</p>` : ''}
        <div class="flex flex-col space-y-4 sm:flex-row sm:justify-center sm:space-y-0 sm:space-x-4">
            <a href="${ctaPrimaryUrl}" class="inline-flex justify-center items-center py-3 px-5 text-base font-medium text-center text-white rounded-lg bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300">
                ${ctaPrimaryText}
                <svg class="w-3.5 h-3.5 ml-2" fill="none" viewBox="0 0 14 10"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M1 5h12m0 0L9 1m4 4L9 9"/></svg>
            </a>
            <a href="${ctaSecondaryUrl}" class="inline-flex justify-center items-center py-3 px-5 text-base font-medium text-center ${darkMode ? 'text-white border-gray-700 hover:bg-gray-700' : 'text-gray-900 border-gray-300 hover:bg-gray-100'} rounded-lg border focus:ring-4 focus:ring-gray-100">
                ${ctaSecondaryText}
            </a>
        </div>
    </div>
</section>`;
        },

        // Features with icons
        renderFeaturesDefault(data, customClasses) {
            const heading = this.escapeHtml(data.heading || 'Features');
            const subheading = this.escapeHtml(data.subheading || '');
            const features = data.features || [];
            const darkMode = this.darkMode;

            const featuresHtml = features.map(f => `
                <div class="p-6 ${darkMode ? 'bg-gray-800' : 'bg-gray-50'} rounded-lg">
                    <div class="flex justify-center items-center mb-4 w-10 h-10 rounded-lg ${darkMode ? 'bg-blue-900 text-blue-300' : 'bg-blue-100 text-blue-600'}">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a.999.999 0 01.356-.257l4-1.714a1 1 0 11.788 1.838l-2.727 1.17 1.94.831a1 1 0 00.787 0l7-3a1 1 0 000-1.838l-7-3zM3.31 9.397L5 10.12v4.102a8.969 8.969 0 00-1.05-.174 1 1 0 01-.89-.89 11.115 11.115 0 01.25-3.762z"/></svg>
                    </div>
                    <h3 class="mb-2 text-xl font-bold ${darkMode ? 'text-white' : 'text-gray-900'}">${this.escapeHtml(f.title || '')}</h3>
                    <p class="${darkMode ? 'text-gray-400' : 'text-gray-500'}">${this.escapeHtml(f.description || '')}</p>
                </div>
            `).join('');

            return `
<section class="page-builder-section ${customClasses} ${darkMode ? 'bg-gray-900' : 'bg-white'}">
    <div class="py-8 px-4 mx-auto max-w-screen-xl sm:py-16 lg:px-6">
        <div class="max-w-screen-md mb-8 lg:mb-16">
            <h2 class="mb-4 text-4xl tracking-tight font-extrabold ${darkMode ? 'text-white' : 'text-gray-900'}">${heading}</h2>
            ${subheading ? `<p class="${darkMode ? 'text-gray-400' : 'text-gray-500'} sm:text-xl">${subheading}</p>` : ''}
        </div>
        <div class="space-y-8 md:grid md:grid-cols-2 lg:grid-cols-3 md:gap-12 md:space-y-0">
            ${featuresHtml}
        </div>
    </div>
</section>`;
        },

        // Features with cards
        renderFeaturesCards(data, customClasses) {
            return this.renderFeaturesDefault(data, customClasses); // Similar structure
        },

        // CTA Default
        renderCtaDefault(data, customClasses) {
            const heading = this.escapeHtml(data.heading || 'Start your free trial today');
            const subheading = this.escapeHtml(data.subheading || '');
            const ctaText = this.escapeHtml(data.cta_text || 'Get started');
            const ctaUrl = data.cta_url || '#';
            const darkMode = this.darkMode;

            return `
<section class="page-builder-section ${customClasses} ${darkMode ? 'bg-gray-900' : 'bg-white'}">
    <div class="py-8 px-4 mx-auto max-w-screen-xl sm:py-16 lg:px-6">
        <div class="mx-auto max-w-screen-sm text-center">
            <h2 class="mb-4 text-4xl tracking-tight font-extrabold leading-tight ${darkMode ? 'text-white' : 'text-gray-900'}">${heading}</h2>
            ${subheading ? `<p class="mb-6 font-light ${darkMode ? 'text-gray-400' : 'text-gray-500'} md:text-lg">${subheading}</p>` : ''}
            <a href="${ctaUrl}" class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 mr-2 mb-2 focus:outline-none">${ctaText}</a>
        </div>
    </div>
</section>`;
        },

        // CTA Newsletter
        renderCtaNewsletter(data, customClasses) {
            const heading = this.escapeHtml(data.heading || 'Sign up for our newsletter');
            const subheading = this.escapeHtml(data.subheading || '');
            const darkMode = this.darkMode;

            return `
<section class="page-builder-section ${customClasses} ${darkMode ? 'bg-gray-900' : 'bg-white'}">
    <div class="py-8 px-4 mx-auto max-w-screen-xl lg:py-16 lg:px-6">
        <div class="mx-auto max-w-screen-md sm:text-center">
            <h2 class="mb-4 text-3xl tracking-tight font-extrabold ${darkMode ? 'text-white' : 'text-gray-900'} sm:text-4xl">${heading}</h2>
            ${subheading ? `<p class="mx-auto mb-8 max-w-2xl font-light ${darkMode ? 'text-gray-400' : 'text-gray-500'} md:mb-12 sm:text-xl">${subheading}</p>` : ''}
            <form class="mx-auto max-w-screen-sm">
                <div class="flex items-center mb-3">
                    <input type="email" class="block p-3 w-full text-sm ${darkMode ? 'text-white bg-gray-700 border-gray-600' : 'text-gray-900 bg-gray-50 border-gray-300'} rounded-lg border" placeholder="Enter your email" required>
                    <button type="submit" class="ml-2 py-3 px-5 text-sm font-medium text-white bg-blue-700 rounded-lg hover:bg-blue-800">Subscribe</button>
                </div>
            </form>
        </div>
    </div>
</section>`;
        },

        // Pricing Cards
        renderPricingCards(data, customClasses) {
            const heading = this.escapeHtml(data.heading || 'Pricing Plans');
            const subheading = this.escapeHtml(data.subheading || '');
            const plans = data.plans || [];
            const darkMode = this.darkMode;

            const plansHtml = plans.map((plan, index) => `
                <div class="flex flex-col p-6 mx-auto max-w-lg text-center ${darkMode ? 'text-white bg-gray-800 border-gray-700' : 'text-gray-900 bg-white border-gray-100'} rounded-lg border shadow xl:p-8">
                    <h3 class="mb-4 text-2xl font-semibold">${this.escapeHtml(plan.name || 'Plan')}</h3>
                    <p class="${darkMode ? 'text-gray-400' : 'text-gray-500'} sm:text-lg">${this.escapeHtml(plan.description || '')}</p>
                    <div class="flex justify-center items-baseline my-8">
                        <span class="mr-2 text-5xl font-extrabold">${this.escapeHtml(plan.price || '$0')}</span>
                        <span class="${darkMode ? 'text-gray-400' : 'text-gray-500'}">/month</span>
                    </div>
                    <a href="#" class="text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:ring-blue-200 font-medium rounded-lg text-sm px-5 py-2.5 text-center">Get started</a>
                </div>
            `).join('');

            return `
<section class="page-builder-section ${customClasses} ${darkMode ? 'bg-gray-900' : 'bg-white'}">
    <div class="py-8 px-4 mx-auto max-w-screen-xl lg:py-16 lg:px-6">
        <div class="mx-auto max-w-screen-md text-center mb-8 lg:mb-12">
            <h2 class="mb-4 text-4xl tracking-tight font-extrabold ${darkMode ? 'text-white' : 'text-gray-900'}">${heading}</h2>
            ${subheading ? `<p class="mb-5 font-light ${darkMode ? 'text-gray-400' : 'text-gray-500'} sm:text-xl">${subheading}</p>` : ''}
        </div>
        <div class="space-y-8 lg:grid lg:grid-cols-3 sm:gap-6 xl:gap-10 lg:space-y-0">
            ${plansHtml}
        </div>
    </div>
</section>`;
        },

        // Testimonials
        renderTestimonialsCards(data, customClasses) {
            const heading = this.escapeHtml(data.heading || 'Testimonials');
            const testimonials = data.testimonials || [];
            const darkMode = this.darkMode;

            const testimonialsHtml = testimonials.map(t => `
                <div class="p-6 ${darkMode ? 'bg-gray-800' : 'bg-gray-50'} rounded-lg">
                    <p class="mb-4 ${darkMode ? 'text-gray-400' : 'text-gray-500'} italic">"${this.escapeHtml(t.quote || '')}"</p>
                    <div class="flex items-center">
                        <img class="w-10 h-10 rounded-full mr-4" src="${t.avatar || 'https://flowbite.s3.amazonaws.com/blocks/marketing-ui/avatars/karen-nelson.png'}" alt="avatar">
                        <div>
                            <p class="font-semibold ${darkMode ? 'text-white' : 'text-gray-900'}">${this.escapeHtml(t.name || '')}</p>
                            <p class="${darkMode ? 'text-gray-400' : 'text-gray-500'} text-sm">${this.escapeHtml(t.role || '')}</p>
                        </div>
                    </div>
                </div>
            `).join('');

            return `
<section class="page-builder-section ${customClasses} ${darkMode ? 'bg-gray-900' : 'bg-white'}">
    <div class="py-8 px-4 mx-auto max-w-screen-xl lg:py-16 lg:px-6">
        <h2 class="mb-8 text-3xl font-extrabold text-center ${darkMode ? 'text-white' : 'text-gray-900'}">${heading}</h2>
        <div class="grid gap-8 lg:grid-cols-3">
            ${testimonialsHtml}
        </div>
    </div>
</section>`;
        },

        // Team Grid
        renderTeamGrid(data, customClasses) {
            const heading = this.escapeHtml(data.heading || 'Our Team');
            const members = data.members || [];
            const darkMode = this.darkMode;

            const membersHtml = members.map(m => `
                <div class="text-center ${darkMode ? 'text-gray-400' : 'text-gray-500'}">
                    <img class="mx-auto mb-4 w-36 h-36 rounded-full" src="${m.photo || 'https://flowbite.s3.amazonaws.com/blocks/marketing-ui/avatars/bonnie-green.png'}" alt="${this.escapeHtml(m.name || '')}">
                    <h3 class="mb-1 text-2xl font-bold tracking-tight ${darkMode ? 'text-white' : 'text-gray-900'}">${this.escapeHtml(m.name || '')}</h3>
                    <p>${this.escapeHtml(m.role || '')}</p>
                </div>
            `).join('');

            return `
<section class="page-builder-section ${customClasses} ${darkMode ? 'bg-gray-900' : 'bg-white'}">
    <div class="py-8 px-4 mx-auto max-w-screen-xl lg:py-16 lg:px-6">
        <div class="mx-auto max-w-screen-sm text-center mb-8 lg:mb-16">
            <h2 class="mb-4 text-4xl tracking-tight font-extrabold ${darkMode ? 'text-white' : 'text-gray-900'}">${heading}</h2>
        </div>
        <div class="grid gap-8 mb-6 lg:mb-16 md:grid-cols-2 lg:grid-cols-4">
            ${membersHtml}
        </div>
    </div>
</section>`;
        },

        // Footer
        renderFooterDefault(data, customClasses) {
            const darkMode = this.darkMode;
            return `
<footer class="page-builder-section ${customClasses} p-4 ${darkMode ? 'bg-gray-800' : 'bg-white'} md:p-8 lg:p-10">
    <div class="mx-auto max-w-screen-xl text-center">
        <span class="text-sm ${darkMode ? 'text-gray-400' : 'text-gray-500'} sm:text-center">© 2024. All Rights Reserved.</span>
    </div>
</footer>`;
        },

        // FAQ Accordion
        renderFaqAccordion(data, customClasses) {
            const heading = this.escapeHtml(data.heading || 'Frequently Asked Questions');
            const faqs = data.faqs || [];
            const darkMode = this.darkMode;

            const faqsHtml = faqs.map((faq, i) => `
                <div class="mb-4">
                    <h3 class="flex items-center mb-2 text-lg font-medium ${darkMode ? 'text-white' : 'text-gray-900'}">
                        <svg class="flex-shrink-0 mr-2 w-5 h-5 text-gray-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-8-3a1 1 0 00-.867.5 1 1 0 11-1.731-1A3 3 0 0113 8a3.001 3.001 0 01-2 2.83V11a1 1 0 11-2 0v-1a1 1 0 011-1 1 1 0 100-2zm0 8a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd"></path></svg>
                        ${this.escapeHtml(faq.question || '')}
                    </h3>
                    <p class="${darkMode ? 'text-gray-400' : 'text-gray-500'}">${this.escapeHtml(faq.answer || '')}</p>
                </div>
            `).join('');

            return `
<section class="page-builder-section ${customClasses} ${darkMode ? 'bg-gray-900' : 'bg-white'}">
    <div class="py-8 px-4 mx-auto max-w-screen-xl sm:py-16 lg:px-6">
        <h2 class="mb-8 text-4xl tracking-tight font-extrabold ${darkMode ? 'text-white' : 'text-gray-900'}">${heading}</h2>
        <div class="grid pt-8 text-left border-t ${darkMode ? 'border-gray-700' : 'border-gray-200'} md:gap-16 md:grid-cols-2">
            ${faqsHtml}
        </div>
    </div>
</section>`;
        },

        // Content Stats
        renderContentStats(data, customClasses) {
            const stats = data.stats || [];
            const darkMode = this.darkMode;

            const statsHtml = stats.map(s => `
                <div class="text-center">
                    <h3 class="text-3xl font-extrabold ${darkMode ? 'text-white' : 'text-gray-900'}">${this.escapeHtml(s.value || '0')}</h3>
                    <p class="${darkMode ? 'text-gray-400' : 'text-gray-500'}">${this.escapeHtml(s.label || '')}</p>
                </div>
            `).join('');

            return `
<section class="page-builder-section ${customClasses} ${darkMode ? 'bg-gray-900' : 'bg-white'}">
    <div class="py-8 px-4 mx-auto max-w-screen-xl lg:py-16 lg:px-6">
        <div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-4">
            ${statsHtml}
        </div>
    </div>
</section>`;
        },

        // Blog Cards
        renderBlogCards(data, customClasses) {
            const heading = this.escapeHtml(data.heading || 'Our Blog');
            const posts = data.posts || [];
            const darkMode = this.darkMode;

            const postsHtml = posts.map(p => `
                <article class="p-6 ${darkMode ? 'bg-gray-800 border-gray-700' : 'bg-white border-gray-200'} rounded-lg border shadow-md">
                    <h2 class="mb-2 text-2xl font-bold tracking-tight ${darkMode ? 'text-white' : 'text-gray-900'}">${this.escapeHtml(p.title || '')}</h2>
                    <p class="mb-5 font-light ${darkMode ? 'text-gray-400' : 'text-gray-500'}">${this.escapeHtml(p.excerpt || '')}</p>
                    <a href="${p.url || '#'}" class="inline-flex items-center font-medium text-blue-600 hover:underline">Read more →</a>
                </article>
            `).join('');

            return `
<section class="page-builder-section ${customClasses} ${darkMode ? 'bg-gray-900' : 'bg-white'}">
    <div class="py-8 px-4 mx-auto max-w-screen-xl lg:py-16 lg:px-6">
        <div class="mx-auto max-w-screen-sm text-center lg:mb-16 mb-8">
            <h2 class="mb-4 text-3xl lg:text-4xl tracking-tight font-extrabold ${darkMode ? 'text-white' : 'text-gray-900'}">${heading}</h2>
        </div>
        <div class="grid gap-8 lg:grid-cols-2">
            ${postsHtml}
        </div>
    </div>
</section>`;
        },

        // Products Grid (E-commerce)
        renderProductsGrid(data, customClasses) {
            const heading = this.escapeHtml(data.heading || 'Our Products');
            const products = data.products || [];
            const darkMode = this.darkMode;

            const productsHtml = products.map(p => `
                <div class="w-full max-w-sm ${darkMode ? 'bg-gray-800 border-gray-700' : 'bg-white border-gray-200'} rounded-lg shadow border">
                    <img class="p-8 rounded-t-lg" src="${p.image || 'https://flowbite.s3.amazonaws.com/blocks/e-commerce/imac-front.svg'}" alt="${this.escapeHtml(p.name || '')}">
                    <div class="px-5 pb-5">
                        <h5 class="text-xl font-semibold tracking-tight ${darkMode ? 'text-white' : 'text-gray-900'}">${this.escapeHtml(p.name || '')}</h5>
                        <div class="flex items-center justify-between mt-4">
                            <span class="text-3xl font-bold ${darkMode ? 'text-white' : 'text-gray-900'}">${this.escapeHtml(p.price || '$0')}</span>
                            <a href="#" class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center">Add to cart</a>
                        </div>
                    </div>
                </div>
            `).join('');

            return `
<section class="page-builder-section ${customClasses} ${darkMode ? 'bg-gray-900' : 'bg-white'}">
    <div class="py-8 px-4 mx-auto max-w-screen-xl lg:py-16 lg:px-6">
        <h2 class="mb-8 text-3xl font-extrabold text-center ${darkMode ? 'text-white' : 'text-gray-900'}">${heading}</h2>
        <div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-4">
            ${productsHtml}
        </div>
    </div>
</section>`;
        },

        // Generic fallback renderer
        renderGeneric(data, customClasses) {
            let html = '<section class="page-builder-section ' + customClasses + '">\n    <div class="container mx-auto px-4 py-16">\n';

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
            const bgClass = this.darkMode ? 'bg-gray-900' : 'bg-white';
            const fontFamily = this.selectedFont || 'Inter';
            const darkClass = this.darkMode ? 'dark' : '';

            return `<!DOCTYPE html>
                    <html lang="en" class="${darkClass}">
                    <head>
                        <meta charset="UTF-8">
                        <meta name="viewport" content="width=device-width, initial-scale=1.0">
                        <script src="https://cdn.tailwindcss.com"></script>
                        <link rel="preconnect" href="https://fonts.googleapis.com">
                        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
                        <link href="https://fonts.googleapis.com/css2?family=${fontFamily.replace(' ', '+')}:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
                        <script>
                            tailwind.config = {
                                darkMode: 'class'
                            }
                        </script>
                        <style>
                            body { margin: 0; padding: 0; font-family: '${fontFamily}', system-ui, -apple-system, sans-serif; }
                            .page-builder-section { min-height: 100px; }
                        </style>
                    </head>
                    <body class="${bgClass}">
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
