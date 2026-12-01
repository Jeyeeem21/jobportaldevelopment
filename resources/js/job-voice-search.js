const SpeechRecognition = window.SpeechRecognition ?? window.webkitSpeechRecognition;

export function initVoiceJobSearch(group) {
    if (!SpeechRecognition || !window.isSecureContext) return;

    const controls = group.querySelector('[data-speech-controls]');
    const button = controls.querySelector('[data-speech-toggle]');
    const status = controls.querySelector('[data-speech-status]');
    const input = group.querySelector('[data-speech-input]');
    const voiceForm = document.getElementById(group.dataset.voiceJobSearch);
    const recognition = new SpeechRecognition();
    let listening = false;
    let submitted = false;
    let failed = false;

    recognition.continuous = false;
    recognition.interimResults = false;
    recognition.lang = 'fil-PH';
    controls.classList.replace('hidden', 'inline-flex');

    function setListening(active) {
        listening = active;
        button.disabled = false;
        button.setAttribute('aria-pressed', String(active));
        const label = active ? 'Stop voice search' : 'Start voice search';
        button.setAttribute('aria-label', label);
        button.title = label;
    }

    button.addEventListener('click', () => {
        if (listening) {
            button.disabled = true;
            recognition.stop();
            return;
        }

        submitted = false;
        failed = false;
        try {
            recognition.start();
            setListening(true);
            status.textContent = 'Starting microphone…';
        } catch {
            setListening(false);
            status.textContent = 'Could not start the microphone. You can still type.';
        }
    });

    recognition.addEventListener('audiostart', () => {
        status.textContent = 'Listening…';
    });

    recognition.addEventListener('result', (event) => {
        const result = event.results[event.resultIndex];
        const transcript = result?.isFinal && result[0]?.transcript.trim();
        if (!transcript || submitted || failed) return;

        submitted = true;
        status.textContent = 'Searching…';
        if (voiceForm) {
            const phrase = Array.from(transcript).slice(0, 240).join('').trim();
            input.value = phrase;
            voiceForm.elements.job_search_phrase.value = phrase;
            voiceForm.requestSubmit();
        } else {
            input.value = transcript;
            if (input.form) {
                input.form.requestSubmit();
            } else {
                input.dispatchEvent(new Event('input', { bubbles: true }));
            }
        }
    });

    recognition.addEventListener('error', (event) => {
        if (submitted) return;

        failed = true;
        const messages = {
            'not-allowed': 'Microphone permission was blocked.',
            'service-not-allowed': 'Speech recognition is blocked by your browser.',
            'audio-capture': 'The browser could not access a microphone.',
            'no-speech': 'No speech was detected. Try again.',
            'network': 'Speech recognition could not connect.',
            'language-not-supported': 'Filipino speech recognition is unavailable in this browser.',
        };
        status.textContent = (messages[event.error] ?? 'Speech recognition stopped.') + ' You can still type.';
    });

    recognition.addEventListener('end', () => {
        setListening(false);
        if (submitted && !voiceForm && !input.form) {
            status.textContent = '';
        } else if (!submitted && !failed) {
            status.textContent = 'No speech was captured. Try again or type your search.';
        }
    });
}

document.querySelectorAll('[data-voice-job-search]').forEach(initVoiceJobSearch);
