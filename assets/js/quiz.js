/**
 * BCA Digital Forensics Lab - Quiz Engine JavaScript
 * Option selection, dynamic progress indicator, question tracking
 */

document.addEventListener('DOMContentLoaded', () => {
    initQuizInteractivity();
});

function initQuizInteractivity() {
    const quizForm = document.getElementById('quiz-player-form');
    if (!quizForm) return;

    const optionInputs = quizForm.querySelectorAll('input[type="radio"]');
    const totalQuestions = parseInt(quizForm.getAttribute('data-total-questions') || '0', 10);
    const progressBar = document.getElementById('quiz-progress-bar');
    const progressCount = document.getElementById('quiz-progress-count');

    optionInputs.forEach(input => {
        input.addEventListener('change', () => {
            const questionName = input.getAttribute('name');
            // Remove selected class from all labels for this question
            const sameGroup = quizForm.querySelectorAll(`input[name="${questionName}"]`);
            sameGroup.forEach(grpInput => {
                const parentLabel = grpInput.closest('.quiz-option-label');
                if (parentLabel) {
                    parentLabel.classList.remove('selected');
                }
            });

            // Add selected class to the checked label
            const currentLabel = input.closest('.quiz-option-label');
            if (currentLabel) {
                currentLabel.classList.add('selected');
            }

            // Update answered count
            updateQuizProgress(quizForm, totalQuestions, progressBar, progressCount);
        });
    });
}

function updateQuizProgress(form, total, bar, countElem) {
    const answeredNames = new Set();
    const checked = form.querySelectorAll('input[type="radio"]:checked');
    checked.forEach(c => answeredNames.add(c.getAttribute('name')));

    const answeredCount = answeredNames.size;
    if (countElem) {
        countElem.textContent = `${answeredCount} / ${total} Answered`;
    }
    if (bar && total > 0) {
        const percent = Math.round((answeredCount / total) * 100);
        bar.style.width = `${percent}%`;
    }
}
