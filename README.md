# 在庫管理システム

# システム概要

商品の在庫情報を管理するための在庫を管理するシステムです。倉庫スタッフが商品の登録・編集、入出庫管理、在庫状況の確認などを行うことができます。
在庫数が少ない商品を目立たせ、入出庫履歴を確認でき在庫状況を正確に把握することでトラブルをなくし、効率化を目的としています。

# 環境構築の手順

前提条件
・Gitがインストールされていること。
・Docker Desktopがインストールされ、起動できること。
・Windowsの場合は、WSLのセットアップが完了し、Docker DesktopのWSL連携が設定済みであること。

Gitからのクローン手順

1. クローン用のURLを取得する
   GitHubで在庫管理システムのリポジトリを開き、緑色の 「Code」→「HTTPS」 からURLをコピーします。 在庫管理システムのリポジトリ

2. 作業したい場所で git clone を実行する。
   コピーしたURLを指定すると、プロジェクトのフォルダが作られます。
   git clone https://github.com/kojima0426/kojima-yuki_inventory.git

3. Docker Desktopの起動確認

4. ターミナルの起動
   Windowsの場合　WSLのターミナルを開く

5. 作成されたフォルダに移動する
   以降のコマンドは、このフォルダの中で実行します。
   cd kojima-yuki_inventory

6. `.env.example`をコピー→`.env`にリネーム
   .env.example をコピーして、この環境で使う .env を作ります。

7. コピーした .env を以下のMySQL用に置き換える
   DB_CONNECTION=mysql
   DB_HOST=mysql
   DB_PORT=3306
   DB_DATABASE=laravel
   DB_USERNAME=sail
   DB_PASSWORD=password

8. PHPの依存ライブラリをインストールする
   PHP 8.3のComposer用コンテナで composer install を実行します。./vendor/bin/sail が使えるようになります。次の6行はまとめて実行します。
   docker run --rm \
    -u "$(id -u):$(id -g)" \
    -v "$(pwd):/var/www/html" \
    -w /var/www/html \
    laravelsail/php83-composer:latest \
    composer install --ignore-platform-reqs

9. コンテナを起動させる
   　　./vendor/bin/sail up -d

    ※phpMyAdminは標準でポート 8080 を使用します。起動時に8080番ポートが使用中と表示された場合は、次のコマンドで8081番を指定して起動します。
    　FORWARD_PHPMYADMIN_PORT=8081 ./vendor/bin/sail up -d

10. アプリケーションの準備 (アプリケーションキーの生成とデータベースの初期化)
    ./vendor/bin/sail artisan key:generate
    ./vendor/bin/sail artisan migrate --seed

11. 画面表示に必要なパッケージをインストールする
    ./vendor/bin/sail artisan storage:link
    ./vendor/bin/sail npm ci
    ./vendor/bin/sail npm run build

12. ブラウザーで画面を確認する
    http://localhost/login を開く。
    下記のテスト用アカウントでログインし、商品メニューから商品一覧が表示されることを確認します。

13. phpMyAdminで初期データを確認する(8081の場合下のURL)
    通常は [phpMyAdmin（8080）](http://localhost:8080/) を開きます。
    手順9で8081番を指定した場合は [phpMyAdmin（8081）](http://localhost:8081/) を開きます。

    `.env` の `DB_USERNAME` と `DB_PASSWORD` の値でログインし、
    `DB_DATABASE` に設定したデータベースを選びます。
    初期データの件数と、`users` テーブルの `password` 列が
    ハッシュ化されていることを確認します。

# テスト用アカウント

担当者 メールアドレス パスワード
テスト担当者1 staff1@example.com password1234
テスト担当者2 staff2@example.com password1234
テスト担当者3 staff3@example.com password1234

#　実装した機能

| 番号 | 機能 | 実装内容 |
| F01 | ログイン・ログアウト | 登録済みのユーザーでログインし、ヘッダーからログアウトできます。 |
| F02 | ユーザー登録 | 名前・メールアドレス・パスワードを入力してアカウントを作成できます。 |
| F03 | 商品管理 | 商品の一覧・詳細表示、登録・編集・削除ができます。入出庫履歴がある商品は削除を制限します。 |
| F04 | カテゴリ管理 | カテゴリの一覧表示、登録・編集・削除ができます。商品に使われているカテゴリは削除を制限します。 |
| F05 | 仕入先管理 | 仕入先の一覧表示、登録・編集・削除ができます。商品に使われている仕入先は削除を制限します。 |
| F06 | 入庫・出庫の登録 | 入庫・出庫を登録して在庫数を更新し、担当者と履歴を記録します。在庫数を超える出庫はエラーを表示します。 |
| F07 | 入出庫履歴の一覧 | 全商品の入出庫履歴を新しい順に表示し、商品名から商品詳細へ移動できます。 |
| F08 | 商品の検索・絞り込み | 商品名の部分一致、カテゴリ、仕入先、在庫が少ない商品の条件を組み合わせて検索できます。 |
| F09 | 在庫アラート | 在庫数が発注点以下の商品を、商品一覧とダッシュボードで確認できます。 |
| F10 | トランザクション | 入出庫履歴の登録と在庫数の更新を同じトランザクションで行い、対象商品の行をロックしてから在庫数を確認します。 |
| F11 | 商品画像のアップロード | 商品に画像を1枚登録し、一覧や詳細に表示できます。編集時に画像を差し替えられます。 |
| F12 | 在庫一覧APIと非同期表示 | ダッシュボードでは、在庫アラートをAPIから `fetch` で取得し、ページ全体の再読み込みなしで更新できます。対象が0件の場合や通信に失敗した場合は、メッセージを表示します。 |

## 工夫したところ

カテゴリと仕入先は、それぞれ登録と編集で同じBladeを使い、タイトル・ボタンの文言・送信先を切り替えています。

##　苦労したところ
商品画像の更新処理
商品を編集するとき、新しい画像を選んだ場合は画像を差し替えて古いファイルを削除し、画像を選ばずに商品情報だけ更新した場合は、登録済みの画像を引き継ぐようにしました。操作に応じて、画像ファイルを削除するタイミングを考えながら試していました。

新規クローンでの環境構築
そもそも環境構築の内容を忘れていたので、教材を読み直して内容を確認したりネットの記事を参考するところから始まりました。
開発環境ではMySQLで動いていましたが、新規クローンでは .env.example をコピーするとSQLiteの設定が引き継がれ、DBの初期化で止まりました。コピー先の .env をSail起動前にMySQL用に変更し、ログインして商品一覧が表示されるところまで確認しました。

<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

You may also try the [Laravel Bootcamp](https://bootcamp.laravel.com), where you will be guided through building a modern Laravel application from scratch.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com/)**
- **[Tighten Co.](https://tighten.co)**
- **[WebReinvent](https://webreinvent.com/)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel/)**
- **[Cyber-Duck](https://cyber-duck.co.uk)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Jump24](https://jump24.co.uk)**
- **[Redberry](https://redberry.international/laravel/)**
- **[Active Logic](https://activelogic.com)**
- **[byte5](https://byte5.de)**
- **[OP.GG](https://op.gg)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

# management
