<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
    <title>Borne d'Accueil - RefrigAir Expo 2027</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        /* Fullscreen kiosk mode */
        html, body {
            height: 100%;
            overflow: hidden;
            touch-action: manipulation;
        }

        /* Animations */
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes pulse {
            0%, 100% {
                opacity: 1;
            }
            50% {
                opacity: 0.5;
            }
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        .animate-slide-in {
            animation: slideIn 0.5s ease-out;
        }

        .animate-pulse {
            animation: pulse 2s ease-in-out infinite;
        }

        .animate-spin {
            animation: spin 1s linear infinite;
        }

        /* Scanner styles */
        #reader {
            border: 3px dashed #0c8854;
            border-radius: 15px;
            overflow: hidden;
        }

        #reader video {
            border-radius: 12px;
        }

        /* Printing animation */
        .printing-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.9);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
        }

        /* Success checkmark animation */
        @keyframes checkmark {
            0% {
                stroke-dashoffset: 100;
            }
            100% {
                stroke-dashoffset: 0;
            }
        }

        .checkmark {
            stroke-dasharray: 100;
            animation: checkmark 0.8s ease-out forwards;
        }
    </style>
</head>
<body class="bg-gradient-to-br from-blue-50 to-green-50">
    <div class="h-screen flex flex-col">
        <!-- Header -->
        <div class="bg-gradient-to-r from-green-600 to-green-500 text-white p-6 shadow-lg">
            <div class="max-w-7xl mx-auto flex items-center justify-between">
                <div>
                    <h1 class="text-4xl font-bold">RefrigAir Expo 2027</h1>
                    <p class="text-green-100 mt-2 text-lg">Borne d'Accueil Automatique</p>
                </div>
                <div class="text-right">
                    <p class="text-2xl font-bold" id="current-time"></p>
                    <p class="text-green-100" id="current-date"></p>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1 overflow-hidden p-6">
            <div class="max-w-7xl mx-auto h-full">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 h-full">
                    
                    <!-- Left: Scanner -->
                    <div class="bg-white rounded-2xl shadow-2xl p-8 flex flex-col">
                        <div class="text-center mb-6">
                            <h2 class="text-3xl font-bold text-gray-800 mb-2">
                                📱 Scannez Votre QR Code
                            </h2>
                            <p class="text-gray-600 text-lg">
                                Présentez votre badge devant la caméra
                            </p>
                        </div>
                        
                        <!-- Scanner Zone -->
                        <div id="reader" class="flex-1 mb-6"></div>
                        
                        <!-- Scanner Status -->
                        <div id="scanner-status" class="text-center p-4 bg-green-50 rounded-lg border-2 border-green-200">
                            <p class="text-green-700 font-semibold text-lg">
                                ✓ Scanner prêt
                            </p>
                        </div>

                        <!-- Manual Entry (hidden by default) -->
                        <div id="manual-entry" class="mt-4 hidden">
                            <button onclick="toggleManualEntry()" class="w-full bg-gray-200 text-gray-700 py-3 rounded-lg hover:bg-gray-300 transition text-lg">
                                Ou saisir manuellement
                            </button>
                            <div id="manual-input" class="hidden mt-4">
                                <input type="text" id="manual-code" placeholder="Entrez le code QR" 
                                       class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg text-lg">
                                <button onclick="verifyManualCode()" 
                                        class="w-full mt-2 bg-green-600 text-white py-3 rounded-lg hover:bg-green-700 transition text-lg">
                                    Valider
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Right: Results -->
                    <div class="bg-white rounded-2xl shadow-2xl p-8 flex flex-col">
                        <h2 class="text-3xl font-bold text-gray-800 mb-6 text-center">
                            👤 Informations Visiteur
                        </h2>
                        
                        <!-- Idle State -->
                        <div id="idle-state" class="flex-1 flex flex-col items-center justify-center text-gray-400">
                            <svg class="w-32 h-32 mb-6 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/>
                            </svg>
                            <p class="text-2xl font-semibold mb-2">En attente de scan</p>
                            <p class="text-lg">Scannez un QR code pour commencer</p>
                        </div>

                        <!-- Visitor Info -->
                        <div id="visitor-info" class="hidden flex-1 animate-slide-in">
                            <!-- Avatar -->
                            <div class="text-center mb-6">
                                <div class="w-32 h-32 bg-gradient-to-br from-green-400 to-blue-500 rounded-full mx-auto mb-4 flex items-center justify-center shadow-lg">
                                    <svg class="w-16 h-16 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                    </svg>
                                </div>
                                <h3 id="visitor-name" class="text-3xl font-bold text-gray-900 mb-2"></h3>
                                <p id="visitor-company" class="text-xl text-gray-600"></p>
                            </div>
                            
                            <!-- Details -->
                            <div class="space-y-4 mb-6">
                                <div class="bg-gray-50 p-4 rounded-lg">
                                    <p class="text-sm text-gray-500 mb-1">Position</p>
                                    <p id="visitor-position" class="text-lg font-semibold text-gray-800"></p>
                                </div>
                                <div class="bg-gray-50 p-4 rounded-lg">
                                    <p class="text-sm text-gray-500 mb-1">Type de visiteur</p>
                                    <p id="visitor-type" class="text-lg font-semibold text-gray-800"></p>
                                </div>
                            </div>

                            <!-- Status -->
                            <div id="checkin-status" class="mb-6"></div>

                            <!-- Print Status -->
                            <div id="print-status" class="hidden mb-4 p-4 bg-blue-50 border-2 border-blue-200 rounded-lg text-center">
                                <div class="flex items-center justify-center">
                                    <svg class="animate-spin h-8 w-8 text-blue-600 mr-3" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                    <p class="text-blue-700 font-semibold text-lg">Impression en cours...</p>
                                </div>
                            </div>

                            <!-- Actions -->
                            <div class="space-y-3">
                                <button onclick="printBadge()" id="print-btn"
                                        class="w-full bg-green-600 text-white py-4 rounded-lg hover:bg-green-700 transition text-xl font-semibold shadow-lg">
                                    🖨️ Imprimer le Badge
                                </button>
                                <button onclick="resetScanner()" 
                                        class="w-full bg-gray-200 text-gray-700 py-3 rounded-lg hover:bg-gray-300 transition text-lg">
                                    Scanner un autre visiteur
                                </button>
                            </div>
                        </div>

                        <!-- Error State -->
                        <div id="error-state" class="hidden flex-1 flex flex-col items-center justify-center animate-slide-in">
                            <svg class="w-32 h-32 text-red-500 mb-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <p class="text-2xl text-red-600 font-bold mb-2">QR Code Invalide</p>
                            <p class="text-lg text-gray-600 mb-6">Ce code ne correspond à aucun visiteur enregistré</p>
                            <button onclick="resetScanner()" 
                                    class="bg-green-600 text-white px-8 py-4 rounded-lg hover:bg-green-700 transition text-xl">
                                Réessayer
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer Stats -->
        <div class="bg-white border-t border-gray-200 p-4">
            <div class="max-w-7xl mx-auto flex justify-around text-center">
                <div>
                    <p class="text-3xl font-bold text-green-600" id="total-scans">0</p>
                    <p class="text-gray-600">Scans aujourd'hui</p>
                </div>
                <div>
                    <p class="text-3xl font-bold text-blue-600" id="total-prints">0</p>
                    <p class="text-gray-600">Badges imprimés</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Statut Imprimante:</p>
                    <p class="text-lg font-semibold text-green-600">✓ En ligne</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Printing Overlay -->
    <div id="printing-overlay" class="printing-overlay hidden">
        <div class="text-center text-white">
            <svg class="animate-spin h-24 w-24 text-white mx-auto mb-6" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            <p class="text-3xl font-bold mb-2">Impression en cours...</p>
            <p class="text-xl">Veuillez patienter</p>
        </div>
    </div>

    <script>
        let html5QrcodeScanner;
        let currentVisitor = null;
        let scanCount = 0;
        let printCount = 0;

        // Initialize scanner
        function initScanner() {
            html5QrcodeScanner = new Html5QrcodeScanner(
                "reader", 
                { 
                    fps: 10, 
                    qrbox: { width: 300, height: 300 },
                    aspectRatio: 1.0
                },
                false
            );
            
            html5QrcodeScanner.render(onScanSuccess, onScanError);
        }

        // Scan success
        function onScanSuccess(decodedText) {
            console.log(`QR Code scanné: ${decodedText}`);
            html5QrcodeScanner.pause();
            verifyAndPrint(decodedText);
        }

        // Scan error (ignore)
        function onScanError(error) {
            // Silently ignore
        }

        // Verify and auto-print
        async function verifyAndPrint(qrCode) {
            try {
                updateScannerStatus('Vérification...', 'blue');

                // First verify the QR code
                const verifyResponse = await fetch('{{ route("visitors.verify") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({ qr_code: qrCode })
                });

                const verifyData = await verifyResponse.json();

                if (verifyData.success) {
                    scanCount++;
                    updateStats();
                    displayVisitor(verifyData.visitor);

                    // Auto-print badge after 1 second
                    setTimeout(() => {
                        autoPrintBadge(qrCode);
                    }, 1000);
                } else {
                    showError();
                }
            } catch (error) {
                console.error('Erreur:', error);
                showError();
            }
        }

        // Display visitor info
        function displayVisitor(visitor) {
            currentVisitor = visitor;

            // Store QR code for manual print
            if (visitor.qr_code) {
                localStorage.setItem('lastQrCode', visitor.qr_code);
            }

            document.getElementById('idle-state').classList.add('hidden');
            document.getElementById('error-state').classList.add('hidden');
            document.getElementById('visitor-info').classList.remove('hidden');

            document.getElementById('visitor-name').textContent = visitor.full_name;
            document.getElementById('visitor-company').textContent = visitor.company_name;
            document.getElementById('visitor-position').textContent = visitor.position;
            document.getElementById('visitor-type').textContent = visitor.visitor_type;

            const statusDiv = document.getElementById('checkin-status');
            statusDiv.innerHTML = `
                <div class="bg-green-100 border-2 border-green-500 rounded-lg p-4 text-center">
                    <svg class="w-16 h-16 text-green-600 mx-auto mb-2 checkmark" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                    </svg>
                    <p class="text-2xl font-bold text-green-800">✓ Bienvenue !</p>
                    <p class="text-green-700">Votre accès est validé</p>
                </div>
            `;

            updateScannerStatus('✓ Scan réussi', 'green');
        }

        // Auto-print badge
        async function autoPrintBadge(qrCode) {
            document.getElementById('printing-overlay').classList.remove('hidden');
            document.getElementById('print-status').classList.remove('hidden');
            document.getElementById('print-btn').disabled = true;

            try {
                // Call print API
                const printResponse = await fetch('{{ route("badges.print") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({ qr_code: qrCode })
                });

                const printData = await printResponse.json();

                if (printData.success) {
                    printCount++;
                    updateStats();

                    document.getElementById('printing-overlay').classList.add('hidden');
                    document.getElementById('print-status').classList.add('hidden');
                    document.getElementById('print-btn').disabled = false;

                    // Show success message
                    showPrintSuccess();

                    // Auto-reset after 5 seconds
                    setTimeout(() => {
                        resetScanner();
                    }, 5000);
                } else {
                    throw new Error(printData.message || 'Erreur d\'impression');
                }
            } catch (error) {
                console.error('Erreur impression:', error);
                document.getElementById('printing-overlay').classList.add('hidden');
                document.getElementById('print-status').classList.add('hidden');
                document.getElementById('print-btn').disabled = false;

                // Show error but still allow manual retry
                alert('Erreur lors de l\'impression: ' + error.message);
            }
        }

        // Print badge manually
        function printBadge() {
            // Get QR code from the last scanned visitor
            const lastQrCode = localStorage.getItem('lastQrCode');
            if (lastQrCode) {
                autoPrintBadge(lastQrCode);
            }
        }

        // Show print success
        function showPrintSuccess() {
            const statusDiv = document.getElementById('print-status');
            statusDiv.classList.remove('hidden', 'bg-blue-50', 'border-blue-200');
            statusDiv.classList.add('bg-green-50', 'border-green-200');
            statusDiv.innerHTML = `
                <div class="flex items-center justify-center">
                    <svg class="h-8 w-8 text-green-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <p class="text-green-700 font-semibold text-lg">✓ Badge imprimé avec succès !</p>
                </div>
            `;
        }

        // Show error
        function showError() {
            document.getElementById('idle-state').classList.add('hidden');
            document.getElementById('visitor-info').classList.add('hidden');
            document.getElementById('error-state').classList.remove('hidden');
            updateScannerStatus('✗ Code invalide', 'red');
        }

        // Reset scanner
        function resetScanner() {
            currentVisitor = null;
            document.getElementById('visitor-info').classList.add('hidden');
            document.getElementById('error-state').classList.add('hidden');
            document.getElementById('idle-state').classList.remove('hidden');
            updateScannerStatus('✓ Scanner prêt', 'green');
            
            if (html5QrcodeScanner) {
                html5QrcodeScanner.resume();
            }
        }

        // Update scanner status
        function updateScannerStatus(message, color) {
            const statusDiv = document.getElementById('scanner-status');
            const colors = {
                green: 'bg-green-50 border-green-200 text-green-700',
                blue: 'bg-blue-50 border-blue-200 text-blue-700',
                red: 'bg-red-50 border-red-200 text-red-700'
            };
            
            statusDiv.className = `text-center p-4 rounded-lg border-2 ${colors[color]}`;
            statusDiv.innerHTML = `<p class="font-semibold text-lg">${message}</p>`;
        }

        // Update stats
        function updateStats() {
            document.getElementById('total-scans').textContent = scanCount;
            document.getElementById('total-prints').textContent = printCount;
        }

        // Update clock
        function updateClock() {
            const now = new Date();
            document.getElementById('current-time').textContent = now.toLocaleTimeString('fr-FR');
            document.getElementById('current-date').textContent = now.toLocaleDateString('fr-FR', { 
                weekday: 'long', 
                year: 'numeric', 
                month: 'long', 
                day: 'numeric' 
            });
        }

        // Initialize
        window.addEventListener('load', () => {
            initScanner();
            updateClock();
            setInterval(updateClock, 1000);
        });

        // Prevent screen sleep
        let wakeLock = null;
        if ('wakeLock' in navigator) {
            navigator.wakeLock.request('screen').then(lock => {
                wakeLock = lock;
            });
        }
    </script>
</body>
</html>