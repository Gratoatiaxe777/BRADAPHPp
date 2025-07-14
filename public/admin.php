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
            --offline-color: #6c757d;
        }
        @keyframes pulse {
            0% { box-shadow: 0 0 0 0 rgba(80, 205, 137, 0.7); }
            70% { box-shadow: 0 0 0 10px rgba(80, 205, 137, 0); }
            100% { box-shadow: 0 0 0 0 rgba(80, 205, 137, 0); }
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
            margin: 0 0 2.5rem 0;
            color: var(--warning-color);
            text-align: center;
        }
        .sidebar .btn-group {
            display: flex;
            flex-direction: column;
            gap: 1rem;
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
        
        .user-profile {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        .user-profile .avatar {
            font-size: 2.5rem;
            color: var(--primary-color);
        }

        .motivational-quote {
            background-color: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 1rem 1.5rem;
            margin-bottom: 1.5rem;
            text-align: center;
            font-style: italic;
            color: var(--text-muted);
            font-size: 0.95rem;
            min-height: 45px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .client-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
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
        .card-header .card-title {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .online-status {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            transition: background-color 0.3s ease;
        }
        .online-status.online {
            background-color: var(--success-color);
            animation: pulse 2s infinite;
        }
        .online-status.offline {
            background-color: var(--offline-color);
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
        .card-body .data-item strong { color: var(--text-muted); font-weight: 500; }
        .card-body .data-item span { color: var(--text-light); }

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
        .btn-action i { font-size: 1rem; }
        .btn-action.aprovar { background-color: var(--success-color); color: white; }
        .btn-action.negar { background-color: var(--warning-color); color: #111; }
        .btn-action.excluir { background-color: var(--danger-color); color: white; }
        .btn-action.exportar { background-color: var(--primary-color); color: white; }

        .paste-area {
            margin-top: 1rem;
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
        
        .qr-display { text-align: center; }
        .qr-preview {
            display: block;
            margin-top: 10px;
            max-width: 150px;
            border: 1px solid var(--border-color);
            border-radius: 5px;
            margin-left: auto;
            margin-right: auto;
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
             padding: 12px 18px;
             border-radius: 6px;
             cursor: pointer;
             font-weight: bold;
             transition: 0.3s;
             text-decoration: none;
             display: flex;
             align-items: center;
             justify-content: center;
             gap: 10px;
        }
        .btn-sidebar i { font-size: 1.1rem; }
        .btn-sidebar:hover { background: #323448; }

    </style>
</head>
<body>
    <aside class="sidebar">
        <h2>Ferramentas do Admin</h2>
        <div class="btn-group">
            <button class="btn-sidebar" onclick="apagarTudo()"><i class="bi bi-trash3-fill"></i> Apagar Tudo</button>
            <button class="btn-sidebar" onclick="exportarTudo()"><i class="bi bi-download"></i> Exportar Todos</button>
            <a href="logout.php" class="btn-sidebar"><i class="bi bi-box-arrow-right"></i> Sair</a>
        </div>
    </aside>

    <main class="main-content">
        <div class="motivational-quote">Carregando frase...</div>
        <div class="header">
            <h1>Leads Recebidos</h1>
            <div class="user-profile">
                <span>Admin</span>
                <i class="bi bi-person-circle avatar"></i>
            </div>
        </div>
        <div id="tabela" class="client-grid">Carregando...</div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/jsqr/dist/jsQR.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if ("Notification" in window && Notification.permission !== "granted") {
                Notification.requestPermission();
            }
            carregarFraseMotivacional();
            carregarInicial();
            setInterval(atualizarTabela, 5000);
        });

        function carregarFraseMotivacional() {
            fetch('get_motivational.php')
                .then(res => res.json())
                .then(data => {
                    const quoteElement = document.querySelector('.motivational-quote');
                    if(quoteElement) {
                        quoteElement.textContent = `"${data.phrase}"`;
                    }
                })
                .catch(err => {
                    console.error('Erro ao buscar frase:', err);
                    const quoteElement = document.querySelector('.motivational-quote');
                    if(quoteElement) {
                        quoteElement.textContent = '"A persistência realiza o impossível."';
                    }
                });
        }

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
                    data.forEach(cliente => atualizarStatusCard(cliente));
                })
                .catch(() => {
                    const tabela = document.querySelector('#tabela');
                    tabela.innerHTML = '<p style="color: var(--text-muted);">Não foi possível carregar os dados. Verifique a conexão ou o endpoint.</p>';
                });
        }
        
        function atualizarStatusCard(cliente) {
            const card = document.querySelector(`.card[data-id="${cliente.cliente_id}"]`);
            if (!card) return;

            const statusEl = card.querySelector('.status-value');
            if (statusEl && statusEl.textContent !== cliente.status) {
                statusEl.textContent = cliente.status;
            }

            const onlineStatusEl = card.querySelector('.online-status');
            if (onlineStatusEl) {
                const isOnline = checkOnlineStatus(cliente.last_active_at);
                if (isOnline) {
                    onlineStatusEl.classList.remove('offline');
                    onlineStatusEl.classList.add('online');
                } else {
                    onlineStatusEl.classList.remove('online');
                    onlineStatusEl.classList.add('offline');
                }
            }
        }

        function atualizarTabela() {
            fetch('dados.php')
                .then(res => res.json())
                .then(data => {
                    const cardsAtuais = new Set(Array.from(document.querySelectorAll('.card')).map(c => c.dataset.id));
                    const idsNovos = new Set(data.map(c => String(c.cliente_id)));

                    const temNovosClientes = data.some(cliente => !cardsAtuais.has(String(cliente.cliente_id)));
                    const temClientesRemovidos = [...cardsAtuais].some(id => !idsNovos.has(id));

                    if (temNovosClientes || temClientesRemovidos) {
                        console.log("Detectada adição ou remoção de cliente. Recarregando a lista completa.");
                        if (temNovosClientes && Notification.permission === "granted") {
                             new Notification("Novo Cliente!", { 
                                body: "Um novo lead foi registrado no painel.",
                                icon: "https://cdn-icons-png.flaticon.com/512/149/149071.png"
                             });
                        }
                        carregarInicial();
                    } else {
                        data.forEach(cliente => atualizarStatusCard(cliente));
                    }
                });
        }

        function criarCardHTML(cliente) {
            const onlineClass = checkOnlineStatus(cliente.last_active_at) ? 'online' : 'offline';
            return `
                <div class="card-header">
                    <div class="card-title">
                        <span class="online-status ${onlineClass}" title="Status do Cliente"></span>
                        <h3>Cliente #${cliente.cliente_id}</h3>
                    </div>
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
                        <button class="btn-action aprovar" onclick="mudarStatus('${cliente.cliente_id}', 'aprovado')"><i class="bi bi-check-circle-fill"></i> Aprovar</button>
                        <button class="btn-action negar" onclick="mudarStatus('${cliente.cliente_id}', 'negado')"><i class="bi bi-x-circle-fill"></i> Negar</button>
                        <button class="btn-action exportar" onclick="exportarUm('${cliente.cliente_id}')"><i class="bi bi-download"></i> Salvar</button>
                        <button class="btn-action excluir" onclick="excluirCliente('${cliente.cliente_id}')"><i class="bi bi-trash-fill"></i> Excluir</button>
                    </div>
                    <div class="upload-area">
                        <div class="paste-area" contenteditable="true" data-id="${cliente.cliente_id}" onpaste="handlePaste(event, this)">Cole aqui o print do QR Code</div>
                        <div class="qr-display">
                            <img class="qr-preview" style="display:none;" />
                            <button class="remove-btn" style="display:none;" onclick="removerImagem(this)">Remover</button>
                        </div>
                    </div>
                </div>
            `;
        }

        function apagarTudo() {
            if (confirm('Tem certeza que deseja apagar todos os registros? Esta ação não pode ser desfeita.')) {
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
            })
            .then(res => {
                if(res.ok){
                    const card = document.querySelector(`.card[data-id="${cliente_id}"] .status-value`);
                    if(card) card.textContent = status;
                }
            });
        }

        function excluirCliente(cliente_id) {
            if (confirm(`Tem certeza que deseja excluir o cliente #${cliente_id}?`)) {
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
       
        function removerImagem(botao) {
            const card = botao.closest('.card');
            const preview = card.querySelector('.qr-preview');
            preview.src = '';
            preview.style.display = 'none';
            botao.style.display = 'none';
        }

        function handlePaste(event, el) {
            event.preventDefault();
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
                            cropAndSend(canvas, code.location, cliente_id, el);
                        } else {
                            alert("Nenhum QR Code foi detectado na imagem colada.");
                        }
                    };
                    return;
                }
            }
        }

        function cropAndSend(canvas, location, cliente_id, element) {
            const { topLeftCorner, topRightCorner, bottomRightCorner, bottomLeftCorner } = location;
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
                
                element.textContent = 'Enviando QR...';

                fetch("upload_qrcode.php", { method: "POST", body: formData })
                .then(res => res.text())
                .then(msg => {
                    alert(msg);
                    if (Notification.permission === "granted") {
                        new Notification("📸 QR Code Enviado!", { body: `O QR Code do cliente #${cliente_id} foi processado.`});
                    }
                    const card = element.closest('.card');
                    const preview = card.querySelector('.qr-preview');
                    const removeBtn = card.querySelector('.remove-btn');
                    preview.src = URL.createObjectURL(blob);
                    preview.style.display = "block";
                    removeBtn.style.display = "inline-block";
                    element.textContent = 'Cole aqui o print do QR Code';
                })
                .catch(() => {
                    alert("Erro ao enviar QR colado.");
                    element.textContent = 'Falha ao enviar. Tente novamente.';
                });
            }, "image/png");
        }
    </script>
        <script>
        function getCookie(name) {
            const value = `; ${document.cookie}`;
            const parts = value.split(`; ${name}=`);
            if (parts.length === 2) return parts.pop().split(';').shift();
        }

        function sendHeartbeat() {
            // CORREÇÃO: Usando o nome correto do cookie
            const userCookie = getCookie('identificador_cliente'); 

            if (userCookie) {
                const formData = new FormData();
                formData.append('identificador_cookie', userCookie);

                fetch('/heartbeat.php', { // O caminho para o nosso novo arquivo
                    method: 'POST',
                    body: formData
                }).catch(error => console.error('Heartbeat falhou:', error));
            }
        }

        // Envia o primeiro sinal imediatamente e depois a cada 10 segundos
        sendHeartbeat();
        setInterval(sendHeartbeat, 10000); // 10000 ms = 10 segundos
    </script>

</body>
</html>