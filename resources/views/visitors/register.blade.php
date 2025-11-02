<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription RefrigAir Expo 2027</title>
    <link rel="stylesheet" href="{{ asset('build/assets/css/register.css') }}">
</head>
<body style="background-image: url('{{ asset("build/assets/images/bg.png") }}');">
    <div class="form-container">
        <div class="form-header">
            <img src="{{ asset('build/assets/images/Refrigairexpo_Logo.png') }}" alt="RefrigAir Expo">
            <h2 class="form-title">Inscription RefrigAir Expo 2027</h2>
            <div class="form-subtitle">Salon International de la Climatisation, Ventilation, Réfrigération & Chauffage</div>
            
            <div class="form-steps">
                <div class="step active" id="step1-indicator">
                    <div class="step-number">1</div>
                    <div class="step-label">Informations</div>
                </div>
                <div class="step" id="step2-indicator">
                    <div class="step-number">2</div>
                    <div class="step-label">Entreprise</div>
                </div>
                <div class="step" id="step3-indicator">
                    <div class="step-number">3</div>
                    <div class="step-label">Intérêts</div>
                </div>
            </div>
        </div>

        @if ($errors->any())
        <div class="alert-danger">
            <h4>Veuillez corriger les erreurs suivantes:</h4>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form id="registrationForm" method="POST" action="{{ route('visitors.store') }}">
            @csrf
            
            <div class="form-body">
                <!-- Step 1: Informations Personnelles -->
                <div class="form-card" id="step1">
                    <h2 class="section-title">Informations Personnelles / معلومات شخصية</h2>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="first_name" class="required">Prénom</label>
                            <input type="text" class="form-control @error('first_name') is-invalid @enderror" 
                                   name="first_name" value="{{ old('first_name') }}" placeholder="Votre prénom" required>
                            @error('first_name')
                                <div class="error-message">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="last_name" class="required">Nom</label>
                            <input type="text" class="form-control @error('last_name') is-invalid @enderror" 
                                   name="last_name" value="{{ old('last_name') }}" placeholder="Votre nom" required>
                            @error('last_name')
                                <div class="error-message">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="phone" class="required">Téléphone</label>
                            <div class="phone-group">
                                <select id="phone_code" name="phone_code" class="form-control phone-prefix" required>
                                    <option value="+212" {{ old('phone_code', '+212') == '+212' ? 'selected' : '' }}>🇲🇦 +212 (Maroc)</option>
                                    <option value="+213" {{ old('phone_code') == '+213' ? 'selected' : '' }}>🇩🇿 +213 (Algérie)</option>
                                    <option value="+216" {{ old('phone_code') == '+216' ? 'selected' : '' }}>🇹🇳 +216 (Tunisie)</option>
                                    <option value="+33" {{ old('phone_code') == '+33' ? 'selected' : '' }}>🇫🇷 +33 (France)</option>
                                    <option value="+34" {{ old('phone_code') == '+34' ? 'selected' : '' }}>🇪🇸 +34 (Espagne)</option>
                                    <option value="+39" {{ old('phone_code') == '+39' ? 'selected' : '' }}>🇮🇹 +39 (Italie)</option>
                                    <option value="+49" {{ old('phone_code') == '+49' ? 'selected' : '' }}>🇩🇪 +49 (Allemagne)</option>
                                    <option value="+44" {{ old('phone_code') == '+44' ? 'selected' : '' }}>🇬🇧 +44 (Royaume-Uni)</option>
                                    <option value="+351" {{ old('phone_code') == '+351' ? 'selected' : '' }}>🇵🇹 +351 (Portugal)</option>
                                    <option value="+32" {{ old('phone_code') == '+32' ? 'selected' : '' }}>🇧🇪 +32 (Belgique)</option>
                                    <option value="+41" {{ old('phone_code') == '+41' ? 'selected' : '' }}>🇨🇭 +41 (Suisse)</option>
                                    <option value="+966" {{ old('phone_code') == '+966' ? 'selected' : '' }}>🇸🇦 +966 (Arabie Saoudite)</option>
                                    <option value="+971" {{ old('phone_code') == '+971' ? 'selected' : '' }}>🇦🇪 +971 (Émirats arabes unis)</option>
                                    <option value="+974" {{ old('phone_code') == '+974' ? 'selected' : '' }}>🇶🇦 +974 (Qatar)</option>
                                    <option value="+968" {{ old('phone_code') == '+968' ? 'selected' : '' }}>🇴🇲 +968 (Oman)</option>
                                    <option value="+90" {{ old('phone_code') == '+90' ? 'selected' : '' }}>🇹🇷 +90 (Turquie)</option>
                                    <option value="+20" {{ old('phone_code') == '+20' ? 'selected' : '' }}>🇪🇬 +20 (Égypte)</option>
                                    <option value="+1" {{ old('phone_code') == '+1' ? 'selected' : '' }}>🇺🇸🇨🇦 +1 (USA/Canada)</option>
                                    <option value="+221" {{ old('phone_code') == '+221' ? 'selected' : '' }}>🇸🇳 +221 (Sénégal)</option>
                                    <option value="+225" {{ old('phone_code') == '+225' ? 'selected' : '' }}>🇨🇮 +225 (Côte d'Ivoire)</option>
                                    <option value="+234" {{ old('phone_code') == '+234' ? 'selected' : '' }}>🇳🇬 +234 (Nigeria)</option>
                                </select>
                                <input type="text" id="phone_number" class="form-control phone-number" 
                                       name="phone_number" value="{{ old('phone_number') }}" placeholder="Numéro" required>
                                <input type="hidden" id="full_phone" name="phone" value="{{ old('phone') }}">
                            </div>
                            <span class="phone-hint">Sélectionnez le code puis entrez votre numéro</span>
                            @error('phone')
                                <div class="error-message">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="email" class="required">Email</label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                   name="email" value="{{ old('email') }}" placeholder="Votre email" required>
                            @error('email')
                                <div class="error-message">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="country" class="required">Pays</label>
                            <select class="form-control @error('country') is-invalid @enderror" name="country" required>
                                <option value="">Sélectionner un pays</option>
                                <option value="Maroc" {{ old('country', 'Maroc') == 'Maroc' ? 'selected' : '' }}>Maroc</option>
                                <option value="Algérie" {{ old('country') == 'Algérie' ? 'selected' : '' }}>Algérie</option>
                                <option value="Tunisie" {{ old('country') == 'Tunisie' ? 'selected' : '' }}>Tunisie</option>
                                <option value="France" {{ old('country') == 'France' ? 'selected' : '' }}>France</option>
                                <option value="Espagne" {{ old('country') == 'Espagne' ? 'selected' : '' }}>Espagne</option>
                                <option value="Italie" {{ old('country') == 'Italie' ? 'selected' : '' }}>Italie</option>
                                <option value="Allemagne" {{ old('country') == 'Allemagne' ? 'selected' : '' }}>Allemagne</option>
                                <option value="Royaume-Uni" {{ old('country') == 'Royaume-Uni' ? 'selected' : '' }}>Royaume-Uni</option>
                                <option value="Portugal" {{ old('country') == 'Portugal' ? 'selected' : '' }}>Portugal</option>
                                <option value="Belgique" {{ old('country') == 'Belgique' ? 'selected' : '' }}>Belgique</option>
                                <option value="Suisse" {{ old('country') == 'Suisse' ? 'selected' : '' }}>Suisse</option>
                                <option value="Arabie Saoudite" {{ old('country') == 'Arabie Saoudite' ? 'selected' : '' }}>Arabie Saoudite</option>
                                <option value="Émirats arabes unis" {{ old('country') == 'Émirats arabes unis' ? 'selected' : '' }}>Émirats arabes unis</option>
                                <option value="Qatar" {{ old('country') == 'Qatar' ? 'selected' : '' }}>Qatar</option>
                                <option value="Oman" {{ old('country') == 'Oman' ? 'selected' : '' }}>Oman</option>
                                <option value="Turquie" {{ old('country') == 'Turquie' ? 'selected' : '' }}>Turquie</option>
                                <option value="Égypte" {{ old('country') == 'Égypte' ? 'selected' : '' }}>Égypte</option>
                                <option value="USA/Canada" {{ old('country') == 'USA/Canada' ? 'selected' : '' }}>USA/Canada</option>
                                <option value="Sénégal" {{ old('country') == 'Sénégal' ? 'selected' : '' }}>Sénégal</option>
                                <option value="Côte d'Ivoire" {{ old('country') == "Côte d'Ivoire" ? 'selected' : '' }}>Côte d'Ivoire</option>
                                <option value="Nigeria" {{ old('country') == 'Nigeria' ? 'selected' : '' }}>Nigeria</option>
                                <option value="Autre" {{ old('country') == 'Autre' ? 'selected' : '' }}>Autre</option>
                            </select>
                            @error('country')
                                <div class="error-message">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="city" class="required">Ville</label>
                            <select class="form-control @error('city') is-invalid @enderror" name="city" required>
                                <option value="">Sélectionner une ville</option>
                            </select>
                            @error('city')
                                <div class="error-message">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
                
                <!-- Step 2: Informations Professionnelles -->
                <div class="form-card" id="step2" style="display: none;">
                    <h2 class="section-title">Informations Professionnelles / معلومات مهنية</h2>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="visitor_type" class="required">Type de visiteur / نوع الزائر</label>
                            <select class="form-control @error('visitor_type') is-invalid @enderror" name="visitor_type" required>
                                <option value="">Sélectionnez le type</option>
                                <option value="Industriel" {{ old('visitor_type') == 'Industriel' ? 'selected' : '' }}>Industriel</option>
                                <option value="Installateur" {{ old('visitor_type') == 'Installateur' ? 'selected' : '' }}>Installateur</option>
                                <option value="Distributeur" {{ old('visitor_type') == 'Distributeur' ? 'selected' : '' }}>Distributeur</option>
                                <option value="Fabricant" {{ old('visitor_type') == 'Fabricant' ? 'selected' : '' }}>Fabricant</option>
                                <option value="Consultant" {{ old('visitor_type') == 'Consultant' ? 'selected' : '' }}>Consultant</option>
                                <option value="Professionnel" {{ old('visitor_type') == 'Professionnel' ? 'selected' : '' }}>Professionnel</option>
                                <option value="Autre" {{ old('visitor_type') == 'Autre' ? 'selected' : '' }}>Autre</option>
                            </select>
                            @error('visitor_type')
                                <div class="error-message">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="position" class="required">Fonction / الوظيفة</label>
                            <input type="text" class="form-control @error('position') is-invalid @enderror" 
                                   name="position" value="{{ old('position') }}" placeholder="Votre fonction" required>
                            @error('position')
                                <div class="error-message">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="company_name" class="required">Nom de l'entreprise / اسم الشركة</label>
                            <input type="text" class="form-control @error('company_name') is-invalid @enderror" 
                                   name="company_name" value="{{ old('company_name') }}" placeholder="Nom de votre entreprise" required>
                            @error('company_name')
                                <div class="error-message">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="website">Site web / موقع ويب</label>
                            <input type="url" class="form-control @error('website') is-invalid @enderror" 
                                   name="website" value="{{ old('website') }}" placeholder="Site web (optionnel)">
                            @error('website')
                                <div class="error-message">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="company_size">Taille de l'entreprise / حجم الشركة</label>
                            <select class="form-control @error('company_size') is-invalid @enderror" name="company_size">
                                <option value="">Sélectionner une taille</option>
                                <option value="1-10" {{ old('company_size') == '1-10' ? 'selected' : '' }}>1-10 employés</option>
                                <option value="11-50" {{ old('company_size') == '11-50' ? 'selected' : '' }}>11-50 employés</option>
                                <option value="51-200" {{ old('company_size') == '51-200' ? 'selected' : '' }}>51-200 employés</option>
                                <option value="201-500" {{ old('company_size') == '201-500' ? 'selected' : '' }}>201-500 employés</option>
                                <option value="500+" {{ old('company_size') == '500+' ? 'selected' : '' }}>500+ employés</option>
                            </select>
                            @error('company_size')
                                <div class="error-message">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="sector" class="required">Secteur d'activité / قطاع النشاط</label>
                            <select class="form-control @error('sector') is-invalid @enderror" name="sector" required>
                                <option value="">Sélectionner un secteur</option>
                                <option value="Agroalimentaire" {{ old('sector') == 'Agroalimentaire' ? 'selected' : '' }}>Agroalimentaire</option>
                                <option value="Industrie pharmaceutique" {{ old('sector') == 'Industrie pharmaceutique' ? 'selected' : '' }}>Industrie pharmaceutique</option>
                                <option value="Hôtellerie et restauration" {{ old('sector') == 'Hôtellerie et restauration' ? 'selected' : '' }}>Hôtellerie et restauration</option>
                                <option value="Réfrigération" {{ old('sector') == 'Réfrigération' ? 'selected' : '' }}>Réfrigération</option>
                                <option value="Climatisation" {{ old('sector') == 'Climatisation' ? 'selected' : '' }}>Climatisation</option>
                                <option value="Ventilation" {{ old('sector') == 'Ventilation' ? 'selected' : '' }}>Ventilation</option>
                                <option value="Chauffage" {{ old('sector') == 'Chauffage' ? 'selected' : '' }}>Chauffage</option>
                                <option value="Énergie renouvelable" {{ old('sector') == 'Énergie renouvelable' ? 'selected' : '' }}>Énergie renouvelable</option>
                                <option value="Distribution" {{ old('sector') == 'Distribution' ? 'selected' : '' }}>Distribution</option>
                                <option value="Autre" {{ old('sector') == 'Autre' ? 'selected' : '' }}>Autre</option>
                            </select>
                            @error('sector')
                                <div class="error-message">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
                
                <!-- Step 3: Intérêts et Préférences -->
                <div class="form-card" id="step3" style="display: none;">
                    <h2 class="section-title">Intérêts et Préférences / الاهتمامات والتفضيلات</h2>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <div class="checkbox-container">
                                <label class="checkbox-title required">Raison de votre visite / سبب زيارتك</label>
                                <div class="checkbox-grid">
                                    @php
                                        $oldRaisonVisite = is_array(old('visit_reason')) ? old('visit_reason') : [];
                                    @endphp
                                    <div class="checkbox-group">
                                        <input type="checkbox" name="visit_reason[]" value="Découvrir nouveaux produits" 
                                               {{ in_array('Découvrir nouveaux produits', $oldRaisonVisite) ? 'checked' : '' }}>
                                        <label>Découvrir nouveaux produits</label>
                                    </div>
                                    <div class="checkbox-group">
                                        <input type="checkbox" name="visit_reason[]" value="Rencontrer fournisseurs" 
                                               {{ in_array('Rencontrer fournisseurs', $oldRaisonVisite) ? 'checked' : '' }}>
                                        <label>Rencontrer fournisseurs</label>
                                    </div>
                                    <div class="checkbox-group">
                                        <input type="checkbox" name="visit_reason[]" value="Tendances du marché" 
                                               {{ in_array('Tendances du marché', $oldRaisonVisite) ? 'checked' : '' }}>
                                        <label>Tendances du marché</label>
                                    </div>
                                    <div class="checkbox-group">
                                        <input type="checkbox" name="visit_reason[]" value="Networking professionnel" 
                                               {{ in_array('Networking professionnel', $oldRaisonVisite) ? 'checked' : '' }}>
                                        <label>Networking professionnel</label>
                                    </div>
                                    <div class="checkbox-group">
                                        <input type="checkbox" name="visit_reason[]" value="Conférences/workshops" 
                                               {{ in_array('Conférences/workshops', $oldRaisonVisite) ? 'checked' : '' }}>
                                        <label>Conférences/workshops</label>
                                    </div>
                                </div>
                                @error('visit_reason')
                                    <div class="error-message">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <div class="checkbox-container">
                                <label class="checkbox-title">Produits d'intérêt / المنتجات التي تهمك</label>
                                <div class="checkbox-grid">
                                    @php
                                        $oldProduitsServices = is_array(old('products_services')) ? old('products_services') : [];
                                    @endphp
                                    <div class="checkbox-group">
                                        <input type="checkbox" name="products_services[]" value="Réfrigération commerciale" 
                                               {{ in_array('Réfrigération commerciale', $oldProduitsServices) ? 'checked' : '' }}>
                                        <label>Réfrigération commerciale</label>
                                    </div>
                                    <div class="checkbox-group">
                                        <input type="checkbox" name="products_services[]" value="Réfrigération industrielle" 
                                               {{ in_array('Réfrigération industrielle', $oldProduitsServices) ? 'checked' : '' }}>
                                        <label>Réfrigération industrielle</label>
                                    </div>
                                    <div class="checkbox-group">
                                        <input type="checkbox" name="products_services[]" value="Climatisation résidentielle" 
                                               {{ in_array('Climatisation résidentielle', $oldProduitsServices) ? 'checked' : '' }}>
                                        <label>Climatisation résidentielle</label>
                                    </div>
                                    <div class="checkbox-group">
                                        <input type="checkbox" name="products_services[]" value="Climatisation commerciale" 
                                               {{ in_array('Climatisation commerciale', $oldProduitsServices) ? 'checked' : '' }}>
                                        <label>Climatisation commerciale</label>
                                    </div>
                                    <div class="checkbox-group">
                                        <input type="checkbox" name="products_services[]" value="Solutions ventilation" 
                                               {{ in_array('Solutions ventilation', $oldProduitsServices) ? 'checked' : '' }}>
                                        <label>Solutions ventilation</label>
                                    </div>
                                    <div class="checkbox-group">
                                        <input type="checkbox" name="products_services[]" value="Technologies chauffage" 
                                               {{ in_array('Technologies chauffage', $oldProduitsServices) ? 'checked' : '' }}>
                                        <label>Technologies chauffage</label>
                                    </div>
                                    <div class="checkbox-group">
                                        <input type="checkbox" name="products_services[]" value="Économie énergie" 
                                               {{ in_array('Économie énergie', $oldProduitsServices) ? 'checked' : '' }}>
                                        <label>Économie d'énergie</label>
                                    </div>
                                    <div class="checkbox-group">
                                        <input type="checkbox" name="products_services[]" value="Automatisation" 
                                               {{ in_array('Automatisation', $oldProduitsServices) ? 'checked' : '' }}>
                                        <label>Automatisation</label>
                                    </div>
                                </div>
                                @error('products_services')
                                    <div class="error-message">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="how_heard" class="required">Comment avez-vous entendu parler de nous ? / كيف سمعت عنا؟</label>
                            <select class="form-control @error('how_heard') is-invalid @enderror" name="how_heard" required>
                                <option value="">Sélectionner une source</option>
                                <option value="Réseaux sociaux" {{ old('how_heard') == 'Réseaux sociaux' ? 'selected' : '' }}>Réseaux sociaux</option>
                                <option value="Site web du salon" {{ old('how_heard') == 'Site web du salon' ? 'selected' : '' }}>Site web du salon</option>
                                <option value="Email/Newsletter" {{ old('how_heard') == 'Email/Newsletter' ? 'selected' : '' }}>Email/Newsletter</option>
                                <option value="Recommandation professionnelle" {{ old('how_heard') == 'Recommandation professionnelle' ? 'selected' : '' }}>Recommandation professionnelle</option>
                                <option value="Participation précédente" {{ old('how_heard') == 'Participation précédente' ? 'selected' : '' }}>Participation précédente</option>
                                <option value="Publicité en ligne" {{ old('how_heard') == 'Publicité en ligne' ? 'selected' : '' }}>Publicité en ligne</option>
                                <option value="Association professionnelle" {{ old('how_heard') == 'Association professionnelle' ? 'selected' : '' }}>Association professionnelle</option>
                                <option value="Autre" {{ old('how_heard') == 'Autre' ? 'selected' : '' }}>Autre</option>
                            </select>
                            @error('how_heard')
                                <div class="error-message">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <div class="checkbox-group">
                                <input type="checkbox" id="terms" name="terms" {{ old('terms') ? 'checked' : '' }} required>
                                <label for="terms">J'accepte les <a href="#" style="color: var(--blue); text-decoration: none;">termes et conditions</a></label>
                            </div>
                            @error('terms')
                                <div class="error-message">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="form-footer">
                <button type="button" class="btn btn-outline" id="prevBtn" style="display: none;">Précédent</button>
                <button type="button" class="btn" id="nextBtn">Suivant</button>
                <button type="submit" class="btn" id="submitBtn" style="display: none;">Soumettre</button>
            </div>
        </form>
    </div>

    <script src="{{ asset('build/assets/js/register.js') }}"></script>
</body>
</html>