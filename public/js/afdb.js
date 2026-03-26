/* ============================================================
   AFDB Annual Meeting 2026 — Main JavaScript
   ============================================================ */

document.addEventListener('DOMContentLoaded', () => {

  // ── MOBILE NAV TOGGLE ──
  const toggle = document.getElementById('nav-mobile-toggle');
  const navLinks = document.getElementById('nav-links-wrap');
  if (toggle && navLinks) {
    toggle.addEventListener('click', () => {
      navLinks.classList.toggle('open');
    });
  }

  // ── AUTO-DISMISS FLASH MESSAGES ──
  document.querySelectorAll('.flash').forEach(el => {
    setTimeout(() => {
      el.style.transition = 'opacity 0.5s';
      el.style.opacity = '0';
      setTimeout(() => el.remove(), 500);
    }, 4000);
  });

  // ── SCROLL FADE-UP ──
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(e => {
      if (e.isIntersecting) {
        e.target.classList.add('fade-up');
        observer.unobserve(e.target);
      }
    });
  }, { threshold: 0.1 });

  document.querySelectorAll('.animate-on-scroll').forEach(el => observer.observe(el));

  // ── BAR CHART ANIMATION ──
  const barObserver = new IntersectionObserver((entries) => {
    entries.forEach(e => {
      if (e.isIntersecting) {
        e.target.querySelectorAll('.chart-bar-fill').forEach(bar => {
          const target = bar.dataset.width || bar.style.width;
          bar.style.width = '0';
          setTimeout(() => { bar.style.width = target; }, 100);
        });
        barObserver.unobserve(e.target);
      }
    });
  }, { threshold: 0.3 });
  document.querySelectorAll('.chart-bar-wrap').forEach(el => barObserver.observe(el));

});

