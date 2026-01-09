document.addEventListener('DOMContentLoaded', function() {

    
    const darkModeToggle = document.getElementById('darkModeToggle');
    const languageButtons = document.querySelectorAll('[data-lang]');
    const htmlTag = document.documentElement;

  
    
    
    if (darkModeToggle) {
        darkModeToggle.checked = htmlTag.classList.contains('dark-mode');
    }
    
    
    const currentLang = htmlTag.lang || 'en';
    applyTranslations(currentLang);
    updateLanguageButtonState(currentLang);
    

    

   
    if (darkModeToggle) {
        darkModeToggle.addEventListener('change', function() {
            const newTheme = this.checked ? 'dark' : 'light';
            localStorage.setItem('theme', newTheme);
            htmlTag.classList.toggle('dark-mode', this.checked);
        });
    }

   
    languageButtons.forEach(button => {
        button.addEventListener('click', function() {
            const newLang = this.getAttribute('data-lang');
            
            if (newLang === htmlTag.lang) return;

            localStorage.setItem('language', newLang);
            setLanguage(newLang);
        });
    });

    /**
     * 
     * @param {string} 
     */
    function setLanguage(lang) {
      
        htmlTag.setAttribute('lang', lang);
        htmlTag.setAttribute('dir', lang === 'ar' ? 'rtl' : 'ltr');
        applyTranslations(lang);
        updateLanguageButtonState(lang);
        document.dispatchEvent(new CustomEvent('languageChanged', { 
            detail: { lang: lang } 
        }));
    }
    
    /**
     * 
     * @param {string} 
     */
    function applyTranslations(lang) {
        const elements = document.querySelectorAll('[data-translate-key]');
        
      
        if (typeof translations === 'undefined') {
            console.error('translations.js is not loaded or the translations object is missing.');
            return;
        }

        elements.forEach(el => {
            const key = el.dataset.translateKey;
            if (translations[key] && translations[key][lang]) {
                const translation = translations[key][lang];
                
               
                if (el.hasAttribute('placeholder')) {
                    el.placeholder = translation;
                } else {
                    
                    el.innerHTML = translation;
                }
            } else {
                
            }
        });
    }

    /**
    
     * @param {string} 
     */
    function updateLanguageButtonState(activeLang) {
        languageButtons.forEach(button => {
            if (button.getAttribute('data-lang') === activeLang) {
                button.classList.add('btn-primary', 'active');
                button.classList.remove('btn-outline-primary');
            } else {
                button.classList.remove('btn-primary', 'active');
                button.classList.add('btn-outline-primary');
            }
        });
    }
});