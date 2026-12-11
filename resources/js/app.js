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
    const symptomItems = Array.from(selectionForm.querySelectorAll('[data-symptom-option-item]'));
    const answerOptions = Array.from(selectionForm.querySelectorAll('[data-answer-option]'));
    const initialSelectedOrders = symptomItems
        .map((item) => Number(item.dataset.selectedOrder))
        .filter(Number.isFinite);
    let selectionSequence = initialSelectedOrders.length > 0 ? Math.max(...initialSelectedOrders) + 1 : 0;

    const normalizeSearchText = (value) => value
        .normalize('NFD')
        .replace(/[\u0300-\u036f]/g, '')
        .toLocaleLowerCase('id');

    const filterSymptoms = () => {
        const searchText = normalizeSearchText(symptomSearch.value.trim());
        let visibleCount = 0;

        symptomOptions.forEach((option) => {
            const item = option.closest('[data-symptom-option-item]');
            const searchableText = normalizeSearchText([
                option.dataset.symptomQuestion,
                option.dataset.symptomExplanation,
            ].join(' '));
            const matches = searchText === '' || searchableText.includes(searchText);

            item.hidden = !matches && !option.checked;
            visibleCount += matches ? 1 : 0;
        });

        symptomMatchCount.textContent = visibleCount === 0 && symptomOptions.some((option) => option.checked)
            ? 'Tidak ada gejala lain yang cocok · pilihan Anda tetap ditampilkan'
            : `${visibleCount} gejala ditemukan`;
        symptomNoMatch.classList.toggle('hidden', visibleCount > 0 || symptomOptions.some((option) => option.checked));
    };

    const reorderSymptoms = () => {
        const orderedItems = [...symptomItems].sort((left, right) => {
            const leftSelectedOrder = left.dataset.selectedOrder;
            const rightSelectedOrder = right.dataset.selectedOrder;
            const leftSelected = leftSelectedOrder !== undefined;
            const rightSelected = rightSelectedOrder !== undefined;

            if (leftSelected && rightSelected) {
                return Number(leftSelectedOrder) - Number(rightSelectedOrder);
            }

            if (leftSelected !== rightSelected) {
                return leftSelected ? -1 : 1;
            }

            return Number(left.dataset.originalOrder) - Number(right.dataset.originalOrder);
        });

        orderedItems.forEach((item) => symptomOptions[0].closest('fieldset').append(item));
    };

    const updateSelectedSymptoms = () => {
        const itemOrder = new Map(symptomItems.map((item, index) => [item, index]));
        const selected = symptomOptions
            .filter((option) => option.checked)
            .sort((left, right) => itemOrder.get(left.closest('[data-symptom-option-item]'))
                - itemOrder.get(right.closest('[data-symptom-option-item]')));
        selectedCount.textContent = String(selected.length);
        summary.textContent = selected.length === 1
            ? '1 gejala dipilih. Pastikan tingkat pengalaman sudah dipilih.'
            : `${selected.length} gejala dipilih. Pastikan tingkat pengalaman sudah dipilih untuk semuanya.`;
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
            const selectedAnswer = option.closest('[data-symptom-option-item]')
                .querySelector('[data-answer-option]:checked');
            item.textContent = selectedAnswer
                ? `${option.dataset.symptomQuestion} · ${selectedAnswer.dataset.answerLabel}`
                : `${option.dataset.symptomQuestion} · Pilih tingkat pengalaman di atas.`;
            selectedList.append(item);
        });
    };

    symptomOptions.forEach((option) => {
        option.addEventListener('change', () => {
            const item = option.closest('[data-symptom-option-item]');
            const confidenceCard = item.querySelector('[data-confidence-card]');
            const itemAnswerOptions = item.querySelectorAll('[data-answer-option]');

            if (option.checked) {
                item.dataset.selectedOrder = String(selectionSequence++);
            } else {
                delete item.dataset.selectedOrder;
            }

            confidenceCard.classList.toggle('hidden', !option.checked);
            itemAnswerOptions.forEach((answerOption) => {
                answerOption.disabled = !option.checked;
                answerOption.required = option.checked;
            });

            reviewedCheckbox.checked = false;
            reorderSymptoms();
            updateSelectedSymptoms();
            filterSymptoms();
        });
    });

    answerOptions.forEach((answerOption) => {
        answerOption.addEventListener('change', () => {
            reviewedCheckbox.checked = false;
            updateSelectedSymptoms();
        });
    });

    symptomSearch.addEventListener('input', filterSymptoms);

    selectionForm.addEventListener('submit', () => {
        submitButton.disabled = true;
        submitButton.textContent = 'Menghitung indikasi...';
    });

    symptomOptions.forEach((option) => {
        const item = option.closest('[data-symptom-option-item]');
        const confidenceCard = item.querySelector('[data-confidence-card]');

        confidenceCard.classList.toggle('hidden', !option.checked);
        item.querySelectorAll('[data-answer-option]').forEach((answerOption) => {
            answerOption.disabled = !option.checked;
            answerOption.required = option.checked;
        });
    });
    reorderSymptoms();
    updateSelectedSymptoms();
    filterSymptoms();
}

const symptomFilterGroups = document.querySelectorAll('[data-symptom-filter]');
const normalizeFilterText = (value) => value
    .normalize('NFD')
    .replace(/[\u0300-\u036f]/g, '')
    .toLocaleLowerCase('id');

symptomFilterGroups.forEach((group) => {
    const input = group.querySelector('[data-symptom-filter-input]');
    const list = group.querySelector('[data-symptom-filter-list]');
    const emptyMessage = group.querySelector('[data-symptom-filter-empty]');

    if (!input || !list) {
        return;
    }

    const filterItems = () => {
        const searchText = normalizeFilterText(input.value.trim());
        let matchingCount = 0;

        list.querySelectorAll('[data-symptom-filter-item]').forEach((item) => {
            const searchableText = normalizeFilterText(item.dataset.searchText || item.textContent || '');
            const matches = searchText === '' || searchableText.includes(searchText);
            const isSelected = item instanceof HTMLOptionElement
                ? item.selected
                : Boolean(item.querySelector('input[type="checkbox"]')?.checked);

            item.hidden = !matches && !isSelected;
            matchingCount += matches ? 1 : 0;
        });

        emptyMessage?.classList.toggle('hidden', matchingCount > 0);
    };

    input.addEventListener('input', filterItems);
    filterItems();
});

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
