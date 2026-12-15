<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<dialog id="doctorNotesDialog" aria-labelledby="doctorNotesTitle" class="no-print" style="width: min(760px, 92vw); max-height: 85vh; border: 1px solid #dee2e6; border-radius: 12px; padding: 24px;top: 10%;
        left: 50%;
        right: auto;
        bottom: auto;
        transform: translateX(-50%);
        margin: 0;">
    <div class="d-flex justify-content-between align-items-center mb-2">
        <h5 id="doctorNotesTitle" class="mb-0">Doctor Notes</h5>
        <button type="button" class="close" data-doctor-notes-close aria-label="Close">&times;</button>
    </div>
    <p class="text-muted small">Original Jatayu consultation transcript (not reviewed clinical findings).</p>
    <div id="doctorNotesText" class="border rounded p-3" style="white-space: pre-wrap; overflow-wrap: anywhere; max-height: 55vh; overflow-y: auto;"></div>
    <div class="text-right mt-3"><button type="button" class="btn btn-success" data-doctor-notes-close>Close</button></div>
</dialog>
<style>#doctorNotesDialog::backdrop { background: rgba(0,0,0,.45); } @media print { #doctorNotesDialog { display:none !important; } }</style>
