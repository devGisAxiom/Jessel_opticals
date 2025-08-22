<!--
=========================================================
* Jessal Opticals - Optical Management System
=========================================================

* Custom Optical Store Management System
* Copyright 2024 Jessal Opticals
* All rights reserved

=========================================================
-->
<!DOCTYPE html>

@if (\Request::is('rtl'))
  <html dir="rtl" lang="ar">
@else
  <html lang="en" >
@endif

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="csrf-token" content="{{ csrf_token() }}">

  @if (env('IS_DEMO'))
      <x-demo-metas></x-demo-metas>
  @endif

  <link rel="apple-touch-icon" sizes="76x76" href="{{ asset('assets/img/jessal-opticals-logo.png') }}">
  <link rel="icon" type="image/png" href="{{ asset('assets/img/jessal-opticals-logo.png') }}">
  <title>
    Jessal Opticals - Optical Management System
  </title>
  
  <!-- PWA Meta Tags -->
  <meta name="theme-color" content="#2152ff">
  <meta name="apple-mobile-web-app-capable" content="yes">
  <meta name="apple-mobile-web-app-status-bar-style" content="default">
  <meta name="apple-mobile-web-app-title" content="Jessal Opticals">
  <meta name="mobile-web-app-capable" content="yes">
  <meta name="msapplication-TileColor" content="#2152ff">
  <meta name="msapplication-tap-highlight" content="no">
  
  <!-- PWA Manifest -->
  <link rel="manifest" href="{{ asset('manifest.json') }}">
  
  <!-- Apple Touch Icons -->
  <link rel="apple-touch-icon" href="{{ asset('assets/img/jessal-opticals-logo.png') }}">
  <link rel="apple-touch-icon" sizes="152x152" href="{{ asset('assets/img/jessal-opticals-logo.png') }}">
  <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/img/jessal-opticals-logo.png') }}">
  <link rel="apple-touch-icon" sizes="167x167" href="{{ asset('assets/img/jessal-opticals-logo.png') }}">
  
  <!-- Microsoft Tiles -->
  <meta name="msapplication-TileImage" content="{{ asset('assets/img/jessal-opticals-logo.png') }}">
  
  <!--     Fonts and icons     -->
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet" />
  <!-- Nucleo Icons -->
  <link href="{{ asset('assets/css/nucleo-icons.css') }}" rel="stylesheet" />
  <link href="{{ asset('assets/css/nucleo-svg.css') }}" rel="stylesheet" />
  <!-- Font Awesome Icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <link href="{{ asset('assets/css/nucleo-svg.css') }}" rel="stylesheet" />
  <!-- CSS Files -->
  <link id="pagestyle" href="{{ asset('assets/css/soft-ui-dashboard.css?v=1.0.7') }}" rel="stylesheet" />
  <!-- Custom Sidebar Icons CSS -->
  <link href="{{ asset('assets/css/sidebar-icons.css') }}" rel="stylesheet" />
  <!-- Custom Product Images CSS -->
  <link href="{{ asset('assets/css/product-images.css') }}" rel="stylesheet" />
  <!-- Custom Messages CSS -->
  <link href="{{ asset('assets/css/messages.css') }}" rel="stylesheet" />
  <!-- Custom Pagination CSS -->
  <link href="{{ asset('assets/css/pagination.css') }}" rel="stylesheet" />
  <!-- Custom Date Inputs CSS -->
  <link href="{{ asset('assets/css/date-inputs.css') }}" rel="stylesheet" />
</head>

