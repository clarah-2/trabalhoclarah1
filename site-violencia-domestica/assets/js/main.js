// =============================================
// SITE VIOLÊNCIA DOMÉSTICA - JavaScript
// =============================================

document.addEventListener('DOMContentLoaded', () => {

  // ── NAVBAR SCROLL ──
  const navbar = document.querySelector('.navbar');
  window.addEventListener('scroll', () => {
    navbar?.classList.toggle('scrolled', window.scrollY > 50);
  });

  // ── MENU HAMBURGER ──
  const hamburguer = document.querySelector('.hamburger');
  const navLinks   = document.querySelector('.nav-links');
  hamburguer?.addEventListener('click', () => {
    navLinks.classList.toggle('aberto');
  });

  // ── MARCAR LINK ATIVO ──
  const paginaAtual = window.location.pathname.split('/').pop() || 'index.php';
  document.querySelectorAll('.nav-links a').forEach(a => {
    if (a.getAttribute('href') === paginaAtual) a.classList.add('ativo');
  });

  // ── ANIMAÇÃO AO ROLAR ──
  const observador = new IntersectionObserver((entries) => {
    entries.forEach((e, i) => {
      if (e.isIntersecting) {
        setTimeout(() => e.target.classList.add('visivel'), i * 100);
        observador.unobserve(e.target);
      }
    });
  }, { threshold: 0.1 });

  document.querySelectorAll('.animar-entrada').forEach(el => observador.observe(el));

  // ── TABS ──
  document.querySelectorAll('.tab-btn').forEach(btn => {
    btn.addEventListener('click', () => {
      const grupo = btn.closest('.tabs-wrapper');
      if (!grupo) return;
      grupo.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('ativo'));
      grupo.querySelectorAll('.tab-content').forEach(c => c.classList.remove('ativo'));
      btn.classList.add('ativo');
      const alvo = grupo.querySelector(`#${btn.dataset.tab}`);
      alvo?.classList.add('ativo');
    });
  });

  // ── ACCORDION ──
  document.querySelectorAll('.accordion-btn').forEach(btn => {
    btn.addEventListener('click', () => {
      const item     = btn.closest('.accordion-item');
      const conteudo = item.querySelector('.accordion-conteudo');
      const inner    = item.querySelector('.accordion-conteudo-inner');
      const aberto   = btn.classList.contains('ativo');

      // Fecha todos
      document.querySelectorAll('.accordion-btn').forEach(b => {
        b.classList.remove('ativo');
        const c = b.closest('.accordion-item').querySelector('.accordion-conteudo');
        if (c) c.style.maxHeight = '0';
      });

      // Abre o clicado (se estava fechado)
      if (!aberto) {
        btn.classList.add('ativo');
        conteudo.style.maxHeight = inner.offsetHeight + 'px';
      }
    });
  });

  // ── MODAL ──
  window.abrirModal = function(id) {
    const overlay = document.getElementById(id);
    if (overlay) {
      overlay.classList.add('visivel');
      document.body.style.overflow = 'hidden';
    }
  };

  window.fecharModal = function(id) {
    const overlay = document.getElementById(id);
    if (overlay) {
      overlay.classList.remove('visivel');
      document.body.style.overflow = '';
    }
  };

  document.querySelectorAll('.modal-overlay').forEach(overlay => {
    overlay.addEventListener('click', e => {
      if (e.target === overlay) window.fecharModal(overlay.id);
    });
  });

  // ── TOAST ──
  window.mostrarToast = function(msg, duracao = 3500) {
    let toast = document.querySelector('.toast');
    if (!toast) {
      toast = document.createElement('div');
      toast.className = 'toast';
      document.body.appendChild(toast);
    }
    toast.textContent = msg;
    toast.classList.add('visivel');
    setTimeout(() => toast.classList.remove('visivel'), duracao);
  };

  // ── BOTÃO SAIR RÁPIDO ──
  const btnSair = document.querySelector('.btn-sair-rapido');
  btnSair?.addEventListener('click', () => {
    window.location.replace('https://www.google.com.br');
  });

  // ── ALERTA EMERGÊNCIA ──
  setTimeout(() => {
    const alerta = document.querySelector('.alerta-emergencia');
    alerta?.classList.add('visivel');
  }, 4000);

  const btnFecharAlerta = document.querySelector('.alerta-fechar');
  btnFecharAlerta?.addEventListener('click', () => {
    document.querySelector('.alerta-emergencia')?.classList.remove('visivel');
  });

  // ── CONTADOR ANIMADO ──
  function animarContador(el) {
    const alvo     = parseInt(el.dataset.alvo);
    const duracao  = 2000;
    const passo    = alvo / (duracao / 16);
    let atual      = 0;
    const interval = setInterval(() => {
      atual = Math.min(atual + passo, alvo);
      el.textContent = Math.floor(atual).toLocaleString('pt-BR') + (el.dataset.sufixo || '');
      if (atual >= alvo) clearInterval(interval);
    }, 16);
  }

  const obsContador = new IntersectionObserver((entries) => {
    entries.forEach(e => {
      if (e.isIntersecting) {
        animarContador(e.target);
        obsContador.unobserve(e.target);
      }
    });
  }, { threshold: 0.5 });

  document.querySelectorAll('[data-alvo]').forEach(el => obsContador.observe(el));

  // ── SCROLL SUAVE PARA ÂNCORAS ──
  document.querySelectorAll('a[href^="#"]').forEach(a => {
    a.addEventListener('click', e => {
      const alvo = document.querySelector(a.getAttribute('href'));
      if (alvo) {
        e.preventDefault();
        alvo.scrollIntoView({ behavior: 'smooth', block: 'start' });
      }
    });
  });

});

