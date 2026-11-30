
<!DOCTYPE html>
<html lang="pt-br">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>CodeMaster</title>

    <!-- Custom fonts for this template-->
    <!-- Custom fonts for this template-->
    <link href="<?php  echo base_url('assets/vendor/fontawesome-free/css/all.min.css')?>" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="<?php echo base_url('css/sb-admin-2.min.css')?>" rel="stylesheet">

</head>

<body class="bg-gradient-primary">

    <div class="container">

        <div class="card o-hidden border-0 shadow-lg my-5">
            <div class="card-body p-0">
                <!-- Nested Row within Card Body -->
                <div class="row justify-content-center">
                    <!-- <div class="col-lg-5 d-none d-lg-block"> <img src="<?=base_url('img/icon.png')?>" alt=""></div> -->
                    <div class="col-lg-10">
                        <div class="p-5">
                            <div class="text-center ">
                                <h1 class="h4 text-gray-900 mb-4">Criar Conta</h1>
                            </div>
                            <?php if ($erros = session()->getFlashdata('erros')): ?>
                                <div class="alert alert-danger">
                                    <ul class="mb-0 pl-3"><?php foreach ($erros as $e): ?><li><?= esc($e) ?></li><?php endforeach; ?></ul>
                                </div>
                            <?php endif; ?>
                            <?php $perfil = old('perfil', 'aluno', false); ?>
                            <form class="user"  method="post" action="<?= base_url('novousuario') ?>" >
                                <!-- Tipo de conta -->
                                <style>
                                    .perfil-opcao { display:block; cursor:pointer; border:2px solid #d1d3e2; border-radius:12px;
                                                    padding:14px 8px; text-align:center; color:#858796; transition:all .15s; margin:0; }
                                    .perfil-opcao i { font-size:1.8rem; display:block; margin-bottom:6px; }
                                    .perfil-opcao input { position:absolute; opacity:0; pointer-events:none; }
                                    .perfil-opcao:hover { border-color:#4e73df; }
                                    .perfil-opcao.marcado { border-color:#4e73df; background:#4e73df; color:#fff; box-shadow:0 4px 10px rgba(78,115,223,.35); }
                                </style>
                                <div class="form-group">
                                    <div class="text-center small font-weight-bold text-gray-700 mb-2">Escolha o tipo de conta:</div>
                                    <div class="form-row">
                                        <div class="col-6">
                                            <label class="perfil-opcao <?= $perfil === 'aluno' ? 'marcado' : '' ?>">
                                                <input type="radio" name="perfil" value="aluno" <?= $perfil === 'aluno' ? 'checked' : '' ?>>
                                                <i class="fas fa-user-graduate"></i><strong>Sou aluno</strong>
                                            </label>
                                        </div>
                                        <div class="col-6">
                                            <label class="perfil-opcao <?= $perfil === 'professor' ? 'marcado' : '' ?>">
                                                <input type="radio" name="perfil" value="professor" <?= $perfil === 'professor' ? 'checked' : '' ?>>
                                                <i class="fas fa-chalkboard-teacher"></i><strong>Sou professor</strong>
                                            </label>
                                        </div>
                                    </div>
                                    <div class="text-center small mt-2" id="perfil-aviso"></div>
                                </div>
                                <div class="form-group" id="campo-turma" style="<?= $perfil === 'aluno' ? '' : 'display:none' ?>">
                                    <input type="text" class="form-control form-control-user text-uppercase" name="codigo_turma" maxlength="8"
                                        placeholder="Código da turma (opcional)" autocomplete="off" value="<?= esc(old('codigo_turma', '', false)) ?>">
                                    <small class="text-muted pl-3">Se o professor já passou o código, digite aqui. Você também pode entrar depois.</small>
                                </div>

                                <div class="form-group row">
                                    <div class="col-sm-6 mb-3 mb-sm-0">
                                        <input type="text" class="form-control form-control-user" id="exampleFirstName"
                                            placeholder="Primeiro Nome" name="primeiro_nome" value="<?= esc(old('primeiro_nome', '', false)) ?>" required>
                                    </div>
                                    <div class="col-sm-6">
                                        <input type="text" class="form-control form-control-user" id="exampleLastName"
                                            placeholder="Ultimo Nome" name="ultimo_nome" value="<?= esc(old('ultimo_nome', '', false)) ?>" required>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <input type="email" class="form-control form-control-user" id="exampleInputEmail"
                                        placeholder="Endereço de Email" name="email_user" value="<?= esc(old('email_user', '', false)) ?>" required>
                                </div>
                                <div class="form-group row">
                                    <div class="col-sm-6 mb-3 mb-sm-0">
                                        <input type="password" class="form-control form-control-user"
                                            id="exampleInputPassword" placeholder="Senha (6 a 20 caracteres)" name="senha" minlength="6" maxlength="20" required>
                                    </div>
                                    <div class="col-sm-6">
                                        <input type="password" class="form-control form-control-user"
                                            id="exampleRepeatPassword" placeholder="Repetir Senha" name="senha_conf" maxlength="20" required>
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-primary btn-user btn-block">Criar Conta</button>
                            </form>
                            <script>
                                // Destaca o tipo de conta escolhido e mostra o que a pessoa vai receber
                                (function () {
                                    var botao = document.querySelector('form.user button[type="submit"]');
                                    function atualizar() {
                                        var marcado = document.querySelector('input[name="perfil"]:checked');
                                        var valor = marcado ? marcado.value : 'aluno';
                                        document.querySelectorAll('.perfil-opcao').forEach(function (op) {
                                            op.classList.toggle('marcado', op.querySelector('input').checked);
                                        });
                                        document.getElementById('campo-turma').style.display = valor === 'aluno' ? '' : 'none';
                                        var aviso = document.getElementById('perfil-aviso');
                                        if (valor === 'professor') {
                                            aviso.className = 'text-center small mt-2 text-warning font-weight-bold';
                                            aviso.textContent = 'Conta de PROFESSOR: cria turmas e acompanha o desempenho dos alunos.';
                                            botao.textContent = 'Criar conta de professor';
                                        } else {
                                            aviso.className = 'text-center small mt-2 text-muted';
                                            aviso.textContent = 'Conta de ALUNO: faz o quiz e as atividades da sua turma.';
                                            botao.textContent = 'Criar conta de aluno';
                                        }
                                    }
                                    document.querySelectorAll('input[name="perfil"]').forEach(function (r) {
                                        r.addEventListener('change', atualizar);
                                    });
                                    atualizar();
                                })();
                            </script>
                            <hr>
                            <div class="text-center">
                                <a class="small" href="<?= base_url('resetuser/resetsenha') ?>">Esqueceu a Senha?</a>
                            </div>
                            <div class="text-center">
                                <a class="small" href="<?=base_url('/')?>">Já tem uma conta? Conecte-se!</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Bootstrap core JavaScript-->
    <script src="<?php echo base_url('assets/vendor/jquery/jquery.min.js')?>"></script>
    <script src="<?php echo base_url('assets/vendor/bootstrap/js/bootstrap.bundle.min.js')?>"></script>

    <!-- Core plugin JavaScript-->
    <script src="<?php echo base_url('assets/vendor/jquery-easing/jquery.easing.min.js')?>"></script>

    <!-- Custom scripts for all pages-->
    <script src="<?php echo base_url('js/sb-admin-2.min.js')?>"></script>

    <!-- Page level plugins -->
    <script src="<?php echo base_url('assets/vendor/chart.js/Chart.min.js')?>"></script>

    <!-- Page level custom scripts -->
    <script src="<?php echo base_url('js/demo/chart-area-demo.js')?>"></script>
    <script src="<?php echo base_url('js/demo/chart-pie-demo.js')?>"></script>

</body>

</html>