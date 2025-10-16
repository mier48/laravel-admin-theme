/**
 * Laravel Admin Theme - Main JavaScript
 */

(function() {
    'use strict';

    // Auto-generate slug from title
    document.addEventListener('DOMContentLoaded', function() {
        const titleInputs = document.querySelectorAll('[data-slug-source]');
        
        titleInputs.forEach(function(input) {
            const target = input.getAttribute('data-slug-source');
            const slugInput = document.querySelector(`[name="${target}"]`);
            
            if (slugInput) {
                input.addEventListener('input', function() {
                    if (!slugInput.value || slugInput.hasAttribute('data-auto')) {
                        slugInput.value = generateSlug(this.value);
                        slugInput.setAttribute('data-auto', 'true');
                    }
                });
                
                slugInput.addEventListener('input', function() {
                    this.removeAttribute('data-auto');
                });
            }
        });
    });

    /**
     * Generate slug from string
     */
    function generateSlug(text) {
        return text
            .toString()
            .toLowerCase()
            .trim()
            .replace(/\s+/g, '-')
            .replace(/[^\w\-]+/g, '')
            .replace(/\-\-+/g, '-')
            .replace(/^-+/, '')
            .replace(/-+$/, '');
    }

    /**
     * Confirm delete action
     */
    window.confirmDelete = function(message) {
        return confirm(message || '¿Estás seguro de que deseas eliminar este registro?');
    };

    /**
     * Character counter for textareas
     */
    document.addEventListener('DOMContentLoaded', function() {
        const textareas = document.querySelectorAll('[data-max-length]');
        
        textareas.forEach(function(textarea) {
            const maxLength = textarea.getAttribute('data-max-length');
            const counter = document.createElement('small');
            counter.className = 'form-text text-muted';
            counter.textContent = `0 / ${maxLength}`;
            
            textarea.parentNode.appendChild(counter);
            
            textarea.addEventListener('input', function() {
                const length = this.value.length;
                counter.textContent = `${length} / ${maxLength}`;
                
                if (length > maxLength * 0.9) {
                    counter.classList.add('text-danger');
                } else {
                    counter.classList.remove('text-danger');
                }
            });
        });
    });

    /**
     * Preview image before upload
     */
    document.addEventListener('DOMContentLoaded', function() {
        const imageInputs = document.querySelectorAll('input[type="file"][accept*="image"]');
        
        imageInputs.forEach(function(input) {
            input.addEventListener('change', function() {
                const file = this.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        let preview = input.parentNode.querySelector('.image-preview');
                        if (!preview) {
                            preview = document.createElement('div');
                            preview.className = 'image-preview mt-2';
                            input.parentNode.appendChild(preview);
                        }
                        preview.innerHTML = `<img src="${e.target.result}" class="img-thumbnail" style="max-height: 150px;">`;
                    };
                    reader.readAsDataURL(file);
                }
            });
        });
    });

    /**
     * Initialize tooltips
     */
    if (typeof bootstrap !== 'undefined') {
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.map(function(tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    }

})();
