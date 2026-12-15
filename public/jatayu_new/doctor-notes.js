(function () {
    'use strict';
    const input = document.getElementById('doctorNotesTranscript');
    const dialog = document.getElementById('doctorNotesDialog');
    const content = document.getElementById('doctorNotesText');
    if (!input || !dialog || !content) return;
    function capture(value) {
        if (typeof value !== 'string' || !value.trim()) return;
        // Keep distinct recordings, and avoid duplicating the same response on retry.
        if (!input.value) input.value = value;
        else if (input.value !== value && !input.value.endsWith('\n\n' + value)) input.value += '\n\n' + value;
    }
    window.HiimsDoctorNotes = { capture };
    document.querySelectorAll('[data-doctor-notes-open]').forEach(button => {
        button.addEventListener('click', () => {
            content.textContent = input.value || 'No consultation transcript recorded.';
            if (!dialog.open) dialog.showModal();
        });
    });
    dialog.querySelectorAll('[data-doctor-notes-close]').forEach(button => button.addEventListener('click', () => dialog.close()));
})();
