(function () {

    'use strict';

    const config = window.HIIMS_AI_RECOVERY;

    if (!config) return;

    let saving = false;

    async function saveResponse(result, recordingId) {

        saving = true;

        try {

            const response = await fetch(config.saveUrl, {

                method: 'POST',

                credentials: 'same-origin',

                headers: {
                    'Content-Type': 'application/json'
                },

                body: JSON.stringify({

                    csrf: config.csrf,

                    formType: config.formType,

                    recordingId: recordingId,

                    response: result

                })

            });

            const data = await response.json();

            if (!response.ok || !data.status) {

                throw new Error(
                    data.message || 'Unable to save AI response'
                );

            }

            const input = document.getElementById(
                'jatayu_response_id'
            );

            if (input) {
                input.value = data.responseId;
            }

            return data;

        } finally {

            saving = false;

        }

    }

    function restoreResponse() {

        if (!config.pendingResponse) {
            return false;
        }

        if (
            !window.HiimsJatayu ||
            typeof window.HiimsJatayu.apply !== 'function'
        ) {
            throw new Error('Clinical autofill is unavailable');
        }

        window.HiimsJatayu.apply(
            config.pendingResponse
        );

        const input = document.getElementById(
            'jatayu_response_id'
        );

        if (input) {

            input.value = config.pendingResponseId;

        }

        return true;

    }

    // Warn only while response persistence is in progress.
    window.addEventListener('beforeunload', function (e) {

        if (!saving) return;

        e.preventDefault();
        e.returnValue = '';

    });

    window.HiimsAiRecovery = {

        saveResponse,

        restoreResponse

    };

    document.getElementById('btnRestoreAiResponse')
        ?.addEventListener('click', function () {

            try {

                const restored = restoreResponse();

                if (!restored) return;

                document.getElementById('jatayuRecoveryAlert')
                    ?.remove();

                Swal.fire({

                    icon: 'success',

                    title: 'AI Data Restored',

                    text: 'Please review the restored clinical information.',

                    timer: 2000,

                    showConfirmButton: false

                });

            } catch (error) {

                Swal.fire({

                    icon: 'error',

                    title: 'Unable to restore data',

                    text: error.message

                });

            }

        });

    document.getElementById('btnIgnoreAiResponse')
        ?.addEventListener('click', function () {

            document.getElementById('jatayuRecoveryAlert')
                ?.remove();

        });

})();