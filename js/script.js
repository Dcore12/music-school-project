window.addEventListener('load', () => {
  /* CARROSSEL DE IMAGENS (Scroll Automático) */
  const carousel = document.querySelector('.carousel')
  if (carousel) {
    let scrollAmount = 0
    const scrollStep = 400

    setInterval(() => {
      carousel.scrollBy({ left: scrollStep, behavior: 'smooth' })
      scrollAmount += scrollStep
      if (scrollAmount >= carousel.scrollWidth - carousel.clientWidth) {
        scrollAmount = 0
        carousel.scrollTo({ left: 0, behavior: 'smooth' })
      }
    }, 4000)
  }

  /* LIGHTBOX PARA PROFESSORES */
  window.openLightbox = (id) => {
    const professorData = {
      prof1: {
        nome: 'Sara Megre',
        instrumento: 'Professora de Canto',
        imagem: 'imagens/professores/Sara-Megre-768x960.png.webp',
      },
      prof2: {
        nome: 'Renata Marinho',
        instrumento: 'Professora de Canto',
        imagem: 'imagens/professores/renata_marinho-768x960.webp',
      },
      prof3: {
        nome: 'Vanessa Ferreira',
        instrumento: 'Professora de Canto',
        imagem: 'imagens/professores/VanessaFerreira-768x960.jpg.webp',
      },
      prof4: {
        nome: 'João Taquelim',
        instrumento: 'Professor de Piano',
        imagem: 'imagens/professores/joaotaquelim-768x960.jpg.webp',
      },
      prof5: {
        nome: 'Francisco Nilo',
        instrumento: 'Professor de Produção Musical',
        imagem: 'imagens/professores/francisconilo-768x960.jpg',
      },
    }

    const prof = professorData[id]
    if (!prof) return
    const html = `
      <div id="lightbox" style="
        position: fixed; top: 0; left: 0; right: 0; bottom: 0;
        background: rgba(0,0,0,0.8); display: flex;
        align-items: center; justify-content: center; z-index: 9999;">
        <div style="background: white; padding: 2rem; border-radius: 8px; text-align: center; max-width: 320px;">
          <img src="${prof.imagem}" style="width: 100%; border-radius: 8px;" alt="${prof.nome}">
          <h3>${prof.nome}</h3>
          <p class="prof">${prof.instrumento}</p>
          <button onclick="closeLightbox()" style="margin-top: 1rem; background: #3d3d3d; font-family: 'Montserrat'; color: white; border: none; padding: 0.5rem 1rem; border-radius: 10px; cursor: pointer;">Fechar</button>
        </div>
      </div>
    `
    document.body.insertAdjacentHTML('beforeend', html)
  }

  window.closeLightbox = () => {
    const lb = document.getElementById('lightbox')
    if (lb) lb.remove()
  }

  /* ANIMAÇÃO AO FAZER SCROLL (Fade-In) */
  const sections = document.querySelectorAll('section')
  const observer = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.style.opacity = 1
          entry.target.style.transform = 'translateY(0)'
        }
      })
    },
    { threshold: 0.1 }
  )

  sections.forEach((sec) => {
    sec.style.opacity = 0
    sec.style.transform = 'translateY(30px)'
    sec.style.transition = 'all 0.6s ease'
    observer.observe(sec)
  })

  /* ONDAS DINÂMICAS PARA CANVAS */
  function createWave(canvasId, waveType, color, amplitude = 20) {
    const canvas = document.getElementById(canvasId)
    if (!canvas) return
    const ctx = canvas.getContext('2d')

    canvas.width = window.innerWidth
    let offset = 0

    function draw() {
      const width = canvas.width
      const height = canvas.height
      ctx.clearRect(0, 0, width, height)
      ctx.beginPath()
      ctx.moveTo(0, height / 2)
      ctx.strokeStyle = color
      ctx.lineWidth = 2

      for (let x = 0; x < width; x++) {
        let y = height / 2
        if (waveType === 'signal') {
          y += amplitude * Math.sin((x + offset) * 0.02)
        } else if (waveType === 'am') {
          const carrier = Math.sin((x + offset) * 0.2)
          const modulator = Math.sin((x + offset) * 0.01)
          y += amplitude * modulator * carrier
        } else if (waveType === 'fm') {
          const modFreq = 0.05 + 0.03 * Math.sin((x + offset) * 0.005)
          y += amplitude * Math.sin((x + offset) * modFreq)
        }
        ctx.lineTo(x, y)
      }
      ctx.stroke()
      offset += 1
      requestAnimationFrame(draw)
    }

    draw()
  }

  createWave('wave-sobre', 'signal', '#fad092')
  createWave('wave-aulas', 'am', '#fad092')
  createWave('wave-workshops', 'fm', '#fad092')

  window.addEventListener('resize', () => {
    document.querySelectorAll('.wave-canvas').forEach((canvas) => {
      canvas.width = window.innerWidth
    })
  })

  /* NOTAS MUSICAIS PARA wave-home */
  const canvasHome = document.getElementById('wave-home')
  if (canvasHome) {
    const ctx = canvasHome.getContext('2d')
    let notes = []
    const noteSymbols = ['\u266A', '\u266B', '\u266C', '\u2669'] // ♪ ♫ ♬ ♩

    function resizeCanvas() {
      canvasHome.width = window.innerWidth
    }
    resizeCanvas()
    window.addEventListener('resize', resizeCanvas)

    function createNote() {
      return {
        x: canvasHome.width + Math.random() * 100,
        y: Math.random() * canvasHome.height,
        speed: 1 + Math.random() * 2,
        size: 16 + Math.random() * 20,
        symbol: noteSymbols[Math.floor(Math.random() * noteSymbols.length)],
        opacity: 0.3 + Math.random() * 0.7,
      }
    }

    for (let i = 0; i < 30; i++) notes.push(createNote())

    function drawNotes() {
      ctx.clearRect(0, 0, canvasHome.width, canvasHome.height)
      notes.forEach((note, index) => {
        ctx.font = `${note.size}px Arial`
        ctx.fillStyle = `rgba(0, 0, 0, ${note.opacity})`
        ctx.fillText(note.symbol, note.x, note.y)
        note.x -= note.speed
        if (note.x < -50) notes[index] = createNote()
      })
      requestAnimationFrame(drawNotes)
    }

    drawNotes()
  }

  /* CARROSSEL DE FEEDBACK */
  const feedbacks = document.querySelectorAll('.feedback')
  if (feedbacks.length > 0) {
    let currentFeedback = 0
    feedbacks.forEach((f, i) => {
      f.style.opacity = i === 0 ? 1 : 0
      f.style.transition = 'opacity 1s ease'
      f.style.position = 'absolute'
      f.style.width = '100%'
    })

    function showNextFeedback() {
      feedbacks[currentFeedback].style.opacity = 0
      currentFeedback = (currentFeedback + 1) % feedbacks.length
      feedbacks[currentFeedback].style.opacity = 1
    }

    setInterval(showNextFeedback, 5000)
  }

  /* BOTÃO "Voltar ao topo" */
  const btnTopo = document.getElementById('btn-topo')
  window.addEventListener('scroll', () => {
    btnTopo.style.display = window.scrollY > 300 ? 'block' : 'none'
  })
  btnTopo.addEventListener('click', () => {
    window.scrollTo({ top: 0, behavior: 'smooth' })
  })
})

