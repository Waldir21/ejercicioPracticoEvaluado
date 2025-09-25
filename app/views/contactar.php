<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Formulario de Contacto</h1>
    <form action="/contact" method="POST">
        <label for="email">Correo Electrónico:</label>
        <input type="email" id="email" name="email" required pattern="[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}">
        <br>

        <label for="phone">Número de Teléfono:</label>
        <input type="tel" id="phone" name="phone" required pattern="^\+503[0-9]{8}$">
        <br>

        <label for="dui">Número de DUI:</label>
        <input type="text" id="dui" name="dui" required pattern="^[0-9]{8}-[0-9]{1}$">
        <br>

        <input type="submit" value="Enviar">
    </form>
</body>
</html>