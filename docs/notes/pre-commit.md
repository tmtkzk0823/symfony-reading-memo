## ■ **pre-commit で PHP-CS-Fixer を動かす**

### ▶ **動き**
- `git commit` の直前に `.githooks/pre-commit` が動く。
- ステージされた `.php` ファイルを php コンテナの PHP-CS-Fixer で整形し、整形したファイルを `git add` してからコミットする。
- php コンテナが起動していないときは、コミットを止める。

### ▶ **有効にする手順**
clone し直したときは、リポジトリのルートで1回だけ実行する。

```bash
git config core.hooksPath .githooks
```

`core.hooksPath` は `.git/config` に保存されるので、Git では共有されない。

### ▶ **注意**
- ファイルの一部だけを `git add` しても、ファイル全体を整形して add する。add していなかった部分もコミットに入る。
- `--path-mode=intersection` を付けないと、`.php-cs-fixer.dist.php` で除外した `config/bundles.php` なども整形されてしまう。
- 一時的に hooks を動かさずにコミットしたいときは `git commit --no-verify`。
