<?php

$api = "http://127.0.0.1/api/users";

// =======================
// FUNÇÃO PARA CHAMAR API
// =======================
function callAPI($method, $url, $data = null) {
    $options = [
        "http" => [
            "method"  => $method,
            "header"  => "Content-Type: application/json"
        ]
    ];

    if ($data) {
        $options["http"]["content"] = json_encode($data);
    }

    return @file_get_contents($url, false, stream_context_create($options));
}

// =======================
// CRIAR
// =======================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['nome']) && !isset($_POST['edit_id'])) {

    callAPI("POST", $api, ["nome" => $_POST['nome']]);
    header("Location: index.php");
    exit;
}

// =======================
// DELETAR (POST mais seguro)
// =======================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {

    callAPI("DELETE", "$api/{$_POST['delete_id']}");
    header("Location: index.php");
    exit;
}

// =======================
// EDITAR
// =======================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_id'])) {

    callAPI("PUT", "$api/{$_POST['edit_id']}", ["nome" => $_POST['nome']]);
    header("Location: index.php");
    exit;
}

// =======================
// LISTAR
// =======================
$response = callAPI("GET", $api);
$users = $response ? json_decode($response, true) : [];

?>

<h1>CRUD API</h1>

<!-- CRIAR -->
<h2>Criar usuário</h2>
<form method="POST">
    <input type="text" name="nome" placeholder="Nome" required>
    <button type="submit">Criar</button>
</form>

<hr>

<h2>Lista de usuários</h2>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Nome</th>
        <th>Ações</th>
    </tr>

    <?php if (!empty($users)): ?>
        <?php foreach ($users as $id => $user): ?>
            <tr>
                <td><?= htmlspecialchars($id) ?></td>
                <td><?= htmlspecialchars($user['nome'] ?? '') ?></td>
                <td>

                    <!-- DELETE -->
                    <form method="POST" style="display:inline;">
                        <input type="hidden" name="delete_id" value="<?= $id ?>">
                        <button type="submit" onclick="return confirm('Deletar?')">Excluir</button>
                    </form>

                    <!-- EDIT -->
                    <form method="POST" style="display:inline;">
                        <input type="hidden" name="edit_id" value="<?= $id ?>">
                        <input type="text" name="nome" value="<?= htmlspecialchars($user['nome'] ?? '') ?>" required>
                        <button type="submit">Editar</button>
                    </form>

                </td>
            </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr><td colspan="3">Nenhum usuário encontrado</td></tr>
    <?php endif; ?>
</table>