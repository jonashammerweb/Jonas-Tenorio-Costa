<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Jonas Tenorio Costa</title>
  <link rel="icon" href="favicon.svg" type="image/svg+xml">
  <meta name="description" content="Landing page barata e profissional para o seu negócio. Página rápida, responsiva e feita para converter visitantes em clientes. Peça seu orçamento!">
  <link rel="stylesheet" href="css/style.css?v=<?= filemtime(__DIR__ . '/css/style.css') ?>">
</head>
<body>

  <header>
    <nav class="container">
      <a href="#" class="logo">JTC</a>
      <ul>
        <li><a href="#sobre">Sobre</a></li>
        <li><a href="#servicos">Serviços</a></li>
        <li><a href="#contato">Contato</a></li>
      </ul>
    </nav>
  </header>

  <main>
    <!-- HERO: edite o título e a descrição -->
    <div class="hero container">
      <div class="hero-text">
        <p class="tag">Olá, eu sou</p>
        <h1>Jonas Tenorio Costa</h1>
        <p>Desenvolvedor PHP júnior com experiência em Laravel. Crio projetos web completos, de sistemas sob medida a sites institucionais e landing pages.</p>
        <a href="#contato" class="btn">Fale comigo</a>
        <a href="#servicos" class="btn ghost">O que eu faço</a>
      </div>
      <!-- FOTO: avatar do GitHub -->
      <img src="https://avatars.githubusercontent.com/u/304621140?v=4&amp;size=480" alt="Foto de Jonas Tenorio Costa" class="avatar" onerror="this.remove()">
    </div>

    <!-- SOBRE: conte um pouco da sua história -->
    <section id="sobre">
      <div class="container">
        <h2>Sobre mim</h2>
        <p>Sou desenvolvedor PHP júnior com experiência em Laravel. Desenvolvo projetos web completos, desde sistemas sob medida até sites institucionais e landing pages.</p>
        <p>Também faço o recorte e a codificação de layouts em HTML e CSS, com foco em entregar soluções eficientes e bem estruturadas.</p>
        <div class="skills">
          <span>PHP</span>
          <span>Laravel</span>
          <span>HTML</span>
          <span>CSS</span>
          <span>Git</span>
        </div>
      </div>
    </section>

    <!-- SERVIÇOS -->
    <section id="servicos">
      <div class="container">
        <h2>O que eu faço</h2>
        <div class="cards">
          <div class="card">
            <h3>Sistemas sob medida</h3>
            <p>Aplicações web em PHP e Laravel feitas para a necessidade do seu negócio.</p>
          </div>
          <div class="card">
            <h3>Sites institucionais</h3>
            <p>Sites para apresentar sua empresa, seus serviços e facilitar o contato com clientes.</p>
          </div>
          <div class="card">
            <h3>Landing pages</h3>
            <p>Páginas focadas em conversão para campanhas, produtos e captação de contatos.</p>
          </div>
          <div class="card">
            <h3>Recorte de layouts</h3>
            <p>Transformo layouts em HTML e CSS fiéis ao design, organizados e responsivos.</p>
          </div>
        </div>
      </div>
    </section>

    <!-- CONTATO: coloque seus links -->
    <section id="contato">
      <div class="container">
        <h2>Contato</h2>
        <p>Quer conversar sobre um projeto? Me chama em um dos canais abaixo.</p>
        <div class="contact-links">
          <a href="https://github.com/jonashammerweb" class="btn ghost" target="_blank" rel="noopener">GitHub</a>
          <a href="https://wa.me/5511987673442" class="btn ghost whats" target="_blank" rel="noopener">WhatsApp</a>
          <a href="mailto:tenoriojonas99@gmail.com" class="btn ghost">E-mail</a>
        </div>
        <p class="contact-info">tenoriojonas99@gmail.com · (11) 98767-3442</p>
      </div>
    </section>
  </main>

  <footer>
    © <span id="ano"></span> Jonas Tenorio Costa
  </footer>

  <a href="https://wa.me/5511987673442" class="whats-float" target="_blank" rel="noopener" aria-label="Fale comigo no WhatsApp">
    <svg viewBox="0 0 32 32" aria-hidden="true"><path d="M16.04 3C9.4 3 4 8.38 4 15.02c0 2.12.55 4.19 1.6 6.02L4 29l8.17-1.57a12 12 0 0 0 3.87.63h.01C22.68 28.06 28 22.68 28 16.04 28 9.4 22.68 3 16.04 3zm0 22.94h-.01c-1.2 0-2.38-.2-3.5-.6l-.25-.09-4.85.93.96-4.7-.17-.27a9.9 9.9 0 0 1-1.6-5.4c0-5.5 4.48-9.98 9.99-9.98 5.5 0 9.97 4.48 9.97 9.99 0 5.62-4.48 10.12-9.99 10.12zm5.47-7.48c-.3-.15-1.77-.87-2.04-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.65.07-.3-.15-1.26-.46-2.4-1.48-.89-.79-1.49-1.77-1.66-2.07-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.8.37-.27.3-1.04 1.02-1.04 2.49s1.07 2.89 1.22 3.09c.15.2 2.1 3.2 5.08 4.49.71.31 1.27.49 1.7.63.71.23 1.36.2 1.88.12.57-.09 1.77-.72 2.02-1.42.25-.7.25-1.3.17-1.42-.07-.12-.27-.2-.57-.35z"/></svg>
  </a>

  <script>
    document.getElementById('ano').textContent = new Date().getFullYear();
  </script>
</body>
</html>
