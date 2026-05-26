let time = 10;
const timerEl = document.getElementById('timer');

let timer = setInterval(() => {
    time--;
    if (timerEl) timerEl.textContent = time;

    if (time <= 0) {
        clearInterval(timer);
        // Fixed: Mark as timed out so PHP knows no answer was given
        document.getElementById('timed_out').value = '1';
        // Auto-submit even if no answer selected (question gets skipped)
        document.getElementById('quiz-form').submit();
    }
}, 1000);
