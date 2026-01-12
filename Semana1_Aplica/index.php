<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mi Web Personal</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="container">
        <h1>Mi Página Web Personal</h1>

        <section class="perfil">
            <h2>Información Personal</h2>
            <p><strong>Nombre:</strong> Victor Grefa</p>
            <p><strong>Carrera:</strong> Software</p>
            <p><strong>Ciudad:</strong> Lago Agrio, Ecuador</p>
            <p><strong>Descripción:</strong> Estudiante interesado en el desarrollo web y programación.</p>
        </section>

        <section class="calculadora">
            <h2>Calculadora en PHP</h2>

            <form method="post">
                <input type="number" name="num1" required placeholder="Número 1">
                <input type="number" name="num2" required placeholder="Número 2">

                <select name="operacion">
                    <option value="suma">Suma</option>
                    <option value="resta">Resta</option>
                    <option value="multiplicacion">Multiplicación</option>
                    <option value="division">División</option>
                </select>

                <button type="submit">Calcular</button>
            </form>

            <?php
            if ($_POST) {
                $num1 = $_POST['num1'];
                $num2 = $_POST['num2'];
                $operacion = $_POST['operacion'];
                $resultado = 0;

                switch ($operacion) {
                    case "suma":
                        $resultado = $num1 + $num2;
                        break;
                    case "resta":
                        $resultado = $num1 - $num2;
                        break;
                    case "multiplicacion":
                        $resultado = $num1 * $num2;
                        break;
                    case "division":
                        if ($num2 != 0) {
                            $resultado = $num1 / $num2;
                        } else {
                            echo "<p class='error'>No se puede dividir entre cero</p>";
                            exit;
                        }
                        break;
                }

                echo "<p class='resultado'>Resultado: $resultado</p>";
            }
            ?>
        </section>
    </div>

</body>
</html>
