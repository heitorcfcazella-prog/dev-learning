<?php
session_start();

class Funcionarios
{
    const NEGOCIO = "<b>Reino de Valdoria</b><br>";

    private string $nome;
    private int $idade, $salario;

    public function __construct(string $nome, int $idade, int $salario)
    {
        $this->setNome($nome);
        $this->setIdade($idade);
        $this->setSalario($salario);
    }

    public function setNome($nome)
    {
        if (empty(trim($nome))) {
            throw new InvalidArgumentException("O nome não pode estar vazio");
        }

        $this->nome = $nome;
    }

    public function setIdade($idade)
    {
        if ($idade <= 18) {
            throw new InvalidArgumentException("A idade não pode ser menor que 18 anos");
        }

        $this->idade = $idade;
    }

    public function setSalario($salario)
    {
        if ($salario <= 0) {
            throw new InvalidArgumentException("O salário não pode ser negativo ou menor que 0");
        }

        $this->salario = $salario;
    }

    public function getNome()
    {
        return $this->nome;
    }

    public function getIdade()
    {
        return $this->idade;
    }

    public function getSalario()
    {
        return $this->salario;
    }

    public function apresentar()
    {
        echo self::NEGOCIO;
        echo "Nome: " . $this->getNome() . "<br>Idade: " . $this->getIdade() . "<br>Salario: " . $this->getSalario();
    }
}

class Guarda extends Funcionarios
{
    private string $patente;

    public function __construct(string $nome, int $idade, int $salario, string $patente)
    {
        parent::__construct($nome, $idade, $salario);
        $this->setPatente($patente);
    }

    public function setPatente($patente)
    {
        if (empty(trim($patente))) {
            throw new InvalidArgumentException("A patente não pode estar vazia");
        }

        $this->patente = $patente;
    }

    public function getPatente()
    {
        return $this->patente;
    }

    public function apresentar()
    {
        parent::apresentar();
        echo "<br>Patente: " . $this->getPatente() . "<hr>";
    }
}

class Ferreiro extends Funcionarios
{
    private string $especialidade;

    public function __construct(string $nome, int $idade, int $salario, string $especialidade)
    {
        parent::__construct($nome, $idade, $salario);
        $this->setEspecialidade($especialidade);
    }

    public function setEspecialidade($especialidade)
    {
        if (empty(trim($especialidade))) {
            throw new InvalidArgumentException("A especialidade não pode estar vazia");
        }

        $this->especialidade = $especialidade;
    }

    public function getEspecialidade()
    {
        return $this->especialidade;
    }

