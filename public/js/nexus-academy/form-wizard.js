function initializeFormWizards() {
    document.querySelectorAll('form[data-step-form]').forEach((form) => {
        const steps = Array.from(form.querySelectorAll('[data-wizard-step]'));

        if (steps.length < 2) {
            return;
        }

        let currentStep = 0;
        form.noValidate = true;

        const progress = document.createElement('div');
        progress.className = 'mb-5 rounded-2xl border border-white/10 bg-gradient-to-r from-[#080611] via-[#24113f] to-[#101827] p-4 text-white shadow-lg';
        progress.innerHTML = `
            <div class="mb-3 flex items-center justify-between gap-3">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.18em] text-cyan-300">Nexus Academy</p>
                    <p class="mt-1 text-sm font-semibold" data-wizard-label aria-live="polite"></p>
                </div>
                <span class="shrink-0 rounded-full border border-white/20 bg-white/10 px-3 py-1 text-xs font-semibold" data-wizard-count></span>
            </div>
            <div class="h-1.5 overflow-hidden rounded-full bg-white/15" role="progressbar" aria-valuemin="1" aria-valuemax="${steps.length}" aria-valuenow="1">
                <div class="h-full rounded-full bg-gradient-to-r from-[#e843b5] via-[#9b5de5] to-[#22c8e8] transition-all duration-300" data-wizard-progress></div>
            </div>`;

        const controls = document.createElement('div');
        controls.className = 'mt-5 flex items-center justify-between gap-3 border-t border-slate-200 pt-4';
        controls.innerHTML = `
            <p class="hidden text-xs text-slate-500 sm:block">Completa un paso a la vez</p>
            <div class="ml-auto flex items-center gap-2">
                <button type="button" class="rounded-xl border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50" data-wizard-back>Volver</button>
                <button type="button" class="rounded-xl px-5 py-2 text-sm font-semibold text-white shadow-md transition hover:brightness-110" style="background:linear-gradient(100deg,#e843b5,#9b5de5 58%,#22c8e8)" data-wizard-next>Continuar</button>
            </div>`;

        form.insertBefore(progress, steps[0]);
        form.appendChild(controls);

        const label = progress.querySelector('[data-wizard-label]');
        const count = progress.querySelector('[data-wizard-count]');
        const progressBar = progress.querySelector('[data-wizard-progress]');
        const progressTrack = progress.querySelector('[role="progressbar"]');
        const backButton = controls.querySelector('[data-wizard-back]');
        const nextButton = controls.querySelector('[data-wizard-next]');
        const finalActions = Array.from(form.querySelectorAll('[type="submit"], [data-wizard-final]'));

        function invalidControl(step) {
            return Array.from(step.querySelectorAll('input, select, textarea')).find((control) => {
                return !control.disabled
                    && control.type !== 'hidden'
                    && !control.classList.contains('hidden')
                    && !control.checkValidity();
            });
        }

        function showStep(index, focusStep) {
            currentStep = index;

            steps.forEach((step, stepIndex) => {
                const isActive = stepIndex === currentStep;
                step.hidden = !isActive;
                step.setAttribute('aria-hidden', String(!isActive));
            });

            label.textContent = steps[currentStep].dataset.wizardStep;
            count.textContent = `Paso ${currentStep + 1} de ${steps.length}`;
            progressBar.style.width = `${((currentStep + 1) / steps.length) * 100}%`;
            progressTrack.setAttribute('aria-valuenow', String(currentStep + 1));
            backButton.hidden = currentStep === 0;
            nextButton.hidden = currentStep === steps.length - 1;
            finalActions.forEach((action) => {
                action.hidden = currentStep !== steps.length - 1;
            });

            form.dispatchEvent(new CustomEvent('nexus-academy:wizard-step-shown', {
                bubbles: true,
                detail: {
                    form,
                    step: steps[currentStep],
                    index: currentStep,
                    total: steps.length,
                },
            }));

            if (focusStep) {
                steps[currentStep].setAttribute('tabindex', '-1');
                steps[currentStep].focus({ preventScroll: true });
                progress.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            }
        }

        function continueToNextStep() {
            const invalid = invalidControl(steps[currentStep]);

            if (invalid) {
                invalid.reportValidity();
                invalid.focus();
                return;
            }

            showStep(currentStep + 1, true);
        }

        backButton.addEventListener('click', () => showStep(currentStep - 1, true));
        nextButton.addEventListener('click', continueToNextStep);

        form.addEventListener('submit', (event) => {
            if (currentStep < steps.length - 1) {
                event.preventDefault();
                event.stopImmediatePropagation();
                continueToNextStep();
                return;
            }

            const invalidStep = steps.findIndex((step) => invalidControl(step));

            if (invalidStep !== -1) {
                event.preventDefault();
                event.stopImmediatePropagation();
                showStep(invalidStep, true);
                const invalid = invalidControl(steps[invalidStep]);
                if (invalid) {
                    invalid.reportValidity();
                    invalid.focus();
                }
            }
        }, true);

        form.addEventListener('reset', () => {
            window.setTimeout(() => showStep(0, false), 0);
        });

        showStep(0, false);
    });
}

document.addEventListener('DOMContentLoaded', () => {
    window.setTimeout(initializeFormWizards, 0);
});