<body class="g-sidenav-show  bg-gray-100 {{ (\Request::is('rtl') ? 'rtl' : (Request::is('virtual-reality') ? 'virtual-reality' : '')) }} ">
  @auth
    @yield('auth')
  @endauth
  @guest
    @yield('guest')
  @endguest
  
  <!-- PWA Install Guide -->
  @include('components.pwa-install-guide')
  
  <!-- Floating PWA Install Button -->
  <div class="position-fixed bottom-0 end-0 p-3" style="z-index: 1050;">
    <button id="floatingInstallPWA" class="btn btn-primary btn-lg rounded-circle shadow-lg" 
            style="width: 60px; height: 60px; display: none;" 
            title="Install Jessal Opticals App">
      <i class="fas fa-download"></i>
    </button>
  </div>
  
    <!--   Core JS Files   -->
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="{{ asset('assets/js/core/popper.min.js') }}"></script>
  <script src="{{ asset('assets/js/core/bootstrap.min.js') }}"></script>
  <script src="{{ asset('assets/js/plugins/perfect-scrollbar.min.js') }}"></script>
  <script src="{{ asset('assets/js/plugins/smooth-scrollbar.min.js') }}"></script>
  <script src="{{ asset('assets/js/plugins/fullcalendar.min.js') }}"></script>
  <script src="{{ asset('assets/js/plugins/chartjs.min.js') }}"></script>
  @stack('rtl')
  @stack('dashboard')
  <script>
    var win = navigator.platform.indexOf('Win') > -1;
    if (win && document.querySelector('#sidenav-scrollbar')) {
      var options = {
        damping: '0.5'
      }
      Scrollbar.init(document.querySelector('#sidenav-scrollbar'), options);
    }
  </script>

  <!-- Github buttons -->
  <script async defer src="https://buttons.github.io/buttons.js"></script>
  <!-- Control Center for Soft Dashboard: parallax effects, scripts for the example pages etc -->
  <script src="{{ asset('assets/js/soft-ui-dashboard.min.js?v=1.0.3') }}"></script>
  
  <!-- PWA Service Worker Registration -->
  <script>
    if ('serviceWorker' in navigator) {
      window.addEventListener('load', function() {
        navigator.serviceWorker.register('/sw.js')
          .then(function(registration) {
            console.log('ServiceWorker registration successful with scope: ', registration.scope);
          })
          .catch(function(err) {
            console.log('ServiceWorker registration failed: ', err);
          });
      });
    }

    // PWA Install Prompt
    let deferredPrompt;
    const installButtons = document.querySelectorAll('#installPWA');
    const howToInstallButtons = document.querySelectorAll('[data-bs-target="#pwaInstallGuide"]');
    const floatingInstallButton = document.getElementById('floatingInstallPWA');
    
    window.addEventListener('beforeinstallprompt', (e) => {
      // Prevent Chrome 67 and earlier from automatically showing the prompt
      e.preventDefault();
      // Stash the event so it can be triggered later
      deferredPrompt = e;
      
      // Show install buttons
      installButtons.forEach(button => {
        button.style.display = 'block';
        button.addEventListener('click', (e) => {
          showInstallPrompt();
        });
      });
      
      // Show how to install buttons
      howToInstallButtons.forEach(button => {
        button.style.display = 'block';
      });
      
      // Show floating install button
      if (floatingInstallButton) {
        floatingInstallButton.style.display = 'block';
        floatingInstallButton.addEventListener('click', (e) => {
          showInstallPrompt();
        });
      }
    });

    // PWA Installation Success
    window.addEventListener('appinstalled', (evt) => {
      console.log('Application was installed');
      installButtons.forEach(button => {
        button.style.display = 'none';
      });
      if (floatingInstallButton) {
        floatingInstallButton.style.display = 'none';
      }
    });

    // Global function to show install prompt
    function showInstallPrompt() {
      if (deferredPrompt) {
        deferredPrompt.prompt();
        deferredPrompt.userChoice.then((choiceResult) => {
          if (choiceResult.outcome === 'accepted') {
            console.log('User accepted the A2HS prompt');
          } else {
            console.log('User dismissed the A2HS prompt');
          }
          deferredPrompt = null;
        });
      } else {
        // If no prompt available, show the install guide
        const installGuide = new bootstrap.Modal(document.getElementById('pwaInstallGuide'));
        installGuide.show();
      }
    }
  </script>
  
  <!-- Auto-dismiss alerts -->
  <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Auto-dismiss alerts
        const alerts = document.querySelectorAll('.alert-auto-dismiss');
        alerts.forEach(function(alert) {
            const dismissTime = alert.getAttribute('data-auto-dismiss');
            if (dismissTime) {
                setTimeout(function() {
                    alert.classList.add('fade-out');
                    setTimeout(function() {
                        if (alert.parentNode) {
                            alert.parentNode.removeChild(alert);
                        }
                    }, 300);
                }, parseInt(dismissTime));
            }
        });
    });
  </script>
  
  <!-- Help Modal -->
  <div class="modal fade" id="helpModal" tabindex="-1" aria-labelledby="helpModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="helpModalLabel">
            <i class="fas fa-question-circle text-primary me-2"></i>
            Contact Support
          </h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form id="helpForm">
            @csrf
            <div class="row">
              <div class="col-md-6 mb-3">
                <label for="name" class="form-label">Name *</label>
                <input type="text" class="form-control" id="name" name="name" value="{{ auth()->user()->name ?? '' }}" required>
              </div>
              <div class="col-md-6 mb-3">
                <label for="email" class="form-label">Email *</label>
                <input type="email" class="form-control" id="email" name="email" value="{{ auth()->user()->email ?? '' }}" required>
              </div>
            </div>
            <div class="mb-3">
              <label for="subject" class="form-label">Subject *</label>
              <input type="text" class="form-control" id="subject" name="subject" placeholder="Brief description of your issue" required>
            </div>
            <div class="mb-3">
              <label for="message" class="form-label">Message *</label>
              <textarea class="form-control" id="message" name="message" rows="5" placeholder="Please describe your issue or question in detail..." required></textarea>
            </div>
            <div class="alert alert-info">
              <i class="fas fa-info-circle me-2"></i>
              <strong>Note:</strong> Your message will be sent to our support team. We'll get back to you as soon as possible.
            </div>
          </form>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="button" class="btn btn-primary" id="sendHelpRequest">
            <i class="fas fa-paper-plane me-2"></i>
            Send Message
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- Help Modal JavaScript -->
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const helpForm = document.getElementById('helpForm');
      const sendButton = document.getElementById('sendHelpRequest');
      const helpModal = document.getElementById('helpModal');

      sendButton.addEventListener('click', function() {
        // Validate form
        if (!helpForm.checkValidity()) {
          helpForm.reportValidity();
          return;
        }

        // Disable button and show loading
        sendButton.disabled = true;
        sendButton.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Sending...';

        // Get form data
        const formData = new FormData(helpForm);

        // Send AJAX request
        fetch('{{ route("help.send") }}', {
          method: 'POST',
          body: formData,
          headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
          }
        })
        .then(response => response.json())
        .then(data => {
          if (data.success) {
            // Show success message
            const successAlert = document.createElement('div');
            successAlert.className = 'alert alert-success alert-auto-dismiss';
            successAlert.setAttribute('data-auto-dismiss', '5000');
            successAlert.innerHTML = `
              <i class="fas fa-check-circle me-2"></i>
              ${data.message}
            `;
            
            // Insert at the top of the modal body
            const modalBody = helpModal.querySelector('.modal-body');
            modalBody.insertBefore(successAlert, modalBody.firstChild);
            
            // Reset form
            helpForm.reset();
            
            // Close modal after 2 seconds
            setTimeout(() => {
              const modal = bootstrap.Modal.getInstance(helpModal);
              modal.hide();
            }, 2000);
          } else {
            throw new Error(data.message);
          }
        })
        .catch(error => {
          // Show error message
          const errorAlert = document.createElement('div');
          errorAlert.className = 'alert alert-danger alert-auto-dismiss';
          errorAlert.setAttribute('data-auto-dismiss', '5000');
          errorAlert.innerHTML = `
            <i class="fas fa-exclamation-circle me-2"></i>
            ${error.message || 'Failed to send message. Please try again.'}
          `;
          
          // Insert at the top of the modal body
          const modalBody = helpModal.querySelector('.modal-body');
          modalBody.insertBefore(errorAlert, modalBody.firstChild);
        })
        .finally(() => {
          // Re-enable button
          sendButton.disabled = false;
          sendButton.innerHTML = '<i class="fas fa-paper-plane me-2"></i>Send Message';
        });
      });

      // Clear alerts when modal is closed
      helpModal.addEventListener('hidden.bs.modal', function() {
        const alerts = helpModal.querySelectorAll('.alert');
        alerts.forEach(alert => alert.remove());
      });
    });
  </script>

  <!-- Font Awesome Fallback Script -->
  <script>
    // Check if Font Awesome icons are loaded, if not, try alternative CDN
    document.addEventListener('DOMContentLoaded', function() {
      setTimeout(function() {
        var testIcon = document.createElement('i');
        testIcon.className = 'fas fa-box';
        testIcon.style.position = 'absolute';
        testIcon.style.left = '-9999px';
        document.body.appendChild(testIcon);
        
        var computedStyle = window.getComputedStyle(testIcon, ':before');
        var content = computedStyle.getPropertyValue('content');
        
        if (content === 'none' || content === 'normal') {
          // Font Awesome not loaded, try alternative CDN
          var link = document.createElement('link');
          link.rel = 'stylesheet';
          link.href = 'https://use.fontawesome.com/releases/v6.4.0/css/all.css';
          document.head.appendChild(link);
        }
        
        document.body.removeChild(testIcon);
      }, 1000);
    });
  </script>
</body>

</html>
