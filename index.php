<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Banco Financeiro - Início</title>
    <!-- Bootstrap CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        crossorigin="anonymous" />
    <style>
        body {
            background-color: #f0f2f5;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .hero-section {
            background: linear-gradient(135deg, #0d6efd 0%, #0b5ed7 100%);
            color: white;
            padding: 80px 0;
            text-align: center;
            margin-bottom: 40px;
        }

        .hero-section h1 {
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .hero-section p {
            font-size: 1.2rem;
            opacity: 0.9;
        }

        .container {
            max-width: 1200px;
        }

        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgb(0 0 0 / 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            margin-bottom: 30px;
            height: 90%;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgb(0 0 0 / 0.15);
        }

        .card-header {
            background-color: #0d6efd;
            color: white;
            font-weight: 600;
            border-radius: 12px 12px 0 0 !important;
            padding: 20px;
            text-align: center;
        }

        .card-body {
            padding: 30px;
            text-align: center;
        }

        .btn-primary {
            background-color: #0d6efd;
            border: none;
            padding: 12px 30px;
            font-weight: 600;
            border-radius: 8px;
            font-size: 1.1rem;
            transition: background-color 0.3s ease;
            width: 100%;
        }

        .btn-primary:hover {
            background-color: #0b5ed7;
        }

        .links-section {
            padding: 40px 0;
        }

        .links-section h2 {
            text-align: center;
            color: #212529;
            margin-bottom: 40px;
            font-size: 2.5rem;
            font-weight: 600;
        }

        /* Responsivo para telas pequenas */
        @media (max-width: 768px) {
            .hero-section h1 {
                font-size: 2.2rem;
            }

            .hero-section p {
                font-size: 1rem;
            }

            .links-section h2 {
                font-size: 2rem;
            }
        }

        .relogio {
            display: flex;
            justify-self: left;
        }
    </style>
</head>

<body>

    <section class="hero-section">
        <div class="container">

            <h1>Banco Financeiro</h1>
            <p>Sistema de gerenciamento bancário completo. Cadastre instituições, agências, clientes, contas e
                movimentações.</p>

        </div>
    </section>


    <div class="container links-section">
        <h2>Formulários de Cadastro</h2>


        <div class="row">

            <div class="col-md-6 col-lg-4">
                <div class="card">
                    <div class="card-header">
                        <h5>Instituição Bancária</h5>
                    </div>
                    <div class="card-body">
                        <p class="card-text">Cadastre novas instituições financeiras com nome e código.</p>
                        <a href="instituicao.php" class="btn btn-primary">Acessar Formulário</a>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="card">
                    <div class="card-header">
                        <h5>Agência Bancária</h5>
                    </div>
                    <div class="card-body">
                        <p class="card-text">Cadastre agências com número, instituição, endereço e ID da instituição.
                        </p>
                        <a href="agencia.php" class="btn btn-primary">Acessar Formulário</a>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="card">
                    <div class="card-header">
                        <h5>Cliente</h5>
                    </div>
                    <div class="card-body">
                        <p class="card-text">Cadastre clientes com nome, data de nascimento, endereço, CPF e telefone.
                        </p>
                        <a href="cliente.php" class="btn btn-primary">Acessar Formulário</a>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="card">
                    <div class="card-header">
                        <h5>Conta Bancária</h5>
                    </div>
                    <div class="card-body">
                        <p class="card-text">Cadastre contas com número, ID do cliente e ID da agência.</p>
                        <a href="contabancaria.php" class="btn btn-primary">Acessar Formulário</a>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="card">
                    <div class="card-header">
                        <h5>Movimentação</h5>
                    </div>
                    <div class="card-body">
                        <p class="card-text">Registre movimentações com ID da conta, descrição, valor, forma de
                            pagamento, data e hora.</p>
                        <a href="movimentacao.php" class="btn btn-primary">Acessar Formulário</a>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="card">
                    <div class="card-header">
                        <h5>Tabela Clientes</h5>
                    </div>
                    <div class="card-body">
                        <p class="card-text">Tabela de Clientes.</p>
                        <a href="tabela.php" class="btn btn-primary">Acessar Tabela</a>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="card">
                    <div class="card-header">
                        <h5>Tabela Movimentação</h5>
                    </div>
                    <div class="card-body">
                        <p class="card-text">Tabela de Movimentação.</p>
                        <a href="tabelaMovi.php" class="btn btn-primary">Acessar Tabela</a>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="card">
                    <div class="card-header">
                        <h5>Hórario</h5>
                    </div>
                    <div class="card-body">
                        <iframe class="relogio" width="300" height="150" 
                            src="https://relogioonline.com.br/embed/horario/#theme=0&ampm=0&showdate=1" frameborder="0"
                            allowfullscreen></iframe>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Bootstrap JS CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        crossorigin="anonymous"></script>
</body>

</html>