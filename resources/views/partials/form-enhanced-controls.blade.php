@once('form-enhanced-controls-assets')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/jquery-nice-select@1.1.0/css/nice-select.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr@4.6.13/dist/flatpickr.min.css" />
    <style>
        .select2-container--default .select2-selection--single {
            height: 2.625rem;
            padding: 0.35rem 0.5rem;
            border: 1px solid var(--color-hairline, #e5e5e5);
            border-radius: 0.5rem;
            background-color: var(--color-paper, #fff);
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.03);
        }
        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 1.9rem;
            padding-left: 0.5rem;
            color: inherit;
            font-size: 0.875rem;
        }
        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 2.5rem;
        }
        .select2-container--default.select2-container--focus .select2-selection--single,
        .select2-container--default.select2-container--open .select2-selection--single {
            border-color: var(--color-ink, #171717);
        }
        .select2-dropdown {
            border-color: var(--color-hairline, #e5e5e5);
            border-radius: 0.5rem;
            overflow: hidden;
        }
        .select2-container--default .select2-search--dropdown .select2-search__field {
            border: 1px solid var(--color-hairline, #e5e5e5);
            border-radius: 0.375rem;
            padding: 0.4rem 0.6rem;
            font-size: 0.875rem;
        }
        .select2-container--default .select2-results__option--highlighted.select2-results__option--selectable {
            background-color: var(--color-ink, #171717);
        }
        .select2-container--default .select2-selection--multiple {
            min-height: 2.625rem;
            padding: 0.25rem 0.35rem;
            border: 1px solid var(--color-hairline, #e5e5e5);
            border-radius: 0.5rem;
            background-color: var(--color-paper, #fff);
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.03);
        }
        .select2-container--default .select2-selection--multiple .select2-selection__choice {
            background-color: var(--color-subtle, #f5f5f5);
            border: 1px solid var(--color-hairline, #e5e5e5);
            border-radius: 0.375rem;
            font-size: 0.75rem;
            padding: 0.125rem 0.375rem;
        }
        .select2-container--default.select2-container--focus .select2-selection--multiple,
        .select2-container--default.select2-container--open .select2-selection--multiple {
            border-color: var(--color-ink, #171717);
        }
        .nice-select {
            width: 100%;
            height: 2.625rem;
            line-height: 1.3rem;
            float: none;
            border: 1px solid var(--color-hairline, #e5e5e5);
            border-radius: 0.5rem;
            background-color: var(--color-paper, #fff);
            font-size: 0.875rem;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.03);
        }
        .nice-select .current,
        .nice-select .list,
        .nice-select .option {
            line-height: 1.3rem;
        }
        .nice-select:after {
            border-color: var(--color-ink, #171717);
            right: 1rem;
            margin-top: -4px;
        }
        .nice-select.open,
        .nice-select:focus {
            border-color: var(--color-ink, #171717);
        }
        .nice-select .list {
            width: 100%;
            border-radius: 0.5rem;
            border-color: var(--color-hairline, #e5e5e5);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            margin-top: 0.25rem;
        }
        .nice-select .option:hover,
        .nice-select .option.focus,
        .nice-select .option.selected.focus {
            background-color: var(--color-subtle, #f5f5f5);
        }
        .nice-select .option.selected {
            font-weight: 600;
        }
        .nice-select.disabled {
            opacity: 0.6;
            pointer-events: none;
        }

        /* Flatpickr — app skin */
        .flatpickr-calendar {
            border: 1px solid var(--color-hairline, #e5e5e5);
            border-radius: 0.75rem;
            box-shadow: 0 12px 32px rgba(0, 0, 0, 0.09);
            font-family: inherit;
            overflow: hidden;
        }
        .flatpickr-months {
            padding-top: 0.35rem;
        }
        .flatpickr-months .flatpickr-month {
            color: var(--color-ink, #0a0a0a);
            fill: var(--color-ink, #0a0a0a);
            height: 2.5rem;
        }
        .flatpickr-current-month {
            font-size: 0.95rem;
            font-weight: 600;
            padding-top: 0.35rem;
        }
        .flatpickr-current-month .flatpickr-monthDropdown-months,
        .flatpickr-current-month input.cur-year {
            font-weight: 600;
            color: var(--color-ink, #0a0a0a);
        }
        .flatpickr-weekdays {
            background: var(--color-subtle, #fafafa);
        }
        span.flatpickr-weekday {
            color: var(--color-muted, #666);
            font-weight: 500;
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }
        .flatpickr-day {
            border-radius: 0.5rem;
            color: var(--color-ink, #0a0a0a);
        }
        .flatpickr-day:hover,
        .flatpickr-day:focus {
            background: var(--color-subtle, #fafafa);
            border-color: var(--color-hairline, #e5e5e5);
        }
        .flatpickr-day.selected,
        .flatpickr-day.startRange,
        .flatpickr-day.endRange,
        .flatpickr-day.selected:hover,
        .flatpickr-day.startRange:hover,
        .flatpickr-day.endRange:hover {
            background: var(--color-ink, #0a0a0a);
            border-color: var(--color-ink, #0a0a0a);
            color: var(--color-paper, #fff);
        }
        .flatpickr-day.today {
            border-color: var(--color-ink, #0a0a0a);
        }
        .flatpickr-day.today:hover {
            background: var(--color-ink, #0a0a0a);
            color: var(--color-paper, #fff);
        }
        .flatpickr-day.flatpickr-disabled,
        .flatpickr-day.flatpickr-disabled:hover {
            color: #c4c4c4;
        }
        .flatpickr-time {
            border-top: 1px solid var(--color-hairline, #e5e5e5);
            max-height: 2.75rem;
        }
        .flatpickr-time input,
        .flatpickr-time .flatpickr-am-pm {
            font-weight: 600;
            color: var(--color-ink, #0a0a0a);
        }
        .flatpickr-time input:hover,
        .flatpickr-time .flatpickr-am-pm:hover,
        .flatpickr-time input:focus,
        .flatpickr-time .flatpickr-am-pm:focus {
            background: var(--color-subtle, #fafafa);
        }
        .numInputWrapper span {
            border-color: var(--color-hairline, #e5e5e5);
        }
        .flatpickr-calendar.hasTime.noCalendar {
            width: 10.5rem;
        }
        .js-enhanced-picker .flatpickr-input[readonly],
        .js-enhanced-picker input.flatpickr-input {
            background-color: var(--color-paper, #fff);
        }
        .js-enhanced-picker .form-control.input {
            /* altInput */
        }
        .flatpickr-input.form-control.input {
            width: 100%;
            padding: 0.625rem 0.875rem 0.625rem 2.5rem;
            font-size: 0.875rem;
            border: 1px solid var(--color-hairline, #e5e5e5);
            border-radius: 0.5rem;
            background-color: var(--color-paper, #fff);
            color: var(--color-ink, #0a0a0a);
        }
        .flatpickr-input.form-control.input:focus {
            border-color: var(--color-ink, #0a0a0a);
            outline: none;
        }
    </style>
@endonce

@once('form-enhanced-controls-scripts')
    <script>
        (function () {
            if (window.__formEnhancedControlsBootstrapped) {
                return;
            }
            window.__formEnhancedControlsBootstrapped = true;

            var JQUERY_SRC = 'https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js';
            var SELECT2_SRC = 'https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js';
            var NICE_SELECT_SRC = 'https://cdn.jsdelivr.net/npm/jquery-nice-select@1.1.0/js/jquery.nice-select.min.js';
            var FLATPICKR_SRC = 'https://cdn.jsdelivr.net/npm/flatpickr@4.6.13/dist/flatpickr.min.js';

            function loadScript(src) {
                if (src === JQUERY_SRC && window.jQuery) {
                    return Promise.resolve();
                }
                if (src === FLATPICKR_SRC && window.flatpickr) {
                    return Promise.resolve();
                }

                var existing = document.querySelector('script[src="' + src + '"]');
                if (existing) {
                    return new Promise(function (resolve) {
                        if (existing.getAttribute('data-loaded') === '1') {
                            resolve();
                            return;
                        }
                        existing.addEventListener('load', function () {
                            resolve();
                        }, { once: true });
                    });
                }

                return new Promise(function (resolve, reject) {
                    var script = document.createElement('script');
                    script.src = src;
                    script.async = false;
                    script.onload = function () {
                        script.setAttribute('data-loaded', '1');
                        resolve();
                    };
                    script.onerror = reject;
                    document.body.appendChild(script);
                });
            }

            function livewireComponentFrom(el) {
                var root = el.closest('[wire\\:id]');
                if (!root || !window.Livewire) {
                    return null;
                }

                return window.Livewire.find(root.getAttribute('wire:id'));
            }

            function syncToLivewire(wrapper, value) {
                var model = wrapper.dataset.wireModel;
                if (!model) {
                    return;
                }

                var normalised = value === '' || value == null ? '' : String(value);
                var field = wrapper.closest('.js-enhanced-select-field');
                var hidden = field ? field.querySelector('input.js-enhanced-model') : null;

                if (hidden) {
                    hidden.value = normalised;
                    hidden.dispatchEvent(new Event('input', { bubbles: true }));
                    hidden.dispatchEvent(new Event('change', { bubbles: true }));

                    return;
                }

                var component = livewireComponentFrom(wrapper);
                if (!component) {
                    return;
                }

                component.set(model, normalised === '' ? null : normalised);
            }

            function selectHasEmptyOption(select) {
                return Array.prototype.some.call(select.options, function (option) {
                    return option.value === '';
                });
            }

            function destroyEnhancedSelect(wrapper) {
                var $ = window.jQuery;
                if (!$) {
                    return;
                }

                var mode = wrapper.dataset.mode;
                var $select = $(wrapper).find('select').first();

                if (!$select.length) {
                    return;
                }

                if (mode === 'select2' || mode === 'select2-tags') {
                    if ($select.data('select2')) {
                        $select.off('.formEnhanced');
                        $select.select2('destroy');
                    }
                    return;
                }

                if (mode === 'nice-select') {
                    $select.off('.formEnhanced');
                    var $nice = $select.next('.nice-select');
                    if ($nice.length) {
                        $nice.remove();
                    }
                    $select.css('display', '');
                }
            }

            function initEnhancedSelect(wrapper) {
                var $ = window.jQuery;
                if (!$) {
                    return;
                }

                var mode = wrapper.dataset.mode;
                var $select = $(wrapper).find('select').first();
                if (!$select.length) {
                    return;
                }

                destroyEnhancedSelect(wrapper);

                if (mode === 'select2' || mode === 'select2-tags') {
                    if (!$.fn.select2) {
                        return;
                    }

                    var placeholder = wrapper.dataset.placeholder || '';
                    var config = {
                        width: '100%',
                        theme: 'default',
                        allowClear: selectHasEmptyOption($select[0]),
                    };

                    if (placeholder !== '') {
                        config.placeholder = placeholder;
                    }

                    if (mode === 'select2-tags') {
                        config.tags = true;
                        config.createTag = function (params) {
                            var term = $.trim(params.term);
                            if (term === '') {
                                return null;
                            }

                            return {
                                id: term,
                                text: term,
                            };
                        };
                    }

                    $select.select2(config);

                    $select.on('change.formEnhanced', function () {
                        syncToLivewire(wrapper, $select.val());
                    });

                    return;
                }

                if (mode === 'nice-select') {
                    if (!$.fn.niceSelect) {
                        return;
                    }

                    $select.niceSelect();

                    $select.on('change.formEnhanced', function () {
                        syncToLivewire(wrapper, $select.val());
                    });
                }
            }

            function destroyEnhancedPicker(wrapper) {
                var input = wrapper.querySelector('input.js-form-datepicker, input.js-form-timepicker, input.flatpickr-input');
                if (!input) {
                    input = wrapper.querySelector('input');
                }
                if (!input) {
                    return;
                }

                if (input._flatpickr) {
                    input._flatpickr.destroy();
                }
            }

            function initEnhancedPicker(wrapper) {
                if (!window.flatpickr) {
                    return;
                }

                destroyEnhancedPicker(wrapper);

                var mode = wrapper.dataset.mode;
                var input = wrapper.querySelector('input.js-form-datepicker, input.js-form-timepicker');
                if (!input) {
                    input = wrapper.querySelector('input[type="text"]');
                }
                if (!input) {
                    return;
                }

                var common = {
                    allowInput: false,
                    clickOpens: true,
                    disableMobile: true,
                    onChange: function (selectedDates, dateStr) {
                        syncToLivewire(wrapper, dateStr);
                    },
                    onClose: function (selectedDates, dateStr) {
                        syncToLivewire(wrapper, dateStr);
                    },
                };

                if (mode === 'date') {
                    var dateConfig = Object.assign({}, common, {
                        dateFormat: 'Y-m-d',
                        altInput: true,
                        altFormat: 'd M Y',
                        altInputClass: 'flatpickr-input form-control input w-full pl-10',
                        monthSelectorType: 'static',
                    });

                    if (wrapper.dataset.min) {
                        dateConfig.minDate = wrapper.dataset.min;
                    }
                    if (wrapper.dataset.max) {
                        dateConfig.maxDate = wrapper.dataset.max;
                    }

                    window.flatpickr(input, dateConfig);
                    return;
                }

                if (mode === 'time') {
                    window.flatpickr(input, Object.assign({}, common, {
                        enableTime: true,
                        noCalendar: true,
                        dateFormat: 'H:i',
                        time_24hr: true,
                        minuteIncrement: 5,
                        altInput: true,
                        altFormat: 'H:i',
                        altInputClass: 'flatpickr-input form-control input w-full pl-10',
                    }));
                }
            }

            function initAllEnhancedSelects(root) {
                var scope = root && root.querySelectorAll ? root : document;
                scope.querySelectorAll('.js-enhanced-select').forEach(function (wrapper) {
                    initEnhancedSelect(wrapper);
                });
            }

            function initAllEnhancedPickers(root) {
                var scope = root && root.querySelectorAll ? root : document;
                scope.querySelectorAll('.js-enhanced-picker').forEach(function (wrapper) {
                    initEnhancedPicker(wrapper);
                });
            }

            function reinitEnhancedIn(root) {
                var scope = root && root.querySelectorAll ? root : document;
                scope.querySelectorAll('.js-enhanced-select').forEach(function (wrapper) {
                    destroyEnhancedSelect(wrapper);
                    initEnhancedSelect(wrapper);
                });
                scope.querySelectorAll('.js-enhanced-picker').forEach(function (wrapper) {
                    destroyEnhancedPicker(wrapper);
                    initEnhancedPicker(wrapper);
                });
            }

            function boot() {
                loadScript(JQUERY_SRC)
                    .then(function () { return loadScript(SELECT2_SRC); })
                    .then(function () { return loadScript(NICE_SELECT_SRC); })
                    .then(function () { return loadScript(FLATPICKR_SRC); })
                    .then(function () {
                        initAllEnhancedSelects(document);
                        initAllEnhancedPickers(document);

                        document.addEventListener('livewire:navigated', function () {
                            initAllEnhancedSelects(document);
                            initAllEnhancedPickers(document);
                        });

                        function registerMorphHook() {
                            if (!window.Livewire || !window.Livewire.hook) {
                                return;
                            }

                            function refreshEnhancedControls(el) {
                                if (el && el.matches && el.matches('.js-enhanced-select')) {
                                    destroyEnhancedSelect(el);
                                    initEnhancedSelect(el);
                                    return;
                                }
                                if (el && el.matches && el.matches('.js-enhanced-picker')) {
                                    destroyEnhancedPicker(el);
                                    initEnhancedPicker(el);
                                    return;
                                }

                                if (el && el.querySelectorAll) {
                                    reinitEnhancedIn(el);
                                }
                            }

                            window.Livewire.hook('morph.updated', function (_ref) {
                                refreshEnhancedControls(_ref.el);
                            });

                            window.Livewire.hook('morph.added', function (_ref) {
                                refreshEnhancedControls(_ref.el);
                            });

                            window.Livewire.hook('morph.removed', function (_ref) {
                                var el = _ref.el;
                                if (!el || !el.querySelectorAll) {
                                    return;
                                }

                                if (el.matches && el.matches('.js-enhanced-select')) {
                                    destroyEnhancedSelect(el);
                                }
                                if (el.matches && el.matches('.js-enhanced-picker')) {
                                    destroyEnhancedPicker(el);
                                }

                                el.querySelectorAll('.js-enhanced-select').forEach(destroyEnhancedSelect);
                                el.querySelectorAll('.js-enhanced-picker').forEach(destroyEnhancedPicker);
                            });
                        }

                        if (window.Livewire) {
                            registerMorphHook();
                        } else {
                            document.addEventListener('livewire:init', registerMorphHook, { once: true });
                        }

                        document.addEventListener('submit', function (event) {
                            var form = event.target;
                            if (!form || !form.querySelectorAll) {
                                return;
                            }

                            form.querySelectorAll('.js-enhanced-select').forEach(function (wrapper) {
                                var select = wrapper.querySelector('select');
                                if (!select) {
                                    return;
                                }

                                syncToLivewire(wrapper, select.value);
                            });
                        }, true);
                    });
            }

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', boot, { once: true });
            } else {
                boot();
            }
        })();
    </script>
@endonce