// =============================================
// QUIZ DE AUTOAVALIAÇÃO
// =============================================
const QuizManager = (() => {
  const perguntas = [
    {
      texto: "Seu parceiro/a te impede de sair de casa, ver amigos ou família?",
      peso:  3
    },
    {
      texto: "Você sente medo de expressar sua opinião em casa?",
      peso:  3
    },
    {
      texto: "Seu parceiro/a te humilha, chama de apelidos ofensivos ou te envergonha?",
      peso:  3
    },
    {
      texto: "Você já foi empurrada, batida, jogada contra a parede ou fisicamente agredida?",
      peso:  5
    },
    {
      texto: "Seu parceiro/a controla seu dinheiro, impede você de trabalhar ou te mantém em dependência financeira?",
      peso:  3
    },
    {
      texto: "Você foi forçada a ter relações sexuais ou praticar atos que não queria?",
      peso:  5
    },
    {
      texto: "Seu parceiro/a monitora seu celular, redes sociais ou mensagens sem sua permissão?",
      peso:  2
    },
    {
      texto: "Você já se sentiu ameaçada ou acredita que seu parceiro/a pode te machucar?",
      peso:  4
    },
    {
      texto: "Seu parceiro/a já ameaçou seus filhos, animais de estimação ou pessoas que você ama?",
      peso:  5
    },
    {
      texto: "Você já deixou de denunciar a violência com medo de represálias?",
      peso:  3
    }
  ];

  let perguntaAtual = 0;
  let pontuacao     = 0;

  function iniciar() {
    perguntaAtual = 0;
    pontuacao     = 0;
    document.getElementById('resultado-quiz')?.classList.remove('visivel');
    document.getElementById('quiz-perguntas')?.style.setProperty('display', 'block');
    renderizar();
  }

  function renderizar() {
    const pergunta = perguntas[perguntaAtual];
    if (!pergunta) return;

    const pct = ((perguntaAtual) / perguntas.length) * 100;
    document.querySelector('.progress-fill').style.width = pct + '%';
    document.querySelector('.quiz-num').textContent = `${perguntaAtual + 1} de ${perguntas.length}`;
    document.querySelector('.quiz-pergunta').textContent = pergunta.texto;

    const opcoes = document.querySelector('.quiz-opcoes');
    opcoes.innerHTML = `
      <button class="opcao-btn" onclick="QuizManager.responder(true)">✅ Sim, isso acontece comigo</button>
      <button class="opcao-btn" onclick="QuizManager.responder(false)">❌ Não, isso não acontece</button>
      <button class="opcao-btn" onclick="QuizManager.responder('as-vezes')">⚠️ Às vezes / Não tenho certeza</button>
    `;
  }

  function responder(resposta) {
    const pergunta = perguntas[perguntaAtual];
    if (resposta === true)        pontuacao += pergunta.peso;
    else if (resposta === 'as-vezes') pontuacao += Math.ceil(pergunta.peso / 2);

    perguntaAtual++;
    if (perguntaAtual < perguntas.length) {
      renderizar();
    } else {
      mostrarResultado();
    }
  }

  function mostrarResultado() {
    document.getElementById('quiz-perguntas').style.display = 'none';
    const resultadoEl = document.getElementById('resultado-quiz');
    resultadoEl.classList.add('visivel');

    const maxPontos = perguntas.reduce((s, p) => s + p.peso, 0);
    const pct = (pontuacao / maxPontos) * 100;

    let nivel, classe, msg, orientacao;

    if (pct <= 15) {
      nivel      = '🟢 Baixo risco';
      classe     = 'nivel-baixo';
      msg        = 'Seu resultado indica poucas situações de risco.';
      orientacao = 'Mesmo assim, fique atenta a comportamentos controladores. Violência pode começar de forma sutil.';
    } else if (pct <= 35) {
      nivel      = '🟡 Risco moderado';
      classe     = 'nivel-medio';
      msg        = 'Há alguns sinais de alerta em seu relacionamento.';
      orientacao = 'Converse com alguém de confiança. Busque orientação no CRAS ou ligue 180 para conversar com especialistas.';
    } else if (pct <= 60) {
      nivel      = '🟠 Risco alto';
      classe     = 'nivel-alto';
      msg        = 'Sua situação apresenta vários sinais graves de violência doméstica.';
      orientacao = 'Por favor, busque ajuda imediatamente. Ligue para a Central de Atendimento à Mulher: 180 (gratuito, 24h).';
    } else {
      nivel      = '🔴 Situação crítica';
      classe     = 'nivel-critico';
      msg        = 'Você está em uma situação de alto risco. Sua segurança é prioridade.';
      orientacao = 'LIGUE AGORA para o 190 (Polícia) ou 180 (Central da Mulher). Se possível, vá para um local seguro.';
    }

    resultadoEl.innerHTML = `
      <div class="resultado-nivel ${classe}">${nivel}</div>
      <p style="font-size:1.1rem;font-weight:600;margin-bottom:0.8rem;color:#3d1260">${msg}</p>
      <p style="color:#6c757d;margin-bottom:2rem">${orientacao}</p>
      <div style="display:flex;gap:1rem;justify-content:center;flex-wrap:wrap">
        <a href="ajuda.php" class="btn btn-perigo btn-lg">📞 Buscar Ajuda Agora</a>
        <button class="btn btn-roxo" onclick="QuizManager.iniciar()">🔄 Refazer o Quiz</button>
      </div>
      ${pct > 35 ? `
        <div style="margin-top:2rem;padding:1rem;background:#fdecea;border-radius:12px;border-left:4px solid #e74c3c">
          <strong style="color:#c0392b">⚡ Número de emergência:</strong>
          <div style="font-size:2rem;font-weight:800;color:#c0392b;margin-top:0.3rem">180</div>
          <div style="font-size:0.85rem;color:#6c757d">Central de Atendimento à Mulher · Gratuito · 24h</div>
        </div>
      ` : ''}
    `;

    // Salvar resultado no servidor
    fetch('processar/salvar_quiz.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ pontuacao, nivel })
    }).catch(() => {});
  }

  return { iniciar, responder };
})();

