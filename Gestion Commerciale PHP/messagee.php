<?php
if(isset( $_SESSION['messagee'])) :
?>

<div class="alert alert-danger alert-dismissible fade show" role="alert"> 
            <strong></strong> <?= $_SESSION['messagee']; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria_label="close"></button>
       

        </div>

        <?php
        unset($_SESSION['messagee']);
        endif ;
        ?>