<div class="modal fade" id="pwaInstallGuide" tabindex="-1" aria-labelledby="pwaInstallGuideLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="pwaInstallGuideLabel">
                    <i class="fas fa-download me-2"></i> Install Jessal Opticals App
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6 class="text-primary mb-3">
                            <i class="fab fa-chrome me-2"></i> Chrome / Edge (Desktop)
                        </h6>
                        <ol class="text-sm">
                            <li>Click the <i class="fas fa-plus-circle text-primary"></i> icon in the address bar</li>
                            <li>Click "Install" in the popup</li>
                            <li>The app will be added to your desktop</li>
                        </ol>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-primary mb-3">
                            <i class="fab fa-safari me-2"></i> Safari (iPhone/iPad)
                        </h6>
                        <ol class="text-sm">
                            <li>Tap the <i class="fas fa-share text-primary"></i> share button</li>
                            <li>Scroll down and tap "Add to Home Screen"</li>
                            <li>Tap "Add" to confirm</li>
                        </ol>
                    </div>
                </div>
                <div class="row mt-4">
                    <div class="col-md-6">
                        <h6 class="text-primary mb-3">
                            <i class="fab fa-chrome me-2"></i> Chrome (Android)
                        </h6>
                        <ol class="text-sm">
                            <li>Tap the <i class="fas fa-ellipsis-v text-primary"></i> menu button</li>
                            <li>Tap "Add to Home screen"</li>
                            <li>Tap "Add" to confirm</li>
                        </ol>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-primary mb-3">
                            <i class="fab fa-firefox me-2"></i> Firefox (All Devices)
                        </h6>
                        <ol class="text-sm">
                            <li>Tap the <i class="fas fa-ellipsis-h text-primary"></i> menu button</li>
                            <li>Tap "Install App" or "Add to Home Screen"</li>
                            <li>Follow the prompts to install</li>
                        </ol>
                    </div>
                </div>
                
                <div class="alert alert-info mt-4">
                    <i class="fas fa-info-circle me-2"></i>
                    <strong>Benefits of installing the app:</strong>
                    <ul class="mb-0 mt-2">
                        <li>Quick access from home screen/desktop</li>
                        <li>Works offline for basic functions</li>
                        <li>Faster loading times</li>
                        <li>Native app-like experience</li>
                    </ul>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" onclick="showInstallPrompt()">
                    <i class="fas fa-download me-2"></i> Install Now
                </button>
            </div>
        </div>
    </div>
</div>

<script>
function showInstallPrompt() {
    if (deferredPrompt) {
        deferredPrompt.prompt();
        deferredPrompt.userChoice.then((choiceResult) => {
            if (choiceResult.outcome === 'accepted') {
                console.log('User accepted the A2HS prompt');
                $('#pwaInstallGuide').modal('hide');
            } else {
                console.log('User dismissed the A2HS prompt');
            }
            deferredPrompt = null;
        });
    } else {
        alert('Installation prompt not available. Please follow the manual installation steps above.');
    }
}
</script>
