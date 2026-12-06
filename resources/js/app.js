const form = document.querySelector('[data-consultation-wizard]');

if (form) {
    const questions = Array.from(form.querySelectorAll('[data-question-step]'));
    const reviewPanel = form.querySelector('[data-review-panel]');
    const reviewTitle = form.querySelector('#consultation-review-title');
    const reviewCount = form.querySelector('[data-review-count]');
    const reviewList = form.querySelector('[data-review-list]');
    const progressPanel = form.querySelector('[data-wizard-progress]');
    const stepLabel = form.querySelector('[data-step-label]');
    const progressCount = form.querySelector('[data-progress-count]');
    const progressBar = form.querySelector('[data-progress-bar]');
    const navigation = form.querySelector('[data-wizard-navigation]');
    const previousButton = form.querySelector('[data-previous-step]');
    const nextButton = form.querySelector('[data-next-step]');
    const submitButton = form.querySelector('[data-submit-consultation]');
    const reviewedCheckbox = form.querySelector('[name="reviewed"]');

    if (questions.length > 0 && reviewPanel && navigation && submitButton && reviewedCheckbox) {
        let currentStep = 0;
        let showingReview = false;

        const getSelectedAnswer = (question) => {
            const checkedRadio = question.querySelector('[data-answer-option]:checked');
            if (checkedRadio) {
                return {
                    value: checkedRadio.value,
                    label: checkedRadio.dataset.optionLabel?.trim() ?? '',
                };
            }

            const select = question.querySelector('[data-answer-select]');
            if (select) {
                return {
                    value: select.value,
                    label: select.selectedOptions[0]?.textContent.trim() ?? '',
                };
            }

            return { value: '', label: '' };
        };

        const updateReview = () => {
            let answered = 0;
            reviewList.replaceChildren();

            questions.forEach((question, index) => {
                const questionTitle = question.querySelector('[data-question-text]');
                const selected = getSelectedAnswer(question);
                const hasAnswer = Boolean(selected.value);
                const row = document.createElement('div');
                const term = document.createElement('dt');
                const detail = document.createElement('dd');

                row.className = 'clay-recessed-panel p-4';
                term.className = 'font-display font-bold text-[#1E293B]';
                detail.className = 'mt-1 text-sm font-medium text-[#475569]';
                term.textContent = `Gejala ${index + 1}: ${questionTitle?.textContent.trim() ?? ''}`;
                detail.textContent = hasAnswer
                    ? selected.label || 'Jawaban dipilih'
                    : 'Dilewati — tidak dihitung sebagai bukti';

                if (hasAnswer) answered += 1;

                row.append(term, detail);
                reviewList.append(row);
            });

            const skipped = questions.length - answered;
            reviewCount.textContent = `${answered} dijawab, ${skipped} dilewati. Jawaban “Saya belum tahu / tidak yakin” tetap netral (CF 0).`;
        };

        const showStep = (step, moveFocus = false) => {
            showingReview = step >= questions.length;
            currentStep = Math.min(step, questions.length - 1);

            questions.forEach((question, index) => {
                question.hidden = showingReview || index !== currentStep;
            });

            reviewPanel.hidden = !showingReview;
            navigation.hidden = false;
            progressPanel.hidden = false;
            submitButton.hidden = !showingReview;
            nextButton.hidden = showingReview;
            reviewedCheckbox.required = showingReview;
            previousButton.disabled = !showingReview && currentStep === 0;

            if (showingReview) {
                updateReview();
                stepLabel.textContent = 'Tinjau jawaban sebelum dikirim';
                progressCount.textContent = 'Review';
            } else {
                stepLabel.textContent = `Gejala ${currentStep + 1} dari ${questions.length}`;
                progressCount.textContent = `${currentStep + 1}/${questions.length}`;
            }

            progressBar.max = questions.length + 1;
            progressBar.value = showingReview ? questions.length + 1 : currentStep + 1;

            if (moveFocus) {
                if (showingReview) {
                    reviewTitle?.focus();
                } else {
                    const target =
                        questions[currentStep].querySelector('[data-answer-option]:checked') ??
                        questions[currentStep].querySelector('[data-answer-option]') ??
                        questions[currentStep].querySelector('[data-answer-select]');
                    target?.focus();
                }
            }
        };

        nextButton.addEventListener('click', () => showStep(currentStep + 1, true));
        previousButton.addEventListener('click', () => {
            showStep(showingReview ? questions.length - 1 : currentStep - 1, true);
        });

        questions.forEach((question) => {
            question.addEventListener('change', (event) => {
                if (event.target.matches('[data-answer-option], [data-answer-select]')) {
                    reviewedCheckbox.checked = false;
                }
            });
        });

        form.addEventListener('submit', () => {
            if (showingReview) {
                submitButton.disabled = true;
                submitButton.textContent = 'Menghitung indikasi...';
            }
        });

        showStep(0);
    }
}

/* Clay Modal Popups (<dialog>) */
document.addEventListener('click', (event) => {
    const openTrigger = event.target.closest('[data-modal-open]');
    if (openTrigger) {
        const modal = document.getElementById(openTrigger.dataset.modalOpen);
        if (modal && typeof modal.showModal === 'function') {
            modal.showModal();
        }
        return;
    }

    const closeTrigger = event.target.closest('[data-modal-close]');
    if (closeTrigger) {
        const modal = closeTrigger.closest('dialog');
        modal?.close();
        return;
    }

    if (event.target instanceof HTMLDialogElement && event.target.classList.contains('clay-modal')) {
        event.target.close();
    }
});

/* Clay Confirmation Modal */
const confirmDialog = document.getElementById('clay-confirm-dialog');
if (confirmDialog) {
    const titleEl = confirmDialog.querySelector('[data-confirm-title-text]');
    const messageEl = confirmDialog.querySelector('[data-confirm-message-text]');
    const acceptButton = confirmDialog.querySelector('[data-confirm-accept]');
    let pendingForm = null;

    document.addEventListener('submit', (event) => {
        const targetForm = event.target;
        if (!(targetForm instanceof HTMLFormElement) || !targetForm.dataset.confirmMessage) {
            return;
        }

        if (targetForm.dataset.confirmBypassed === '1') {
            delete targetForm.dataset.confirmBypassed;
            return;
        }

        event.preventDefault();
        pendingForm = targetForm;

        titleEl.textContent = targetForm.dataset.confirmTitle || 'Konfirmasi tindakan';
        messageEl.textContent = targetForm.dataset.confirmMessage;
        acceptButton.textContent = targetForm.dataset.confirmLabel || 'Ya, lanjutkan';

        acceptButton.classList.remove('clay-btn-primary', 'clay-btn-destructive');
        acceptButton.classList.add(
            targetForm.dataset.confirmVariant === 'destructive' ? 'clay-btn-destructive' : 'clay-btn-primary'
        );

        confirmDialog.showModal();
    });

    acceptButton?.addEventListener('click', () => {
        if (!pendingForm) return;
        const formToSubmit = pendingForm;
        pendingForm = null;
        confirmDialog.close();
        formToSubmit.dataset.confirmBypassed = '1';
        formToSubmit.requestSubmit();
    });

    confirmDialog.addEventListener('close', () => {
        pendingForm = null;
    });
}