// =============================================
// FORMULÁRIO DE DEPOIMENTO (via AJAX)
// =============================================
const FormDepoimento = (() => {
  function inicializar() {
    const form = document.getElementById('form-depoimento');
    if (!form) return;

    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      const btnEnviar = form.querySelector('[type="submit"]');
      btnEnviar.disabled    = true;
      btnEnviar.textContent = '⏳ Enviando...';

      try {
        const dados = Object.fromEntries(new FormData(form));
        const res   = await fetch('processar/salvar_depoimento.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body:    JSON.stringify(dados)
        });

        const json = await res.json();

        if (json.sucesso) {
          window.mostrarToast('✅ Depoimento enviado! Obrigada pela coragem.');
          form.reset();
          document.getElementById('sucesso-depoimento')?.classList.remove('hidden');
        } else {
          window.mostrarToast('❌ Erro: ' + (json.erro || 'Tente novamente.'));
        }
      } catch {
        window.mostrarToast('❌ Erro de conexão. Verifique o servidor.');
      } finally {
        btnEnviar.disabled    = false;
        btnEnviar.textContent = '💜 Enviar meu depoimento';
      }
    });
  }

  return { inicializar };
})();

// =============================================
// FORMULÁRIO DE PEDIDO DE AJUDA (via AJAX)
// =============================================
const FormAjuda = (() => {
  function inicializar() {
    const form = document.getElementById('form-ajuda');
    if (!form) return;

    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      const btnEnviar = form.querySelector('[type="submit"]');
      btnEnviar.disabled    = true;
      btnEnviar.textContent = '⏳ Enviando...';

      try {
        const dados = {};
        new FormData(form).forEach((valor, chave) => {
          if (dados[chave]) {
            if (!Array.isArray(dados[chave])) dados[chave] = [dados[chave]];
            dados[chave].push(valor);
          } else {
            dados[chave] = valor;
          }
        });

        const res  = await fetch('processar/salvar_ajuda.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body:    JSON.stringify(dados)
        });

        const json = await res.json();

        if (json.sucesso) {
          window.mostrarToast('✅ Pedido enviado com segurança.');
          form.reset();
          abrirModal('modal-sucesso-ajuda');
        } else {
          window.mostrarToast('❌ Erro: ' + (json.erro || 'Tente novamente.'));
        }
      } catch {
        window.mostrarToast('❌ Erro de conexão. Verifique o servidor.');
      } finally {
        btnEnviar.disabled    = false;
        btnEnviar.textContent = '💜 Quero ajuda';
      }
    });
  }

  return { inicializar };
})();

// Inicializa tudo
document.addEventListener('DOMContentLoaded', () => {
  FormDepoimento.inicializar();
  FormAjuda.inicializar();
});
