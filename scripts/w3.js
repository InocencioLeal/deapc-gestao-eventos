(() => {
    'use strict';

    const formSelector = 'form[data-js-validate]';
    const fieldSelector = 'input, textarea, select';
    const invalidClass = 'campo-invalido';
    const errorClass = 'campo-erro';
    const ignoredTypes = new Set(['button', 'submit', 'reset', 'hidden']);
    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    const getFieldLabel = (field) => {
        const label = field.closest('.campo')?.querySelector('label');
        const text = label?.textContent || field.name || field.id || 'campo';

        return text.replace(/\s+/g, ' ').replace(/:$/, '').trim();
    };

    const getErrorElement = (field) => {
        const baseId = field.id || field.name || `campo-${Math.random().toString(36).slice(2)}`;
        const errorId = `${baseId}-erro`;
        let error = document.getElementById(errorId);

        if (!error) {
            error = document.createElement('p');
            error.id = errorId;
            error.className = errorClass;
            error.hidden = true;
            error.setAttribute('role', 'alert');
            field.insertAdjacentElement('afterend', error);
        }

        field.setAttribute('aria-describedby', errorId);
        return error;
    };

    const showError = (field, message) => {
        const error = getErrorElement(field);

        field.classList.add(invalidClass);
        field.setAttribute('aria-invalid', 'true');
        error.textContent = message;
        error.hidden = false;

        return false;
    };

    const clearError = (field) => {
        const errorId = field.getAttribute('aria-describedby');
        const error = errorId ? document.getElementById(errorId) : null;

        field.classList.remove(invalidClass);
        field.removeAttribute('aria-invalid');

        if (error?.classList.contains(errorClass)) {
            error.textContent = '';
            error.hidden = true;
        }

        return true;
    };

    const shouldValidate = (field) => {
        return !field.disabled && !field.readOnly && !ignoredTypes.has(field.type);
    };

    const isRequiredButEmpty = (field, form) => {
        if (!field.required) {
            return false;
        }

        if (field.type === 'checkbox') {
            return !field.checked;
        }

        if (field.type === 'radio') {
            const group = form
                ? [...form.querySelectorAll('input[type="radio"]')].filter((radio) => radio.name === field.name)
                : [field];

            return !group.some((radio) => radio.checked);
        }

        return field.value.trim() === '';
    };

    const validateField = (field, form = field.form) => {
        if (!shouldValidate(field)) {
            return true;
        }

        const label = getFieldLabel(field);
        const value = field.value.trim();

        if (isRequiredButEmpty(field, form)) {
            return showError(
                field,
                field.dataset.errorRequired || `O campo "${label}" e obrigatorio.`
            );
        }

        if (field.type === 'email' && value !== '' && !emailPattern.test(value)) {
            return showError(
                field,
                field.dataset.errorEmail || 'Introduza um email valido.'
            );
        }

        if (field.minLength > 0 && value !== '' && value.length < field.minLength) {
            return showError(
                field,
                field.dataset.errorMinlength || `${label} deve ter pelo menos ${field.minLength} caracteres.`
            );
        }

        if (field.pattern && value !== '') {
            const pattern = new RegExp(`^(?:${field.pattern})$`);

            if (!pattern.test(value)) {
                return showError(
                    field,
                    field.dataset.errorPattern || `${label} tem um formato invalido.`
                );
            }
        }

        if (field.dataset.match && value !== '') {
            const fieldToMatch = form?.querySelector(field.dataset.match);

            if (fieldToMatch && value !== fieldToMatch.value) {
                return showError(
                    field,
                    field.dataset.errorMatch || `${label} nao coincide com o campo indicado.`
                );
            }
        }

        return clearError(field);
    };

    const refreshMatchingFields = (field, form) => {
        if (!field.id) {
            return;
        }

        form.querySelectorAll(`[data-match="#${field.id}"]`).forEach((matchingField) => {
            if (matchingField.value !== '' || matchingField.classList.contains(invalidClass)) {
                validateField(matchingField, form);
            }
        });
    };

    const validateForm = (form, options = {}) => {
        const fields = [...form.querySelectorAll(fieldSelector)].filter(shouldValidate);
        let firstInvalidField = null;

        fields.forEach((field) => {
            const isValid = validateField(field, form);

            if (!isValid && firstInvalidField === null) {
                firstInvalidField = field;
            }
        });

        if (firstInvalidField && options.focusFirstInvalid !== false) {
            firstInvalidField.focus();
        }

        return firstInvalidField === null;
    };

    const setupFormValidation = (form) => {
        const fields = [...form.querySelectorAll(fieldSelector)].filter(shouldValidate);

        form.noValidate = true;

        fields.forEach((field) => {
            field.addEventListener('blur', () => validateField(field, form));
            field.addEventListener('input', () => {
                if (field.value.trim() !== '' || field.classList.contains(invalidClass)) {
                    validateField(field, form);
                }

                refreshMatchingFields(field, form);
            });
        });

        form.addEventListener('submit', (event) => {
            if (!validateForm(form)) {
                event.preventDefault();
            }
        });
    };

    const setupToggle = (button) => {
        const target = document.querySelector(button.dataset.target);

        if (!target) {
            return;
        }

        if (target.id && !button.hasAttribute('aria-controls')) {
            button.setAttribute('aria-controls', target.id);
        }

        const setVisible = (isVisible) => {
            target.hidden = !isVisible;
            button.setAttribute('aria-expanded', String(isVisible));

            if (button.dataset.showText && button.dataset.hideText) {
                button.textContent = isVisible ? button.dataset.hideText : button.dataset.showText;
            }
        };

        setVisible(!target.hidden);
        button.addEventListener('click', () => setVisible(target.hidden));
    };

    const init = () => {
        document.querySelectorAll(formSelector).forEach(setupFormValidation);
        document.querySelectorAll('[data-js-toggle][data-target]').forEach(setupToggle);
    };

    document.addEventListener('DOMContentLoaded', init);

    window.W3 = {
        init,
        validateField,
        validateForm,
        setupFormValidation,
        setupToggle
    };
})();
