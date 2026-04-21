<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DigiDesk</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

</head>

<body>
    <div class="container mt-5">
        <h1 class="text-center mb-4">DigiDesk</h1>
        <div class="row">
            <?php
            // URL da API de Digimons
            $url = "https://digimon-api.vercel.app/api/digimon";

            // Pega os dados da API
            $resposta = file_get_contents($url);

            // Converte o JSON para um array
            $digimons = json_decode($resposta, true);

            // Quantos digimons por página
            $porPagina = 12;

            // Página atual (vem da URL)
            $paginaAtual = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;

            // Calcular início
            $inicio = ($paginaAtual - 1) * $porPagina;

            // Pegar só os da página atual
            $digimonsPagina = array_slice($digimons, $inicio, $porPagina);

            // Total de páginas
            $totalPaginas = ceil(count($digimons) / $porPagina);

            // Percorre o array de Digimons
            foreach ($digimonsPagina as $digimon) {
                echo '
                <div class="col-6 col-md-4 col-lg-2 mb-4">
                    <div class="card h-100 text-center shadow">
                        <img src="' . $digimon['img'] . '" class="card-img-top p-3" alt="' . $digimon['name'] . '">
                        
                        <div class="card-body">
                            <h5 class="card-title">' . $digimon['name'] . '</h5>
                            <p class="card-text">' . $digimon['level'] . '</p>
                        </div>
                     </div> 
                </div>
            ';
            }
            ?>
        </div>
        <nav>
            <ul class="pagination justify-content-center">

                <?php for ($i = 1; $i <= $totalPaginas; $i++) { ?>

                    <li class="page-item <?php if ($i == $paginaAtual) echo 'active'; ?>">
                        <a class="page-link" href="?pagina=<?php echo $i; ?>">
                            <?php echo $i; ?>
                        </a>
                    </li>

                <?php } ?>

            </ul>
        </nav>
    </div>
</body>

</html>