    public function apresentar()
    {
        parent::apresentar();
        echo "<br>Especialidade: " . $this->getEspecialidade() . "<hr>";
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($_POST['acao'] === 'criar') {
        $nome = $_POST['nome'];
        $idade = $_POST['idade'];
        $salario = $_POST['salario'];

        if ($_POST['tipo'] === 'guarda') {
            $funcionario = new Guarda($nome, $idade, $salario, $_POST['patente']);
        } elseif ($_POST['tipo'] === 'ferreiro') {
            $funcionario = new Ferreiro($nome, $idade, $salario, $_POST['especialidade']);
        }

        $_SESSION['funcionario'] = $funcionario;
    } elseif ($_POST['acao'] === 'editar') {
        $funcionario = $_SESSION['funcionario'];

        $funcionario->setNome($_POST['nome']);
        $funcionario->setIdade($_POST['idade']);
        $funcionario->setSalario($_POST['salario']);

        $_SESSION['funcionario'] = $funcionario;
    }

    $funcionario->apresentar();
}

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        /* Tema: Registro do Reino de Valdoria (pergaminho, ferro e brasa) */
        :root {
            --pergaminho: #f2ead8;
            --pergaminho-borda: #cbb994;
            --fundo-salao: #1c1917;
            --tinta: #241d16;
            --tinta-fraca: #5c4e3c;
            --ferro: #38332e;
            --lacre: #8c2d19;
            --lacre-hover: #6e2111;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 2rem 1rem 4rem;
            background-color: var(--fundo-salao);
            background-image: radial-gradient(circle at 50% 0%, #2c2620 0%, var(--fundo-salao) 70%);
            color: var(--tinta);
            font-family: Georgia, "Times New Roman", serif;
            line-height: 1.5;
        }

        /* Como o apresentar() imprime direto no topo do body antes do form */
        body>b {
            display: block;
            max-width: 540px;
            margin: 0 auto 0.25rem;
            padding: 0.9rem 1.25rem 0;
            background: var(--pergaminho);
            border: 2px solid var(--pergaminho-borda);
            border-bottom: none;
            border-radius: 4px 4px 0 0;
            font-size: 1.25rem;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            color: var(--lacre);
        }

        body>b+br+text,
        body>b~br {
            /* mantém quebras naturais sem estourar layout */
        }

        /* Blocos dos formulários como fichas de registro */
        form {
            max-width: 540px;
            margin: 0 auto 1.5rem;
            padding: 1.25rem 1.4rem;
            background: var(--pergaminho);
            border: 2px solid var(--pergaminho-borda);
            border-left: 5px solid var(--ferro);
            border-radius: 3px;
            box-shadow: 0 10px 24px rgba(0, 0, 0, 0.45);
        }

        h3 {
            margin: 0 0 1rem;
            padding-bottom: 0.4rem;
            border-bottom: 1px dashed var(--pergaminho-borda);
            font-size: 1.1rem;
            letter-spacing: 0.03em;
            color: var(--ferro);
        }

        form p {
            margin: 0 0 0.7rem;
            font-size: 0.95rem;
            color: var(--tinta-fraca);
        }

        input[type="text"],
        input[type="number"],
        select {
            width: 100%;
            margin-top: 0.25rem;
            padding: 0.48rem 0.6rem;
            background: #fbf7ee;
            border: 1px solid #b5a17b;
            border-bottom: 2px solid var(--ferro);
            border-radius: 2px;
            color: var(--tinta);
            font-family: Georgia, serif;
            font-size: 0.95rem;
        }

        input:focus,
        select:focus {
            outline: none;
            border-color: var(--lacre);
            background: #fffdf8;
        }

        input[type="submit"],
        button[type="submit"] {
            margin-top: 0.4rem;
            padding: 0.55rem 1.2rem;
            background: var(--lacre);
            color: #f9f3e6;
            border: 1px solid #59190c;
            border-radius: 2px;
            font-family: Georgia, serif;
            font-size: 0.92rem;
            letter-spacing: 0.03em;
            cursor: pointer;
        }

        input[type="submit"]:hover,
        button[type="submit"]:hover {
            background: var(--lacre-hover);
        }

        hr {
            display: none;
        }
    </style>
    <title>Criação de funcionários</title>
</head>

<body>
    <form action="funcionarios.php" method="post">
        <h3>Criação de funcionários</h3>

        <input type="hidden" name="acao" value="criar">

        <p>Nome: <input type="text" name="nome" id="nome"></p>
        <p>Idade: <input type="number" name="idade" id="idade"></p>
        <p>Salário: <input type="number" name="salario" id="salario"></p>
        <p>Tipo de funcionário: </p>
        <select name="tipo">
            <option value="guarda">Guarda</option>
            <option value="ferreiro">Ferreiro</option>
        </select>
        <p>Patente: <input type="text" name="patente" id="patente"></p>

        <p>Especialidade: <input type="text" name="especialidade" id="especialidade"></p>
        <input type="submit" value="Cadastrar">
        <hr>
    </form>
    <form action="funcionarios.php" method="POST">
        <h3>Edição de funcionários</h3>

        <input type="hidden" name="acao" value="editar">

        <p>Nome: <input type="text" name="nome" id="nome" value="<?= htmlspecialchars($_SESSION['funcionario']->getNome()) ?>"></p>
        <p>Idade: <input type="number" name="idade" id="idade" value="<?= htmlspecialchars($_SESSION['funcionario']->getIdade()) ?>"></p>
        <p>Salário: <input type="number" name="salario" id="salario" value="<?= htmlspecialchars($_SESSION['funcionario']->getSalario()) ?>"></p>

        <button type="submit">Salvar alterações</button>
    </form>
</body>

</html>