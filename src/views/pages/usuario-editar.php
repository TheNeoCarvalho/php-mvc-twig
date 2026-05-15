<?php $render('header'); ?>

<div class="container">
    <h1>Editar Usuário</h1>
    
    <form method="POST" action="<?=$base?>/usuarios/atualizar/<?=$usuario['id']?>">
        <div class="form-group mb-3">
            <label for="nome">Nome</label>
            <input type="text" class="form-control" id="nome" name="nome" value="<?=$usuario['nome']?>" required>
        </div>

        <div class="form-group mb-3">
            <label for="email">Email</label>
            <input type="email" class="form-control" id="email" name="email" value="<?=$usuario['email']?>" required>
        </div>

        <div class="form-group mb-3">
            <label for="telefone">Telefone</label>
            <input type="text" class="form-control" id="telefone" name="telefone" value="<?=$usuario['telefone']?>">
        </div>

        <button type="submit" class="btn btn-primary">Atualizar</button>
        <a href="<?=$base?>/usuarios" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
