<?php
    namespace Projeto\DAO;
    require_once('Conexao.php');

    class Atualizar{
        function AtualizarCliente(Conexao $conexao, 
                           int $codigo,
                           string $campo,
                           string $novoDado)
        {
            try{
            $conn = $conexao->conectar();//Abriri o acesso ao BD
            $sql  = "update cliente set $campo = '$novoDado' where codigo = '$codigo'";
            $result = mysqli_query($conn, $sql);
            //Fechar a conexao com banco
            mysqli_close($conn);
            //Aviso para o usuário se o dado foi colocado na tabela 
            if($result){
                return "<br><br>Atualizado com sucesso!";
            }
            return "<br><br>Não Atualizado!";
            }
            catch(Exception $erro)
            {
                return "<br><br>Algo deu errado!!!<br><br> $erro";
            }
        }//fim do catch
    }//fim do metodo
?>