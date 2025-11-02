document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('registrationForm');
    const steps = document.querySelectorAll('.form-card');
    const stepIndicators = document.querySelectorAll('.step');
    const prevBtn = document.getElementById('prevBtn');
    const nextBtn = document.getElementById('nextBtn');
    const submitBtn = document.getElementById('submitBtn');
    let currentStep = 0;

    // Mapping indicatif -> Pays et Villes
   const countryData = {
    // 🇲🇦 Maroc
    '+212': {
        country: 'Maroc',
        cities: [
            'Casablanca','Rabat','Marrakech','Fès','Tanger','Agadir','Meknès','Oujda','Kénitra','Tétouan',
            'Safi','El Jadida','Nador','Laâyoune','Mohammedia','Settat','Beni Mellal','Khouribga','Taza',
            'Errachidia','Ouarzazate','Larache','Al Hoceïma','Guelmim','Essaouira','Chefchaouen','Dakhla','Autre'
        ]
    },

    // 🇩🇿 Algérie
    '+213': {
        country: 'Algérie',
        cities: [
            'Alger','Oran','Constantine','Annaba','Blida','Batna','Sétif','Tlemcen','Béjaïa','Biskra',
            'Mostaganem','Tizi Ouzou','Skikda','Tiaret','Ghardaïa','Boumerdès','El Oued','Djelfa','Autre'
        ]
    },

    // 🇹🇳 Tunisie
    '+216': {
        country: 'Tunisie',
        cities: [
            'Tunis','Sfax','Sousse','Kairouan','Bizerte','Gabès','Ariana','Ben Arous','Nabeul','Monastir',
            'Mahdia','Kasserine','Tozeur','Medenine','Tataouine','Autre'
        ]
    },

    // 🇫🇷 France
    '+33': {
        country: 'France',
        cities: [
            'Paris','Marseille','Lyon','Toulouse','Nice','Nantes','Strasbourg','Bordeaux','Lille','Montpellier',
            'Rennes','Reims','Saint-Étienne','Le Havre','Toulon','Dijon','Autre'
        ]
    },

    // 🇪🇸 Espagne
    '+34': {
        country: 'Espagne',
        cities: [
            'Madrid','Barcelona','Valencia','Sevilla','Zaragoza','Málaga','Bilbao','Murcia','Palma','Granada','Autre'
        ]
    },

    // 🇮🇹 Italie
    '+39': {
        country: 'Italie',
        cities: [
            'Rome','Milan','Naples','Turin','Palermo','Genoa','Florence','Bologna','Venise','Verona','Autre'
        ]
    },

    // 🇩🇪 Allemagne
    '+49': {
        country: 'Allemagne',
        cities: [
            'Berlin','Hambourg','Munich','Cologne','Francfort','Stuttgart','Düsseldorf','Hanovre','Dortmund','Autre'
        ]
    },

    // 🇬🇧 Royaume-Uni
    '+44': {
        country: 'Royaume-Uni',
        cities: [
            'Londres','Manchester','Birmingham','Liverpool','Leeds','Glasgow','Bristol','Sheffield','Edinburgh','Autre'
        ]
    },

    // 🇵🇹 Portugal
    '+351': {
        country: 'Portugal',
        cities: [
            'Lisbonne','Porto','Braga','Coimbra','Faro','Aveiro','Setúbal','Guimarães','Autre'
        ]
    },

    // 🇸🇦 Arabie Saoudite
    '+966': {
        country: 'Arabie Saoudite',
        cities: [
            'Riyadh','Jeddah','Mecca','Medina','Dammam','Khobar','Taif','Tabuk','Najran','Abha','Autre'
        ]
    },

    // 🇦🇪 Émirats arabes unis
    '+971': {
        country: 'Émirats arabes unis',
        cities: [
            'Dubai','Abu Dhabi','Sharjah','Ajman','Ras Al Khaimah','Fujairah','Umm Al Quwain','Autre'
        ]
    },

    // 🇶🇦 Qatar
    '+974': {
        country: 'Qatar',
        cities: [
            'Doha','Al Wakrah','Al Khor','Umm Salal','Dukhan','Al Rayyan','Lusail','Autre'
        ]
    },

    // 🇴🇲 Oman
    '+968': {
        country: 'Oman',
        cities: [
            'Mascate','Salalah','Sohar','Nizwa','Sur','Ibri','Barka','Autre'
        ]
    },

    // 🇹🇷 Turquie
    '+90': {
        country: 'Turquie',
        cities: [
            'Istanbul','Ankara','Izmir','Bursa','Antalya','Konya','Gaziantep','Adana','Mersin','Autre'
        ]
    },

    // 🇪🇬 Égypte
    '+20': {
        country: 'Égypte',
        cities: [
            'Le Caire','Alexandrie','Gizeh','Louxor','Assouan','Port-Saïd','Suez','Mansoura','Tanta','Autre'
        ]
    },

    // 🇺🇸 / 🇨🇦 USA & Canada
    '+1': {
        country: 'USA/Canada',
        cities: [
            'New York','Los Angeles','Chicago','Houston','Toronto','Montreal','Vancouver','Miami','San Francisco',
            'Boston','Washington DC','Atlanta','Dallas','Calgary','Ottawa','Autre'
        ]
    },

    // 🇧🇪 Belgique
    '+32': {
        country: 'Belgique',
        cities: [
            'Bruxelles','Anvers','Gand','Charleroi','Liège','Namur','Mons','Bruges','Autre'
        ]
    },

    // 🇨🇭 Suisse
    '+41': {
        country: 'Suisse',
        cities: [
            'Genève','Zurich','Lausanne','Berne','Bâle','Lucerne','Lugano','Neuchâtel','Autre'
        ]
    },

    // 🇸🇳 Sénégal
    '+221': {
        country: 'Sénégal',
        cities: [
            'Dakar','Thiès','Saint-Louis','Kaolack','Ziguinchor','Touba','Mbour','Autre'
        ]
    },

    // 🇨🇮 Côte d'Ivoire
    '+225': {
        country: 'Côte d\'Ivoire',
        cities: [
            'Abidjan','Bouaké','Daloa','Yamoussoukro','Korhogo','Man','San Pedro','Autre'
        ]
    },

    // 🇳🇬 Nigeria
    '+234': {
        country: 'Nigeria',
        cities: [
            'Lagos','Abuja','Kano','Ibadan','Port Harcourt','Benin City','Kaduna','Enugu','Autre'
        ]
    }
};

    // Fonction : mise à jour du pays et de la ville
    function updateCountryAndCities(phoneCode) {
        const data = countryData[phoneCode];
        const countrySelect = document.querySelector('select[name="country"]');
        const citySelect = document.querySelector('select[name="city"]');
        
        if (!countrySelect || !citySelect) return;

        if (!data) {
            countrySelect.value = '';
            citySelect.innerHTML = '<option value="">Sélectionner une ville</option>';
            return;
        }

        // Mettre à jour le pays
        countrySelect.value = data.country;

        // Mettre à jour la liste des villes
        citySelect.innerHTML = '<option value="">Sélectionner une ville</option>';
        data.cities.forEach(city => {
            const option = document.createElement('option');
            option.value = city;
            option.textContent = city;
            citySelect.appendChild(option);
        });
    }

    // Fonction : combiner indicatif + numéro
    function updateFullPhone() {
        const phoneCode = document.getElementById('phone_code').value || '';
        const phoneNumber = document.getElementById('phone_number').value.replace(/\s+/g, '');
        const fullPhone = document.getElementById('full_phone');
        if (fullPhone) fullPhone.value = phoneCode + phoneNumber;
    }

    // Navigation entre étapes
    function showStep(stepIndex) {
        steps.forEach((step, index) => {
            step.style.display = index === stepIndex ? 'block' : 'none';
        });

        stepIndicators.forEach((indicator, index) => {
            indicator.classList.remove('active', 'completed');
            if (index < stepIndex) indicator.classList.add('completed');
            else if (index === stepIndex) indicator.classList.add('active');
        });

        prevBtn.style.display = stepIndex === 0 ? 'none' : 'inline-block';
        nextBtn.style.display = stepIndex === steps.length - 1 ? 'none' : 'inline-block';
        submitBtn.style.display = stepIndex === steps.length - 1 ? 'inline-block' : 'none';

        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    // Écouteurs
    // Téléphone : changement d'indicatif
    document.getElementById('phone_code').addEventListener('change', function() {
        updateFullPhone();
        updateCountryAndCities(this.value);
    });

    // Téléphone : saisie du numéro
    document.getElementById('phone_number').addEventListener('input', function(e) {
        e.target.value = e.target.value.replace(/[^0-9]/g, '');
        updateFullPhone();
    });

    // Bouton "Suivant"
    nextBtn.addEventListener('click', function() {
        if (currentStep < steps.length - 1) {
            currentStep++;
            showStep(currentStep);
        }
    });

    // Bouton "Précédent"
    prevBtn.addEventListener('click', function() {
        if (currentStep > 0) {
            currentStep--;
            showStep(currentStep);
        }
    });

    // Soumission du formulaire
    submitBtn.addEventListener('click', function(e) {
        e.preventDefault();
        updateFullPhone();

        const termsCheckbox = document.getElementById('terms');
        if (termsCheckbox && !termsCheckbox.checked) {
            alert('Veuillez accepter les termes et conditions.');
            return;
        }

        console.log('Soumission du formulaire...');
        form.submit();
    });

    // Initialisation au chargement
    updateCountryAndCities(document.getElementById('phone_code').value);
    showStep(0);
});