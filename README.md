# Templa

![templa](./html/images/templa.jpeg)

![php](https://img.shields.io/badge/PHP-v8.4-blue)

Templa is a simple template engine for PHP.

## Usage

```shell
$ git clone https://codeberg.org/pecslats/templa.git

# or
$ git clone https://github.com/pecslats/templa.git
```

```shell
$ mv templa mywebsite
$ cd mywebsite
$ mv templates/base/{base.default.php,base.php}
```

Set the document root to mywebsite/html.

When using [Docker](https://www.docker.com)

```shell
$ docker compose up -d

# Access http://localhost
```

Start/Stop Docker container

```shell
$ docker compose start
$ docker compose stop
```
