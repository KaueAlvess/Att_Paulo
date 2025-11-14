<?php
// Simple front controller for Pessoa management (list, add, edit, delete)
require_once __DIR__ . '/src/db.php';
require_once __DIR__ . '/src/person.php';

$db = new DB(__DIR__ . '/data/pessoas.sqlite');
$personModel = new Person($db);

// Migration: ensure `photo` column exists
try {
    $pdo = $db->pdo();
    $cols = [];
    $stmt = $pdo->query("PRAGMA table_info(pessoas)");
    $info = $stmt->fetchAll(PDO::FETCH_ASSOC);
    foreach ($info as $col) $cols[] = $col['name'];
    if (!in_array('photo', $cols)) {
        $pdo->exec("ALTER TABLE pessoas ADD COLUMN photo TEXT");
    }
} catch (Exception $e) {
    // ignore migration errors in dev
}

$action = $_GET['action'] ?? 'list';
$id = isset($_GET['id']) ? intval($_GET['id']) : null;

// Basic routing
if ($action === 'create' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $age = intval($_POST['age'] ?? 0);
    // handle photo upload or url
    $photo = null;
    // prefer uploaded file
    if (!empty($_FILES['photo_file']) && $_FILES['photo_file']['error'] === UPLOAD_ERR_OK) {
        $up = $_FILES['photo_file'];
        $maxSize = 2 * 1024 * 1024; // 2MB
        if ($up['size'] <= $maxSize) {
            $check = getimagesize($up['tmp_name']);
            if ($check !== false) {
                $ext = image_type_to_extension($check[2]);
                $ext = $ext ? $ext : pathinfo($up['name'], PATHINFO_EXTENSION);
                $uploadsDir = __DIR__ . '/public/uploads';
                if (!is_dir($uploadsDir)) mkdir($uploadsDir, 0755, true);
                $filename = time() . '_' . bin2hex(random_bytes(6)) . $ext;
                $dest = $uploadsDir . '/' . $filename;
                if (move_uploaded_file($up['tmp_name'], $dest)) {
                    $photo = 'public/uploads/' . $filename;
                }
            }
        }
    }
    // if no uploaded photo, try URL
    if ($photo === null && !empty($_POST['photo_url'])) {
        $url = trim($_POST['photo_url']);
        if (filter_var($url, FILTER_VALIDATE_URL)) {
            $photo = $url;
        }
    }
    if ($name !== '') {
        $personModel->create($name, $age, $photo);
        header('Location: index.php');
        exit;
    }
} elseif ($action === 'edit' && $id) {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $name = trim($_POST['name'] ?? '');
        $age = intval($_POST['age'] ?? 0);
        // handle photo upload or url for edit
        $photo = null; // default: null means keep existing
        if (!empty($_FILES['photo_file']) && $_FILES['photo_file']['error'] === UPLOAD_ERR_OK) {
            $up = $_FILES['photo_file'];
            $maxSize = 2 * 1024 * 1024; // 2MB
            if ($up['size'] <= $maxSize) {
                $check = getimagesize($up['tmp_name']);
                if ($check !== false) {
                    $ext = image_type_to_extension($check[2]);
                    $ext = $ext ? $ext : pathinfo($up['name'], PATHINFO_EXTENSION);
                    $uploadsDir = __DIR__ . '/public/uploads';
                    if (!is_dir($uploadsDir)) mkdir($uploadsDir, 0755, true);
                    $filename = time() . '_' . bin2hex(random_bytes(6)) . $ext;
                    $dest = $uploadsDir . '/' . $filename;
                    if (move_uploaded_file($up['tmp_name'], $dest)) {
                        $photo = 'public/uploads/' . $filename;
                    }
                }
            }
        }
        if ($photo === null && !empty($_POST['photo_url'])) {
            $url = trim($_POST['photo_url']);
            if (filter_var($url, FILTER_VALIDATE_URL)) {
                $photo = $url;
            }
        }
        // if user left both empty, $photo stays null -> keep existing
        $personModel->update($id, $name, $age);
        // if photo provided, update it (Person::update handles photo param)
        if ($photo !== null) {
            $personModel->update($id, $name, $age, $photo);
        }
        header('Location: index.php');
        exit;
    }
} elseif ($action === 'delete' && $id) {
    $personModel->delete($id);
    header('Location: index.php');
    exit;
}

$people = $personModel->all();

function render($template, $vars = []) {
    extract($vars);
    include __DIR__ . '/templates/' . $template;
}

?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Sistema de Lista — Pessoas</title>
    <link rel="stylesheet" href="public/css/style.css">