/* ── Q&A KNOWLEDGE CHALLENGE ── */
window.AfdbQA = (function () {
  let currentQ = 0;
  let selectedOption = -1;
  let answered = false;
  let participant = null;
  const profileStorageKey = 'afdb_qa_participant';

  const mcqData = [
    {
      q: 'In what year was the African Development Bank (AfDB) officially founded?',
      options: ['1960', '1963', '1964', '1968'],
      answer: 2
    },
    {
      q: 'How many total member countries does the African Development Bank Group have?',
      options: ['54 countries', '67 countries', '81 countries', '92 countries'],
      answer: 2
    },
    {
      q: "What is Africa's estimated annual infrastructure financing gap?",
      options: ['$30 billion', '$68 billion', '$100 billion', '$150 billion'],
      answer: 2
    },
    {
      q: 'The AfCFTA (African Continental Free Trade Area) was officially launched in which year?',
      options: ['2015', '2018', '2019', '2021'],
      answer: 2
    },
    {
      q: 'Where is the African Development Bank Group headquarters located?',
      options: ['Nairobi, Kenya', "Abidjan, Côte d'Ivoire", 'Addis Ababa, Ethiopia', 'Lagos, Nigeria'],
      answer: 1
    }
  ];

  function render() {
    const container = document.getElementById('qa-container');
    if (!container) return;

    if (currentQ >= mcqData.length) {
      container.innerHTML = `
        <div class="thankyou-box">
          <div class="thankyou-icon">🏆</div>
          <div class="thankyou-title">Challenge Complete!</div>
          <p class="thankyou-text">Thank you for participating in the AFDB 2026 Knowledge Challenge.<br>Your responses have been recorded successfully.</p>
          <button class="btn-primary mt-2" onclick="AfdbQA.restart()">Restart Challenge</button>
        </div>`;
      return;
    }

    const q = mcqData[currentQ];
    const letters = ['A', 'B', 'C', 'D'];
    const pct = Math.round((currentQ / mcqData.length) * 100);

    container.innerHTML = `
      <div class="qa-progress">
        <div style="display:flex;justify-content:space-between;margin-bottom:8px;">
          <span style="font-size:13px;color:var(--text-muted)">Question ${currentQ + 1} of ${mcqData.length}</span>
          <span style="font-size:13px;color:var(--gold)">${pct}% complete</span>
        </div>
        <div class="qa-progress-bar"><div class="qa-progress-fill" style="width:${pct}%"></div></div>
      </div>
      <div class="qa-question">${q.q}</div>
      <div class="qa-options" id="qa-options">
        ${q.options.map((o, i) => `
          <button class="qa-option" onclick="AfdbQA.select(${i})" id="opt-${i}">
            <div class="option-letter">${letters[i]}</div>
            ${o}
          </button>`).join('')}
      </div>
      <div style="display:flex;gap:1rem;align-items:center">
        <button class="qa-btn" id="qa-submit-btn" onclick="AfdbQA.submit()" disabled>
          ${currentQ < mcqData.length - 1 ? 'Submit & Next →' : 'Submit Final Answer'}
        </button>
        <span id="qa-hint" style="font-size:13px;color:var(--text-muted)">Select an option to continue</span>
      </div>`;

    answered = false;
    selectedOption = -1;
  }

  function loadParticipant() {
    if (participant) return participant;

    try {
      const raw = localStorage.getItem(profileStorageKey);
      if (!raw) return null;
      const parsed = JSON.parse(raw);
      if (parsed && parsed.name && parsed.email) {
        participant = {
          name: String(parsed.name).trim(),
          email: String(parsed.email).trim(),
          organisation: String(parsed.organisation || '').trim()
        };
        return participant;
      }
    } catch (_) {
      // Ignore invalid localStorage content and continue without profile.
    }

    return null;
  }

  function saveParticipant(name, email, organisation) {
    participant = { name, email, organisation };
    try {
      localStorage.setItem(profileStorageKey, JSON.stringify(participant));
    } catch (_) {
      // Continue even if storage is blocked.
    }
  }

  function clearParticipant() {
    participant = null;
    try {
      localStorage.removeItem(profileStorageKey);
    } catch (_) {
      // Ignore storage removal errors.
    }

    const nameInput = document.getElementById('form-name');
    const emailInput = document.getElementById('form-email');
    const orgInput = document.getElementById('form-org');
    if (nameInput) nameInput.value = '';
    if (emailInput) emailInput.value = '';
    if (orgInput) orgInput.value = '';
  }

  function postAnswer(profile) {
    fetch('/qa/submit', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
      },
      body: JSON.stringify({
        name: profile.name,
        email: profile.email,
        organisation: profile.organisation || '',
        question_index: currentQ,
        selected_option: selectedOption,
        correct: selectedOption === mcqData[currentQ].answer
      })
    }).catch(() => {/* silently fail for demo */});
  }

  function proceedToNextQuestion() {
    closeForm();
    currentQ++;
    if (currentQ >= mcqData.length) {
      clearParticipant();
    }
    render();
  }

  function select(i) {
    if (answered) return;
    selectedOption = i;
    document.querySelectorAll('.qa-option').forEach((el, idx) => {
      el.classList.toggle('selected', idx === i);
    });
    const btn = document.getElementById('qa-submit-btn');
    if (btn) btn.disabled = false;
    const hint = document.getElementById('qa-hint');
    if (hint) hint.style.display = 'none';
  }

  function submit() {
    if (selectedOption === -1) return;
    const q = mcqData[currentQ];
    answered = true;

    document.querySelectorAll('.qa-option').forEach((el, i) => {
      el.onclick = null;
      if (i === q.answer) el.classList.add('correct');
      else if (i === selectedOption && selectedOption !== q.answer) el.classList.add('wrong');
    });

    const savedProfile = loadParticipant();
    if (savedProfile) {
      postAnswer(savedProfile);
      proceedToNextQuestion();
      return;
    }

    // Show register form modal only when participant details are not yet known.
    document.getElementById('form-overlay').classList.add('show');
  }

  function submitForm() {
    const name  = document.getElementById('form-name').value.trim();
    const email = document.getElementById('form-email').value.trim();
    if (!name || !email) { alert('Please fill in your name and email.'); return; }

    const org = document.getElementById('form-org') ? document.getElementById('form-org').value.trim() : '';
    saveParticipant(name, email, org);
    postAnswer(participant);
    proceedToNextQuestion();
  }

  function closeForm() {
    document.getElementById('form-overlay').classList.remove('show');
  }

  function restart() {
    currentQ = 0;
    selectedOption = -1;
    answered = false;
    render();
  }

  return { render, select, submit, submitForm, closeForm, restart };
})();

// Auto-init Q&A if on that page
if (document.getElementById('qa-container')) {
  AfdbQA.render();
}
