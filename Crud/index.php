<?php
/**
 * Projeto de aplicação CRUD utilizando PDO - Agenda de Contatos
 *
 * Alexandre Bezerra Barbosa
 */
 
// Verificar se foi enviando dados via POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = (isset($_POST["id"]) && $_POST["id"] != null) ? $_POST["id"] : "";
    $nome = (isset($_POST["nome"]) && $_POST["nome"] != null) ? $_POST["nome"] : "";
    $materia = (isset($_POST["materia"]) && $_POST["materia"] != null) ? $_POST["materia"] : "";
    $nota1 = (isset($_POST["nota1"]) && $_POST["nota1"] != null) ? $_POST["nota1"] : NULL;
    $nota2 = (isset($_POST["nota2"]) && $_POST["nota2"] != null) ? $_POST["nota2"] : NULL;
    $nota3 = (isset($_POST["nota3"]) && $_POST["nota3"] != null) ? $_POST["nota3"] : NULL;


} else if (!isset($id)) {
    // Se não se não foi setado nenhum valor para variável $id
    $id = (isset($_GET["id"]) && $_GET["id"] != null) ? $_GET["id"] : "";
    $nome = NULL;
    $materia = NULL;
    $nota1 = NULL;
    $nota2 = NULL;
    $nota3 = NULL;

}
 
// Cria a conexão com o banco de dados
try {
    $conexao = new PDO("mysql:host=localhost;dbname=crud", "root", "");
    $conexao->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $conexao->exec("set names utf8");
} catch (PDOException $erro) {
    echo "Erro na conexão:".$erro->getMessage();
}
 
// Bloco If que Salva os dados no Banco - atua como Create e Update
if (isset($_REQUEST["act"]) && $_REQUEST["act"] == "save" && $nome != "") {
    try {
        if ($id != "") {
            $stmt = $conexao->prepare("UPDATE alunos SET nome=?, materia=?, nota1=?, nota2=?, nota3=? WHERE id = ?");
            $stmt->bindParam(5, $id);
        } else {
            $stmt = $conexao->prepare("INSERT INTO alunos (nome, materia, nota1, nota2, nota3) VALUES (?, ?, ?, ?, ?)");
        }
        $stmt->bindParam(1, $nome);
        $stmt->bindParam(2, $materia);
        $stmt->bindParam(3, $nota1);
        $stmt->bindParam(4, $nota2);
        $stmt->bindParam(5, $nota3);

 
        if ($stmt->execute()) {
            if ($stmt->rowCount() > 0) {
                echo "Dados cadastrados com sucesso!";
                $id = null;
                $nome = null;
                $materia = null;
                $nota1 = null;
                $nota2 = null;
                $nota3 = null;

            } else {
                echo "Erro ao tentar efetivar cadastro";
            }
        } else {
            throw new PDOException("Erro: Não foi possível executar a declaração sql");
        }
    } catch (PDOException $erro) {
        echo "Erro: ".$erro->getMessage();
    }
}
 
// Bloco if que recupera as informações no formulário, etapa utilizada pelo Update
if (isset($_REQUEST["act"]) && $_REQUEST["act"] == "upd" && $id != "") {
    try {
        $stmt = $conexao->prepare("SELECT * FROM alunos WHERE id = ?");
        $stmt->bindParam(1, $id, PDO::PARAM_INT);
        if ($stmt->execute()) {
            $rs = $stmt->fetch(PDO::FETCH_OBJ);
            $id = $rs->id;
            $nome = $rs->nome;
            $materia = $rs->materia;
            $nota1 = $rs->nota1;
            $nota2 = $rs->nota2;
            $nota3 = $rs->nota3;


        } else {
            throw new PDOException("Erro: Não foi possível executar a declaração sql");
        }
    } catch (PDOException $erro) {
        echo "Erro: ".$erro->getMessage();
    }
}
 
// Bloco if utilizado pela etapa Delete
if (isset($_REQUEST["act"]) && $_REQUEST["act"] == "del" && $id != "") {
    try {
        $stmt = $conexao->prepare("DELETE FROM contatos WHERE id = ?");
        $stmt->bindParam(1, $id, PDO::PARAM_INT);
        if ($stmt->execute()) {
            echo "Registo foi excluído com êxito";
            $id = null;
        } else {
            throw new PDOException("Erro: Não foi possível executar a declaração sql");
        }
    } catch (PDOException $erro) {
        echo "Erro: ".$erro->getMessage();
    }
}
?>
<!DOCTYPE html>
    <html>
        <head>
        <link rel="stylesheet" href="style.css">
            <meta charset="UTF-8">
            <title>Lista de alunos</title>
        </head>
        <body>
            <center>
                <table border="" width="1200px" >


            <form action="?act=save" method="POST" name="form1" >
                <h1>REGISTRO DE ALUNOS</h1>
                <hr>
                <input type="hidden" name="id" <?php
                 
                // Preenche o id no campo id com um valor "value"
                if (isset($id) && $id != null || $id != "") {
                    echo "value=\"{$id}\"";
                }
                ?> />
                Nome:
               <input type="text" name="nome" <?php
 
               // Preenche o nome no campo nome com um valor "value"
               if (isset($nome) && $nome != null || $nome != "") {
                   echo "value=\"{$nome}\"";
               }
               ?> />
               materia:
               <input type="text" name="materia" <?php
 
               // Preenche o email no campo email com um valor "value"
               if (isset($materia) && $materia != null || $materia != "") {
                   echo "value=\"{$materia}\"";
               }
               ?> />
               nota1:
               <input type="text" name="nota1" <?php
 
               // Preenche o celular no campo celular com um valor "value"
               if (isset($nota1) && $nota1 != null || $nota1 != "") {
                   echo "value=\"{$nota1}\"";
               }

            ?> />
            nota2:
            <input type="text" name="nota2" <?php

            // Preenche o celular no campo celular com um valor "value"
            if (isset($nota2) && $nota2 != null || $nota2 != "") {
                echo "value=\"{$nota2}\"";
            }
            
            ?> />
            nota3:
            <input type="text" name="nota3" <?php

            // Preenche o celular no campo celular com um valor "value"
            if (isset($nota3) && $nota3 != null || $nota3 != "") 
                echo "value=\"{$nota3}\"";

               ?> />
               <input type="submit" value="salvar" />
               <input type="reset" value="Novo" />
               <hr>
            </form>
            <table border="1" width="100%">
                <tr>
                    <th>Nome</th>
                    <th>materia</th>
                    <th>nota1</th>
                    <th>nota2</th>
                    <th>nota3</th>

                </tr>
                <?php
 
                // Bloco que realiza o papel do Read - recupera os dados e apresenta na tela
                try {
                    $stmt = $conexao->prepare("SELECT * FROM alunos");
                    if ($stmt->execute()) {
                        while ($rs = $stmt->fetch(PDO::FETCH_OBJ)) {
                            echo "<tr>";
                            echo "<td>".$rs->nome."</td><td>".$rs->materia."</td><td>".$rs->nota1
                                       ."</td><td>".$rs->nota2."</td><td>".$rs->nota3."</td><td><center><a href=\"?act=upd&id=".$rs->id."\">[Alterar]</a>"
                                       ."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;"
                                       ."<a href=\"?act=del&id=".$rs->id."\">[Excluir]</a></center></td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "Erro: Não foi possível recuperar os dados do banco de dados";
                    }
                } catch (PDOException $erro) {
                    echo "Erro: ".$erro->getMessage();
                }
                ?>
            </table>
        </body>
    </html>