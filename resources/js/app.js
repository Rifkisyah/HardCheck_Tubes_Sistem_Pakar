const selectionForm = document.querySelector('[data-symptom-selection]');

if (selectionForm) {
    const symptomOptions = Array.from(selectionForm.querySelectorAll('[data-symptom-option]'));
    const selectedCount = selectionForm.querySelector('[data-selected-count]');
    const selectedList = selectionForm.querySelector('[data-selected-list]');
    const summary = selectionForm.querySelector('[data-selection-summary]');
    const reviewedCheckbox = selectionForm.querySelector('[name="reviewed"]');
    const submitButton = selectionForm.querySelector('[data-submit-consultation]');
    const symptomSearch = selectionForm.querySelector('[data-symptom-search]');
    const symptomMatchCount = selectionForm.querySelector('[data-symptom-match-count]');
    const symptomNoMatch = selectionForm.querySelector('[data-symptom-no-match]');

    const normalizeSearchText = (value) => value
        .normalize('NFD')
        .replace(/[\u0300-\u036f]/g, '')
        .toLocaleLowerCase('id');

    const filterSymptoms = () => {
        const searchText = normalizeSearchText(symptomSearch.value.trim());
        let visibleCount = 0;

        symptomOptions.forEach((option) => {
            const label = option.closest('[data-symptom-option-label]');
            const searchableText = normalizeSearchText([
                option.dataset.symptomQuestion,
                option.dataset.symptomExplanation,
            ].join(' '));
            const matches = searchText === '' || searchableText.includes(searchText);

            label.hidden = !matches;
            visibleCount += matches ? 1 : 0;
        });

        symptomMatchCount.textContent = `${visibleCount} gejala ditemukan`;
        symptomNoMatch.classList.toggle('hidden', visibleCount > 0);
    };

    const updateSelectedSymptoms = () => {
        const selected = symptomOptions.filter((option) => option.checked);
        selectedCount.textContent = String(selected.length);
        summary.textContent = selected.length === 1
            ? '1 gejala dipilih. Gejala terpilih akan dihitung sebagai bukti positif.'
            : `${selected.length} gejala dipilih. Gejala terpilih akan dihitung sebagai bukti positif.`;
        selectedList.replaceChildren();

        if (selected.length === 0) {
            const emptyState = document.createElement('li');
            emptyState.className = 'clay-recessed-panel p-4 text-sm text-[#475569]';
            emptyState.textContent = 'Belum ada gejala yang dipilih.';
            selectedList.append(emptyState);
            return;
        }

        selected.forEach((option) => {
            const item = document.createElement('li');
            item.className = 'clay-recessed-panel p-4 text-sm font-medium text-[#1E293B]';
            item.textContent = option.dataset.symptomQuestion;
            selectedList.append(item);
        });
    };

    symptomOptions.forEach((option) => {
        option.addEventListener('change', () => {
            reviewedCheckbox.checked = false;
            updateSelectedSymptoms();
        });
    });

    symptomSearch.addEventListener('input', filterSymptoms);

    selectionForm.addEventListener('submit', () => {
        submitButton.disabled = true;
        submitButton.textContent = 'Menghitung indikasi...';
    });

    updateSelectedSymptoms();
    filterSymptoms();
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
