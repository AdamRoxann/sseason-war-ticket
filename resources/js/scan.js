import jsQR from 'jsqr';

document.addEventListener('DOMContentLoaded', () => {
    const video           = document.getElementById('qr-video');
    const startButton     = document.getElementById('start-camera');
    const stopButton      = document.getElementById('stop-camera');
    const cameraStatus    = document.getElementById('camera-status');
    const cameraPlaceholder = document.getElementById('camera-placeholder');
    const scanFrame       = document.getElementById('scan-frame');
    const cameraHelp      = document.getElementById('camera-help');
    const form            = document.getElementById('manual-scan-form');
    const input           = document.getElementById('qr-value');
    const submitButton    = document.getElementById('manual-submit');
    const resultBox       = document.getElementById('scan-result');
    const resultHeading   = document.getElementById('result-heading');
    const resultMessage   = document.getElementById('result-message');
    const resultDetails   = document.getElementById('result-details');

    if (!video || !startButton || !form) return;

    // Auto-start camera on page load
    startButton.click();

    let stream         = null;
    let animationFrame = null;
    let processing     = false;
    const canvas       = document.createElement('canvas');
    const ctx          = canvas.getContext('2d');

    function stopCamera() {
        if (animationFrame !== null) cancelAnimationFrame(animationFrame);
        animationFrame = null;
        if (stream) stream.getTracks().forEach((t) => t.stop());
        stream = null;
        video.srcObject = null;
        cameraPlaceholder.classList.remove('hidden');
        scanFrame.classList.add('hidden');
        cameraStatus.textContent = 'Camera stopped';
        startButton.disabled = false;
        stopButton.disabled = true;
    }

    function showResult(data) {
        resultBox.classList.remove(
            'hidden',
            'border-emerald-400/40', 'bg-emerald-400/10', 'text-emerald-100',
            'border-amber-400/40',   'bg-amber-400/10',   'text-amber-100',
            'border-rose-400/40',    'bg-rose-400/10',    'text-rose-100',
        );
        const palette = data.result === 'checked_in'
            ? ['border-emerald-400/40', 'bg-emerald-400/10', 'text-emerald-100']
            : data.result === 'already_checked_in'
                ? ['border-amber-400/40', 'bg-amber-400/10', 'text-amber-100']
                : ['border-rose-400/40', 'bg-rose-400/10', 'text-rose-100'];
        resultBox.classList.add(...palette);
        resultHeading.textContent = data.result === 'checked_in'       ? '✓ Valid ticket — checked in'
            : data.result === 'already_checked_in' ? 'Already checked in'
            : 'Invalid ticket';
        resultMessage.textContent = data.message || 'Unable to verify this ticket.';
        resultDetails.replaceChildren();

        if (data.ticket) {
            const fields = [
                ['Attendee',      data.ticket.attendee],
                ['Event',         data.ticket.event],
                ['Ticket category', data.ticket.category],
                ['Ticket code',   data.ticket.ticket_code],
                ['Checked in at', data.ticket.checked_in_at],
            ];
            fields.forEach(([label, value]) => {
                if (!value) return;
                const wrapper = document.createElement('div');
                const term    = document.createElement('dt');
                const detail  = document.createElement('dd');
                term.className   = 'text-xs opacity-60';
                term.textContent = label;
                detail.className   = 'mt-1 break-all font-medium';
                detail.textContent = value;
                wrapper.append(term, detail);
                resultDetails.append(wrapper);
            });
            resultDetails.classList.remove('hidden');
        } else {
            resultDetails.classList.add('hidden');
        }
    }

    async function verifyAndCheckIn(value) {
        if (processing) return;
        const qrValue = String(value || '').trim();
        if (!qrValue) return;
        processing = true;
        submitButton.disabled = true;
        submitButton.textContent = 'Checking…';

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: JSON.stringify({ qr_value: qrValue }),
            });
            const data = await response.json();
            showResult(data);
            if (data.result === 'checked_in') input.value = '';
        } catch {
            showResult({ result: 'invalid', message: 'Network error. Please try again.' });
        } finally {
            processing = false;
            submitButton.disabled = false;
            submitButton.textContent = 'Verify & check in';
        }
    }

    function scanFrameLoop() {
        if (!stream || processing) {
            animationFrame = requestAnimationFrame(scanFrameLoop);
            return;
        }
        if (video.readyState >= HTMLMediaElement.HAVE_CURRENT_DATA && video.videoWidth > 0) {
            canvas.width  = video.videoWidth;
            canvas.height = video.videoHeight;
            ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
            const imageData = ctx.getImageData(0, 0, canvas.width, canvas.height);
            const code = jsQR(imageData.data, imageData.width, imageData.height, {
                inversionAttempts: 'dontInvert',
            });
            if (code && code.data) {
                if (window._scanMode === 'wristband') {
                    handleWristbandScan(code.data);
                } else {
                    stopCamera();
                    input.value = code.data;
                    verifyAndCheckIn(code.data);
                }
                return;
            }
        }
        animationFrame = requestAnimationFrame(scanFrameLoop);
    }

    async function handleWristbandScan(value) {
        const wbStep = typeof window._wbStep !== 'undefined' ? window._wbStep : 'ticket';
        if (wbStep === 'ticket') {
            document.getElementById('wb-ticket').value = value;
            window._wbStep = 'wristband';
            if (typeof window.updateStepLabel === 'function') window.updateStepLabel();
            if (typeof window.onWbTicketScanned === 'function') window.onWbTicketScanned(value);
            // Stop camera — staff must manually restart for wristband scan to avoid re-scanning ticket
            stopCamera();
        } else {
            stopCamera();
            document.getElementById('wb-wristband').value = value;
            if (typeof window.linkWristband === 'function') window.linkWristband();
        }
    }

    startButton.addEventListener('click', async () => {
        if (!navigator.mediaDevices?.getUserMedia) {
            cameraHelp.textContent = 'Camera access is unavailable. Make sure the page is served over HTTPS, then try again.';
            return;
        }
        try {
            stream = await navigator.mediaDevices.getUserMedia({
                video: { facingMode: { ideal: 'environment' } },
                audio: false,
            });
            video.srcObject = stream;
            await video.play();
            cameraPlaceholder.classList.add('hidden');
            scanFrame.classList.remove('hidden');
            cameraStatus.textContent = 'Camera active — point at QR';
            startButton.disabled = true;
            stopButton.disabled = false;
            cameraHelp.textContent = 'Hold the QR code steady inside the frame.';
            scanFrameLoop();
        } catch (error) {
            stopCamera();
            cameraHelp.textContent = error.name === 'NotAllowedError'
                ? 'Camera permission was denied. Allow camera access in your browser settings, then try again.'
                : 'Could not start the camera. Make sure no other app is using it, then try again.';
        }
    });

    stopButton.addEventListener('click', stopCamera);
    form.addEventListener('submit', (e) => {
        e.preventDefault();
        verifyAndCheckIn(input.value);
    });
    window.addEventListener('pagehide', stopCamera);
});
