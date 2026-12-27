(function () {
    const csscls = PhpDebugBar.utils.makecsscls('phpdebugbar-widgets-');

    /**
     * Models widget with Eloquent strict-mode checkboxes.
     *
     * The debugbar renders after the request has run, so toggling a checkbox
     * stores the chosen settings in a cookie and applies from the next
     * request onwards. "Reset" clears the cookie, restoring whatever the
     * application itself configured (e.g. Model::shouldBeStrict()).
     *
     * Options:
     *  - data (including data.strict_mode when the toggle is enabled)
     */
    class LaravelModelsWidget extends PhpDebugBar.Widgets.TableVariableListWidget {
        render() {
            super.render();

            this.bindAttr('data', function (data) {
                if (!data || !data.strict_mode) {
                    return;
                }

                const strictMode = data.strict_mode;
                const container = document.createElement('div');
                container.classList.add(csscls('strict-mode'));

                const title = document.createElement('strong');
                title.textContent = 'Eloquent strict mode (Model::shouldBeStrict)';
                container.append(title);

                const note = document.createElement('div');
                note.textContent = 'Changes apply on the next request.';

                const checkboxes = {};
                for (const [key, setting] of Object.entries(strictMode.settings)) {
                    const label = document.createElement('label');
                    label.style.display = 'block';

                    const checkbox = document.createElement('input');
                    checkbox.type = 'checkbox';
                    checkbox.checked = !!setting.enabled;
                    checkbox.addEventListener('change', () => {
                        const overrides = {};
                        for (const [k, el] of Object.entries(checkboxes)) {
                            overrides[k] = el.checked;
                        }
                        document.cookie = strictMode.cookie + '=' + encodeURIComponent(JSON.stringify(overrides))
                            + '; path=/; max-age=' + (60 * 60 * 24 * 30) + '; SameSite=Lax';
                        note.textContent = 'Saved. Reload the page to apply.';
                    });
                    checkboxes[key] = checkbox;

                    label.append(checkbox, document.createTextNode(' ' + setting.label
                        + (setting.overridden ? ' (overridden)' : '')));
                    container.append(label);
                }

                const reset = document.createElement('button');
                reset.type = 'button';
                reset.textContent = 'Reset to app defaults';
                reset.addEventListener('click', () => {
                    document.cookie = strictMode.cookie + '=; path=/; max-age=0; SameSite=Lax';
                    note.textContent = 'Override cleared. Reload the page to apply.';
                });
                container.append(reset, note);

                this.el.prepend(container);
            });
        }
    }

    PhpDebugBar.Widgets.LaravelModelsWidget = LaravelModelsWidget;
})();
