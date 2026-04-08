<?php
    namespace Projeto\DAO;
    require_once('Conexao.php');
    use Projeto\DAO\Conexao;

    class Inserir{
        public function cadastrarCliente(Conexao $conexao,
                                            string $nome,
                                            string $telefone,
                                            string $dtNascimento,
                                            string $endereco)
        {
            try{
            $conn = $conexao->conectar();//Abriri o acesso ao BD
            $sql  = "insert into cliente(codigo, nome, telefone, dtNascimento, endereco) values('','$nome','$telefone','$dtNascimento','$endereco')";
            $result = mysqli_query($conn, $sql);
            //Fechar a conexao com banco
            mysqli_close($conn);
            //Aviso para o usuário se o dado foi colocado na tabela 
            if($result){
                return "<br><br>Inserido com sucesso!";
            }
            return "<br><br>Não Inserido!";
            }
            catch(Exception $erro)
            {
                return "<br><br>Algo deu errado!!!<br><br> $erro";
            }//fim do catch
        }//fim do metodo
    }//fim do insert
?>