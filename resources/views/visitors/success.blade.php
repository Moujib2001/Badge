<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription Réussie - RefrigAir Expo 2027</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-green-50 via-blue-50 to-green-50">
    <div class="min-h-screen py-12 px-4">
        <div class="max-w-4xl mx-auto">
            
            <!-- Success Header -->
            <div class="text-center mb-8">
                <div class="inline-flex items-center justify-center w-24 h-24 bg-green-500 rounded-full mb-6">
                    <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
                <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">
                    🎉 Inscription Réussie !
                </h1>
                <p class="text-xl text-gray-600">
                    Bienvenue au <strong class="text-green-600">RefrigAir Expo 2027</strong>
                </p>
            </div>

            <!-- Main Content Card -->
            <div class="bg-white rounded-2xl shadow-2xl overflow-hidden">
                
                <!-- Success Message -->
                <div class="bg-gradient-to-r from-green-500 to-green-600 text-white p-8 text-center">
                    <h2 class="text-2xl md:text-3xl font-bold mb-2">
                        Merci {{ session('visitor')->first_name ?? 'Visiteur' }} !
                    </h2>
                    <p class="text-green-100 text-lg">
                        Votre inscription a été confirmée avec succès
                    </p>
                </div>

                <div class="p-8 md:p-12">
                    <div class="grid md:grid-cols-2 gap-8">
                        
                        <!-- Left: QR Code -->
                        <div class="text-center">
                            <div class="bg-gradient-to-br from-gray-50 to-gray-100 rounded-2xl p-8 border-4 border-dashed border-green-500">
                                <h3 class="text-2xl font-bold text-gray-900 mb-4">
                                    🎫 Votre Badge d'Accès
                                </h3>
                                
                                @if(session('qr_code'))
                                    <div class="bg-white p-6 rounded-xl shadow-lg inline-block mb-4">
                                        <img src="data:image/png;base64,{{ session('qr_code_base64') }}" 
                                             alt="QR Code" 
                                             class="w-64 h-64 mx-auto"
                                             id="qrCodeImage">
                                    </div>
                                @endif

                                @if(session('visitor'))
                                    <div class="bg-gray-800 text-white px-4 py-2 rounded-lg inline-block font-mono text-sm mb-6">
                                        {{ session('visitor')->qr_code }}
                                    </div>
                                @endif

                                <div class="space-y-3">
                                    <button onclick="downloadQR()" class="w-full bg-green-600 text-white py-3 px-6 rounded-lg hover:bg-green-700 transition font-semibold">
                                        📥 Télécharger le QR Code
                                    </button>
                                    <button onclick="window.print()" class="w-full bg-blue-600 text-white py-3 px-6 rounded-lg hover:bg-blue-700 transition font-semibold">
                                        🖨️ Imprimer
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Right: Instructions -->
                        <div>
                            <h3 class="text-2xl font-bold text-gray-900 mb-6">
                                📋 Prochaines Étapes
                            </h3>

                            <div class="space-y-4">
                                <!-- Step 1 -->
                                <div class="bg-yellow-50 border-l-4 border-yellow-500 p-4 rounded-r-lg">
                                    <h4 class="font-bold text-gray-900 mb-1">📧 Vérifiez Votre Email</h4>
                                    <p class="text-gray-700 text-sm">
                                        Un email avec votre QR Code a été envoyé à :
                                        <strong class="block mt-1">{{ session('visitor')->email ?? '' }}</strong>
                                    </p>
                                </div>

                                <!-- Step 2 -->
                                <div class="bg-blue-50 border-l-4 border-blue-500 p-4 rounded-r-lg">
                                    <h4 class="font-bold text-gray-900 mb-1">💾 Sauvegardez le QR Code</h4>
                                    <p class="text-gray-700 text-sm">
                                        Téléchargez ou imprimez votre QR Code. Vous en aurez besoin le jour de l'événement.
                                    </p>
                                </div>

                                <!-- Step 3 -->
                                <div class="bg-green-50 border-l-4 border-green-500 p-4 rounded-r-lg">
                                    <h4 class="font-bold text-gray-900 mb-1">📱 Présentez le QR Code</h4>
                                    <p class="text-gray-700 text-sm">
                                        Le jour de l'événement, présentez ce QR Code à l'entrée.
                                    </p>
                                </div>
                            </div>

                            <!-- Event Details -->
                            <div class="bg-purple-50 border-2 border-purple-200 rounded-xl p-6 mt-6">
                                <h4 class="font-bold text-gray-900 mb-4">📅 Détails de l'Événement</h4>
                                <div class="space-y-2 text-sm">
                                    <p><strong>📆 Date :</strong> Du 16 au 18 Février 2027</p>
                                    <p><strong>⏰ Horaires :</strong> 9h00 - 18h00</p>
                                    <p><strong>📍 Lieu :</strong> OFEC, Casablanca</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Bottom Actions -->
                    <div class="mt-8 pt-8 border-t text-center">
                        <a href="/badge/visiteurs/inscription" class="inline-block px-8 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                            ← Nouvelle Inscription
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function downloadQR() {
            const img = document.getElementById('qrCodeImage');
            if (!img) return;
            
            const link = document.createElement('a');
            link.download = 'RefrigAir-QRCode.png';
            link.href = img.src;
            link.click();
        }
    </script>
</body>
</html>