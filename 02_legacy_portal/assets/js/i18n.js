/**
 * ICAR - National Mission on High Yielding Seeds
 * Internationalization & Bilingual Translation Engine (English / हिन्दी)
 * Aligned with GIGW 3.0 multilingual compliance
 */

window.I18N = {
  currentLang: localStorage.getItem("icar_portal_lang") || "en",

  translations: {
    en: {
      // Government identity
      govIndia: "GOVERNMENT OF INDIA",
      ministryTitle: "MINISTRY OF AGRICULTURE & FARMERS WELFARE",
      deptTitle: "Department of Agricultural Research and Education (DARE)",
      icarTitle: "Indian Council of Agricultural Research (ICAR)",
      portalTitle: "National Mission on High Yielding Seeds",
      portalSubtitle: "Empowering Indian Agriculture through Certified High-Yielding, Climate-Resilient and Biofortified Crop Varieties",

      // Top accessibility toolbar
      skipToMain: "Skip to Main Content",
      screenReaderAnnounce: "Screen Reader Voice",
      fontSize: "Text Size",
      contrast: "Contrast",
      normalContrast: "Normal",
      highContrast: "High Contrast",
      darkContrast: "Dark Mode",
      dyslexicFont: "Dyslexia Friendly Font",
      languageSelect: "हिन्दी",

      // Navigation
      navHome: "Home",
      navAbout: "About Mission",
      navVarieties: "Variety Database",
      navResearch: "Research & Innovation",
      navInstitutes: "Institutes & Partners",
      navDocuments: "Documents & Circulars",
      navDashboard: "Statistics Dashboard",
      navGrievance: "Citizen Grievance",
      navAdmin: "Admin CMS Portal",

      // Hero
      heroTag: "Official Government of India Portal",
      heroCtaExplore: "Explore Seed Varieties",
      heroCtaDashboard: "Mission Statistics",
      heroCtaGrievance: "Farmer Grievance Redressal",

      // Highlights
      sectionHighlights: "Mission Pillars & Core Strategic Priorities",
      sectionHighlightsSub: "End-to-end framework from genomic laboratory innovation to certified seed distribution in farmers' fields",
      pillar1Title: "High-Yielding Varieties",
      pillar1Desc: "Targeted breeding for yield acceleration, pest immunity, and quality traits across agro-climatic zones.",
      pillar2Title: "Breeder to Certified Chain",
      pillar2Desc: "100% digital tracking of breeder seed indenting, foundation multiplication, and certified bag tagging.",
      pillar3Title: "Climate-Resilient Breeding",
      pillar3Desc: "Developing varieties resistant to terminal heat, drought, waterlogging, and soil salinity.",
      pillar4Title: "National Biofortification",
      pillar4Desc: "Infusing essential micronutrients (Iron, Zinc, Protein, Calcium) into staple food crops to counter hidden hunger.",

      // Stats
      statsHeading: "Mission Milestones at a Glance",
      statsDisclaimer: "Configurable Live Data — Connected with ICAR National Seed Information Registry",
      statVarieties: "Notified Varieties",
      statCrops: "Crop Types Covered",
      statInstitutes: "ICAR Institutes & SAUs",
      statKvk: "KVKs for Extension",
      statSeedTarget: "Lakh Quintals Seed Target",
      statStates: "States & UTs Covered",

      // Featured Varieties
      featuredTitle: "Featured High-Yielding Crop Varieties",
      featuredSub: "Scientifically tested and government-notified varieties recommended for Indian agro-climatic zones",
      filterAll: "All Categories",
      filterCereals: "Cereals & Grains",
      filterPulses: "Pulses",
      filterOilseeds: "Oilseeds",
      filterMillets: "Millets (Shree Anna)",
      filterCommercial: "Commercial",
      btnViewDetails: "View Technical Specification",
      btnDownloadDoc: "Download Gazette Notification",

      // Updates
      updatesTitle: "Latest Official Notices & Circulars",
      updatesSub: "Official government notifications, allocation orders, and procurement tenders",
      pauseTicker: "Pause",
      playTicker: "Play",

      // Farmer advisory
      farmerTitle: "Farmer Advisory & Quality Assurance",
      farmerSub: "Essential agricultural guidelines, genuine seed identification, and package of practices",

      // Research
      researchTitle: "Cutting-Edge Seed Research & Innovation",
      researchSub: "Transformative technologies advancing India's national seed security",

      // Footer
      footerAboutMission: "About the Mission",
      footerAboutText: "The National Mission on High Yielding Seeds is an apex initiative spearheaded by the Indian Council of Agricultural Research (ICAR) to ensure rapid adoption of high-yielding, climate-resilient, and biofortified seed varieties across India.",
      footerPolicies: "Government Website Policies",
      footerQuickLinks: "Important Portals",
      footerContact: "Contact & Nodal Information",
      copyrightNotice: "Content on this website is published and managed by the Indian Council of Agricultural Research, Government of India.",
      lastUpdatedText: "Page Last Updated:",
      designedForGIGW: "Designed strictly in compliance with GIGW 3.0 & CERT-In Guidelines",
      officialDisclaimer: "Official Government of India Website"
    },

    hi: {
      // Government identity
      govIndia: "भारत सरकार",
      ministryTitle: "कृषि एवं किसान कल्याण मंत्रालय",
      deptTitle: "कृषि अनुसंधान एवं शिक्षा विभाग (डेयर)",
      icarTitle: "भारतीय कृषि अनुसंधान परिषद (भा.कृ.अनु.प.)",
      portalTitle: "राष्ट्रीय उच्च उपज बीज मिशन",
      portalSubtitle: "प्रमाणित उच्च उपज, जलवायु-सहनशील एवं जैव-संवर्धित फसल किस्मों के माध्यम से भारतीय कृषि का सशक्तिकरण",

      // Top accessibility toolbar
      skipToMain: "मुख्य विषयवस्तु पर जाएं",
      screenReaderAnnounce: "स्क्रीन रीडर ध्वनि",
      fontSize: "अक्षर का आकार",
      contrast: "कंट्रास्ट",
      normalContrast: "सामान्य",
      highContrast: "उच्च कंट्रास्ट",
      darkContrast: "डार्क मोड",
      dyslexicFont: "डिस्लेक्सिया अनुकूल फॉन्ट",
      languageSelect: "English",

      // Navigation
      navHome: "मुखपृष्ठ",
      navAbout: "मिशन के बारे में",
      navVarieties: "किस्म डेटाबेस",
      navResearch: "अनुसंधान एवं नवाचार",
      navInstitutes: "संस्थान एवं भागीदार",
      navDocuments: "दस्तावेज़ एवं परिपत्र",
      navDashboard: "सांख्यिकी डैशबोर्ड",
      navGrievance: "नागरिक शिकायत",
      navAdmin: "व्यवस्थापक सीएमएस",

      // Hero
      heroTag: "भारत सरकार का आधिकारिक पोर्टल",
      heroCtaExplore: "बीज किस्में देखें",
      heroCtaDashboard: "मिशन आंकड़े",
      heroCtaGrievance: "किसान शिकायत निवारण",

      // Highlights
      sectionHighlights: "मिशन के मुख्य स्तंभ एवं रणनीतिक प्राथमिकताएं",
      sectionHighlightsSub: "जीनोमिक प्रयोगशाला नवाचार से लेकर किसानों के खेतों में प्रमाणित बीज वितरण तक की संपूर्ण रूपरेखा",
      pillar1Title: "उच्च उपज किस्में",
      pillar1Desc: "विभिन्न कृषि-जलवायु क्षेत्रों में उपज वृद्धि, कीट प्रतिरोध और गुणवत्ता हेतु लक्षित प्रजनन।",
      pillar2Title: "प्रजनक से प्रमाणित बीज श्रृंखला",
      pillar2Desc: "प्रजनक बीज मांग, आधार बीज गुणन और प्रमाणित बैग टैगिंग का 100% डिजिटल सत्यापन।",
      pillar3Title: "जलवायु-सहनशील प्रजनन",
      pillar3Desc: "गर्मी, सूखा, जलभराव और मिट्टी की लवणता के प्रति सहनशील फसलों का विकास।",
      pillar4Title: "राष्ट्रीय जैव-संवर्धन",
      pillar4Desc: "कुपोषण से निपटने हेतु प्रमुख फसलों में आयरन, जिंक, प्रोटीन और कैल्शियम का समावेश।",

      // Stats
      statsHeading: "मिशन उपलब्धियां एक नज़र में",
      statsDisclaimer: "कॉन्फ़िगर करने योग्य डेटा — भा.कृ.अनु.प. राष्ट्रीय बीज सूचना रजिस्ट्री से संबद्ध",
      statVarieties: "अधिसूचित फसल किस्में",
      statCrops: "सम्मिलित फसल प्रकार",
      statInstitutes: "भा.कृ.अनु.प. संस्थान व वि.वि.",
      statKvk: "प्रसार हेतु के.वी.के.",
      statSeedTarget: "लाख क्विंटल बीज लक्ष्य",
      statStates: "शामिल राज्य व केंद्रशासित प्रदेश",

      // Featured Varieties
      featuredTitle: "प्रमुख उच्च उपज फसल किस्में",
      featuredSub: "भारतीय कृषि-जलवायु क्षेत्रों के लिए वैज्ञानिक रूप से परीक्षित एवं सरकार द्वारा अधिसूचित किस्में",
      filterAll: "सभी श्रेणियां",
      filterCereals: "अनाज एवं खाद्यान्न",
      filterPulses: "दलहन",
      filterOilseeds: "तिलहन",
      filterMillets: "श्री अन्न (कदन्न)",
      filterCommercial: "व्यावसायिक",
      btnViewDetails: "तकनीकी विवरण देखें",
      btnDownloadDoc: "राजपत्र अधिसूचना डाउनलोड करें",

      // Updates
      updatesTitle: "नवीनतम आधिकारिक सूचनाएं एवं परिपत्र",
      updatesSub: "आधिकारिक सरकारी अधिसूचनाएं, आवंटन आदेश एवं खरीद निविदाएं",
      pauseTicker: "रोकें",
      playTicker: "चलाएं",

      // Farmer advisory
      farmerTitle: "किसान परामर्श एवं गुणवत्ता आश्वासन",
      farmerSub: "आवश्यक कृषि दिशानिर्देश, असली बीज की पहचान और सस्य क्रियाएं",

      // Research
      researchTitle: "अत्याधुनिक बीज अनुसंधान एवं नवाचार",
      researchSub: "भारत की राष्ट्रीय बीज सुरक्षा को सशक्त बनाने वाली रूपांतरकारी प्रौद्योगिकियां",

      // Footer
      footerAboutMission: "मिशन के बारे में",
      footerAboutText: "राष्ट्रीय उच्च उपज बीज मिशन भारतीय कृषि अनुसंधान परिषद (भा.कृ.अनु.प.) द्वारा पूरे देश में उच्च उपज, जलवायु-सहनशील और जैव-संवर्धित बीज किस्मों को तेजी से अपनाने हेतु संचालित एक शीर्ष पहल है।",
      footerPolicies: "सरकारी वेबसाइट नीतियां",
      footerQuickLinks: "महत्वपूर्ण पोर्टल",
      footerContact: "संपर्क एवं नोडल जानकारी",
      copyrightNotice: "इस वेबसाइट की सामग्री भारतीय कृषि अनुसंधान परिषद, भारत सरकार द्वारा प्रकाशित एवं प्रबंधित है।",
      lastUpdatedText: "पृष्ठ का अंतिम नवीनीकरण:",
      designedForGIGW: "जीआईजीडब्ल्यू 3.0 और सीईआरटी-इन दिशानिर्देशों के पूर्ण अनुपालन में निर्मित",
      officialDisclaimer: "भारत सरकार की आधिकारिक वेबसाइट"
    }
  },

  init() {
    this.applyLanguage(this.currentLang);
  },

  toggleLanguage() {
    this.currentLang = this.currentLang === "en" ? "hi" : "en";
    localStorage.setItem("icar_portal_lang", this.currentLang);
    this.applyLanguage(this.currentLang);
    window.dispatchEvent(new CustomEvent("languageChanged", { detail: { lang: this.currentLang } }));
  },

  applyLanguage(lang) {
    document.documentElement.setAttribute("lang", lang);
    const dict = this.translations[lang] || this.translations.en;

    document.querySelectorAll("[data-i18n]").forEach(el => {
      const key = el.getAttribute("data-i18n");
      if (dict[key]) {
        el.textContent = dict[key];
      }
    });

    document.querySelectorAll("[data-i18n-aria]").forEach(el => {
      const key = el.getAttribute("data-i18n-aria");
      if (dict[key]) {
        el.setAttribute("aria-label", dict[key]);
      }
    });

    document.querySelectorAll("[data-i18n-placeholder]").forEach(el => {
      const key = el.getAttribute("data-i18n-placeholder");
      if (dict[key]) {
        el.setAttribute("placeholder", dict[key]);
      }
    });

    // Update lang button text
    const langBtn = document.getElementById("btn-language-toggle");
    if (langBtn) {
      langBtn.textContent = lang === "en" ? "हिन्दी" : "English";
      langBtn.setAttribute("aria-label", lang === "en" ? "Switch to Hindi language" : "Switch to English language");
    }
  },

  t(key) {
    const dict = this.translations[this.currentLang] || this.translations.en;
    return dict[key] || key;
  }
};

document.addEventListener("DOMContentLoaded", () => {
  window.I18N.init();
});
