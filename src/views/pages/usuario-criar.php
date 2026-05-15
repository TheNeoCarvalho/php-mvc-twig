<?php $render('header'); ?>

<div class="container">
    <h1>Criar Novo Usuário...</h1>
    
    <form method="POST" action="<?=$base?>/usuarios/salvar">
        <div class="form-group mb-3">
            <label for="nome">Nome</label>
            <input type="text" class="form-control" id="nome" name="nome" required>
        </div>

        <div class="form-group mb-3">
            <label for="email">Email</label>
            <input type="email" class="form-control" id="email" name="email" required>
        </div>

        <div class="form-group mb-3">
            <label for="senha">Senha</label>
            <input type="password" class="form-control" id="senha" name="senha">
        </div>

        <button type="submit" class="btn btn-primary">Salvar</button>
        <a href="<?=$base?>/usuarios" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
