<?php # [BlazeVersion]:{v3} ?>
<?php if (! $__env->hasRenderedOnce('form-enhanced-controls-assets')): $__env->markAsRenderedOnce('form-enhanced-controls-assets'); ?>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/jquery-nice-select@1.1.0/css/nice-select.css" />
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
            line-height: 2.5rem;
            float: none;
            border: 1px solid var(--color-hairline, #e5e5e5);
            border-radius: 0.5rem;
            background-color: var(--color-paper, #fff);
            font-size: 0.875rem;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.03);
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
    </style>
<?php endif; ?>

<?php if (! $__env->hasRenderedOnce('form-enhanced-controls-scripts')): $__env->markAsRenderedOnce('form-enhanced-controls-scripts'); ?>
    <script>
        (function () {
            if (window.__formEnhancedControlsBootstrapped) {
                return;
            }
            window.__formEnhancedControlsBootstrapped = true;

            var JQUERY_SRC = 'https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js';
            var SELECT2_SRC = 'https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js';
            var NICE_SELECT_SRC = 'https://cdn.jsdelivr.net/npm/jquery-nice-select@1.1.0/js/jquery.nice-select.min.js';

            function loadScript(src) {
                if (src === JQUERY_SRC && window.jQuery) {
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

                var component = livewireComponentFrom(wrapper);
                if (!component) {
                    return;
                }

                component.set(model, value === '' ? null : value);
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

            function initAllEnhancedSelects(root) {
                var scope = root && root.querySelectorAll ? root : document;
                scope.querySelectorAll('.js-enhanced-select').forEach(function (wrapper) {
                    initEnhancedSelect(wrapper);
                });
            }

            function reinitEnhancedIn(root) {
                var scope = root && root.querySelectorAll ? root : document;
                scope.querySelectorAll('.js-enhanced-select').forEach(function (wrapper) {
                    destroyEnhancedSelect(wrapper);
                    initEnhancedSelect(wrapper);
                });
            }

            function boot() {
                loadScript(JQUERY_SRC)
                    .then(function () { return loadScript(SELECT2_SRC); })
                    .then(function () { return loadScript(NICE_SELECT_SRC); })
                    .then(function () {
                        initAllEnhancedSelects(document);

                        document.addEventListener('livewire:navigated', function () {
                            initAllEnhancedSelects(document);
                        });

                        function registerMorphHook() {
                            if (!window.Livewire || !window.Livewire.hook) {
                                return;
                            }

                            window.Livewire.hook('morph.updated', function (_ref) {
                                var el = _ref.el;
                                if (el && el.matches && el.matches('.js-enhanced-select')) {
                                    destroyEnhancedSelect(el);
                                    initEnhancedSelect(el);
                                    return;
                                }

                                if (el && el.querySelectorAll) {
                                    reinitEnhancedIn(el);
                                }
                            });
                        }

                        if (window.Livewire) {
                            registerMorphHook();
                        } else {
                            document.addEventListener('livewire:init', registerMorphHook, { once: true });
                        }
                    });
            }

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', boot, { once: true });
            } else {
                boot();
            }
        })();
    </script>
<?php endif; ?><?php /**PATH C:\laragon\www\studentsjob\resources\views\partials\form-enhanced-controls.blade.php ENDPATH**/ ?>