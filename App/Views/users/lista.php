    <p>
        <?php
        foreach($users as $user){
            echo $user->getId();
            echo $user->getNome();
            echo $user->getIdade();
            echo "<br>";
            }
        ?>
    </p>