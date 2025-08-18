# お問い合わせフォーム

## 環境構築

### Docker ビルド

1. [git clone リンク SSH]

```
git@github.com:Hideaki-Iida-tech/fashionably_late.git
```

[git clone リンク HTTPS](https://github.com/Hideaki-Iida-tech/fashionably_late.git)

2.

```

docker-compose up -d --build

```

＊MySQL は、OS によって起動しない場合があるのでそれぞれの PC に合わせて docker-compose.yml ファイルを編集してください。

### Laravel 環境構築

1.

```
docker-compose exec php bash
```

2.

```
composer install
```

3..env.example ファイルから.env を作成し、環境変数を変更

4.

```
php artisan key:generate
```

5.

```
php artisan migrate
```

6.

```
php artisan db:seed
```

## 使用技術

- PHP 8.1

- Laravel 8.83

- MySQL 8.0

- Fortify

## ER 図

![ER図](docs/er/contact.drawio.svg)

## URL

- 開発環境：[http://localhost](http://localhost)

- phpMyAdmin：[http://localhost:8080](http://localhost:8080/)
