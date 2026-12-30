# Entity の基本（テーブルとの対応 / リレーション / マイグレーション）

ステップ3（#13〜#17）で学んだことのまとめ。

## 公式ドキュメント

| 内容 | URL |
|---|---|
| Doctrine の基本（Entity・マイグレーション・保存・取得） | https://symfony.com/doc/8.2/doctrine.html |
| リレーション（ManyToOne / OneToMany） | https://symfony.com/doc/8.2/doctrine/associations.html |
| DoctrineFixturesBundle（サンプルデータ） | https://symfony.com/bundles/DoctrineFixturesBundle/current/index.html |
| Doctrine ORM: リレーションの詳細 | https://www.doctrine-project.org/projects/doctrine-orm/en/current/reference/association-mapping.html |
| Doctrine ORM: 属性（`#[ORM\...]`）の一覧 | https://www.doctrine-project.org/projects/doctrine-orm/en/current/reference/attributes-reference.html |
| Doctrine ORM: persist / flush / remove | https://www.doctrine-project.org/projects/doctrine-orm/en/current/reference/working-with-objects.html |

## Entity とは

DB のテーブルの1行を表す PHP のクラス。

```
Book オブジェクト 1つ  ＝  book テーブルの1行
プロパティ（$title）    ＝  列（title）
```

目的は、DB のデータを SQL を書かずに PHP のオブジェクトとして扱うこと。

```php
// Entity がない場合: SQL を書き、結果は配列
$rows = $connection->fetchAllAssociative('SELECT * FROM book');
echo $rows[0]['title'];

// Entity がある場合: Book オブジェクトとして返ってくる
$books = $bookRepository->findAll();
echo $books[0]->getTitle();
```

| | 配列（SQL を直接書く） | Entity |
|---|---|---|
| 書き間違い | `$row['titel']` は実行するまで気づかない | `getTitel()` はすぐエラー。エディタの補完も効く |
| 関連するデータ | もう一度 SQL を書く | `$book->getMemos()` でたどれる |
| 処理を持たせる | できない | メソッドを足せる |

Entity はデータの形を表すだけ。役割は次のように分かれる。

| 役割 | クラス |
|---|---|
| データの形 | Entity（`src/Entity/`） |
| DB から取り出す | Repository（`src/Repository/`）: `find()`、`findAll()`、`findBy()` |
| 保存・削除 | EntityManager: `persist()` → `flush()`、`remove()` |

## 属性でテーブルの形を書く

| 属性 | 意味 | 例 |
|---|---|---|
| `#[ORM\Entity(repositoryClass: ...)]` | このクラスは Entity で、Repository はこれ | `Book`、`Memo` |
| `#[ORM\Id]` `#[ORM\GeneratedValue]` | 主キーで、番号は DB が付ける | `$id` |
| `#[ORM\Column]` | 列にする。型はプロパティの型から決まる | `$createdAt` |
| `#[ORM\Column(length: 255)]` | `VARCHAR(255)` | `$title`、`$author` |
| `#[ORM\Column(type: Types::TEXT)]` | `TEXT`（長さの上限なし） | `$content` |

- プロパティは `private` にして、getter / setter で読み書きする
- `?` と `= null` は「`new` した直後はまだ値がない」という意味。DB の列は `nullable` を書かなければ `NOT NULL`
- `id` に setter がないのは、DB が決めるから
- Twig の `{{ book.title }}` は `getTitle()` を自動で呼ぶ
- 列名は `createdAt` → `created_at` のように、Doctrine が変換する

## リレーション（Book と Memo の1対多）

| | Memo（多の側） | Book（1の側） |
|---|---|---|
| 属性 | `#[ORM\ManyToOne(inversedBy: 'memos')]` | `#[ORM\OneToMany(mappedBy: 'book', orphanRemoval: true)]` |
| プロパティ | `?Book $book` | `Collection $memos` |
| DB | `memo.book_id` 列がある（外部キー） | 列はない |
| たどり方 | `$memo->getBook()` | `$book->getMemos()` |

- `inversedBy` と `mappedBy` には、相手のプロパティ名を書く。この2つで1組のつながりになる
- DB に保存されるのは、列を持つ Memo の側（owning side）。Book の `memos` は PHP の中だけにある（inverse side）
- `addMemo()` は、Book のリストに足すのと一緒に `$memo->setBook($this)` も呼ぶ
- `orphanRemoval: true` は Doctrine が PHP 側で行う処理。SQL の外部キーには `ON DELETE CASCADE` は付かない

```
book                memo
+----+-------+      +----+---------+---------+
| id | title |      | id | book_id | content |
+----+-------+      +----+---------+---------+
| 1  | ...   | ◀─── | 1  | 1       | ...     |
                    | 2  | 1       | ...     |
```

## Entity を作る・変える流れ

```
make:entity          対話で Entity と Repository を作る・プロパティを足す
   ▼
make:migration       Entity と DB の差分から SQL のファイルを作る（対話なし、DB は変わらない）
   ▼                 ← SQL を読んで確かめる
migrations:migrate   SQL を実行して DB を変える
```

- テーブルの形を変えるときは、マイグレーションを直接書かずに Entity を変えてから `make:migration`
- マイグレーションの `up()` は migrate で実行、`down()` は元に戻すときに実行
- 実行済みのものは `doctrine_migration_versions` テーブルに記録され、2回実行されない
- このプロジェクトのマイグレーションは `src/Migrations/` にある（`config/packages/doctrine_migrations.yaml` で設定）

## Rails との違い

| | Rails | Symfony（Doctrine） |
|---|---|---|
| Model | 1つのクラスで形・検索・保存を全部やる | Entity / Repository / EntityManager に分かれる |
| テーブルの形が書いてある場所 | `schema.rb` | Entity |
| 作る順番 | マイグレーションを書く → `db:migrate` → `schema.rb` | Entity を書く → `make:migration` → `migrate` |
| リレーション | `belongs_to` / `has_many` | `ManyToOne` / `OneToMany` |
| 保存 | `book.save` ですぐ保存 | `persist()` して `flush()` でまとめて保存 |

## fixtures（サンプルデータ）

- `doctrine:fixtures:load` は、先にデータを全部消してから登録する
- 別の fixtures で作ったオブジェクトを使うときは、`addReference('book_'.$i, $book)` で名前を付け、`getReference('book_'.$i, Book::class)` で取り出す
- 実行の順番は `implements DependentFixtureInterface` と `getDependencies()` で決める。`implements` がないと `getDependencies()` は呼ばれない
- データを消しても PostgreSQL の自動採番は続きから振られるので、`id` は1から始まらないことがある

## 確認に使うコマンド

```bash
docker compose exec database psql -U app -d app -c '\dt'        # テーブル一覧
docker compose exec database psql -U app -d app -c '\d memo'    # 列の一覧
docker compose exec php bin/console doctrine:migrations:status  # マイグレーションの実行状況
docker compose exec php bin/console doctrine:schema:validate    # Entity と DB が一致しているか
docker compose exec php bin/console dbal:run-sql "SELECT * FROM book"
```
