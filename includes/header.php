<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Final Frame</title>
  <meta name="description" content="O seu site definitivo de recomendações de filmes">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="header.css">
  <link rel="icon" type="image/png" href="img/logo_size.jpg">
</head>
<body>
  <style>

*{
  color: rgb(255, 255, 255);
}

body {
  background-color: grey;
  margin-top: 140px; /* compensa a altura do header para que o conteúdo não fique oculto */
}

h1{
  font-size: 66px;
}

.header-inner-content {
  transition: background-color 0.3s ease;
  display: flex;
  top: 0;                 /* gruda no topo */
  right: 0;               /* gruda na direita */
  width: calc(100vw - 10px); /* ocupa quase toda a largura, com 10px de folga na direita */
  height: 120px;          /* altura visível do banner */
  background-color: #830707;
  padding: 20px;
  z-index: 9999;          /* fica acima dos outros elementos */
  align-items: center;
  padding-bottom: 1%;
  padding: 10px 20px 0px 20px;
}

ul{
  list-style: none;
  font-size: 1.2rem;
  margin-left: 320px;
  gap: 40px;
  text-align: center;
  display: flex;
}

.menu {
  display: flex;
  justify-content: flex-end;   /* Centraliza horizontalmente */
  align-items: center; 
  margin-left: 500px;      /* Centraliza verticalmente */
               /* Ocupa toda a altura da tela */
}

.menu ul{
  display: flex;
  gap: 30px;
  justify-content: center;
  list-style: none;
  padding: 0%;
  margin: 0%;
}

.menu li{
  margin: 0% 15px;
}

nav.menu ul li {
  padding-left: 20px; /* afasta os textos para a direita sem afetar o input */
}

.menu a{
  text-decoration: none;
  font-size: 1.7rem;
  color: #fff;
  font-weight: bold;
}

 .logo{
  margin-left: 50px;
 }

  .nav-icon-container input{
    width: 200px;
    border-radius: 20px;
    height: 35px;
    border: none;
    background-color: #5f1414;
    text-align: center;
    margin-left: 75%;
    color: white;
  }

   .nav-icon-container input::placeholder{
    color: white;
   }
   </style>
  <div class="navbari show-menu">
    <div class="header-inner-content">
      <h1 class="logo">Final Frame</h1>
      <nav>
        <ul>
          <li><a href="index.php">Início</a></li>
          <li><a href="catálogo_filmes.php">Filmes</a></li>
          <li><a href="catalogo_series.php">Séries</a></li>
          <li><a href="perfil.php">Conta</a></li>
        </ul>
      </nav>
      <div class="nav-icon-container">
       <form method="get" action="" style="text-align:center; margin: 2rem 0;">
          <input type="text" name="titulo" placeholder="Buscar por título..." style="padding: 0.5rem; width: 250px; border-radius: 5px;">
          <input type="text" name="genero" placeholder="Buscar por gênero..." style="padding: 0.5rem; width: 250px; border-radius: 5px;">
          <div style="display: flex; justify-content: right; margin-bottom: 1.4rem;">
          <button type="submit" style="padding: 0.5rem; width: 100px; border-radius: 5px; background-color: #830707; color: white; border: none;">Pesquisar</button>
          </div>
        </form>

      </div>
    </div>
  </div>

  </body>
</html>