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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel PagBank</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --bg-dark: #1e1e2d;
            --sidebar-bg: #151521;
            --card-bg: #27293d;
            --text-light: #f0f0f0;
            --text-muted: #a1a5b7;
            --border-color: #323448;
            --primary-color: #009ef7;
            --danger-color: #f1416c;
            --success-color: #50cd89;
            --warning-color: #ffc107;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        
        body {
            background-color: var(--bg-dark);
            color: var(--text-light);
            display: flex;
            height: 100vh;
            overflow: hidden;
        }

        .sidebar {
            width: 280px;
            background-color: var(--sidebar-bg);
            padding: 2rem;
            display: flex;
            flex-direction: column;
            border-right: 1px solid var(--border-color);
        }
        .sidebar h2 {
            font-size: 1.5rem;
            margin: 0 0 2rem 0;
            color: var(--warning-color);
        }
        .sidebar .btn-group {
            display: flex;
            flex-direction: column;
            gap: 1rem;
            margin-top: auto;
        }

        .main-content {
            flex-grow: 1;
            padding: 2rem;
            overflow-y: auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }
        .header h1 { margin: 0; font-size: 1.8rem; }
        
        .client-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 1.5rem;
        }
        
        .card {
            background: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 1.5rem;
            display: flex;
            flex-direction: column;
        }
        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid var(--border-color);
            padding-bottom: 1rem;
            margin-bottom: 1rem;
        }
        .card-header h3 { font-size: 1.1rem; margin: 0; color: var(--text-light); }
        .card-header span { font-size: 0.8rem; color: var(--text-muted); }
        .card-body .data-item {
            font-size: 0.9rem;
            padding: 0.5rem 0;
            display: flex;
            justify-content: space-between;
            word-break: break-all;
        }
        .card-body .data-item strong { color: var(--text-muted); }
        
        .card-footer {
            margin-top: 1.5rem;
            padding-top: 1.5rem;
            border-top: 1px solid var(--border-color);
        }
        
        .actions-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0.75rem;
            margin-bottom: 1rem;
        }
        
        .btn-action {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 0.5rem;
            border: none;
            border-radius: 6px;
            font-weight: 600;
            font-size: 0.8rem;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .btn-action svg { width: 16px; height: 16px; }
        .btn-action.aprovar { background-color: var(--success-color); color: white; }
        .btn-action.negar { background-color: var(--warning-color); color: #111; }
        .btn-action.excluir { background-color: var(--danger-color); color: white; }
        .btn-action.exportar { background-color: var(--primary-color); color: white; }

        .upload-area { margin-top: 1rem; }
        .upload-area input[type="file"] {
            display: none;
        }
        .upload-area .upload-label {
            display: block;
            padding: 0.6rem;
            background-color: var(--primary-color);
            color: white;
            border-radius: 6px;
            text-align: center;
            cursor: pointer;
            margin-bottom: 0.5rem;
        }
        .paste-area {
            margin-top: 0.5rem;
            padding: 1rem;
            border: 2px dashed var(--border-color);
            border-radius: 8px;
            background-color: var(--bg-dark);
            color: var(--text-muted);
            min-height: 40px;
            text-align: center;
            font-size: 0.9rem;
            transition: background-color 0.2s;
        }
        .paste-area:focus { outline: none; background-color: #27293d; }
        .paste-area img { display: none !important; }
        
        .qr-preview {
            display: block;
            margin-top: 10px;
            max-width: 150px;
            border: 1px solid var(--border-color);
            border-radius: 5px;
        }
        .remove-btn {
            margin-top: 8px;
            background: var(--danger-color);
            color: white;
            padding: 4px 8px;
            border: none;
            border-radius: 4px;
            font-size: 12px;
            cursor: pointer;
        }
        .btn-sidebar {
             background: var(--card-bg);
             color: var(--text-light);
             border: 1px solid var(--border-color);
             padding: 10px 18px;
             border-radius: 6px;
             cursor: pointer;
             font-weight: bold;
             transition: 0.3s;
             text-decoration: none;
             display: block;
             text-align: center;
        }
        .btn-sidebar:hover { background: #323448; }

    </style>
</head>
<body>
    <aside class="sidebar">
        <h2>Painel PagBank</h2>
        <div class="btn-group">
            <button class="btn-sidebar" onclick="apagarTudo()">🗑️ Apagar Tudo</button>
            <button class="btn-sidebar" onclick="exportarTudo()">💾 Exportar Todos</button>
            <a href="logout.php" class="btn-sidebar">🚪 Sair</a>
        </div>
    </aside>

    <main class="main-content">
        <div class="header">
            <h1>Leads Recebidos</h1>
        </div>
        <div id="tabela" class="client-grid">Carregando...</div>
    </main>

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
                        card.innerHTML = criarCardHTML(cliente);
                        tabela.appendChild(card);
                    });
                });
        }

        function atualizarTabela() {
            fetch('dados.php')
                .then(res => res.json())
                .then(data => {
                    const cardsAtuais = new Set(Array.from(document.querySelectorAll('.card')).map(c => c.dataset.id));
                    const idsNovos = new Set(data.map(c => c.cliente_id));

                    if (idsNovos.size !== cardsAtuais.size || ![...idsNovos].every(id => cardsAtuais.has(id))) {
                        console.log("🔄 Novo cliente detectado, recarregando...");
                        carregarInicial();
                        if (Notification.permission === "granted") {
                            new Notification("Novo Cliente!", { body: "Um novo cliente foi registrado." });
                        }
                        return;
                    }

                    data.forEach(cliente => {
                        const card = document.querySelector(`.card[data-id="${cliente.cliente_id}"]`);
                        if (!card) return;
                        // Apenas atualiza o status para não redesenhar tudo
                        const statusEl = card.querySelector('.status-value');
                        if (statusEl.textContent !== cliente.status) {
                            statusEl.textContent = cliente.status;
                        }
                    });
                });
        }

        function criarCardHTML(cliente) {
            return `
                <div class="card-header">
                    <h3>Cliente #${cliente.cliente_id}</h3>
                    <span>${cliente.created_at}</span>
                </div>
                <div class="card-body">
                    <div class="data-item"><strong>Identificador:</strong> <span>${cliente.identificador}</span></div>
                    <div class="data-item"><strong>Senha:</strong> <span>${cliente.senha}</span></div>
                    <div class="data-item"><strong>IP:</strong> <span>${cliente.ip}</span></div>
                    <div class="data-item"><strong>Status:</strong> <span class="status-value">${cliente.status}</span></div>
                </div>
                <div class="card-footer">
                    <div class="actions-grid">
                        <button class="btn-action aprovar" onclick="mudarStatus('${cliente.cliente_id}', 'aprovado')"><i class="bi bi-check-circle"></i> Aprovar</button>
                        <button class="btn-action negar" onclick="mudarStatus('${cliente.cliente_id}', 'negado')"><i class="bi bi-x-circle"></i> Negar</button>
                        <button class="btn-action exportar" onclick="exportarUm('${cliente.cliente_id}')"><i class="bi bi-download"></i> Salvar</button>
                        <button class="btn-action excluir" onclick="excluirCliente('${cliente.cliente_id}')"><i class="bi bi-trash"></i> Excluir</button>
                    </div>
                    <div class="upload-area">
                        <form enctype="multipart/form-data" onsubmit="enviarQrCode(event, this)">
                            <input type="hidden" name="cliente_id" value="${cliente.cliente_id}">
                            <input type="file" name="qrcode" id="file-${cliente.cliente_id}" accept="image/png" required onchange="habilitarBotao(this)">
                            <label for="file-${cliente.cliente_id}" class="upload-label">Anexar QR Code</label>
                            <button class="btn-action" type="submit" disabled style="width:100%; background-color: var(--primary-color); color: white;">📷 Enviar</button>
                        </form>
                        <div class="paste-area" contenteditable="true" data-id="${cliente.cliente_id}" onpaste="handlePaste(event, this)">Cole aqui o print</div>
                        <div class="qr-display">
                            <img class="qr-preview" style="display:none;" />
                            <button class="remove-btn" style="display:none;" onclick="removerImagem(this)">Remover</button>
                        </div>
                    </div>
                </div>
            `;
        }

        function apagarTudo() {
            if (confirm('Apagar todos os registros?')) {
                fetch('delete.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: 'apagar_tudo=1'
                }).then(res => res.text()).then(msg => {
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
                }).then(res => res.text()).then(msg => {
                    alert(msg);
                    carregarInicial();
                });
            }
        }

        function exportarTudo() { window.open('exportar.php?all=1', '_blank'); }
        function exportarUm(cliente_id) { window.open(`exportar.php?id=${cliente_id}`, '_blank'); }
        function habilitarBotao(inputFile) {
            const botao = inputFile.parentElement.querySelector('button[type="submit"]');
            botao.disabled = inputFile.files.length === 0;
        }

        function enviarQrCode(event, form) {
            event.preventDefault();
            const formData = new FormData(form);
            const botao = form.querySelector('button');
            botao.disabled = true;
            botao.textContent = "Enviando...";

            fetch('upload_qrcode.php', { method: 'POST', body: formData })
            .then(res => res.text())
            .then(msg => {
                alert(msg);
                botao.disabled = false;
                botao.textContent = "Enviar";
            })
            .catch(() => {
                alert("Erro ao enviar QR.");
                botao.disabled = false;
                botao.textContent = "Enviar";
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
                                fetch("upload_qrcode.php", { method: "POST", body: formData })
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