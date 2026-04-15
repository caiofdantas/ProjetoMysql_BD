<?php
    namespace Projeto\DAO;
    require_once('Conexao.php');

    class Excluir{
        function excluirCliente(Conexao $conexao, 
                           int $codigo)
        {
            try{
            $conn = $conexao->conectar();//Abriri o acesso ao BD
            $sql  = "delete from cliente where codigo ='$codigo'";
            $result = mysqli_query($conn, $sql);
            //Fechar a conexao com banco
            mysqli_close($conn);
            //Aviso para o usuário se o dado foi colocado na tabela 
            if($result){
                return "<br><br>Excluido com sucesso!";
            }
            return "<br><br>Não Excluido!";
            }
            catch(Exception $erro)
            {
                echo $erro;
            }
        }//fim do catch
    }//fim do metodo
?>