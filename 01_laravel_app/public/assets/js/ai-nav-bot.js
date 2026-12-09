/**
 * ICAR - National Mission on High Yielding Seeds
 * AI Navigation Assistant & Farmer Mitra (कृषि सारथी AI)
 * Intelligent Citizen Navigation & Query Resolution Engine
 */

window.AI_NAV_BOT = {
  isOpen: false,
  ttsEnabled: false,
  synth: window.speechSynthesis || null,

  // Knowledge base and routing directory
  intents: [
    {
      keywords: ["variety", "varieties", "seed", "seeds", "maize", "corn", "makka", "qpm", "sweet corn", "baby corn", "popcorn", "provitamin", "pusa vivek", "hqpm", "dmrh", "crop", "yield", "cultivar", "biofortified", "kharif", "rabi", "मक्का", "बीज", "किस्म", "फसल"],
      responseEn: "You can explore the official National Maize (Corn / मक्का) Variety Registry featuring ICAR-notified Single Cross Hybrids, Quality Protein Maize (QPM), Provitamin-A Biofortified, Sweet Corn, Baby Corn, and Popcorn cultivars with yield potential and agro-climatic recommendations.",
      responseHi: "आप आधिकारिक राष्ट्रीय मक्का किस्म डेटाबेस में भा.कृ.अनु.प. अधिसूचित एकल संकर, उच्च गुणवत्ता प्रोटीन मक्का (QPM), प्रोविटामिन-ए जैव-संवर्धित, स्वीट कॉर्न, बेबी कॉर्न एवं पॉपकॉर्न किस्मों का विवरण देख सकते हैं।",
      actionTextEn: "👉 Open Maize Variety Database (मक्का किस्म डेटाबेस खोलें)",
      actionTextHi: "👉 मक्का किस्म डेटाबेस खोलें",
      actionUrl: "/varieties"
    },
    {
      keywords: ["grievance", "complaint", "problem", "fake", "spurious", "quality", "germination", "fraud", "overcharge", "price", "substandard", "शिकायत", "समस्या", "नकली बीज", "गुणवत्ता"],
      responseEn: "If you have faced maize seed germination failure, received spurious hybrid seeds, or encountered overcharging, you can lodge an official grievance under the ICAR Citizen Charter. Standard resolution time is 15 working days.",
      responseHi: "यदि आपको मक्का बीज अंकुरण विफलता, नकली बीज या अधिक मूल्य वसूली की समस्या का सामना करना पड़ा है, तो आप भा.कृ.अनु.प. नागरिक चार्टर के तहत आधिकारिक शिकायत दर्ज कर सकते हैं।",
      actionTextEn: "👉 Lodge Farmer Grievance (शिकायत दर्ज करें)",
      actionTextHi: "👉 शिकायत दर्ज करें",
      actionUrl: "/grievance"
    },
    {
      keywords: ["stat", "stats", "statistics", "dashboard", "target", "production", "quintal", "coverage", "numbers", "data", "आंकड़े", "डैशबोर्ड", "लक्ष्य", "उत्पादन"],
      responseEn: "The National Maize Mission Dashboard provides real-time progress: 245 notified maize cultivars, 24.8 Lakh Quintals certified seed target, 34 ICAR/SAU institutes, and 731 KVK demonstration hubs across 26 maize-growing states.",
      responseHi: "राष्ट्रीय मक्का मिशन डैशबोर्ड वास्तविक प्रगति आंकड़े दर्शाता है: 245 अधिसूचित मक्का किस्में, 24.8 लाख क्विंटल प्रमाणित बीज लक्ष्य और 26 मक्का उत्पादक राज्यों में 731 केवीके।",
      actionTextEn: "👉 View Maize Mission Dashboard (मक्का आंकड़े देखें)",
      actionTextHi: "👉 सांख्यिकी डैशबोर्ड खोलें",
      actionUrl: "/dashboard"
    },
    {
      keywords: ["admin", "login", "portal", "cms", "officer", "password", "editor", "reviewer", "publisher", "edit", "update", "delete", "direct edit", "व्यवस्थापक", "लॉगिन", "पासवर्ड", "संपादित"],
      responseEn: "The dedicated Central Admin Portal provides authorized officials with direct access to edit, add, delete, and publish Maize cultivars, modify mission KPIs, and resolve grievances with ID, password, and 2FA authentication.",
      responseHi: "समर्पित केंद्रीय व्यवस्थापक पोर्टल अधिकृत अधिकारियों को मक्का किस्मों को सीधे संपादित करने, जोड़ने, हटाने, मिशन संकेतक बदलने और शिकायतों के समाधान का सीधा अधिकार प्रदान करता है।",
      actionTextEn: "👉 Go to Admin Portal Login (व्यवस्थापक पोर्टल पर जाएं)",
      actionTextHi: "👉 व्यवस्थापक लॉगिन पर जाएं",
      actionUrl: "/dashboard"
    },
    {
      keywords: ["document", "documents", "circular", "circulars", "notification", "tender", "tenders", "report", "manual", "sop", "pdf", "दस्तावेज़", "परिपत्र", "अधिसूचना", "निविदा"],
      responseEn: "Official Government of India Gazette notifications, breeder seed allocation circulars, annual reports, and active procurement tenders can be downloaded directly from the Document Repository.",
      responseHi: "आधिकारिक भारत सरकार के राजपत्र अधिसूचनाएं, प्रजनक बीज आवंटन परिपत्र, वार्षिक रिपोर्ट और निविदाएं दस्तावेज़ भंडार से सीधे डाउनलोड की जा सकती हैं।",
      actionTextEn: "👉 View Documents & Circulars (दस्तावेज़ देखें)",
      actionTextHi: "👉 दस्तावेज़ एवं परिपत्र खोलें",
      actionUrl: "/documents"
    },
    {
      keywords: ["about", "mission", "vision", "objective", "director", "dare", "icar", "governance", "who", "मिशन के बारे में", "उद्देश्य", "डेयर"],
      responseEn: "The National Mission on High Yielding Seeds is an apex flagship initiative under ICAR and DARE, Ministry of Agriculture & Farmers Welfare, dedicated to rapid breeder-to-certified seed multiplication and climate resilience.",
      responseHi: "राष्ट्रीय उच्च उपज बीज मिशन भारतीय कृषि अनुसंधान परिषद (भा.कृ.अनु.प.) और कृषि मंत्रालय के अधीन एक शीर्ष राष्ट्रीय पहल है, जो उच्च उपज और जलवायु सहनशीलता को समर्पित है।",
      actionTextEn: "👉 Learn About the Mission (मिशन के बारे में जानें)",
      actionTextHi: "👉 मिशन विवरण पढ़ें",
      actionUrl: "/about"
    },
    {
      keywords: ["policy", "policies", "privacy", "copyright", "hyperlink", "archival", "security", "cert-in", "gigw", "accessibility", "terms", "नीति", "गोपनीयता", "कॉपीराइट"],
      responseEn: "The portal adheres strictly to GIGW 3.0 and CERT-In cybersecurity standards. You can inspect all statutory policies including Accessibility Statement, Copyright, Privacy, and Content Archival policies.",
      responseHi: "यह पोर्टल जीआईजीडब्ल्यू 3.0 और सीईआरटी-इन सुरक्षा मानकों का पूर्ण अनुपालन करता है। आप सभी वैधानिक नीतियां देख सकते हैं।",
      actionTextEn: "👉 View Website Policies (वेबसाइट नीतियां देखें)",
      actionTextHi: "👉 सरकारी नीतियां देखें",
      actionUrl: "/policies"
    },
    {
      keywords: ["tag", "blue tag", "white tag", "certificate", "qr", "sathi", "verify", "genuine", "असली बीज", "प्रमाणित टैग", "टैग"],
      responseEn: "Always check the official certification tag before purchase: Azure Blue Tag indicates Certified Seed (99% purity), White Tag indicates Foundation Seed (99.5% purity). You can also scan the SATHI QR code on bags.",
      responseHi: "खरीदने से पहले हमेशा आधिकारिक प्रमाणीकरण टैग जांचें: नीला टैग प्रमाणित बीज (99% शुद्धता) और सफेद टैग आधार बीज (99.5% शुद्धता) का प्रतीक है। आप साथी (SATHI) क्यूआर कोड भी स्कैन कर सकते हैं।",
      actionTextEn: "👉 Farmer Advisory & Certification (किसान परामर्श)",
      actionTextHi: "👉 किसान परामर्श देखें",
      actionUrl: "/#farmer-heading"
    },
    {
      keywords: ["phone", "call", "helpline", "contact", "address", "kisan call centre", "फोन", "संपर्क", "हेल्पलाइन"],
      responseEn: "For immediate agricultural advisory or genuine seed availability, call the toll-free Kisan Call Centre at 1800-180-1551 (6:00 AM to 10:00 PM all 7 days) or contact ADG (Seeds), Krishi Bhavan, New Delhi.",
      responseHi: "तत्काल कृषि परामर्श हेतु टोल-फ्री किसान कॉल सेंटर 1800-180-1551 पर कॉल करें (सातों दिन सुबह 6 से रात 10 बजे तक) या कृषि भवन, नई दिल्ली स्थित बीज प्रभाग से संपर्क करें।",
      actionTextEn: "👉 View Official Contact Details (संपर्क विवरण)",
      actionTextHi: "👉 संपर्क जानकारी देखें",
      actionUrl: "/about"
    }
  ],

  init() {
    this.createWidgetDOM();
    this.bindEvents();
  },

  createWidgetDOM() {
    if (document.getElementById("ai-nav-container")) return;

    const wrapper = document.createElement("div");
    wrapper.id = "ai-nav-container";
    wrapper.className = "ai-nav-wrapper";
    wrapper.innerHTML = `
      <!-- Floating Trigger Button -->
      <button id="btn-open-ai-bot" class="ai-floating-trigger" aria-label="Open AI Navigation Assistant - कृषि सारथी AI" title="Ask AI Navigation Assistant">
        <span class="ai-bot-pulse" aria-hidden="true"></span>
        <span class="ai-bot-avatar" aria-hidden="true">🌾</span>
        <span class="ai-bot-label">Ask AI Assistant / सारथी AI</span>
      </button>

      <!-- AI Chat Modal / Drawer -->
      <div id="ai-chat-window" class="ai-chat-window" role="dialog" aria-modal="true" aria-labelledby="ai-chat-title" aria-hidden="true">
        <!-- Header -->
        <div class="ai-chat-header">
          <div class="ai-header-info">
            <span class="ai-header-icon" aria-hidden="true">🌾</span>
            <div>
              <h3 id="ai-chat-title" class="ai-header-title">Krishi Saarthi AI (कृषि सारथी)</h3>
              <span class="ai-header-subtitle">ICAR Government Navigation Assistant</span>
            </div>
          </div>
          <div class="ai-header-actions">
            <button id="btn-ai-tts" class="ai-tool-btn" aria-label="Toggle voice readout" title="Read Aloud Voice">🔊</button>
            <button id="btn-close-ai-bot" class="ai-tool-btn ai-btn-close" aria-label="Close AI assistant">&times;</button>
          </div>
        </div>

        <!-- Suggestion Chips Bar -->
        <div class="ai-chips-bar" role="toolbar" aria-label="Suggested questions">
          <button class="ai-chip" onclick="window.AI_NAV_BOT.handleQuickQuestion('seed varieties')">🌱 Seed Varieties</button>
          <button class="ai-chip" onclick="window.AI_NAV_BOT.handleQuickQuestion('mission statistics')">📊 Dashboard</button>
          <button class="ai-chip" onclick="window.AI_NAV_BOT.handleQuickQuestion('lodge grievance')">⚖️ Grievance</button>
          <button class="ai-chip" onclick="window.AI_NAV_BOT.handleQuickQuestion('admin login')">🔐 Admin Login</button>
          <button class="ai-chip" onclick="window.AI_NAV_BOT.handleQuickQuestion('latest circulars')">📑 Circulars</button>
          <button class="ai-chip" onclick="window.AI_NAV_BOT.handleQuickQuestion('seed tag verification')">🏷️ Seed Tags</button>
        </div>

        <!-- Chat History -->
        <div id="ai-messages-list" class="ai-messages-list" role="log" aria-live="polite">
          <div class="ai-msg ai-msg-bot">
            <div class="ai-bubble">
              <p><strong>Namaste! (नमस्ते!)</strong> I am <strong>Krishi Saarthi AI</strong>, your official navigation assistant for the ICAR National Mission on High Yielding Seeds.</p>
              <p style="margin-top: 6px;">How may I guide you today? You can ask in English or हिन्दी about crop varieties, statistics, grievance redressal, or government policies.</p>
            </div>
          </div>
        </div>

        <!-- Input Box -->
        <form id="ai-chat-form" class="ai-input-form">
          <input type="text" id="ai-user-query" class="ai-query-input" placeholder="Type your query... (e.g. wheat varieties, complaint, admin)" autocomplete="off">
          <button type="submit" id="btn-ai-send" class="ai-send-btn" aria-label="Send message">Send &rarr;</button>
        </form>
      </div>
    `;

    document.body.appendChild(wrapper);
  },

  bindEvents() {
    const trigger = document.getElementById("btn-open-ai-bot");
    const closeBtn = document.getElementById("btn-close-ai-bot");
    const form = document.getElementById("ai-chat-form");
    const ttsBtn = document.getElementById("btn-ai-tts");

    if (trigger) trigger.addEventListener("click", () => this.toggle());
    if (closeBtn) closeBtn.addEventListener("click", () => this.close());

    if (ttsBtn) {
      ttsBtn.addEventListener("click", () => {
        this.ttsEnabled = !this.ttsEnabled;
        ttsBtn.style.opacity = this.ttsEnabled ? "1" : "0.6";
        alert(this.ttsEnabled ? "Voice readout enabled for AI responses." : "Voice readout disabled.");
      });
    }

    if (form) {
      form.addEventListener("submit", (e) => {
        e.preventDefault();
        const input = document.getElementById("ai-user-query");
        const query = (input.value || "").trim();
        if (!query) return;

        this.processUserMessage(query);
        input.value = "";
      });
    }

    // Keyboard navigation (Escape closes bot)
    document.addEventListener("keydown", (e) => {
      if (e.key === "Escape" && this.isOpen) {
        this.close();
      }
    });
  },

  open() {
    const win = document.getElementById("ai-chat-window");
    if (win) {
      win.classList.add("active");
      win.setAttribute("aria-hidden", "false");
      this.isOpen = true;
      const input = document.getElementById("ai-user-query");
      if (input) setTimeout(() => input.focus(), 150);
    }
  },

  close() {
    const win = document.getElementById("ai-chat-window");
    if (win) {
      win.classList.remove("active");
      win.setAttribute("aria-hidden", "true");
      this.isOpen = false;
      const trigger = document.getElementById("btn-open-ai-bot");
      if (trigger) trigger.focus();
    }
  },

  toggle() {
    if (this.isOpen) {
      this.close();
    } else {
      this.open();
    }
  },

  handleQuickQuestion(text) {
    this.processUserMessage(text);
  },

  processUserMessage(text) {
    const list = document.getElementById("ai-messages-list");
    if (!list) return;

    // 1. Append user message
    const userDiv = document.createElement("div");
    userDiv.className = "ai-msg ai-msg-user";
    userDiv.innerHTML = `<div class="ai-bubble user-bubble">${this.escapeHtml(text)}</div>`;
    list.appendChild(userDiv);
    list.scrollTop = list.scrollHeight;

    // 2. Generate response with typing indicator simulation
    const typingDiv = document.createElement("div");
    typingDiv.className = "ai-msg ai-msg-bot";
    typingDiv.innerHTML = `<div class="ai-bubble text-muted" style="font-style: italic;">Thinking / विचार कर रहा है...</div>`;
    list.appendChild(typingDiv);
    list.scrollTop = list.scrollHeight;

    setTimeout(() => {
      typingDiv.remove();
      const match = this.matchIntent(text);
      this.appendBotResponse(match);
    }, 400);
  },

  matchIntent(query) {
    const q = query.toLowerCase();
    const isHindi = /[\u0900-\u097F]/.test(query) || (window.I18N && window.I18N.currentLang === "hi");

    for (const item of this.intents) {
      for (const kw of item.keywords) {
        if (q.includes(kw.toLowerCase())) {
          return {
            text: isHindi ? item.responseHi : item.responseEn,
            actionText: isHindi ? item.actionTextHi : item.actionTextEn,
            actionUrl: item.actionUrl
          };
        }
      }
    }

    // Default fallback
    return {
      text: isHindi
        ? "मैं आपकी सहायता हेतु उपलब्ध हूँ। आप मुझसे उच्च उपज किस्मों, सांख्यिकी डैशबोर्ड, किसान शिकायत, परिपत्र या व्यवस्थापक लॉगिन के बारे में पूछ सकते हैं।"
        : "I can guide you anywhere on this portal. Try asking about high-yielding seed varieties, public dashboard statistics, farmer grievance redressal, official circulars, or admin portal login.",
      actionText: isHindi ? "👉 पोर्टल मुखपृष्ठ देखें" : "👉 Explore Portal Home",
      actionUrl: "/"
    };
  },

  appendBotResponse(match) {
    const list = document.getElementById("ai-messages-list");
    if (!list) return;

    const botDiv = document.createElement("div");
    botDiv.className = "ai-msg ai-msg-bot";
    botDiv.innerHTML = `
      <div class="ai-bubble">
        <p>${match.text}</p>
        <div style="margin-top: 10px;">
          <a href="${match.actionUrl}" class="ai-nav-btn">${match.actionText}</a>
        </div>
      </div>
    `;
    list.appendChild(botDiv);
    list.scrollTop = list.scrollHeight;

    if (this.ttsEnabled && this.synth) {
      this.synth.cancel();
      const utterance = new SpeechSynthesisUtterance(match.text);
      utterance.rate = 1.0;
      this.synth.speak(utterance);
    }
  },

  escapeHtml(str) {
    if (!str) return "";
    return String(str)
      .replace(/&/g, "&amp;")
      .replace(/</g, "&lt;")
      .replace(/>/g, "&gt;")
      .replace(/"/g, "&quot;")
      .replace(/'/g, "&#039;");
  }
};

document.addEventListener("DOMContentLoaded", () => {
  window.AI_NAV_BOT.init();
});

/* =========================================================
   DRAG-TO-MOVE — FAB trigger + chat window
   Works with mouse and touch
   ========================================================= */
(function initAIDrag() {

  function makeDraggable(el, handleEl) {
    var isDragging = false, hasMoved = false;
    var startX, startY, startLeft, startTop, startRight, startBottom;

    function getPos() {
      var rect = el.getBoundingClientRect();
      return { left: rect.left, top: rect.top };
    }

    function onStart(cx, cy) {
      isDragging = true;
      hasMoved = false;
      var pos = getPos();
      startX = cx;
      startY = cy;
      startLeft = pos.left;
      startTop = pos.top;
      // Switch to top/left positioning
      el.style.right = 'auto';
      el.style.bottom = 'auto';
      el.style.left = startLeft + 'px';
      el.style.top  = startTop + 'px';
      el.style.transition = 'none';
      document.body.style.userSelect = 'none';
    }

    function onMove(cx, cy) {
      if (!isDragging) return;
      var dx = cx - startX;
      var dy = cy - startY;
      if (Math.abs(dx) > 3 || Math.abs(dy) > 3) hasMoved = true;
      var newLeft = startLeft + dx;
      var newTop  = startTop  + dy;
      // Clamp within viewport
      newLeft = Math.max(0, Math.min(window.innerWidth  - el.offsetWidth,  newLeft));
      newTop  = Math.max(0, Math.min(window.innerHeight - el.offsetHeight, newTop));
      el.style.left = newLeft + 'px';
      el.style.top  = newTop  + 'px';
    }

    function onEnd() {
      if (!isDragging) return;
      isDragging = false;
      el.style.transition = '';
      document.body.style.userSelect = '';
    }

    // Mouse
    handleEl.addEventListener('mousedown', function(e) {
      onStart(e.clientX, e.clientY);
      e.preventDefault();
    });
    document.addEventListener('mousemove', function(e) { onMove(e.clientX, e.clientY); });
    document.addEventListener('mouseup',   function()  { onEnd(); });

    // Touch
    handleEl.addEventListener('touchstart', function(e) {
      var t = e.touches[0];
      onStart(t.clientX, t.clientY);
    }, { passive: true });
    document.addEventListener('touchmove', function(e) {
      if (!isDragging) return;
      var t = e.touches[0];
      onMove(t.clientX, t.clientY);
      e.preventDefault();
    }, { passive: false });
    document.addEventListener('touchend', function() { onEnd(); });

    // Return whether last mousedown was a drag (suppress click if so)
    el._wasDragged = function() { return hasMoved; };
  }

  function tryInit() {
    var fab    = document.getElementById('btn-open-ai-bot');
    var window_ = document.getElementById('ai-chat-window');
    var header = window_ ? window_.querySelector('.ai-chat-header') : null;

    if (fab) {
      makeDraggable(fab, fab);
      // Suppress toggle click if user dragged the FAB
      var origClick = fab.onclick;
      fab.addEventListener('click', function(e) {
        if (fab._wasDragged && fab._wasDragged()) {
          e.stopImmediatePropagation();
        }
      }, true);
    }

    if (window_ && header) {
      makeDraggable(window_, header);
    }
  }

  // Run after bot injects DOM
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', function() { setTimeout(tryInit, 400); });
  } else {
    setTimeout(tryInit, 400);
  }
})();