</head>
<body>
<div class="container">
<header>
    <h1>Sistema de Lista — Pessoas</h1>
    <div class="center" style="justify-content:center;margin-top:12px;gap:12px;">
        <a href="index.php" class="btn ghost" id="btn-list">Listar</a>
        <a href="index.php?action=new" class="btn" id="btn-add">Adicionar</a>
        <a href="docs/relatorio.doc" class="btn report pulse" id="btn-report" target="_blank" download="relatorio.doc">📄 Relatório</a>
    </div>
</header>
<main>
<?php
if ($action === 'new' || $action === 'create') {
    render('form.php', ['action' => 'create', 'person' => null]);
} elseif ($action === 'edit' && isset($id)) {
    $person = $personModel->find($id);
    if (!$person) {
        echo '<p>Pessoa não encontrada.</p>';
    } else {
        render('form.php', ['action' => 'edit&id=' . $id, 'person' => $person]);
    }
} else {
    render('list.php', ['people' => $people]);
}
?>
</main>
</div>
</div>

<!-- Report choice modal -->
<div id="reportModal" class="modal-backdrop" aria-hidden="true">
    <div class="modal" role="dialog" aria-modal="true" aria-labelledby="reportModalTitle">
        <button class="close-modal" id="reportModalClose" aria-label="Fechar">✕</button>
        <h3 id="reportModalTitle">Relatório — O que deseja fazer?</h3>
        <p>Escolha se deseja baixar o arquivo ou visualizá-lo aqui no aplicativo.</p>
        <div class="modal-actions">
            <a id="downloadReportBtn" class="btn ghost" href="docs/relatorio.doc" download="relatorio.doc">Baixar .doc</a>
            <button id="openReportBtn" class="btn report">Abrir no app</button>
        </div>
    </div>
</div>

<!-- Document viewer modal (simulated document) -->
<div id="docViewer" class="modal-backdrop" aria-hidden="true">
    <div class="doc-viewer" role="dialog" aria-modal="true" aria-labelledby="docViewerTitle">
        <button class="close-modal" id="docViewerClose" aria-label="Fechar">✕</button>
        <div class="doc-paper">
            <div class="doc-header">
                <div class="doc-file">
                    <div class="doc-icon">DOC</div>
                    <div>
                        <div class="doc-title">Relatório de Apresentação</div>
                        <div class="doc-meta">Projeto: Sistema de Lista — Pessoas</div>
                    </div>
                </div>
                <div class="doc-meta">Versão 1.0</div>
            </div>
            <div class="doc-body">
                <h4>Resumo</h4>
                <p>Aplicação web simples para gerenciar uma lista de pessoas (criar, listar, editar e excluir). Implementada com PHP e SQLite, serve para demonstrar operações CRUD de forma leve.</p>
                <h4>Objetivo</h4>
                <ul>
                    <li>Demonstrar fluxo completo de cadastro e edição.</li>
                    <li>Execução local via XAMPP ou servidor embutido do PHP.</li>
                    <li>Interface com tema escuro e destaques verdes.</li>
                </ul>
                <h4>Funcionalidades</h4>
                <ul>
                    <li>Listagem de pessoas com ID, nome e idade.</li>
                    <li>Adicionar, editar e excluir registros.</li>
                    <li>Design responsivo e animações sutis.</li>
                </ul>
                
            </div>
        </div>
    </div>
</div>

<footer>
    <div style="text-align:center;padding:14px;color:rgba(255,255,255,0.5)"></div>
</footer>

<script>
// Modal logic for report button
document.addEventListener('DOMContentLoaded', function(){
    var reportBtn = document.getElementById('btn-report');
    var reportModal = document.getElementById('reportModal');
    var reportClose = document.getElementById('reportModalClose');
    var downloadBtn = document.getElementById('downloadReportBtn');
    var openBtn = document.getElementById('openReportBtn');
    var docViewer = document.getElementById('docViewer');
    var docViewerClose = document.getElementById('docViewerClose');

    function showModal(el){ el.classList.add('show'); el.setAttribute('aria-hidden','false'); }
    function hideModal(el){ el.classList.remove('show'); el.setAttribute('aria-hidden','true'); }

    if(reportBtn){
        reportBtn.addEventListener('click', function(e){ e.preventDefault(); showModal(reportModal); });
    }
    reportClose.addEventListener('click', function(){ hideModal(reportModal); });
    reportModal.addEventListener('click', function(e){ if(e.target===reportModal) hideModal(reportModal); });

    // Download uses the existing anchor - no extra code needed, but close modal
    downloadBtn.addEventListener('click', function(){ hideModal(reportModal); });

    openBtn.addEventListener('click', function(){ hideModal(reportModal); showModal(docViewer); });
    docViewerClose.addEventListener('click', function(){ hideModal(docViewer); });
    docViewer.addEventListener('click', function(e){ if(e.target===docViewer) hideModal(docViewer); });
});
</script>
</body>
</html>
