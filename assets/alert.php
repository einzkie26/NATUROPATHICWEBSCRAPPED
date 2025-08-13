<?php if (isset($_SESSION["error"])): ?>
                    <div id="errorAlert" class="alert alert-danger py-3 px-3" role="alert">
                        <?php 
                            echo $_SESSION["error"]; 
                            unset($_SESSION["error"]);
                        ?>
                    </div>
                <?php endif; ?>

    <?php if (isset($_SESSION["success"])): ?>
                    <div id="successAlert" class="alert alert-success py-3 px-3" role="alert">
                        <?php 
                            echo $_SESSION["success"]; 
                            unset($_SESSION["success"]);
                        ?>
                    </div>
                <?php endif; ?>