/* NAV ATIVO AO SCROLL + SCROLL SUAVE (corrigido para não bloquear links externos) */
document.addEventListener('DOMContentLoaded', () => {
  const links = document.querySelectorAll('.navbar-nav .nav-link')

  links.forEach((link) => {
    link.addEventListener('click', (e) => {
      const href = link.getAttribute('href')

      if (href && href.startsWith('#') && href.length > 1) {
        e.preventDefault()
        const target = document.querySelector(href)
        if (target) target.scrollIntoView({ behavior: 'smooth' })

        links.forEach((lnk) => lnk.classList.remove('active'))
        link.classList.add('active')
      }
    })
  })

  window.addEventListener('scroll', () => {
    const scrollPos = window.scrollY + window.innerHeight / 3
    links.forEach((link) => {
      const href = link.getAttribute('href')
      // Ignora links sem âncora ou que sejam apenas "#"
      if (!href || !href.startsWith('#') || href === '#') return

      const section = document.querySelector(href)
      if (!section) return

      const top = section.offsetTop
      const bottom = top + section.offsetHeight

      if (scrollPos >= top && scrollPos < bottom) {
        links.forEach((lnk) => lnk.classList.remove('active'))
        link.classList.add('active')
      }
    })
  })

  // Mostrar/ocultar caixa
  document
    .getElementById('searchToggle')
    .addEventListener('click', function (e) {
      e.preventDefault()
      let box = document.getElementById('searchBox')
      box.classList.toggle('hidden')
      if (!box.classList.contains('hidden')) {
        document.getElementById('searchInput').focus()
      } else {
        fecharPesquisa()
      }
    })

  // Fechar
  function fecharPesquisa() {
    document.getElementById('searchBox').classList.add('hidden')
    document.getElementById('searchInput').value = ''
    document.getElementById('searchCount').innerText = ''
    removeHighlights()
  }

  // Remover destaques
  function removeHighlights() {
    document.querySelectorAll('.highlight').forEach((el) => {
      el.outerHTML = el.innerText
    })
  }

  // Destacar texto
  function highlight(term) {
    removeHighlights()
    let count = 0

    if (term.length < 3) {
      document.getElementById('searchCount').innerText = ''
      return
    }

    let regex = new RegExp('(' + term + ')', 'gi')

    // Apenas procurar em conteúdo textual
    document.querySelectorAll('p, h1, h2, h3, h4, h5, h6').forEach((el) => {
      // só mexer se não houver tags dentro
      if (el.childElementCount === 0) {
        let matches = el.innerText.match(regex)
        if (matches) {
          el.innerHTML = el.innerText.replace(
            regex,
            '<span class="highlight">$1</span>'
          )
          count += matches.length
        }
      }
    })

    document.getElementById('searchCount').innerText =
      count > 0 ? count + ' resultado(s) encontrado(s)' : 'Sem resultados'
  }

  // Pesquisar em tempo real
  document.getElementById('searchInput').addEventListener('keyup', function () {
    highlight(this.value)
  })
})
