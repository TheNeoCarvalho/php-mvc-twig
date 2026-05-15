<?php $render('header'); ?>

<div class="container">
    <h1>Usuários</h1>
    <a href="<?=$base?>/usuarios/criar" class="btn btn-primary">Novo Usuário</a>
    
    <table class="table table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>Email</th>
                <th>Telefone</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php if(!empty($usuarios)): ?>
                <?php foreach($usuarios as $usuario): ?>
                    <tr>
                        <td><?=$usuario['id']?></td>
                        <td><?=$usuario['nome']?></td>
                        <td><?=$usuario['email']?></td>
                        <td><?=$usuario['telefone']?></td>
                        <td>
                            <a href="<?=$base?>/usuarios/editar/<?=$usuario['id']?>" class="btn btn-sm btn-warning">Editar</a>
                            <a href="<?=$base?>/usuarios/deletar/<?=$usuario['id']?>" class="btn btn-sm btn-danger" onclick="return confirm('Tem certeza?')">Deletar</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" class="text-center">Nenhum usuário cadastrado</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
