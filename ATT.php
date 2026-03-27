<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>3 programas</title>
</head>
<body>
    
    <h1>ATIVIDADE DE 3 PROGRAMAS</h1>

    <?php
    
    $A = 13;

        if($A > 10) 
            {
                echo "ACIMA DE 10";

                if($A > 20)
                    {
                        echo "E TAMBÉM ACIMA DE 20";
                    }
                else
                    {
                        echo "MAS NÃO ACIMA DE 20 <br> <br>";
                    }
            }

-
            
    $T = date("H");

    if ($T < "10")
        {
        echo "TENHA UM BOM DIA";
        }
    elseif($T < "20") {
        echo "TENHA UMA BOA TARDE";
    }
    else{
        echo "TENHA UMA BOA NOITE <br> <br>";
    }

    for ($NUMERO = 0; $NUMERO <=10; $NUMERO++) {
        echo "O NÚMERO É: $NUMERO <br>";
    }
    ?>
</body>
</html>