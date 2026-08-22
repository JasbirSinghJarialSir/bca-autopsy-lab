/**
 * BCA Digital Forensics Lab - Observation Worksheet JavaScript
 * Autosave draft, print triggering, dynamic evidence rows
 */

document.addEventListener('DOMContentLoaded', () => {
    initWorksheetAutosave();
    initPrintButtons();
});

function initWorksheetAutosave() {
    const draftBtn = document.getElementById('btn-save-draft');
    const form = document.getElementById('practical-worksheet-form');
    const statusNotice = document.getElementById('worksheet-save-status');

    if (!draftBtn || !form) return;

    draftBtn.addEventListener('click', async (e) => {
        e.preventDefault();
        const actionStatusInput = form.querySelector('input[name="action_status"]');
        if (actionStatusInput) {
            actionStatusInput.value = 'draft';
        }

        const formData = new FormData(form);
        
        if (statusNotice) {
            statusNotice.innerHTML = '<span class="text-muted"><i class="fa-solid fa-spinner fa-spin me-1"></i> Saving draft...</span>';
        }

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            const result = await response.json();
            if (result.success) {
                if (statusNotice) {
                    const now = new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit', second: '2-digit' });
                    statusNotice.innerHTML = `<span class="text-success"><i class="fa-solid fa-circle-check me-1"></i> Draft saved at ${now}</span>`;
                }
            } else {
                if (statusNotice) {
                    statusNotice.innerHTML = `<span class="text-danger"><i class="fa-solid fa-circle-xmark me-1"></i> Error: ${result.message || 'Could not save'}</span>`;
                }
            }
        } catch (err) {
            // If non-AJAX or fallback, submit normally
            form.submit();
        }
    });
}

function initPrintButtons() {
    const printBtns = document.querySelectorAll('.btn-print-report');
    printBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            window.print();
        });
    });
}
