<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <style>
        body {
            font-family: sans-serif;
            margin: 40px;
        }
        form {
            width: 300px;
        }
        label {
            display: block;
            margin-bottom: 10px;
            font-size: 14px;
        }
        input {
            width: 100%;
            padding: 5px;
            margin-top: 5px;
            box-sizing: border-box;
        }
        button {
            padding: 5px 15px;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <form action="">
        <label>Имя
            <input type="text" placeholder="Ivan">
        </label>

        <label>Фамилия
            <input type="text" placeholder="Ivanov">
        </label>

        <label>Email
            <input type="email" placeholder="email@mail.com">
        </label>

        <label>Phone
            <input type="tel">
        </label>

        <label>Дата рождения
            <input type="date">
        </label>

        <button type="submit">Добавить студента</button>
        <button type="reset">Заполнить заново</button>
    </form>
</body>
</html>
