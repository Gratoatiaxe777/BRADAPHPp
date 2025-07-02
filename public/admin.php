<?php
session_start();
if (!isset($_SESSION['admin_logado'])) {
  header('Location: login-admin.php');
  exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Painel PagBank</title>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
    body {
      background: #0f111a;
      color: #f4f4f4;
      padding: 30px;
    }
    h2 {
      margin-bottom: 20px;
      color: #f8d501;
      text-shadow: 0 0 8px #f8d50144;
    }
    .controle {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 20px;
    }
    .botao {
      background: #1f1f2e;
      color: #fff;
      border: none;
      padding: 10px 18px;
      border-radius: 6px;
      cursor: pointer;
      font-weight: bold;
      margin-left: 10px;
      transition: 0.3s;
    }
    .botao:hover {
      background: #33334d;
    }
    .card {
      background: #1a1c2c;
      padding: 20px;
      border-radius: 10px;
      margin-bottom: 15px;
      box-shadow: 0 0 10px #00000033;
    }
    .linha { margin: 8px 0; }
    .linha strong { color: #f8d501; }
    .acoes button {
      margin-right: 8px;
      margin-top: 10px;
      padding: 6px 12px;
      font-weight: bold;
      border-radius: 5px;
      border: none;
      cursor: pointer;
    }
    .aprovar  { background: #28a745; color: white; }
    .negar    { background: #ffc107; color: black; }
    .excluir  { background: #dc3545; color: white; }
    .exportar { background: #17a2b8; color: white; }
    .paste-area {
      margin-top: 12px;
      padding: 8px;
      border: 1px dashed #999;
      border-radius: 5px;
      background-color: #2a2d40;
      color: #ccc;
      min-height: 38px;
      font-size: 14px;
    }
    .paste-area img {
      display: none !important;
    }
    .qr-preview {
      display: block;
      margin-top: 10px;
      max-width: 180px;
      border: 1px solid #444;
      border-radius: 5px;
    }
    .remove-btn {
      display: inline-block;
      margin-top: 8px;
      background: #ff4d4d;
      color: white;
      padding: 4px 8px;
      border: none;
      border-radius: 4px;
      font-size: 12px;
      cursor: pointer;
    }
  </style>
</head>
<body>
  <div class="controle">
    <h2>Painel PagBank</h2>
    <div>
      <button class="botao" onclick="apagarTudo()">🗑 Apagar Tudo</button>
      <button class="botao" onclick="exportarTudo()">💾 Exportar Todos</button>
      <a href="logout.php" class="botao">🚪 Sair</a>
    </div>
  </div>

  <div id="tabela">Carregando...</div>

  <script src="https://cdn.jsdelivr.net/npm/jsqr/dist/jsQR.js"></script>
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      if ("Notification" in window && Notification.permission !== "granted") {
        Notification.requestPermission();
      }
      carregarInicial();
      setInterval(atualizarTabela, 5000);
    });

    function carregarInicial() {
      fetch('dados.php')
        .then(res => res.json())
        .then(data => {
          const tabela = document.querySelector('#tabela');
          tabela.innerHTML = '';
          data.forEach(cliente => {
            const card = document.createElement('div');
            card.className = 'card';
            card.setAttribute('data-id', cliente.cliente_id);
            card.innerHTML = `
              <div class="linha"><strong>ID:</strong> ${cliente.cliente_id}</div>
              <div class="linha identificador"><strong>Identificador:</strong> ${cliente.identificador}</div>
              <div class="linha senha"><strong>Senha:</strong> ${cliente.senha}</div>
              <div class="linha ip"><strong>IP:</strong> ${cliente.ip}</div>
              <div class="linha status"><strong>Status:</strong> ${cliente.status}</div>
              <div class="linha data"><strong>Data:</strong> ${cliente.created_at}</div>
              <div class="acoes">
                <button class="aprovar" onclick="mudarStatus('${cliente.cliente_id}', 'aprovado')">Aprovar</button>
                <button class="negar" onclick="mudarStatus('${cliente.cliente_id}', 'negado')">Negar</button>
                <button class="excluir" onclick="excluirCliente('${cliente.cliente_id}')">Excluir</button>
                <button class="exportar" onclick="exportarUm('${cliente.cliente_id}')">Salvar Cliente</button>
              </div>
              <form enctype="multipart/form-data" onsubmit="enviarQrCode(event, this)">
                <input type="hidden" name="cliente_id" value="${cliente.cliente_id}">
                <input type="file" name="qrcode" accept="image/png" required onchange="habilitarBotao(this)">
                <button class="botao" type="submit" disabled>📷 Enviar QR Code</button>
              </form>
              <div class="paste-area" contenteditable="true" data-id="${cliente.cliente_id}" onpaste="handlePaste(event, this)">
                📋 Cole aqui o print com QR Code
              </div>
              <div class="qr-display">
                <img class="qr-preview" style="display:none;" />
                <button class="remove-btn" style="display:none;" onclick="removerImagem(this)">🗑 Remover QR</button>
              </div>
            `;
            tabela.appendChild(card);
          });
        });
    }

    function atualizarTabela() {
      fetch('dados.php')
        .then(res => res.json())
        .then(data => {
          const cardsAtuais = Array.from(document.querySelectorAll('.card')).map(c => c.dataset.id);
          const idsNovos = data.map(c => c.cliente_id);
          const temNovo = idsNovos.some(id => !cardsAtuais.includes(id));

          if (temNovo) {
            console.log("🔄 Novo cliente detectado, recarregando...");
            carregarInicial(); // recria apenas se houver novo cliente
            return;
          }

          data.forEach(cliente => {
            const card = document.querySelector(`.card[data-id="${cliente.cliente_id}"]`);
            if (!card) return;

            card.querySelector('.identificador').innerHTML = `<strong>Identificador:</strong> ${cliente.identificador}`;
            card.querySelector('.senha').innerHTML = `<strong>Senha:</strong> ${cliente.senha}`;
            card.querySelector('.ip').innerHTML = `<strong>IP:</strong> ${cliente.ip}`;
            card.querySelector('.status').innerHTML = `<strong>Status:</strong> ${cliente.status}`;
            card.querySelector('.data').innerHTML = `<strong>Data:</strong> ${cliente.created_at}`;
          });
        });
    }


    function apagarTudo() {
      if (confirm('Apagar todos os registros?')) {
        fetch('delete.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
          body: 'apagar_tudo=1'
        })
        .then(res => res.text())
        .then(msg => {
          alert(msg);
          carregarInicial();
        });
      }
    }

    function mudarStatus(cliente_id, status) {
      fetch('status.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `cliente_id=${cliente_id}&status=${status}`
      });
    }

    function excluirCliente(cliente_id) {
      if (confirm(`Excluir cliente ${cliente_id}?`)) {
        fetch('delete.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
          body: `cliente_id=${encodeURIComponent(cliente_id)}`
        })
        .then(res => res.text())
        .then(msg => {
          alert(msg);
          carregarInicial();
        });
      }
    }

    function exportarTudo() {
      window.open('exportar.php?all=1', '_blank');
    }

    function exportarUm(cliente_id) {
      window.open(`exportar.php?id=${cliente_id}`, '_blank');
    }

    function habilitarBotao(inputFile) {
      const botao = inputFile.parentElement.querySelector('button[type="submit"]');
      botao.disabled = inputFile.files.length === 0;
    }

    function enviarQrCode(event, form) {
      event.preventDefault();
      const formData = new FormData(form);
      const botao = form.querySelector('button');
      botao.disabled = true;
      botao.textContent = "⌛ Enviando...";

      fetch('upload_qrcode.php', {
        method: 'POST',
        body: formData
      })
      .then(res => res.text())
      .then(msg => {
        alert(msg);
        botao.disabled = false;
        botao.textContent = "📷 Enviar QR Code";
      })
      .catch(() => {
        alert("Erro ao enviar QR.");
        botao.disabled = false;
        botao.textContent = "📷 Enviar QR Code";
      });
    }

    function removerImagem(botao) {
      const card = botao.closest('.card');
      const preview = card.querySelector('.qr-preview');
      preview.src = '';
      preview.style.display = 'none';
      botao.style.display = 'none';
    }

    function handlePaste(event, el) {
      const cliente_id = el.dataset.id;
      const items = (event.clipboardData || window.clipboardData).items;
      for (const item of items) {
        if (item.type.indexOf("image") === 0) {
          const blob = item.getAsFile();
          const img = new Image();
          img.src = URL.createObjectURL(blob);
          img.onload = () => {
            const canvas = document.createElement("canvas");
            canvas.width = img.width;
            canvas.height = img.height;
            const ctx = canvas.getContext("2d");
            ctx.drawImage(img, 0, 0);
            const imageData = ctx.getImageData(0, 0, canvas.width, canvas.height);
            const code = jsQR(imageData.data, canvas.width, canvas.height);
            if (code) {
              const { topLeftCorner, topRightCorner, bottomRightCorner, bottomLeftCorner } = code.location;
              const x = Math.min(topLeftCorner.x, bottomLeftCorner.x);
              const y = Math.min(topLeftCorner.y, topRightCorner.y);
              const w = Math.max(topRightCorner.x, bottomRightCorner.x) - x;
              const h = Math.max(bottomLeftCorner.y, bottomRightCorner.y) - y;
              const cropCanvas = document.createElement("canvas");
              cropCanvas.width = w;
              cropCanvas.height = h;
              cropCanvas.getContext("2d").drawImage(canvas, x, y, w, h, 0, 0, w, h);
              cropCanvas.toBlob(blob => {
                const formData = new FormData();
                formData.append("cliente_id", cliente_id);
                formData.append("qrcode", blob, `qr_${cliente_id}.png`);
                fetch("upload_qrcode.php", {
                  method: "POST",
                  body: formData
                })
                .then(res => res.text())
                .then(msg => {
                  alert(msg);
                  if (Notification.permission === "granted") {
                    new Notification("📸 QR colado e enviado com sucesso!");
                  }
                  const card = el.closest('.card');
                  const preview = card.querySelector('.qr-preview');
                  const removeBtn = card.querySelector('.remove-btn');
                  preview.src = URL.createObjectURL(blob);
                  preview.style.display = "block";
                  removeBtn.style.display = "inline-block";
                })
                .catch(() => alert("Erro ao enviar QR colado."));
              }, "image/png");
            } else {
              alert("Nenhum QR Code detectado no print colado.");
            }
          };
          break;
        }
      }
    }
  </script>
</body>
</html>
