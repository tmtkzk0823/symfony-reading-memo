# コントローラーの基本（namespace / use / 戻り値の型 / return）

出典: https://symfony.com/doc/8.2/page_creation.html#creating-a-page-route-and-controller

```php
// src/Controller/LuckyController.php
namespace App\Controller;

use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class LuckyController
{
    #[Route('/lucky/number')]
    public function number(): Response
    {
        $number = random_int(0, 100);

        return new Response(
            '<html><body>Lucky number: '.$number.'</body></html>'
        );
    }
}
```

## ■ **1. `namespace App\Controller;` の意味**

### ▶ **namespace とは**

namespace は、クラスの名前に付ける「所属」です。同じ `Response` という名前のクラスがほかのライブラリにあっても、所属を付けたフルネームで区別できます。

- このクラスのフルネーム：`App\Controller\LuckyController`
- Symfony の Response のフルネーム：`Symfony\Component\HttpFoundation\Response`

### ▶ **フルネームとファイルの場所の対応**

`composer.json` の `"autoload": {"psr-4": {"App\\": "src/"}}` は、「`App\` で始まるクラスは `src/` にある」という決まり（PSR-4）です。オートローダーは、次の手順でファイルを探します。

1. `App\Controller\LuckyController` から先頭の `App\` を取る → `Controller\LuckyController`
2. `App\` を `src/` に置き換える → `src/Controller\LuckyController`
3. `\` を `/` に変えて、末尾に `.php` を付ける → `src/Controller/LuckyController.php`

namespace とファイルの場所がずれていると、オートローダーがファイルを見つけられず、「クラスが見つからない」エラーになります。Composer がこの設定から作った対応表は `vendor/composer/autoload_psr4.php` にあります。

## ■ **2. `use` は必須？**

`use` は Symfony ではなく PHP の機能で、クラスの別名の宣言です。ファイルの読み込みはしません（読み込みはオートローダーが行います）。

- `use` がない場合は、毎回フルネーム `\Symfony\Component\HttpFoundation\Response` で書けば動きます。
- `use` を書かずに `Response` とだけ書くと、PHP は `App\Controller\Response` だと解釈します。そのクラスはないので、エラーになります。

フルネームは長いので、`use` を書くのが普通です。

## ■ **3. 戻り値の型 `: Response` は必須？**

PHP の文法としては必須ではありません。ただ、書いておくと `Response` 以外を返したときに `TypeError` で止まるので、間違いにすぐ気づけます。そのため、書くのが一般的です。

## ■ **4. `return` で Response を返すのは必須？**

必須です。Symfony は、コントローラーが返した `Response` をブラウザに送るからです。`Response` 以外を返すと、`vendor/symfony/http-kernel/HttpKernel.php` で次のエラーになります。

```
The controller must return a "Symfony\Component\HttpFoundation\Response" object but it returned ...
```

Rails のように、テンプレートを自動で表示する仕組みはありません。実際の開発では、`AbstractController` の便利メソッドを使います。どれも `Response` を返すので、`return` は必要です。

```php
return $this->render('lucky/number.html.twig', ['number' => $number]);
return $this->json(['number' => $number]);
return $this->redirectToRoute('app_lucky_number');
```

例外として、`#[Template]` 属性（`vendor/symfony/twig-bridge/Attribute/Template.php`）を付けると、配列を返すだけでテンプレートを表示できます。

## ■ **5. ハマりどころ：`#[` の間にスペースを入れない**

`# [Route('/lucky/number')]` のように `#` と `[` の間にスペースがあると、属性ではなく普通のコメントになります。ルートが登録されず、`No route found for "GET https://localhost/lucky/number"`（404）になります。

`bin/console debug:router` でルートの一覧を確認すると、登録されているかが分かります。
