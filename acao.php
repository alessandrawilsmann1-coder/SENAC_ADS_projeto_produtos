
<?php
session_start();

include "conexao.php";


switch ($_GET['a']) {
    case 'cadastrar':
           
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

                $titulo= $_POST['titulo'];
                $genero= $_POST['genero'];
                $sinopse= $_POST['sinopse'];
                $preco= $_POST['preco'];
                $quantidade= $_POST['quantidade'];
                $status= $_POST['status'];

                $sql = "INSERT INTO livros (titulo, genero, sinopse, preco, quantidade, status)
                        VALUES (:titulo, :genero, :sinopse, :preco, :quantidade, :status)";
                
                $execucao = $pdo->prepare($sql);

                $execucao->execute([':titulo' => $titulo,
                     ':genero' => $genero,
                     ':sinopse' => $sinopse,
                     ':preco' => $preco,
                     ':quantidade' => $quantidade,
                     ':status' => $status]);
        //  echo 'livros criada com sucesso: ' . $pdo->lastInsertId();
        //  exit();
                     
        }

           
            header("Location: /produtos/index.php ");
            exit; 
        break;

    case 'deletar':
        
        $qual = $_GET['id'];
       
        $sql = "DELETE FROM livros WHERE id = $qual";
        
        $execucao = $pdo->query($sql);

        header("Location: /produtos/index.php ");

        break;


    case 'editar':
        $titulo= $_POST['titulo'];
        $genero= $_POST['genero'];
        $sinopse= $_POST['sinopse'];
        $preco= $_POST['preco'];
        $quantidade= $_POST['quantidade'];
        $status= $_POST['status'];
        $id = $_POST['id'];

        $sql = "UPDATE livros
                SET titulo = :titulo, genero = :genero, sinopse = :sinopse, preco = :preco, quantidade = :quantidade, status = :status
                WHERE id = :id";

        $preparacao = $pdo->prepare($sql);

       $executa = $preparacao->execute([':titulo' => $titulo,
            ':genero' => $genero,
            ':sinopse' => $sinopse,
            ':preco' => $preco,
            ':quantidade' => $quantidade,
            ':status' => $status,
            ':id' => $id]);


        header("Location: /produtos/index.php ");

        break;
    default:
        # code...
        break;
}


