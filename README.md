# api-setup-practice

## 概要
COACHTECH 教材 Tutorial 11-1「API開発環境の構築と疎通確認」で作成した成果物です。
Laravel Sailを用いてAPI開発専用の環境を構築し、「Hello World」レベルのシンプルなAPI疎通確認を行いました。

## 使用技術
- PHP 8.x
- Laravel 10.x
- REST API（JSONレスポンス）
- Postman（動作確認）
- Docker / Laravel Sail

## 学んだこと
- **LaravelでのAPIルーティングの仕組み**
  `routes/api.php` に定義したルートには、自動的に `/api` というプレフィックスが付与されるため、実際のアクセスURLが `http://localhost/api/hello` になることを学びました。
- **JSONレスポンスの返却**
  Webページ（HTML）を返す従来のルーティングとは異なり、`response()->json()` を使うことで、システム間でデータをやり取りするための基本形式であるJSONデータを出力する方法を習得しました。
- **Postmanを使用したAPIテストの基本**
  ブラウザを使わずに、HTTPメソッド（GET）やURLを指定して直接APIにリクエストを送信し、返ってくるステータスコード（200 OK）やレスポンスボディを確認する開発フローを学びました。

## 動作確認
1. ターミナルで `api-setup-practice` ディレクトリに移動し、`./vendor/bin/sail up -d` でDockerコンテナを起動します。
2. Postmanを起動し、リクエストメソッドを `GET` に設定します。
3. URLに `http://localhost/api/hello` を入力して「Send」を実行します。
4. ステータスコード `200 OK` とともに、以下のJSONレスポンスが返ってくることを確認しています。

```json
{
    "message": "Hello, API!"
}