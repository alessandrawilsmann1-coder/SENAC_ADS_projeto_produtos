<?php
session_start();
include "conexao.php";
?>


<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trabalho - Produtos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
    <div class="container">
        <h1>Estoque de livros</h1>
       
            <?php 
                if(!isset($_GET['editar'])){
          
            ?>
        <div class="input-group mb-3">
        </div>
        <form action="/produtos/acao.php?a=cadastrar" method="post">
            <div class="mb-3">
                <hr>
                <label class="form-label">
                    Nome do Livro
                </label>
                <input type="text" class="form-control" name="titulo" 
                    placeholder="Nome do livro - Autor" required>
            <hr>
            </div>
                <label class="form-label">
                    Gênero Literário
                </label> 
                <br>
                    <select name="genero" required>
                        <option value="" disabled selected>Selecione...</option>
                        <option value="romance">Romance</option>
                        <option value="distopia">Distopia</option>
                        <option value="ficcaocientifica">Ficção Científica</option>
                        <option value="suspense">Suspense</option>
                        <option value="terror">Terror</option>
                        <option value="fantasia">Fantasia</option>
                    </select>
                    <hr>
                    <label class="form-label">
                       Sinopse
                    </label>
                   <textarea name="sinopse" id="" action="" class="form-control"></textarea>
                   <hr>
                    <label class="form-label">
                        Preço
                    </label>
                        <input type="text" class="form-control" name="preco" 
                            placeholder="" required>
                <hr>
                <label class="form-label">
                    Quantidade
                </label>
                <input type="text" class="form-control" name="quantidade" 
                    placeholder="" required>
                <hr>
                <label class="form-label">
                    Status
                </label> 
                <select name="status" required>
                    <option value="" disabled selected>Selecione...</option>
                    <option value="disponivel">Disponivel</option>
                    <option value="indisponivel">Indisponivel</option>
                    <option value="chegando">Chegando</option>   
                </select>
                <hr>
                <input type="submit" class="btn btn-primary" value="Cadastrar">             
                </div>
        </form>

        <?php 
        }else{
            $livros = $_GET['editar']; 
           

            $sql = "SELECT * FROM livros WHERE id = $livros";
            $execucao = $pdo->query($sql);
            $livros =  $execucao->fetchAll(PDO::FETCH_ASSOC);
            foreach ($livros as $key => $value) {


             ?>
        <form action="/produtos/acao.php?a=editar" method="post">
            <input type="hidden" name="id" value="<?= $value['id'] ?>">
            <div class="mb-3">
                 <label class="form-label">
                       Editar livro
                    </label> <br>
                <label class="form-label">
                    Nome do Livro
                </label>
                <input type="text" class="form-control" name="titulo" 
                 placeholder="" required
                 value="<?php echo  $value['titulo']; ?>">
                </div> 
                    <label class="form-label">
                        Gênero Literário
                    </label> 
                    <br>
                    <select name="genero" required>
                        <option value="" disabled selected>Selecione...</option>
                        <option value="romance"<?php if($value['genero'] == 'romance'){ echo 'selected';}?>>Romance</option>
                        <option value="distopia"<?php if($value['genero'] == 'distopia'){ echo 'selected';}?>>Distopia</option>
                        <option value="ficcaocientifica"<?php if($value['genero'] == 'ficcaocientifica'){ echo 'selected';}?>>Ficção Científica</option>
                        <option value="suspense"<?php if($value['genero'] == 'suspense'){ echo 'selected';}?>>Suspense</option>
                        <option value="terror"<?php if($value['genero'] == 'terror'){ echo 'selected';}?>>Terror</option>
                        <option value="fantasia"<?php if($value['genero'] == 'fantasia'){ echo 'selected';}?>>Fantasia</option>
                    </select>
                    <hr>
                    <label class="form-label">
                       Sinopse
                    </label>
                   <textarea name="sinopse" id="" class="form-control" value="<?php echo $value['sinopse']?>"></textarea>
                    <hr>
                     <label for="">preço</label>
                <input type="" class="form-control" 
                    value="<?php echo $value['preco']?>" 
                     name="preco"><br>
                <hr> 
                <hr>
                     <label for="">quantidade</label>
                <input type="" class="form-control" 
                    value="<?php echo $value['quantidade']?>" 
                     name="quantidade"><br>
                <hr> 
                    <select name="status" required>
                        <option value="" disabled >Selecione...</option>
                        <option value="disponivel" <?php if($value['status'] == 'disponivel'){ echo 'selected';}?>>disponivel</option>
                        <option value="indisponivel" <?php if($value['status'] == 'indisponivel'){ echo 'selected';}?>>indisponivel</option>
                        <option value="chegando" <?php if($value['status'] == 'chegando'){ echo 'selected';}?>>chegando</option>
                    </select>
                    <hr>

                <hr>
                <input type="submit" value="Salvar">             
            </div>
        </form>
 <?php 
            } // aqui finaliza o Foreach
    } // aqui finaliza o IF de editar ?>
    </div>

 <hr>
    <div class="container">
        <h2>Estoque de Livros</h2>
        <?php 

        $stmt = $pdo->query("SELECT * FROM livros ORDER BY id DESC");
        $livros = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $limite_linhas = 5; //limiete opor pagina
        $pagina = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;//pagina atual
        if ($pagina < 1){
            $pagina = 1;
        } 

        $offset = ($pagina - 1) * $limite_linhas;//calcula a pagina
        $sql = "SELECT * FROM livros ORDER BY id DESC LIMIT $limite_linhas OFFSET $offset";//consulta no banvco
        $execucao = $pdo->query($sql);

        ?>
        
        <table class="table table-dark table-hover">
        <div style="text-align: right" >
        <form action="" method="get">
            <input type="text" name="busca" placeholder="Pesquisar livros">
            <button type="submit" class="btn btn-info">Buscar</button>
        </form>
    </div>
            <thead>
                <tr class="<?php echo $limite_linhas;?>">
                <th scope="col">ID</th>
                <th scope="col">Título</th>
                <th scope="col">Gênero</th>
                <th scope="col">Sinopse</th>
                <th scope="col">Preço</th>
                <th scope="col">Quantidade</th>
                <th scope="col">Status</th>
                <th>Ações</th>
                </tr>
                
            </thead>
            <tbody>

                <?php 
                if (isset($_GET['busca']) && !empty($_GET['busca'])) {//verifica de foi feita a pesuisa
                    $termo = $_GET['busca'];
                    
                    $sql = "SELECT * FROM livros WHERE titulo ILIKE :termo ORDER BY id DESC";
                    // $execucao = $pdo->query($sql);
                    $stmt = $pdo->prepare($sql);
                    $stmt->bindValue(':termo', '%' . $termo . '%', PDO::PARAM_STR);
                    $stmt->execute();
                    $livros = $stmt->fetchAll(PDO::FETCH_ASSOC);
                    
                    } else {
                    // Se não houver busca, mostra tudo
                    $sql = "SELECT * FROM livros ORDER BY id DESC";
                    $execucao = $pdo->query($sql);
                    $livros =  $execucao->fetchAll(PDO::FETCH_ASSOC);}
                    foreach ($livros as $key => $value){

                    switch ($value['status']) {
                        case 'disponivel':
                            $cor_linha = "table-success";
                            break;
                        case 'indisponivel':
                            $cor_linha = "table-danger";
                            break;
                        case 'chegando':
                            $cor_linha = "table-light";
                        break;
                        }
                ?>
                        
                <tr class="<?php echo $cor_linha;?>">
                    <th scope="row"><?php echo $value['id']; ?></th>
                    <td><?php echo $value['titulo']; ?></td>      
                    <td><?php echo $value['genero']; ?></td>  
                    <td  >
                        <button type="button" class="btn btn-primary" href="" data-bs-toggle="modal" data-bs-target="#staticBackdrop">
                            Acessar
                        </button>
                    <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                            <div class="modal-header" id="">
                                <h1 class="modal-title fs-5" id="staticBackdropLabel"><?php echo $value['titulo'];?></h1>
                            </div>
                            <div class="modal-body">
                                <?php echo $value['sinopse'];?>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
                            </div>
                            </div>
                        </div>
                    </div>
                    </td>
                    
                    <td><?php echo $value['preco']; ?></td>     
                    <td><?php echo $value['quantidade']; ?></td>    
                    <td><?php echo $value['status']; ?></td>     
                    <td> 
                        <a href="/produtos/acao.php?a=deletar&id=<?php echo $value['id']?>" onclick="return confirm('Tem certeza que deseja deletar?');">
                            Deletar
                        </a>
                        -
                         <a href="/produtos/index.php?editar=<?php echo $value['id']?>">
                            Editar
                        </a>
                    </td>             
                </tr>  
                <?php
                    }
                ?>
                
               
            </tbody>alterei aqui
            </table>

            <nav aria-label="Page navigation example">
                <ul class="pagination">
                    <li class="page-item">
                        <a class="page-link" href="?pagina=<?php $pagina-1?>" aria-label="Previous">
                            <span aria-hidden="true">&laquo;</span>
                        </a>
                    </li>
                <li class="page-item"><a class="page-link" href=""></a> Páginas </li>
                <li class="page-item">
                    <a class="page-link" href="?pagina=<?php $pagina+1?>" aria-label="Next">
                        <span aria-hidden="true">&raquo;</span>
                    </a>
                </li>
                </ul>
            </nav>
           
        
    </div>

















<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>