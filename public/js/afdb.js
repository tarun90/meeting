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

  /* ── RENDER ── */
  function render() {
    const container = document.getElementById('qa-container');
    if (!container) return;

    if (currentQ >= mcqData.length) {
      container.innerHTML = `
        <div class="thankyou-box">
          <h2>Challenge Complete!</h2>
          <p>Thank you for participating.</p>
          <button onclick="AfdbQA.restart()">Restart</button>
        </div>`;
      return;
    }

    const q = mcqData[currentQ];

    container.innerHTML = `
      <h3>Question ${currentQ + 1}</h3>
      <p>${q.q}</p>
      <div>
        ${q.options.map((o, i) => `
          <button onclick="AfdbQA.select(${i})" id="opt-${i}">
            ${o}
          </button>
        `).join('')}
      </div>
      <br>
      <button id="submitBtn" onclick="AfdbQA.submit()" disabled>
        ${currentQ < mcqData.length - 1 ? 'Next' : 'Finish'}
      </button>
    `;

    selectedOption = -1;
    answered = false;
  }

  /* ── LOAD PARTICIPANT ── */
  function loadParticipant() {
    if (participant) return participant;

    const raw = localStorage.getItem(profileStorageKey);
    if (!raw) return null;

    try {
      const parsed = JSON.parse(raw);
      if (parsed?.name && parsed?.email) {
        participant = parsed;
        return participant;
      }
    } catch (e) {
      localStorage.removeItem(profileStorageKey);
    }

    return null;
  }

  /* ── SAVE PARTICIPANT ── */
  function saveParticipant(name, email, organisation) {
    participant = { name, email, organisation };
    localStorage.setItem(profileStorageKey, JSON.stringify(participant));
  }

  /* ── API CALL ── */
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
    }).catch(() => {});
  }

  /* ── SELECT OPTION ── */
  function select(i) {
    if (answered) return;

    selectedOption = i;

    document.querySelectorAll('button[id^="opt-"]').forEach((btn, idx) => {
      btn.style.background = idx === i ? '#ddd' : '';
    });

    document.getElementById('submitBtn').disabled = false;
  }

  /* ── SUBMIT ── */
  function submit() {
    if (selectedOption === -1) return;

    const savedProfile = loadParticipant();

    // 👉 FIRST QUESTION ONLY → ASK FORM
    if (!savedProfile && currentQ === 0) {
      document.getElementById('form-overlay').style.display = 'block';
      return;
    }

    // 👉 AFTER FIRST → AUTO SUBMIT
    postAnswer(savedProfile);
    next();
  }

  /* ── NEXT ── */
  function next() {
    currentQ++;
    render();
  }

  /* ── FORM SUBMIT ── */
  function submitForm() {
    const name = document.getElementById('form-name').value.trim();
    const email = document.getElementById('form-email').value.trim();
    const org = document.getElementById('form-org').value.trim();

    if (!name || !email) {
      alert('Enter name & email');
      return;
    }

    saveParticipant(name, email, org);
    document.getElementById('form-overlay').style.display = 'none';

    postAnswer(participant);
    next();
  }

  function closeForm() {
    const overlay = document.getElementById('form-overlay');
    if (overlay) overlay.style.display = 'none';
  }

  function cancelForm() {
    closeForm();
  }

  function restart() {
    currentQ = 0;
    render();
  }

  return {
    render,
    select,
    submit,
    submitForm,
    closeForm,
    cancelForm,
    restart
  };

})();

/* ── INIT ── */
if (document.getElementById('qa-container')) {
  AfdbQA.render();
}