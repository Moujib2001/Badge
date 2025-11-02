@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-green-50 via-blue-50 to-green-50 py-12 px-4">
    <div class="max-w-4xl mx-auto">
        
        <!-- Success Header -->
        <div class="text-center mb-8 animate-fade-in">
            <div class="inline-flex items-center justify-center w-24 h-24 bg-green-500 rounded-full mb-6 animate-bounce-slow">
                <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                </svg>
            </div>
            <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">
                🎉 Inscription Réussie !
            </h1>
            <p class="text-xl text-gray-600">
                Bienvenue au <strong class="text-green-600">RefrigAir Expo 2026</strong>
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
                            
                            <!-- QR Code Display -->
                            <div class="bg-white p-6 rounded-xl shadow-lg inline-block mb-4">
                                @if(session('qr_code'))
                                    <img src="data:image/png;base64,{{ session('qr_code') }}" 
                                         alt="QR Code" 
                                         class="w-64 h-64 mx-auto"
                                         id="qrCodeImage">
                                @else
                                    <div class="w-64 h-64 bg-gray-200 rounded-lg flex items-center justify-center">
                                        <svg class="w-32 h-32 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/>
                                        </svg>
                                    </div>
                                @endif
                            </div>

                            <!-- QR Code Number -->
                            @if(session('visitor'))
                                <div class="bg-gray-800 text-white px-4 py-2 rounded-lg inline-block font-mono text-sm">
                                    {{ session('visitor')->qr_code }}
                                </div>
                            @endif

                            <!-- Download Buttons -->
                            <div class="mt-6 space-y-3">
                                <button onclick="downloadQRCode()" 
                                        class="w-full bg-green-600 text-white py-3 px-6 rounded-lg hover:bg-green-700 transition font-semibold text-lg shadow-lg">
                                    📥 Télécharger le QR Code
                                </button>
                                
                                <button onclick="printQRCode()" 
                                        class="w-full bg-blue-600 text-white py-3 px-6 rounded-lg hover:bg-blue-700 transition font-semibold text-lg shadow-lg">
                                    🖨️ Imprimer le QR Code
                                </button>

                                <button onclick="shareQRCode()" 
                                        class="w-full bg-purple-600 text-white py-3 px-6 rounded-lg hover:bg-purple-700 transition font-semibold text-lg shadow-lg">
                                    📱 Partager
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Right: Instructions -->
                    <div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-6">
                            📋 Prochaines Étapes
                        </h3>

                        <!-- Step 1 -->
                        <div class="bg-yellow-50 border-l-4 border-yellow-500 p-4 mb-4 rounded-r-lg">
                            <div class="flex items-start">
                                <div class="flex-shrink-0">
                                    <div class="w-8 h-8 bg-yellow-500 rounded-full flex items-center justify-center text-white font-bold">
                                        1
                                    </div>
                                </div>
                                <div class="ml-4">
                                    <h4 class="font-bold text-gray-900 mb-1">📧 Vérifiez Votre Email</h4>
                                    <p class="text-gray-700 text-sm">
                                        Un email de confirmation avec votre QR Code a été envoyé à :
                                        <strong class="block mt-1">{{ session('visitor')->email ?? 'votre email' }}</strong>
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Step 2 -->
                        <div class="bg-blue-50 border-l-4 border-blue-500 p-4 mb-4 rounded-r-lg">
                            <div class="flex items-start">
                                <div class="flex-shrink-0">
                                    <div class="w-8 h-8 bg-blue-500 rounded-full flex items-center justify-center text-white font-bold">
                                        2
                                    </div>
                                </div>
                                <div class="ml-4">
                                    <h4 class="font-bold text-gray-900 mb-1">💾 Sauvegardez le QR Code</h4>
                                    <p class="text-gray-700 text-sm">
                                        Téléchargez ou prenez une capture d'écran de votre QR Code. 
                                        Vous en aurez besoin le jour de l'événement.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Step 3 -->
                        <div class="bg-green-50 border-l-4 border-green-500 p-4 mb-4 rounded-r-lg">
                            <div class="flex items-start">
                                <div class="flex-shrink-0">
                                    <div class="w-8 h-8 bg-green-500 rounded-full flex items-center justify-center text-white font-bold">
                                        3
                                    </div>
                                </div>
                                <div class="ml-4">
                                    <h4 class="font-bold text-gray-900 mb-1">📱 Présentez le QR Code</h4>
                                    <p class="text-gray-700 text-sm">
                                        Le jour de l'événement, présentez ce QR Code à l'entrée pour 
                                        récupérer votre badge officiel.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Event Details -->
                        <div class="bg-gradient-to-br from-purple-50 to-pink-50 border-2 border-purple-200 rounded-xl p-6 mt-6">
                            <h4 class="font-bold text-gray-900 mb-4 text-lg">📅 Détails de l'Événement</h4>
                            
                            <div class="space-y-3 text-sm">
                                <div class="flex items-center">
                                    <span class="text-2xl mr-3">📆</span>
                                    <div>
                                        <strong>Date :</strong> Du 10 au 13 Avril 2027
                                    </div>
                                </div>
                                
                                <div class="flex items-center">
                                    <span class="text-2xl mr-3">⏰</span>
                                    <div>
                                        <strong>Horaires :</strong> 9h00 - 18h00
                                    </div>
                                </div>
                                
                                <div class="flex items-center">
                                    <span class="text-2xl mr-3">📍</span>
                                    <div>
                                        <strong>Lieu :</strong> Parc d'Expositions<br>
                                        <span class="text-gray-600">Boulevard de la Corniche, Aïn Diab, Casablanca</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Map Button -->
                            <a href="https://www.google.com/maps/search/Parc+d'Expositions+Casablanca" 
                               target="_blank"
                               class="mt-4 block w-full bg-purple-600 text-white text-center py-2 rounded-lg hover:bg-purple-700 transition">
                                🗺️ Voir sur la carte
                            </a>
                        </div>

                        <!-- Tips Box -->
                        <div class="bg-orange-50 border-2 border-orange-200 rounded-xl p-6 mt-6">
                            <h4 class="font-bold text-gray-900 mb-3 flex items-center">
                                <span class="text-2xl mr-2">💡</span>
                                Conseils Pratiques
                            </h4>
                            <ul class="space-y-2 text-sm text-gray-700">
                                <li class="flex items-start">
                                    <span class="text-green-500 mr-2 mt-1">✓</span>
                                    <span>Arrivez 30 minutes avant l'ouverture pour éviter la foule</span>
                                </li>
                                <li class="flex items-start">
                                    <span class="text-green-500 mr-2 mt-1">✓</span>
                                    <span>Apportez votre smartphone chargé avec le QR Code</span>
                                </li>
                                <li class="flex items-start">
                                    <span class="text-green-500 mr-2 mt-1">✓</span>
                                    <span>Imprimez votre QR Code en backup (au cas où)</span>
                                </li>
                                <li class="flex items-start">
                                    <span class="text-green-500 mr-2 mt-1">✓</span>
                                    <span>Préparez vos cartes de visite pour le networking</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Bottom Actions -->
                <div class="mt-12 pt-8 border-t border-gray-200">
                    <div class="text-center space-y-4">
                        <p class="text-gray-600 text-lg">
                            Des questions ? Besoin d'aide ?
                        </p>
                        <div class="flex flex-wrap justify-center gap-4">
                            <a href="mailto:contact@refrigairexpo.com" 
                               class="inline-flex items-center px-6 py-3 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">
                                📧 contact@refrigairexpo.com
                            </a>
                            <a href="tel:+212522XXXXXX" 
                               class="inline-flex items-center px-6 py-3 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">
                                📞 +212 522 XXX XXX
                            </a>
                        </div>
                        
                        <div class="pt-4">
                            <a href="/" 
                               class="inline-block px-8 py-3 bg-gradient-to-r from-green-500 to-green-600 text-white rounded-lg hover:from-green-600 hover:to-green-700 transition shadow-lg text-lg font-semibold">
                                ← Retour à l'accueil
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Social Proof -->
        <div class="mt-8 text-center text-gray-600">
            <p class="text-sm">
                🎉 Rejoignez plus de <strong class="text-green-600">5,000+ professionnels</strong> déjà inscrits !
            </p>
        </div>
    </div>
