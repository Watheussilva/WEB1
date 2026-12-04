

<?
require(conexao.php);
// Bloco If que Salva os dados no Banco - atua como Create e Update
if (isset($_REQUEST["act"]) && $_REQUEST["act"] == "save" && $nome != "") {
    try {
        if ($id != "") {
            $stmt = $conexao->prepare("UPDATE alunos SET nome=?, materia=?, nota1=? nota2=? nota3=?WHERE id = ?");
            $stmt->bindParam(4, $id);
        } else {
            $stmt = $conexao->prepare("INSERT INTO aluno (nome, materia, nota1, nota2, nota3) VALUES (?, ?, ?, ?, ?)");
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
?>