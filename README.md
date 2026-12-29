# PHP, MySQL и PostgreSQL в Docker Compose

[Исходное задание](https://github.com/666sempron999/docker-compose-training). Приложение выполняет два независимых SQL-запроса и показывает результат на одной странице. Данные не копируются из одной СУБД в другую.

## Запуск

В каталоге проекта с установленным Docker Compose v2 выполните

```sh
docker compose up -d --build --wait
docker compose ps
sh check.sh
```

| Сервис | Назначение |
| --- | --- |
| [www](http://127.0.0.1:8001/) | Apache и PHP 8.4 с PDO. На странице две таблицы по три строки |
| db | MySQL 8.4, база `myDb`, таблица `Person`. Начальные данные из [dump/myDb.sql](dump/myDb.sql) |
| postgresql | PostgreSQL 17, база `people`, таблица `person`. Начальные данные из [postgres/01-person.sql](postgres/01-person.sql) |
| [phpMyAdmin](http://127.0.0.1:8000/) | Вход в MySQL под именем `student` с учебным паролем `mysql-demo` |

Оба веб-сервиса доступны только на локальном компьютере. Базы работают внутри сети Compose. Учебные пароли можно заменить переменными `MYSQL_PASSWORD` и `POSTGRES_PASSWORD` в файле `.env` перед первым запуском.

## Образ PostgreSQL

Compose загружает [skotinka/docker-lab-postgres:1.0](https://hub.docker.com/r/skotinka/docker-lab-postgres) из Docker Hub. Образ поддерживает Linux на AMD64 и ARM64. Для самостоятельной сборки из корня проекта выполните `docker build -t skotinka/docker-lab-postgres:1.0 ./postgres`.

[Dockerfile](postgres/Dockerfile) расширяет `postgres:17-alpine` и включает SQL-файл в каталог инициализации. При первом запуске с пустым томом создаются таблица и записи. Для проверки содержимого выполните

```sh
docker compose exec postgresql psql -U student -d people -c 'SELECT id, name FROM person ORDER BY id;'
```

В [index.php](www/index.php) подключение выполняется по именам сервисов `db` и `postgresql`. Проверки готовности выполняют запрос к каждой таблице до запуска приложения. Если одна база станет недоступна, страница сохранит результаты второй и вернёт статус HTTP 503.

Команда `docker compose down` останавливает проект и сохраняет оба тома. При повторном запуске SQL-файлы не выполняются заново.