</div>

<!-- Styles -->
<style>
    @keyframes fade-in {
        from {
            opacity: 0;
            transform: translateY(-20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes bounce-slow {
        0%, 100% {
            transform: translateY(0);
        }
        50% {
            transform: translateY(-10px);
        }
    }

    .animate-fade-in {
        animation: fade-in 0.8s ease-out;
    }

    .animate-bounce-slow {
        animation: bounce-slow 2s ease-in-out infinite;
    }

    @media print {
        body * {
            visibility: hidden;
        }
        #qrCodeImage, #qrCodeImage * {
            visibility: visible;
        }
        #qrCodeImage {
            position: absolute;
            left: 50%;
            top: 50%;
            transform: translate(-50%, -50%);
        }
    }
</style>

<!-- Scripts -->
<script>
    // Download QR Code
    function downloadQRCode() {
        const qrImage = document.getElementById('qrCodeImage');
        if (!qrImage) {
            alert('QR Code non disponible');
            return;
        }

        // Create download link
        const link = document.createElement('a');
        link.download = 'RefrigAir-Expo-2026-QRCode.png';
        link.href = qrImage.src;
        link.click();

        // Show success message
        showToast('✅ QR Code téléchargé avec succès !');
    }

    // Print QR Code
    function printQRCode() {
        window.print();
        showToast('🖨️ Impression lancée...');
    }

    // Share QR Code
    function shareQRCode() {
        const qrImage = document.getElementById('qrCodeImage');
        
        if (navigator.share) {
            // Use Web Share API if available
            fetch(qrImage.src)
                .then(res => res.blob())
                .then(blob => {
                    const file = new File([blob], 'qrcode.png', { type: 'image/png' });
                    navigator.share({
                        title: 'Mon QR Code - RefrigAir Expo 2026',
                        text: 'Voici mon badge d\'accès pour RefrigAir Expo 2026',
                        files: [file]
                    })
                    .then(() => showToast('✅ QR Code partagé !'))
                    .catch(err => console.log('Erreur partage:', err));
                });
        } else {
            // Fallback: Copy to clipboard
            const text = '{{ session("visitor")->qr_code ?? "" }}';
            navigator.clipboard.writeText(text).then(() => {
                showToast('📋 Code QR copié dans le presse-papiers !');
            });
        }
    }

    // Show toast notification
    function showToast(message) {
        const toast = document.createElement('div');
        toast.className = 'fixed bottom-4 right-4 bg-green-600 text-white px-6 py-3 rounded-lg shadow-lg z-50 animate-fade-in';
        toast.textContent = message;
        document.body.appendChild(toast);

        setTimeout(() => {
            toast.style.animation = 'fade-out 0.5s ease-out';
            setTimeout(() => toast.remove(), 500);
        }, 3000);
    }

    // Auto-scroll to QR code on mobile
    if (window.innerWidth < 768) {
        window.addEventListener('load', () => {
            setTimeout(() => {
                document.getElementById('qrCodeImage')?.scrollIntoView({ 
                    behavior: 'smooth', 
                    block: 'center' 
                });
            }, 1000);
        });
    }

    // Add fade-out animation
    const style = document.createElement('style');
    style.textContent = `
        @keyframes fade-out {
            from { opacity: 1; }
            to { opacity: 0; }
        }
    `;
    document.head.appendChild(style);
</script>
@endsection