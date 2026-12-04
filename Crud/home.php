<?


?>

<!DOCTYPE html>
    <html>
        <head>
            <meta charset="UTF-8">
            <title>Agenda de alunos</title>
        </head>
        <body>
            <form action="?act=save" method="POST" name="form1" >
                <h1>Agenda de alunos</h1>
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

               {
               ?> />
               nota2:
               <input type="text" name="nota2" <?php
 
               // Preenche o celular no campo celular com um valor "value"
               if (isset($nota2) && $nota2 != null || $nota2 != "") 
                   echo "value=\"{$nota2}\"";}
                {
                   ?> />
                   nota3:
                   <input type="text" name="nota3" <?php
     
                   // Preenche o celular no campo celular com um valor "value"
                   if (isset($nota3) && $nota3 != null || $nota3 != "") 
                       echo "value=\"{$nota3}\""; }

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
                    require(conexao.php);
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