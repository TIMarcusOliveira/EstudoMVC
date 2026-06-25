<p>
    <?php
        echo "<br>listar todos Jogos<br>";
        foreach($games as $game){
            echo $game->getId();
            echo $game->getTitulo();
            echo $game->getGenero();
            echo $game->getAno();
            echo " <br> ";
        }
    ?>
<p>