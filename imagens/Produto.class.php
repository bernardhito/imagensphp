<?php 

class Produto{
    private $Pdo;

    function __construct (){
        $type = "mysql:dbname=";
        $dbName = "ModularProduto";
        $host = "localhost";
        $user = "root";
        $senha = "";


        try {
            $this-> pdo = new PDO ($type.$dbName. ";
                host=".$host, $user, $senha );
        } catch (Exception $e) {
            echo "Erro ao tentar abrir o banco de dados !".$e-> getMessage();
            exit ;




            public function enviarProduto($nome, $descricao, $fotos = array()){


                $sql = "INSERT INTO produtos SET descricao = :d, nome_produto = :n";
                $sql = $this->pdo->prepare($sql);
                $sql ->bindValue(":d", $descricao);
                $sql ->bindValue(":n", $nome);

                $isOk = $sql->execute();

                if($IsOk == true){
                    $id_produto = $this->pdo->LastInsertId();
                }


                if(count($fotos) > 0 ){
                    for ($i = 0; $i < count($fotos); $i ++){
                        $nome_foto = $fotos [$i];
                        echo"<br>";

                        $sql = "INSERT INTO imagens (nome_imagem, fk_id_produto) values(:n,:fk)";
                        $sql = $this->pdo->prepare($sql);
                        $sql->bindValue(":n", $nome_foto);
                        $sql->bindValue(":fk", $id_produto);

                        $isOk = $sql->execute();

                        return $isOk;
                    } 
                }
            }
        }
    }
}