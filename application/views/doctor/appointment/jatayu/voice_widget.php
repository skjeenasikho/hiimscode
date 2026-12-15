<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<div id="app" style="display:none;">
    <div id="draggableWidget" class="jatayu-voice-widget">

        <!-- Widget Header -->
        <div class="jatayu-widget-header" id="jatayuDragHandle">
            <span>
                <i class="fa fa-microphone mr-2"></i>
                Jatayu Voice AI
            </span>

            <button type="button"
                id="jatayuMinimizeButton"
                class="jatayu-minimize-btn"
                title="Minimize">
                <i class="fa fa-minus"></i>
            </button>
        </div>

        <!-- Widget Body -->
        <div id="jatayuWidgetBody" class="jatayu-widget-body">

            <!-- Recording Timer -->
            <div class="jatayu-timer-section">

                <span id="micIcon" class="mic-icon">
                    <i class="fa fa-microphone"></i>
                </span>

                <span id="timer">00:00</span>

            </div>

            <!-- Recording Controls -->
            <div class="recorder-ui">

                <!-- Record / Cancel -->
                <button type="button"
                    id="recordCancelButton"
                    class="round-btn record"
                    title="Start Recording / Cancel">

                    <svg id="recordIcon"
                        viewBox="0 0 24 24"
                        fill="none">
                        <circle cx="12" cy="12" r="6" fill="#dc3545" />
                    </svg>

                    <svg id="cancelIcon"
                        viewBox="0 0 24 24"
                        fill="none"
                        style="display:none;">
                        <path d="M18 6L6 18M6 6l12 12"
                            stroke="#dc3545"
                            stroke-width="2"
                            stroke-linecap="round" />
                    </svg>

                </button>

                <!-- Pause / Resume -->
                <button type="button"
                    id="pauseResumeButton"
                    class="round-btn pause"
                    title="Pause / Resume"
                    disabled>

                    <svg viewBox="0 0 24 24" fill="none">
                        <rect x="6" y="5" width="4" height="14" fill="#2196F3" />
                        <rect x="14" y="5" width="4" height="14" fill="#2196F3" />
                    </svg>

                </button>

                <!-- Stop and Process Recording -->
                <button type="button"
                    id="processButton"
                    class="round-btn process"
                    title="Finish Recording and Process"
                    disabled>

                    <svg id="tickIcon"
                        viewBox="0 0 24 24"
                        fill="none">
                        <polyline points="6 12 10 16 18 8"
                            stroke="#28a745"
                            stroke-width="2" />
                    </svg>

                    <svg id="loaderIcon"
                        viewBox="0 0 24 24"
                        fill="none"
                        style="display:none;">
                        <circle cx="12"
                            cy="12"
                            r="10"
                            stroke="#2196F3"
                            stroke-width="4"
                            stroke-dasharray="60"
                            stroke-dashoffset="20" />
                    </svg>

                </button>

                <!-- Language Settings -->
                <button type="button"
                    id="languageSettingsButton"
                    class="round-btn language"
                    title="Language Settings">

                    <i class="fa fa-language"></i>

                </button>

            </div>

            <!-- Recording Status -->
            <div id="recordingStatus" class="jatayu-recording-status">
                Ready to record
            </div>

            <!-- AI Processing Progress -->
            <div id="jatayuProcessingProgress"
                class="progress mt-2"
                style="height:5px; display:none;">

                <div class="progress-bar progress-bar-striped progress-bar-animated bg-success"
                    role="progressbar"
                    style="width:100%;">
                </div>

            </div>

            <!-- Audio Playback -->
            <div id="jatayuPlaybackSection"
                class="mt-3"
                style="display:none;">

                <audio id="jatayuAudioPlayer"
                    controls
                    preload="none"
                    style="width:100%;">
                </audio>

            </div>

            <div class="jatayu-widget-footer">
                <i class="fa fa-info-circle mr-1"></i>
                Review AI-generated clinical data before saving.
            </div>

        </div>

    </div>


    <!-- Jatayu Engine Result Containers -->
    <div id="results" class="hidden" style="display:none;">
        <div id="resultContent"></div>
    </div>

    <div id="allRecordings" class="hidden" style="display:none;"></div>

    <div id="mergedSummaryView" class="hidden" style="display:none;"></div>

    <!-- Existing Engine Compatibility -->
    <button type="button"
        id="mergePatientSummaryButton"
        style="display:none;"
        disabled>

        <span id="mergeIcon"></span>
        <span id="mergeLoaderIcon" style="display:none;"></span>

    </button>


    <!-- Notification Popup -->
    <div id="notificationPopup"
        class="notification-popup">

        <p id="notificationMessage" class="mb-0"></p>

    </div>


    <!-- Language Settings Modal -->
    <div id="languageModal"
        class="modal"
        tabindex="-1"
        role="dialog"
        aria-labelledby="jatayuLanguageTitle"
        style="display:none;">

        <div class="modal-dialog modal-dialog-centered modal-sm"
            role="document">

            <div class="modal-content">

                <div class="modal-header">

                    <h5 class="modal-title" id="jatayuLanguageTitle">
                        Language Settings
                    </h5>

                    <button type="button"
                        id="closeLanguageModal"
                        class="close"
                        aria-label="Close">

                        <span aria-hidden="true">&times;</span>

                    </button>

                </div>

                <div class="modal-body">

                    <p class="text-muted small">
                        Select the language for voice transcription.
                    </p>

                    <div id="languageGroups"></div>

                    <div class="alert alert-info mt-3 mb-2 p-2">

                        <strong>Selected:</strong>

                        <span id="selectedLanguageDisplay">
                            Auto (Default)
                        </span>

                    </div>

                    <div class="custom-control custom-checkbox">

                        <input type="checkbox"
                            class="custom-control-input"
                            id="setAsDefaultCheckbox">

                        <label class="custom-control-label"
                            for="setAsDefaultCheckbox">

                            Set as my default language

                        </label>

                    </div>

                </div>

                <div class="modal-footer">

                    <button type="button"
                        id="cancelLanguageBtn"
                        class="btn btn-secondary btn-sm">
                        Cancel
                    </button>

                    <button type="button"
                        id="saveLanguageBtn"
                        class="btn btn-success btn-sm">
                        Save
                    </button>

                </div>

            </div>

        </div>

    </div>

</div>